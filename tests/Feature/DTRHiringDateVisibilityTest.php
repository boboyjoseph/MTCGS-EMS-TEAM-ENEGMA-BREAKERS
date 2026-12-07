<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\DTR;
use App\Models\EmployeeProfile;
use App\Models\User;
use App\Services\WorkingDayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DTRHiringDateVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_days_before_hire_date_are_not_absent_on_employee_or_hr_dtr(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-HIRE-DTR',
            'branch_name' => 'Hire Date DTR Branch',
            'address' => 'Hire Date DTR Address',
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-HIRE-DTR',
            'first_name' => 'New',
            'last_name' => 'Hire',
            'position' => 'Staff',
            'date_hired' => '2026-10-05',
        ]);
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => '2026-10-01',
            'period_end' => '2026-10-09',
            'status' => 'draft',
        ]);

        $employeeResponse = $this->actingAs($employeeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSeeText('Not Employed');

        $days = $employeeResponse->viewData('daysInPeriod');
        $preHireDays = collect($days)->filter(fn ($day) => $day['date']->lt($employee->date_hired));
        $this->assertNotEmpty($preHireDays);
        $this->assertTrue($preHireDays->every(fn ($day) => $day['status'] === 'not_employed'));
        $this->assertSame(
            app(WorkingDayService::class)->countWorkingDays('2026-10-05', '2026-10-09', $branch->id),
            $employeeResponse->viewData('stats')['days_absent']
        );

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->get(route('admin.dtr.show', $dtr))
            ->assertOk()
            ->assertSeeText('Not Employed')
            ->assertSee('dtr-pre-hire-row', false);
    }
}