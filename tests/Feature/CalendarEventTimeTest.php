<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarEventTimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_times_are_required_and_saved_for_calendar_display(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);
        $date = today()->addDays(2)->toDateString();

        $this->actingAs($admin)
            ->post(route('admin.calendar.store'), [
                'title' => 'School Program',
                'description' => 'Annual program',
                'event_date' => $date,
                'event_type' => 'activity',
                'start_time' => '09:00',
                'end_time' => '11:30',
                'branch_scope' => 'all',
            ])
            ->assertRedirect(route('calendar.index'));

        $event = CalendarEvent::query()->where('title', 'School Program')->firstOrFail();
        $this->assertSame('09:00', substr($event->start_time, 0, 5));
        $this->assertSame('11:30', substr($event->end_time, 0, 5));

        $this->actingAs($admin)
            ->get(route('calendar.index'))
            ->assertOk()
            ->assertSee('9:00 AM - 11:30 AM');

        $this->actingAs($admin)
            ->get(route('calendar.calendar'))
            ->assertOk()
            ->assertSee('calendarWidgetToggle')
            ->assertSee($date.'T09:00')
            ->assertSee($date.'T11:30');

        $this->actingAs($admin)
            ->getJson(route('calendar.calendar', ['start' => $date, 'end' => $date]))
            ->assertOk()
            ->assertJsonFragment([
                'title' => 'School Program',
                'start' => $date,
                'type' => 'activity',
                'time' => '9:00 AM',
            ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('calendarWidgetToggle');
    }

    public function test_activity_time_range_must_be_valid_and_end_after_start(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.calendar.create'))
            ->post(route('admin.calendar.store'), [
                'title' => 'School Program',
                'event_date' => today()->addDays(2)->toDateString(),
                'event_type' => 'activity',
                'start_time' => '11:30',
                'end_time' => '09:00',
                'branch_scope' => 'all',
            ])
            ->assertRedirect(route('admin.calendar.create'))
            ->assertSessionHasErrors(['end_time']);

        $this->assertDatabaseMissing('calendar_events', ['title' => 'School Program']);
    }

    public function test_holiday_can_remain_an_all_day_event(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.calendar.store'), [
                'title' => 'School Holiday',
                'event_date' => today()->addDays(2)->toDateString(),
                'event_type' => 'holiday',
                'branch_scope' => 'all',
            ])
            ->assertRedirect(route('calendar.index'));

        $this->assertDatabaseHas('calendar_events', [
            'title' => 'School Holiday',
            'start_time' => null,
            'end_time' => null,
        ]);
    }

    public function test_selected_branch_events_are_hidden_from_other_branches(): void
    {
        $branches = collect(['TEST-A', 'TEST-B', 'TEST-C'])->map(fn ($code) => Branch::create([
            'branch_code' => $code,
            'branch_name' => 'Test ' . $code,
        ]));
        [$branchA, $branchB, $branchC] = $branches;
        $admin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);
        $date = today()->addDays(3)->toDateString();

        $this->actingAs($admin)
            ->post(route('admin.calendar.store'), [
                'title' => 'Two Branch Event',
                'event_date' => $date,
                'event_type' => 'holiday',
                'branch_scope' => 'selected',
                'branch_ids' => [$branchA->id, $branchB->id],
            ])
            ->assertRedirect(route('calendar.index'));

        $event = CalendarEvent::query()->where('title', 'Two Branch Event')->firstOrFail();
        $this->assertEqualsCanonicalizing(
            [$branchA->id, $branchB->id],
            $event->branches()->pluck('branches.id')->all()
        );

        $this->actingAs($admin)
            ->get(route('admin.calendar.edit', $event))
            ->assertOk()
            ->assertSee('Selected branches only')
            ->assertSee('Test TEST-A')
            ->assertSee('Test TEST-B');

        $this->assertTrue(app(\App\Services\WorkingDayService::class)->isHoliday($date, $branchA->id));
        $this->assertFalse(app(\App\Services\WorkingDayService::class)->isHoliday($date, $branchC->id));

        $branchAAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branchA->id,
        ]);
        $branchCAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branchC->id,
        ]);

        $this->actingAs($branchAAdmin)
            ->getJson(route('calendar.calendar', ['start' => $date, 'end' => $date]))
            ->assertOk()
            ->assertJsonFragment(['title' => 'Two Branch Event']);

        $this->actingAs($branchCAdmin)
            ->getJson(route('calendar.calendar', ['start' => $date, 'end' => $date]))
            ->assertOk()
            ->assertJsonMissing(['title' => 'Two Branch Event']);

        $this->actingAs($admin)
            ->put(route('admin.calendar.update', $event), [
                'title' => 'Two Branch Event',
                'event_date' => $date,
                'event_type' => 'holiday',
                'branch_scope' => 'selected',
                'branch_ids' => [$branchB->id, $branchC->id],
            ])
            ->assertRedirect(route('calendar.index'));

        $this->actingAs($branchAAdmin)
            ->getJson(route('calendar.calendar', ['start' => $date, 'end' => $date]))
            ->assertOk()
            ->assertJsonMissing(['title' => 'Two Branch Event']);

        $this->actingAs($branchCAdmin)
            ->getJson(route('calendar.calendar', ['start' => $date, 'end' => $date]))
            ->assertOk()
            ->assertJsonFragment(['title' => 'Two Branch Event']);
    }
}
