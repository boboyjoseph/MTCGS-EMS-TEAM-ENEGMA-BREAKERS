<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\EmployeeProfile;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LeaveApprovalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_is_notified_can_see_and_finally_approve_a_branch_approved_leave(): void
    {
        Notification::fake();
        Mail::fake();

        $branch = Branch::create([
            'branch_code' => 'BR-HR-001',
            'branch_name' => 'HR Test Branch',
            'address' => 'Test Address',
        ]);

        $branchAdmin = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
        ]);
        $hr = User::factory()->create([
            'role' => 'admin',
            'admin_type' => 'hr',
        ]);
        $employee = User::factory()->create([
            'role' => 'employee',
            'branch_id' => $branch->id,
        ]);
        $profile = EmployeeProfile::create([
            'user_id' => $employee->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-HR-001',
            'first_name' => 'Test',
            'last_name' => 'Employee',
            'position' => 'Staff',
            'employment_type' => 'Regular',
            'status' => 'Regular',
            'date_hired' => '2020-01-01',
            'is_fingerprint_registered' => false,
        ]);
        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'employee_profile_id' => $profile->id,
            'leave_type' => 'vacation',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'total_days' => 1,
            'reason' => 'Test leave approval',
            'status' => 'pending',
            'is_absent' => true,
        ]);

        $this->actingAs($branchAdmin)
            ->get(route('leave.approve', $leave))
            ->assertRedirect();

        Notification::assertSentTo($hr, SystemNotification::class);

        $this->actingAs($hr)
            ->get(route('leave.index'))
            ->assertOk()
            ->assertSeeText('Final Approve');

        $this->actingAs($hr)
            ->get(route('leave.approve', $leave))
            ->assertRedirect();

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => 'approved',
            'system_admin_approved_by' => $hr->id,
        ]);
    }
}