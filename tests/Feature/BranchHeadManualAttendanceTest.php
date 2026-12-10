<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\CalendarEvent;
use App\Models\DTR;
use App\Models\EmployeeProfile;
use App\Models\FinanceProfile;
use App\Models\User;
use App\Services\WorkingDayService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchHeadManualAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_head_submits_off_site_attendance_for_hr_approval_and_employee_sees_source(): void
    {
        $branch = $this->createBranch('BR-MANUAL-ATTENDANCE', 'Manual Attendance Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-ATTENDANCE',
            'first_name' => 'Off Site',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);

        $attendanceDate = $this->lastWorkingDayBefore($branch, Carbon::today());
        $fingerprintDate = $this->lastWorkingDayBefore($branch, $attendanceDate);
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $fingerprintDate->toDateString(),
            'period_end' => $attendanceDate->toDateString(),
            'status' => 'draft',
        ]);
        AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => $fingerprintDate->toDateString(),
            'am_in' => $fingerprintDate->copy()->setTime(8, 0),
            'pm_out' => $fingerprintDate->copy()->setTime(17, 0),
            'status' => 'present',
            'verification_method' => 'fingerprint',
        ]);

        $this->actingAs($branchHead)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Submit Off-Site Attendance')
            ->assertSee(route('admin.dtr.attendance.manual-availability'))
            ->assertSee('Employee, Off Site (EMP-MANUAL-ATTENDANCE)');

        $this->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $attendanceDate->toDateString(),
            'time_in' => '08:15',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertRedirect();

        $attendance = AttendanceLog::where('employee_profile_id', $employee->id)
            ->whereDate('attendance_date', $attendanceDate)
            ->firstOrFail();
        $this->assertSame('pending_system_admin', $attendance->override_status);
        $this->assertSame('branch_head_manual', $attendance->verification_method);
        $this->assertNull($attendance->am_in);
        $this->assertNull($attendance->pm_out);
        $this->assertSame('08:15:00', $attendance->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:00:00', $attendance->corrected_time_out->format('H:i:s'));

        $this->actingAs($branchHead)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Off Site Employee')
            ->assertSee('Pending HR Review')
            ->assertSee('08:15 AM')
            ->assertSee('05:00 PM');

        $this->actingAs($employeeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSee('Pending HR Approval')
            ->assertSee('08:15 AM')
            ->assertSee('Manual by BH')
            ->assertSee('Fingerprint biometric');

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Off Site Employee')
            ->assertSee('Final Approve');

        $this->get(route('admin.dtr.show', $dtr))
            ->assertOk()
            ->assertSeeText('Source')
            ->assertSeeText('Review / Action')
            ->assertSeeText('Manual by BH')
            ->assertSeeText('Pending HR Approval')
            ->assertSeeText('08:15 AM')
            ->assertSeeText('Working at an external client site')
            ->assertSeeText('Final Approve');

        $this->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $approvedAttendance = $attendance->fresh();
        $this->assertSame('approved', $approvedAttendance->override_status);
        $this->assertSame('08:15:00', $approvedAttendance->am_in->format('H:i:s'));
        $this->assertSame('17:00:00', $approvedAttendance->pm_out->format('H:i:s'));

        $this->actingAs($employeeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSee('Manual by BH')
            ->assertSee('Fingerprint biometric');
    }

    public function test_finance_officer_can_submit_only_own_off_site_attendance_for_hr_approval(): void
    {
        $branch = $this->createBranch('BR-FO-MANUAL', 'Finance Manual Branch');
        $financeUser = User::factory()->create([
            'role' => 'finance_officer',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $financeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-FO-MANUAL',
            'first_name' => 'Finance',
            'last_name' => 'Officer',
            'position' => 'Finance Officer',
            'date_hired' => '2020-01-01',
        ]);
        $financeProfile = FinanceProfile::create([
            'user_id' => $financeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'employee_number' => 'FIN-FO-MANUAL',
            'first_name' => 'Finance',
            'last_name' => 'Officer',
            'position' => 'Finance Officer',
            'date_hired' => '2020-01-01',
        ]);
        $financeUser->update([
            'profile_id' => $financeProfile->id,
            'profile_type' => FinanceProfile::class,
        ]);

        $otherUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $otherEmployee = EmployeeProfile::create([
            'user_id' => $otherUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-FO-OTHER',
            'first_name' => 'Other',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $attendanceDate = $this->lastWorkingDayBefore($branch, Carbon::today());
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $attendanceDate->toDateString(),
            'period_end' => $attendanceDate->toDateString(),
            'status' => 'draft',
        ]);

        $this->actingAs($financeUser)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Your Employee Profile')
            ->assertSee('Officer, Finance (EMP-FO-MANUAL)')
            ->assertDontSee('Other Employee (EMP-FO-OTHER)');

        $this->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $otherEmployee->id,
            'attendance_date' => $attendanceDate->toDateString(),
            'time_in' => '08:00',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertForbidden();

        $this->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $attendanceDate->toDateString(),
            'time_in' => '08:10',
            'time_out' => '17:05',
            'reason' => 'Finance work at an external branch',
        ])->assertRedirect();

        $attendance = AttendanceLog::where('employee_profile_id', $employee->id)
            ->whereDate('attendance_date', $attendanceDate)
            ->firstOrFail();
        $this->assertSame('finance_officer_manual', $attendance->verification_method);
        $this->assertSame('pending_system_admin', $attendance->override_status);

        $this->actingAs($financeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSee('Manual by FO')
            ->assertSee('Pending HR Approval')
            ->assertSee('08:10 AM');
    }

    public function test_branch_head_can_submit_time_in_first_and_add_time_out_before_hr_approval(): void
    {
        $branch = $this->createBranch('BR-MANUAL-PARTIAL', 'Partial Manual Attendance Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-PARTIAL',
            'first_name' => 'Partial',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $date = $this->lastWorkingDayBefore($branch, Carbon::today());

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_in' => '08:10',
            'reason' => 'Working at an external client site',
        ])->assertRedirect();

        $attendance = AttendanceLog::where('employee_profile_id', $employee->id)
            ->whereDate('attendance_date', $date)
            ->firstOrFail();
        $this->assertSame('08:10:00', $attendance->corrected_time_in->format('H:i:s'));
        $this->assertNull($attendance->corrected_time_out);
        $this->assertSame('pending_system_admin', $attendance->override_status);

        $this->actingAs($branchHead)
            ->getJson(route('admin.dtr.attendance.manual-availability', [
                'date' => $date->toDateString(),
                'employee_profile_id' => $employee->id,
            ]))
            ->assertOk()
            ->assertJsonPath('has_attendance', true)
            ->assertJsonPath('time_in', '08:10')
            ->assertJsonPath('time_out', null);

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('pending_system_admin', $attendance->fresh()->override_status);

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_out' => '17:05',
            'reason' => 'Working at an external client site',
        ])->assertRedirect();

        $attendance->refresh();
        $this->assertSame('08:10:00', $attendance->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:05:00', $attendance->corrected_time_out->format('H:i:s'));
        $this->assertSame('pending_system_admin', $attendance->override_status);

        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();
        $this->assertSame('approved', $attendance->fresh()->override_status);
        $this->assertSame('08:10:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('17:05:00', $attendance->fresh()->pm_out->format('H:i:s'));
    }

    public function test_branch_head_can_submit_past_working_day_attendance_for_hr_approval(): void
    {
        $branch = $this->createBranch('BR-MANUAL-PAST', 'Past Manual Attendance Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-PAST',
            'first_name' => 'Past',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $date = $this->lastWorkingDayBefore($branch, Carbon::today()->subDays(30));

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_in' => '08:05',
            'time_out' => '17:10',
            'reason' => 'Off-site work on a past working day',
        ])->assertRedirect()->assertSessionHas('success');

        $attendance = AttendanceLog::where('employee_profile_id', $employee->id)
            ->whereDate('attendance_date', $date)
            ->firstOrFail();
        $this->assertSame('pending_system_admin', $attendance->override_status);
        $this->assertSame('08:05:00', $attendance->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:10:00', $attendance->corrected_time_out->format('H:i:s'));

        $this->actingAs($branchHead)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee($date->format('M d, Y'))
            ->assertSee('Pending HR Review');

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $approvedAttendance = $attendance->fresh();
        $this->assertSame('approved', $approvedAttendance->override_status);
        $this->assertSame('08:05:00', $approvedAttendance->am_in->format('H:i:s'));
        $this->assertSame('17:10:00', $approvedAttendance->pm_out->format('H:i:s'));
    }

    public function test_branch_head_can_correct_rejected_manual_attendance_after_cutoff_and_resubmit_it(): void
    {
        $branch = $this->createBranch('BR-MANUAL-RETRY', 'Manual Retry Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-RETRY',
            'first_name' => 'Retry',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $attendanceDate = $this->lastWorkingDayBefore($branch, Carbon::today()->subDays(30));
        [$periodStart, $periodEnd] = DTR::cutoffPeriodFor($attendanceDate);
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'status' => 'submitted',
        ]);
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => $attendanceDate->toDateString(),
            'status' => 'absent',
            'verification_method' => 'branch_head_manual',
            'override_status' => 'rejected',
            'override_reason' => 'Time In did not match the work record',
            'override_requested_by' => $branchHead->id,
            'corrected_time_in' => $attendanceDate->copy()->setTime(8, 20),
            'corrected_time_out' => $attendanceDate->copy()->setTime(17, 0),
        ]);

        $this->actingAs($branchHead)
            ->getJson(route('admin.dtr.attendance.manual-availability', [
                'date' => $attendanceDate->toDateString(),
                'employee_profile_id' => $employee->id,
            ]))
            ->assertOk()
            ->assertJsonPath('available', true)
            ->assertJsonPath('message', 'This off-site request was rejected. Correct both times and resubmit it for HR approval.')
            ->assertJsonPath('time_in', '08:20')
            ->assertJsonPath('time_out', '17:00');

        $this->actingAs($branchHead)
            ->post(route('admin.dtr.attendance.submit-manual'), [
                'employee_profile_id' => $employee->id,
                'attendance_date' => $attendanceDate->toDateString(),
                'time_in' => '08:00',
                'time_out' => '17:10',
                'reason' => 'Corrected from signed attendance sheet',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Rejected off-site attendance corrected and resubmitted for HR approval. The DTR was returned for review.');

        $this->assertSame('rejected', $dtr->fresh()->status);
        $this->assertStringContainsString('Corrected from signed attendance sheet', $dtr->fresh()->remarks);
        $this->assertSame('pending_system_admin', $attendance->fresh()->override_status);
        $this->assertSame('08:00:00', $attendance->fresh()->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:10:00', $attendance->fresh()->corrected_time_out->format('H:i:s'));
        $this->assertNull($attendance->fresh()->am_in);
        $this->assertNull($attendance->fresh()->pm_out);
    }

    public function test_branch_head_can_correct_rejected_dtr_times_and_employee_can_resubmit_after_hr_approval(): void
    {
        $branch = $this->createBranch('BR-DTR-CORRECT-RESUBMIT', 'DTR Correct and Resubmit Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-DTR-CORRECT-RESUBMIT',
            'first_name' => 'Corrected',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $attendanceDate = $this->lastWorkingDayBefore($branch, Carbon::today()->subDays(30));
        [$periodStart, $periodEnd] = DTR::cutoffPeriodFor($attendanceDate);
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'status' => 'rejected',
            'remarks' => 'Correct the recorded Time In and Time Out.',
        ]);
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => $attendanceDate->toDateString(),
            'am_in' => $attendanceDate->copy()->setTime(8, 30),
            'pm_in' => $attendanceDate->copy()->setTime(13, 0),
            'pm_out' => $attendanceDate->copy()->setTime(17, 0),
            'late_minutes' => 30,
            'status' => 'late',
            'verification_method' => 'fingerprint',
        ]);

        $this->actingAs($branchHead)
            ->post(route('admin.dtr.attendance.submit-manual'), [
                'employee_profile_id' => $employee->id,
                'attendance_date' => $attendanceDate->toDateString(),
                'time_in' => '08:00',
                'time_out' => '17:10',
                'reason' => 'Correcting from the approved work attendance sheet',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Attendance correction submitted. Recorded times will change only after HR approval.');

        $pendingCorrection = $attendance->fresh();
        $this->assertSame('pending_system_admin', $pendingCorrection->override_status);
        $this->assertSame('08:30:00', $pendingCorrection->am_in->format('H:i:s'));
        $this->assertSame('08:00:00', $pendingCorrection->corrected_time_in->format('H:i:s'));
        $this->assertSame('rejected', $dtr->fresh()->status);

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $this->assertSame('approved', $attendance->fresh()->override_status);
        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('17:10:00', $attendance->fresh()->pm_out->format('H:i:s'));
        $this->assertSame('rejected', $dtr->fresh()->status);

        $this->actingAs($employeeUser)
            ->get(route('employee.dtr.show', $dtr))
            ->assertOk()
            ->assertSeeText('Resubmit for Approval')
            ->assertSeeText('Correct the recorded Time In and Time Out.');
    }

    public function test_expired_submitted_dtr_locks_attendance_changes_and_recalculation(): void
    {
        $branch = $this->createBranch('BR-DTR-LOCKED', 'Locked DTR Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-DTR-LOCKED',
            'first_name' => 'Locked',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $date = $this->lastWorkingDayBefore($branch, Carbon::today()->subDays(30));
        [$periodStart, $periodEnd] = DTR::cutoffPeriodFor($date);
        $dtr = DTR::create([
            'employee_profile_id' => $employee->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'status' => 'submitted',
            'days_present' => 6,
            'total_hours' => 48,
        ]);
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => $date->toDateString(),
            'am_in' => $date->copy()->setTime(8, 0),
            'pm_out' => $date->copy()->setTime(17, 0),
            'status' => 'present',
            'verification_method' => 'fingerprint',
        ]);

        $this->assertTrue($dtr->isLockedForAttendanceChanges());
        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_in' => '08:30',
            'time_out' => '17:30',
            'reason' => 'Attempt to alter submitted attendance',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertNull($attendance->fresh()->corrected_time_in);
        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));

        $this->actingAs($branchHead)
            ->getJson(route('admin.dtr.attendance.manual-availability', [
                'date' => $date->toDateString(),
                'employee_profile_id' => $employee->id,
            ]))
            ->assertOk()
            ->assertJsonPath('available', false)
            ->assertJsonPath('has_attendance', true)
            ->assertJsonPath('message', 'This DTR cutoff was submitted and has ended. Attendance can no longer be changed.');

        $this->actingAs($employeeUser)->post(route('employee.dtr.attendance.adjust-present', $attendance), [
            'reason' => 'Attempt to alter submitted attendance',
            'corrected_time_in' => '08:15',
            'corrected_time_out' => '17:15',
        ])->assertRedirect()->assertSessionHas('error');

        $attendance->update([
            'override_status' => 'pending_system_admin',
            'corrected_time_in' => $date->copy()->setTime(8, 15),
            'corrected_time_out' => $date->copy()->setTime(17, 15),
            'override_requested_by' => $branchHead->id,
        ]);
        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('pending_system_admin', $attendance->fresh()->override_status);

        $recalculatedDtr = DTR::generateForCurrentPeriod($employee->id, $date);
        $this->assertSame(6, $recalculatedDtr->fresh()->days_present);
        $this->assertSame(48.0, (float) $recalculatedDtr->fresh()->total_hours);

        $branchAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
        ]);
        $this->actingAs($branchAdmin)
            ->post(route('admin.dtr.approve', $dtr))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('pending_system_admin', $dtr->fresh()->status);
        $this->assertTrue($dtr->fresh()->isLockedForAttendanceChanges());

        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'super_admin',
        ]);
        $this->actingAs($superAdmin)
            ->post(route('admin.dtr.reject', $dtr))
            ->assertRedirect()
            ->assertSessionHas('success', 'DTR rejected and sent back to employee');
        $this->assertSame('rejected', $dtr->fresh()->status);
    }

    public function test_branch_head_cannot_submit_attendance_for_another_branch(): void
    {
        $branch = $this->createBranch('BR-MANUAL-OWN', 'Own Branch');
        $otherBranch = $this->createBranch('BR-MANUAL-OTHER', 'Other Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $otherBranch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $otherBranch->id,
            'employee_number' => 'EMP-MANUAL-OTHER',
            'first_name' => 'Other',
            'last_name' => 'Branch Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $this->lastWorkingDayBefore($branch, Carbon::today())->toDateString(),
            'time_in' => '08:00',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertNotFound();

        $this->assertDatabaseMissing('attendance_logs', [
            'employee_profile_id' => $employee->id,
        ]);
    }

    public function test_branch_head_can_request_hr_approved_changes_to_existing_biometric_attendance(): void
    {
        $branch = $this->createBranch('BR-MANUAL-EXISTING', 'Existing Attendance Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-EXISTING',
            'first_name' => 'Existing',
            'last_name' => 'Attendance',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);
        $date = $this->lastWorkingDayBefore($branch, Carbon::today());
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => $date->toDateString(),
            'am_in' => $date->copy()->setTime(8, 0),
            'pm_out' => $date->copy()->setTime(17, 0),
            'status' => 'present',
            'verification_method' => 'fingerprint',
        ]);

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_in' => '08:30',
            'time_out' => '17:15',
            'reason' => 'Fingerprint reader did not record the correct times',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('17:00:00', $attendance->fresh()->pm_out->format('H:i:s'));
        $this->assertSame('08:30:00', $attendance->fresh()->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:15:00', $attendance->fresh()->corrected_time_out->format('H:i:s'));
        $this->assertSame('pending_system_admin', $attendance->fresh()->override_status);
        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('fingerprint', $attendance->fresh()->verification_method);
        $auditLog = AuditLog::where('auditable_type', AttendanceLog::class)
            ->where('auditable_id', $attendance->id)
            ->latest('id')
            ->firstOrFail();
        $this->assertSame($branchHead->id, $auditLog->user_id);
        $this->assertSame('08:30:00', Carbon::parse($auditLog->new_values['corrected_time_in'])->format('H:i:s'));

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $approvedAttendance = $attendance->fresh();
        $this->assertSame('approved', $approvedAttendance->override_status);
        $this->assertSame('08:30:00', $approvedAttendance->am_in->format('H:i:s'));
        $this->assertSame('17:15:00', $approvedAttendance->pm_out->format('H:i:s'));
        $this->assertSame('branch_head_manual', $approvedAttendance->verification_method);
    }

    public function test_working_branch_dropdown_shows_long_names_and_switches_branch(): void
    {
        $primaryBranch = $this->createBranch(
            'BR-SWITCH-PRIMARY',
            'Mother Theresa Colegio Group of Schools - Buhangin Main Campus'
        );
        $assignedBranch = $this->createBranch(
            'BR-SWITCH-ASSIGNED',
            'Mother Theresa Colegio Group of Schools - Iriga Extension Campus'
        );
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $primaryBranch->id,
        ]);
        $branchHead->assignedBranches()->attach($assignedBranch->id, [
            'assigned_by' => $branchHead->id,
        ]);

        $this->actingAs($branchHead)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('branch-switcher-menu', false)
            ->assertSee($primaryBranch->branch_name)
            ->assertSee($assignedBranch->branch_name);

        $this->post(route('active-branch.update'), [
            'branch_id' => $assignedBranch->id,
        ])->assertRedirect();

        $this->assertSame($assignedBranch->id, session('active_branch_id'));
    }

    public function test_manual_attendance_is_unavailable_on_weekends_and_approved_holidays(): void
    {
        $branch = $this->createBranch('BR-MANUAL-NONWORKING', 'Nonworking Date Branch');
        $branchHead = User::factory()->create([
            'role' => 'branch_head',
            'branch_id' => $branch->id,
        ]);
        $employeeUser = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $employee = EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MANUAL-NONWORKING',
            'first_name' => 'Nonworking',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'date_hired' => '2020-01-01',
        ]);

        $weekend = Carbon::today()->previous(Carbon::SATURDAY);
        $this->assertManualDateUnavailable($branchHead, $employee, $weekend);

        $holiday = $this->lastWorkingDayBefore($branch, Carbon::today());
        CalendarEvent::create([
            'title' => 'Approved Test Holiday',
            'event_date' => $holiday->toDateString(),
            'event_type' => 'holiday',
            'created_by' => $branchHead->id,
            'branch_id' => $branch->id,
            'approval_status' => 'approved',
        ]);
        $this->assertManualDateUnavailable($branchHead, $employee, $holiday);

        $this->assertDatabaseMissing('attendance_logs', [
            'employee_profile_id' => $employee->id,
        ]);
    }

    private function assertManualDateUnavailable(User $branchHead, EmployeeProfile $employee, Carbon $date): void
    {
        $this->actingAs($branchHead)
            ->getJson(route('admin.dtr.attendance.manual-availability', ['date' => $date->toDateString()]))
            ->assertOk()
            ->assertJsonPath('available', false);

        $this->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date->toDateString(),
            'time_in' => '08:00',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertRedirect()->assertSessionHasErrors('attendance_date');
    }

    private function createBranch(string $code, string $name): Branch
    {
        return Branch::create([
            'branch_code' => $code,
            'branch_name' => $name,
            'address' => $name . ' Address',
        ]);
    }

    private function lastWorkingDayBefore(Branch $branch, Carbon $date): Carbon
    {
        $date = $date->copy()->subDay();
        while (!app(WorkingDayService::class)->isWorkingDay($date, $branch->id)) {
            $date->subDay();
        }

        return $date;
    }
}
