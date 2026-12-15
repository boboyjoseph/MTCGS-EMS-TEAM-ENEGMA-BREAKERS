<?php

namespace Tests\Feature;

use App\Models\AdminProfile;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmployeeApprovalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_branch_admin_can_submit_employee_for_system_admin_approval_without_fingerprint_data(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-001',
            'branch_name' => 'Main Branch',
            'address' => 'Test Address',
        ]);

        $branchAdmin = User::create([
            'name' => 'Branch Admin',
            'email' => 'branchadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $adminProfile = AdminProfile::create([
            'user_id' => $branchAdmin->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BA-001',
            'first_name' => 'Branch',
            'last_name' => 'Admin',
            'position' => 'Branch Manager',
            'department' => 'Operations',
            'admin_level' => 'branch_admin',
            'can_verify_ids' => false,
            'can_create_employees' => false,
            'can_manage_accounts' => false,
            'date_hired' => now(),
        ]);

        $branchAdmin->profile_id = $adminProfile->id;
        $branchAdmin->profile_type = AdminProfile::class;
        $branchAdmin->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($branchAdmin)
            ->post(route('admin.employee-store'), [
                'first_name' => 'Test',
                'last_name' => 'Employee',
                'email' => 'newemployee@example.com',
                'employee_number' => 'EMP-9001',
                'branch_id' => $branch->id,
                'position' => 'Cashier',
                'date_hired' => now()->format('Y-m-d'),
                'status' => 'New Hire',
                'role' => 'employee',
                'basic_salary' => '25000',
            ]);

        $response->assertRedirect(route('admin.employees', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'newemployee@example.com',
            'id_verification_status' => 'pending',
            'is_active' => false,
        ]);
    }

    public function test_blank_employee_id_is_generated_from_branch_name_and_incremented(): void
    {
        $iriga = Branch::where('branch_code', 'MTC-IRIGA')->firstOrFail();
        $buhi = Branch::where('branch_code', 'MTC-BUHI')->firstOrFail();
        $iriga->update(['branch_code' => '409810']);
        $buhi->update(['branch_code' => '409811']);
        $otherBranch = Branch::create([
            'branch_code' => '409812',
            'branch_name' => 'Mother Theresa Colegio de San Nicolas',
            'address' => 'San Nicolas',
        ]);

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'auto-id-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $iriga->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $this->withoutMiddleware()->actingAs($admin);

        foreach ([
            [$iriga, 'auto-id-iriga-1@example.com', 'MTCIRIGA-001'],
            [$iriga, 'auto-id-iriga-2@example.com', 'MTCIRIGA-002'],
            [$buhi, 'auto-id-buhi@example.com', 'MTCBUHI-001'],
            [$otherBranch, 'auto-id-other-branch@example.com', 'MTCSANNICOLAS-001'],
        ] as [$branch, $email, $employeeNumber]) {
            $this->post(route('admin.employee-store'), [
                'first_name' => 'Auto',
                'last_name' => 'Generated',
                'email' => $email,
                'branch_id' => $branch->id,
                'position' => 'Teacher',
                'date_hired' => now()->format('Y-m-d'),
                'status' => 'Regular',
                'role' => 'employee',
                'basic_salary' => '25000',
            ])->assertRedirect(route('admin.employees', absolute: false));

            $this->assertDatabaseHas('employee_profiles', [
                'employee_number' => $employeeNumber,
                'branch_id' => $branch->id,
            ]);
        }
    }

    public function test_branch_head_employee_id_change_requires_hr_approval(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-ID-APPROVAL',
            'branch_name' => 'Employee ID Approval Branch',
            'address' => 'Approval Address',
        ]);
        $branchHead = User::create([
            'name' => 'Branch Head',
            'email' => 'id-approval-bh@example.com',
            'password' => bcrypt('password'),
            'role' => 'branch_head',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employeeUser = User::create([
            'name' => 'ID Change Employee',
            'email' => 'id-change-employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employee = \App\Models\EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'OLD-ID-001',
            'first_name' => 'ID Change',
            'last_name' => 'Employee',
            'position' => 'Teacher',
            'date_hired' => now(),
            'status' => 'Regular',
            'basic_salary' => 25000,
        ]);
        $hr = User::create([
            'name' => 'HR Approver',
            'email' => 'id-approval-hr@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'hr',
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $this->withoutMiddleware()->actingAs($branchHead)
            ->put(route('admin.employee-update', $employee->id), [
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'employee_number' => 'NEW-ID-001',
                'position' => $employee->position,
                'branch_id' => $branch->id,
                'date_hired' => now()->format('Y-m-d'),
                'status' => $employee->status,
                'role' => 'employee',
                'basic_salary' => '25000',
                'is_active' => '1',
            ])->assertRedirect(route('admin.employees', absolute: false));

        $this->assertDatabaseHas('employee_profiles', [
            'id' => $employee->id,
            'employee_number' => 'OLD-ID-001',
            'pending_employee_number' => 'NEW-ID-001',
            'employee_number_change_requested_by' => $branchHead->id,
        ]);

        $this->actingAs($hr)
            ->get(route('admin.verifications', ['tab' => 'employee_id_changes']))
            ->assertOk()
            ->assertSee('OLD-ID-001')
            ->assertSee('NEW-ID-001')
            ->assertSee('Branch Head');

        $this->actingAs($hr)
            ->from(route('admin.verifications', ['tab' => 'employee_id_changes']))
            ->post(route('admin.verify.employee-number.approve', $employee->id))
            ->assertRedirect(route('admin.verifications', ['tab' => 'employee_id_changes']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employee_profiles', [
            'id' => $employee->id,
            'employee_number' => 'NEW-ID-001',
            'pending_employee_number' => null,
            'employee_number_change_approved_by' => $hr->id,
        ]);
    }

    public function test_super_admin_can_create_branch_specific_admin_account(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-002',
            'branch_name' => 'Branch Admin Test',
            'address' => 'Test Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'superadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $response = $this
            ->withoutMiddleware()
            ->actingAs($superAdmin)
            ->post(route('admin.branch-heads.store'), [
                'email' => 'branch.admin@example.com',
                'first_name' => 'Branch',
                'last_name' => 'Admin',
                'middle_name' => 'Test',
                'employee_number' => 'ADM-BR-1001',
                'branch_id' => $branch->id,
                'position' => 'Branch Administrator',
                'date_hired' => now()->format('Y-m-d'),
                'contact_number' => '09171234567',
                'address' => 'Test Address',
            ]);

        $response->assertRedirect(route('admin.branch-heads.index', absolute: false));

        $user = User::where('email', 'branch.admin@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('admin', $user->role);
        $this->assertSame('branch_admin', $user->admin_type);
        $this->assertSame($branch->id, $user->branch_id);
        $this->assertDatabaseHas('admin_profiles', [
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'admin_level' => 'branch_admin',
        ]);
    }

    public function test_pending_employee_creation_sends_system_notification_to_approvers(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-003',
            'branch_name' => 'Approval Branch',
            'address' => 'Approval Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'approval-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $hrAdmin = User::create([
            'name' => 'HR Admin',
            'email' => 'approval-hr@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'hr',
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdmin = User::create([
            'name' => 'Branch Admin',
            'email' => 'approval-branch@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $adminProfile = AdminProfile::create([
            'user_id' => $branchAdmin->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BA-APP-01',
            'first_name' => 'Branch',
            'last_name' => 'Admin',
            'position' => 'Branch Manager',
            'department' => 'Operations',
            'admin_level' => 'branch_admin',
            'can_verify_ids' => false,
            'can_create_employees' => false,
            'can_manage_accounts' => false,
            'date_hired' => now(),
        ]);

        $branchAdmin->profile_id = $adminProfile->id;
        $branchAdmin->profile_type = AdminProfile::class;
        $branchAdmin->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($branchAdmin)
            ->post(route('admin.employee-store'), [
                'first_name' => 'Pending',
                'last_name' => 'Employee',
                'email' => 'pendingemployee@example.com',
                'employee_number' => 'EMP-APP-01',
                'branch_id' => $branch->id,
                'position' => 'Cashier',
                'date_hired' => now()->format('Y-m-d'),
                'status' => 'New Hire',
                'role' => 'employee',
                'basic_salary' => '25000',
            ]);

        $response->assertRedirect(route('admin.employees', absolute: false));
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $superAdmin->id,
            'type' => \App\Notifications\SystemNotification::class,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $hrAdmin->id,
            'type' => \App\Notifications\SystemNotification::class,
        ]);

        $this->actingAs($superAdmin)
            ->getJson(route('live-updates'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertJsonPath('unread_notifications', 1)
            ->assertJsonPath('notifications.0.title', 'Employee account pending approval')
            ->assertJsonPath('notifications.0.message', 'A new employee account for Pending Employee is waiting for HR approval.');
    }

    public function test_public_employee_registration_notifies_hr_and_hr_can_open_approval_page(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-HR-01',
            'branch_name' => 'HR Approval Branch',
            'address' => 'HR Address',
        ]);

        $hrAdmin = User::create([
            'name' => 'HR Admin',
            'email' => 'hr-approval@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'hr',
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $response = $this->post(route('register'), [
            'first_name' => 'Registered',
            'last_name' => 'Employee',
            'email' => 'registered.employee@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'branch_id' => $branch->id,
            'position' => 'Cashier',
        ]);

        $response->assertStatus(302)->assertSessionHas('success');
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $hrAdmin->id,
            'type' => \App\Notifications\SystemNotification::class,
        ]);

        $this->actingAs($hrAdmin)
            ->get(route('admin.verifications'))
            ->assertOk()
            ->assertSee('Account Creation Approval')
            ->assertSee('Approve this employee account? The account will be activated and login credentials will be emailed.');

        Mail::fake();
        $employee = User::where('email', 'registered.employee@example.com')->firstOrFail();

        $this->actingAs($hrAdmin)
            ->post(route('admin.verify.approve', $employee))
            ->assertStatus(302)
            ->assertSessionHas('success', 'Registration approved for Registered Employee. Login credentials have been sent to the employee email.');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'id_verification_status' => 'approved',
            'is_active' => true,
        ]);
    }

    public function test_super_admin_dashboard_shows_account_creation_approval_link(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-004',
            'branch_name' => 'Nav Branch',
            'address' => 'Nav Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'navadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Account Creation Approval', false);
    }

    public function test_default_employee_list_shows_employee_profiles_only(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-003',
            'branch_name' => 'Mix Branch',
            'address' => 'Mix Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'mixadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $employeeUser = User::create([
            'name' => 'Regular Employee',
            'email' => 'regemployee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $employeeProfile = \App\Models\EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-MIX-01',
            'first_name' => 'Regular',
            'last_name' => 'Employee',
            'position' => 'Cashier',
            'date_hired' => now(),
            'status' => 'Regular',
            'basic_salary' => 22000,
        ]);

        $employeeUser->profile_id = $employeeProfile->id;
        $employeeUser->profile_type = \App\Models\EmployeeProfile::class;
        $employeeUser->save();

        $financeUser = User::create([
            'name' => 'Finance Officer',
            'email' => 'finance@example.com',
            'password' => bcrypt('password'),
            'role' => 'finance_officer',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $financeProfile = \App\Models\FinanceProfile::create([
            'user_id' => $financeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'FIN-MIX-01',
            'first_name' => 'Finance',
            'last_name' => 'Officer',
            'position' => 'Accounting Staff',
            'date_hired' => now(),
            'basic_salary' => 30000,
            'status' => 'Regular',
            'can_process_payroll' => true,
        ]);

        $financeUser->profile_id = $financeProfile->id;
        $financeUser->profile_type = \App\Models\FinanceProfile::class;
        $financeUser->save();

        $adminUser = User::create([
            'name' => 'Branch Admin',
            'email' => 'branchmix@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdminProfile = \App\Models\AdminProfile::create([
            'user_id' => $adminUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BA-MIX-01',
            'first_name' => 'Branch',
            'last_name' => 'Admin',
            'position' => 'Branch Administrator',
            'date_hired' => now(),
            'admin_level' => 'branch_admin',
            'can_create_employees' => false,
        ]);

        $adminUser->profile_id = $branchAdminProfile->id;
        $adminUser->profile_type = \App\Models\AdminProfile::class;
        $adminUser->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($superAdmin)
            ->get(route('admin.employees', absolute: false));

        $response->assertOk();
        $response->assertViewHas('employees', function ($employees) {
            if (!($employees instanceof \Illuminate\Contracts\Pagination\Paginator) && !($employees instanceof \Illuminate\Pagination\LengthAwarePaginator)) {
                return false;
            }

            $items = collect($employees->items());
            if ($items->isEmpty()) {
                return false;
            }

            return $items->every(fn ($item) => ($item->role ?? null) === 'employee')
                && $items->contains(fn ($item) => ($item->status ?? null) === 'Regular');
        });
    }

    public function test_branch_admin_list_includes_legacy_branch_admin_records(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-004',
            'branch_name' => 'Legacy Branch',
            'address' => 'Legacy Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'legacyadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdminUser = User::create([
            'name' => 'Legacy Branch Admin',
            'email' => 'legacybranchadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdminProfile = \App\Models\AdminProfile::create([
            'user_id' => $branchAdminUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BA-LEG-001',
            'first_name' => 'Legacy',
            'last_name' => 'Branch',
            'position' => 'Branch Administrator',
            'date_hired' => now(),
            'admin_level' => 'branch_admin',
        ]);

        $branchAdminUser->profile_id = $branchAdminProfile->id;
        $branchAdminUser->profile_type = \App\Models\AdminProfile::class;
        $branchAdminUser->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($superAdmin)
            ->get(route('admin.branch-heads.index', absolute: false));

        $response->assertOk();
        $response->assertViewHas('branchHeads', function ($branchHeads) {
            return $branchHeads->total() >= 1 && $branchHeads->items() !== [];
        });
    }

    public function test_branch_admin_edit_page_handles_string_date_hired_without_crashing(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-005',
            'branch_name' => 'Edit Branch',
            'address' => 'Edit Address',
        ]);

        $superAdmin = User::create([
            'name' => 'System Admin',
            'email' => 'editadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdminUser = User::create([
            'name' => 'Editable Branch Admin',
            'email' => 'editablebranchadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'branch_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $branchAdminProfile = AdminProfile::create([
            'user_id' => $branchAdminUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'BA-EDIT-001',
            'first_name' => 'Editable',
            'last_name' => 'Branch',
            'position' => 'Branch Administrator',
            'date_hired' => '2023-05-15',
            'admin_level' => 'branch_admin',
        ]);

        $branchAdminUser->profile_id = $branchAdminProfile->id;
        $branchAdminUser->profile_type = \App\Models\AdminProfile::class;
        $branchAdminUser->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($superAdmin)
            ->get(route('admin.branch-heads.edit', $branchAdminProfile->id));

        $response->assertOk();
        $response->assertSee('Edit Branch Head Account');
    }

    public function test_deleting_employee_keeps_user_account_in_database(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-002',
            'branch_name' => 'Second Branch',
            'address' => 'Second Address',
        ]);

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'sysadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $user = User::create([
            'name' => 'Deleted Employee',
            'email' => 'deleteemployee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $employee = \App\Models\EmployeeProfile::create([
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-DEL-01',
            'first_name' => 'Deleted',
            'last_name' => 'Employee',
            'position' => 'Cashier',
            'date_hired' => now(),
            'basic_salary' => 25000,
        ]);

        $user->profile_id = $employee->id;
        $user->profile_type = \App\Models\EmployeeProfile::class;
        $user->save();

        $response = $this
            ->withoutMiddleware()
            ->actingAs($admin)
            ->delete(route('admin.employee-delete', $employee->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => false]);
        $this->assertDatabaseHas('employee_profiles', ['id' => $employee->id]);
    }

    public function test_super_admin_can_permanently_delete_archived_employee_and_linked_files(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $branch = Branch::create([
            'branch_code' => 'BR-ARCHIVE-DELETE',
            'branch_name' => 'Archive Delete Branch',
            'address' => 'Archive Delete Address',
        ]);
        $admin = User::create([
            'name' => 'Archive Delete Admin',
            'email' => 'archive-delete-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employeeUser = User::create([
            'name' => 'Archived Test Employee',
            'email' => 'archived-test-employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => false,
            'is_verified' => true,
            'id_verification_status' => 'rejected',
            'id_document_path' => 'employee-ids/archived-test.jpg',
        ]);
        $employee = \App\Models\EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-ARCHIVE-DELETE',
            'first_name' => 'Archived',
            'last_name' => 'Test Employee',
            'position' => 'Cashier',
            'date_hired' => now()->toDateString(),
            'profile_photo' => 'profile-photos/archived-test.jpg',
            'signature_path' => 'signatures/archived-test.png',
            'fingerprint_template' => 'archived-fingerprint-template',
            'is_fingerprint_registered' => true,
        ]);
        $employeeUser->update([
            'profile_id' => $employee->id,
            'profile_type' => \App\Models\EmployeeProfile::class,
        ]);

        foreach (['employee-ids/archived-test.jpg', 'profile-photos/archived-test.jpg', 'signatures/archived-test.png', 'employee-documents/contract.pdf'] as $path) {
            \Illuminate\Support\Facades\Storage::disk('public')->put($path, 'test file');
        }
        \Illuminate\Support\Facades\DB::table('employee_documents')->insert([
            'employee_profile_id' => $employee->id,
            'uploaded_by' => $admin->id,
            'category' => 'contract',
            'title' => 'Archived contract',
            'file_path' => 'employee-documents/contract.pdf',
            'original_name' => 'contract.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.employees-archives'))
            ->assertOk()
            ->assertSee('Delete Permanently')
            ->assertSee('This cannot be undone.');

        $this->actingAs($admin)
            ->from(route('admin.employees-archives'))
            ->delete(route('admin.employee-permanent-delete', $employee->id))
            ->assertRedirect(route('admin.employees-archives'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('employee_profiles', ['id' => $employee->id]);
        $this->assertDatabaseHas('fingerprint_backups', [
            'profile_id' => $employee->id,
            'employee_number' => 'EMP-ARCHIVE-DELETE',
            'fingerprint_template' => 'archived-fingerprint-template',
            'action' => 'permanently_deleted',
        ]);
        $this->assertDatabaseMissing('users', ['id' => $employeeUser->id]);
        $this->assertDatabaseMissing('employee_documents', ['employee_profile_id' => $employee->id]);
        foreach (['employee-ids/archived-test.jpg', 'profile-photos/archived-test.jpg', 'signatures/archived-test.png', 'employee-documents/contract.pdf'] as $path) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_super_admin_can_restore_fingerprint_backup_to_archived_employee(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-FINGERPRINT-RESTORE',
            'branch_name' => 'Fingerprint Restore Branch',
            'address' => 'Fingerprint Restore Address',
        ]);
        $admin = User::create([
            'name' => 'Fingerprint Restore Admin',
            'email' => 'fingerprint-restore-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employeeUser = User::create([
            'name' => 'Fingerprint Restore Employee',
            'email' => 'fingerprint-restore-employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => false,
            'is_verified' => true,
            'id_verification_status' => 'rejected',
        ]);
        $employee = \App\Models\EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-FINGERPRINT-RESTORE',
            'first_name' => 'Fingerprint',
            'last_name' => 'Restore',
            'position' => 'Teacher',
            'date_hired' => now()->toDateString(),
        ]);
        \App\Models\FingerprintBackup::create([
            'profile_type' => \App\Models\EmployeeProfile::class,
            'profile_id' => $employee->id,
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => $employee->employee_number,
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name,
            'fingerprint_template' => 'saved-fingerprint-template',
            'is_fingerprint_registered' => true,
            'action' => 'permanently_deleted',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.employees-archives'))
            ->assertOk()
            ->assertSee('Fingerprint Backups')
            ->assertSee('EMP-FINGERPRINT-RESTORE')
            ->assertSee('Restore');

        $this->actingAs($admin)
            ->post(route('admin.employee-fingerprint-restore', $employee->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employee_profiles', [
            'id' => $employee->id,
            'fingerprint_template' => 'saved-fingerprint-template',
            'is_fingerprint_registered' => true,
        ]);
        $this->assertDatabaseHas('fingerprint_backups', [
            'profile_id' => $employee->id,
            'employee_number' => 'EMP-FINGERPRINT-RESTORE',
            'action' => 'restored',
        ]);
    }

    public function test_permanent_delete_rejects_an_active_employee(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-ACTIVE-DELETE',
            'branch_name' => 'Active Delete Branch',
            'address' => 'Active Delete Address',
        ]);
        $admin = User::create([
            'name' => 'Active Delete Admin',
            'email' => 'active-delete-admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employeeUser = User::create([
            'name' => 'Active Test Employee',
            'email' => 'active-test-employee@example.com',
            'password' => bcrypt('password'),
            'role' => 'employee',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $employee = \App\Models\EmployeeProfile::create([
            'user_id' => $employeeUser->id,
            'branch_id' => $branch->id,
            'employee_number' => 'EMP-ACTIVE-DELETE',
            'first_name' => 'Active',
            'last_name' => 'Test Employee',
            'position' => 'Teacher',
            'date_hired' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.employee-permanent-delete', $employee->id))
            ->assertStatus(409);

        $this->assertDatabaseHas('employee_profiles', ['id' => $employee->id]);
        $this->assertDatabaseHas('users', ['id' => $employeeUser->id, 'is_active' => true]);

        $hrAdmin = User::create([
            'name' => 'HR Admin',
            'email' => 'permanent-delete-hr@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'hr',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $this->actingAs($hrAdmin)
            ->delete(route('admin.employee-permanent-delete', $employee->id))
            ->assertForbidden();

        $this->assertDatabaseHas('employee_profiles', ['id' => $employee->id]);
    }
}
