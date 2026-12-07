<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\Branch;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchHeadManualAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_head_submits_off_site_attendance_for_hr_approval(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-MANUAL-ATTENDANCE',
            'branch_name' => 'Manual Attendance Branch',
            'address' => 'Manual Attendance Address',
        ]);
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
            'date_hired' => now()->toDateString(),
        ]);

        $date = now()->subDay()->toDateString();
        $this->actingAs($branchHead)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Submit Off-Site Attendance')
            ->assertSee('employee-picker-options', false)
            ->assertSee('Search name or employee number')
            ->assertSee('Employee, Off Site (EMP-MANUAL-ATTENDANCE)')
            ->assertDontSee('<select id="employee_profile_id"', false);

        $this->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => $date,
            'time_in' => '08:15',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertRedirect();

        $attendance = AttendanceLog::where('employee_profile_id', $employee->id)->firstOrFail();
        $this->assertSame('pending_system_admin', $attendance->override_status);
        $this->assertSame('branch_head_manual', $attendance->verification_method);
        $this->assertNull($attendance->am_in);
        $this->assertNull($attendance->pm_out);
        $this->assertSame('08:15:00', $attendance->corrected_time_in->format('H:i:s'));
        $this->assertSame('17:00:00', $attendance->corrected_time_out->format('H:i:s'));

        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $this->actingAs($hr)
            ->get(route('admin.attendance-management.index'))
            ->assertOk()
            ->assertSee('Off Site Employee')
            ->assertSee('Final Approve');

        $this->actingAs($hr)
            ->post(route('admin.dtr.attendance.approve-adjustment', $attendance))
            ->assertRedirect();

        $approvedAttendance = $attendance->fresh();
        $this->assertSame('approved', $approvedAttendance->override_status);
        $this->assertSame('08:15:00', $approvedAttendance->am_in->format('H:i:s'));
        $this->assertSame('17:00:00', $approvedAttendance->pm_out->format('H:i:s'));
    }

    public function test_branch_head_cannot_submit_attendance_for_another_branch(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-MANUAL-OWN',
            'branch_name' => 'Own Branch',
            'address' => 'Own Branch Address',
        ]);
        $otherBranch = Branch::create([
            'branch_code' => 'BR-MANUAL-OTHER',
            'branch_name' => 'Other Branch',
            'address' => 'Other Branch Address',
        ]);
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
            'date_hired' => now()->toDateString(),
        ]);

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => now()->subDay()->toDateString(),
            'time_in' => '08:00',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertNotFound();

        $this->assertDatabaseMissing('attendance_logs', [
            'employee_profile_id' => $employee->id,
        ]);
    }

    public function test_branch_head_cannot_replace_existing_biometric_attendance(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-MANUAL-EXISTING',
            'branch_name' => 'Existing Attendance Branch',
            'address' => 'Existing Attendance Address',
        ]);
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
            'date_hired' => now()->toDateString(),
        ]);
        $attendance = AttendanceLog::create([
            'employee_id' => $employeeUser->id,
            'employee_profile_id' => $employee->id,
            'branch_id' => $branch->id,
            'attendance_date' => now()->subDay()->toDateString(),
            'am_in' => now()->subDay()->setTime(8, 0),
            'status' => 'present',
            'verification_method' => 'fingerprint',
        ]);

        $this->actingAs($branchHead)->post(route('admin.dtr.attendance.submit-manual'), [
            'employee_profile_id' => $employee->id,
            'attendance_date' => now()->subDay()->toDateString(),
            'time_in' => '08:30',
            'time_out' => '17:00',
            'reason' => 'Working at an external client site',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame('08:00:00', $attendance->fresh()->am_in->format('H:i:s'));
        $this->assertSame('fingerprint', $attendance->fresh()->verification_method);
        $this->assertNull($attendance->fresh()->override_status);
    }

    public function test_working_branch_dropdown_shows_long_names_and_switches_branch(): void
    {
        $primaryBranch = Branch::create([
            'branch_code' => 'BR-SWITCH-PRIMARY',
            'branch_name' => 'Mother Theresa Colegio Group of Schools - Buhangin Main Campus',
            'address' => 'Primary Branch Address',
        ]);
        $assignedBranch = Branch::create([
            'branch_code' => 'BR-SWITCH-ASSIGNED',
            'branch_name' => 'Mother Theresa Colegio Group of Schools - Iriga Extension Campus',
            'address' => 'Assigned Branch Address',
        ]);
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
}