<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\AttendanceLog;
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

    public function test_hr_approval_creates_the_matching_dtr_period_if_missing(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-APPROVED-DTR',
            'branch_name' => 'Approved Attendance DTR Branch',
            'address' => 'Approved Attendance DTR Address',
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-APPROVED-DTR',
            'first_name' => 'Approved',
            'last_name' => 'Attendance',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => '2026-10-06',
            'status' => 'absent',
            'verification_method' => 'branch_head_manual',
            'override_status' => 'pending_system_admin',
            'corrected_time_in' => '2026-10-06 08:00:00',
            'corrected_time_out' => '2026-10-06 17:00:00',
            'override_reason' => 'Approved off-site work',
        ]);

        $this->assertDatabaseMissing('dtrs', [
            'employee_profile_id' => $employee->id,
            'period_start' => '2026-10-01',
            'period_end' => '2026-10-15',
        ]);

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $dtr = DTR::where('employee_profile_id', $employee->id)
            ->whereDate('period_start', '2026-10-01')
            ->whereDate('period_end', '2026-10-15')
            ->firstOrFail();
        $this->assertSame(1, $dtr->getDaysPresent());

        $employeeDtrList = $this->actingAs($employeeUser)
            ->get(route('employee.dtr.index'))
            ->assertOk();
        $this->assertTrue($employeeDtrList->viewData('dtrs')->contains('id', $dtr->id));
    }

    public function test_dtr_history_backfills_old_approved_attendance_without_a_dtr_row(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-DTR-BACKFILL',
            'branch_name' => 'DTR Backfill Branch',
            'address' => 'DTR Backfill Address',
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-DTR-BACKFILL',
            'first_name' => 'Historical',
            'last_name' => 'Attendance',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => '2026-10-06',
            'am_in' => '2026-10-06 08:00:00',
            'pm_out' => '2026-10-06 17:00:00',
            'status' => 'present',
            'verification_method' => 'branch_head_manual',
            'override_status' => 'approved',
        ]);

        $this->assertDatabaseMissing('dtrs', [
            'employee_profile_id' => $employee->id,
            'period_start' => '2026-10-01',
            'period_end' => '2026-10-15',
        ]);

        $response = $this->actingAs($employeeUser)
            ->get(route('employee.dtr.index'))
            ->assertOk();

        $dtr = DTR::where('employee_profile_id', $employee->id)
            ->whereDate('period_start', '2026-10-01')
            ->whereDate('period_end', '2026-10-15')
            ->firstOrFail();

        $this->assertSame(1, $dtr->getDaysPresent());
        $this->assertTrue($response->viewData('dtrs')->contains('id', $dtr->id));
    }
}