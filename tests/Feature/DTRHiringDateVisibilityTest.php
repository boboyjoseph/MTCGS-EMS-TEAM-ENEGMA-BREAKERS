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

    public function test_employee_can_review_and_resubmit_a_rejected_dtr(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-DTR-RESUBMIT',
            'branch_name' => 'DTR Resubmit Branch',
            'address' => 'DTR Resubmit Address',
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-DTR-RESUBMIT',
            'first_name' => 'DTR',
            'last_name' => 'Resubmit',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        [$periodStart, $periodEnd] = DTR::cutoffPeriodFor(now());
        $remarks = 'Please correct the late time-in.';
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'status' => 'submitted',
        ]);
        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);

        $this->actingAs($superAdmin)
            ->post(route('admin.dtr.reject', $dtr), ['remarks' => $remarks])
            ->assertRedirect();

        $this->assertSame('rejected', $dtr->fresh()->status);
        $this->assertSame($remarks, $dtr->fresh()->remarks);

        $this->actingAs($employeeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSeeText('This DTR was returned for correction')
            ->assertSeeText($remarks)
            ->assertSeeText('Resubmit for Approval');

        $dtr = $dtr->fresh();
        $dtr->submit();

        $this->assertSame('submitted', $dtr->fresh()->status);
        $this->assertNull($dtr->fresh()->remarks);
    }

    public function test_branch_head_can_request_adjustment_for_their_own_late_time_in(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-BH-LATE-ADJUST',
            'branch_name' => 'Branch Head Late Adjustment Branch',
            'address' => 'Branch Head Late Adjustment Address',
        ]);
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeProfile = EmployeeProfile::create([
            'user_id' => $branchHead->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BH-LATE-ADJUST',
            'first_name' => 'Branch',
            'last_name' => 'Head',
            'position' => 'Branch Head',
            'date_hired' => '2020-01-01',
        ]);
        $attendanceDate = now()->toDateString();
        $attendance = AttendanceLog::create([
            'employee_id' => $branchHead->id,
            'employee_profile_id' => $employeeProfile->id,
            'branch_id' => $branch->id,
            'attendance_date' => $attendanceDate,
            'am_in' => $attendanceDate . ' 11:00:00',
            'pm_in' => $attendanceDate . ' 13:00:00',
            'pm_out' => $attendanceDate . ' 17:00:00',
            'late_minutes' => 180,
            'status' => 'late',
        ]);

        $this->actingAs($branchHead)
            ->post(route('employee.dtr.attendance.adjust-present', $attendance), [
                'corrected_time_in' => '08:00',
                'reason' => 'Approved schedule starts at eight',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Attendance adjustment request submitted for Super Admin review.');

        $this->assertDatabaseHas('attendance_logs', [
            'id' => $attendance->id,
            'override_status' => 'pending_system_admin',
            'override_requested_by' => $branchHead->id,
            'corrected_time_in' => $attendanceDate . ' 08:00:00',
            'am_in' => $attendanceDate . ' 11:00:00',
        ]);
    }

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