<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid profile-page">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1 fw-bold">
                        <i class="fas fa-user-circle text-primary me-2"></i>My Profile
                    </h2>
                    <p class="text-muted mb-0">View and manage your account information</p>
                </div>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-id-card text-primary me-2"></i>Profile Information
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(session('photo_updated')): ?>
                        <div class="alert alert-success py-2" role="alert" data-auto-dismiss="5000">
                            <i class="fas fa-check-circle me-1"></i><?php echo e(session('photo_updated')); ?>

                        </div>
                    <?php endif; ?>
                    <form id="profile-photo-form" method="POST" action="<?php echo e(route('profile.photo.save')); ?>" enctype="multipart/form-data" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <div class="text-center">
                            <label for="profile_photo" class="d-inline-block position-relative" title="Click to upload a profile picture" style="cursor: pointer;">
                                <?php if($profile && $profile->profile_photo): ?>
                                    <img src="<?php echo e(route('profile.photo', [strtolower(class_basename($profile)), $profile->id]) . '?v=' . $profile->updated_at?->timestamp); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset('images/default-avatar.svg')); ?>';" alt="Profile photo" class="rounded-circle border shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('images/default-avatar.svg')); ?>" alt="Default profile avatar" class="rounded-circle border shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                                <?php endif; ?>
                                <span class="position-absolute bottom-0 end-0 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center border border-white" style="width: 38px; height: 38px;" aria-hidden="true">
                                    <i class="fas fa-camera"></i>
                                </span>
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo" class="visually-hidden" accept="image/*" required>
                            <div class="small text-muted mt-2">Click the profile icon to upload a picture</div>
                            <div class="small text-muted">Choose or take any image. It will be resized before upload.</div>
                            <div id="profile-photo-status" class="small text-muted mt-1" aria-live="polite"></div>
                        </div>
                        <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small text-center mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </form>

                    <!-- User Account Info -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Account Details
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Full Name</div>
                                <p class="mb-0 fw-semibold"><?php echo e($user->name); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Email Address</div>
                                <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="d-flex gap-2 align-items-start">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="name" value="<?php echo e($user->name); ?>">
                                    <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control form-control-sm" required autocomplete="email">
                                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                                        <i class="fas fa-save me-1"></i>Save
                                    </button>
                                </form>
                                <?php if(session('status') === 'profile-updated'): ?>
                                    <small class="text-success d-block mt-1"><i class="fas fa-check-circle me-1"></i>Email updated successfully.</small>
                                <?php endif; ?>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="text-danger d-block mt-1"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Role</div>
                                <p class="mb-0">
                                    <span class="badge bg-primary"><?php echo e(ucfirst($user->role)); ?></span>
                                    <?php if($user->role === 'admin' && $user->admin_type): ?>
                                        <small class="text-muted ms-1">(<?php echo e(ucfirst(str_replace('_', ' ', $user->admin_type))); ?>)</small>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Account Status</div>
                                <p class="mb-0">
                                    <?php if($user->is_active): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Inactive
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">ID Verification Status</div>
                                <p class="mb-0">
                                    <?php if($user->id_verification_status === 'approved'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Verified
                                        </span>
                                    <?php elseif($user->id_verification_status === 'pending'): ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i>Pending
                                        </span>
                                    <?php elseif($user->id_verification_status === 'rejected'): ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Rejected
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-question-circle me-1"></i>Not Submitted
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <?php if($user->last_login_at): ?>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Last Login</div>
                                <p class="mb-0 fw-semibold"><?php echo e($user->last_login_at->format('M d, Y h:i A')); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Profile Specific Information -->
                    <?php if($profile): ?>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-briefcase me-2"></i><?php echo e($profileType); ?> Details
                            </h6>
                        </div>

                        <?php
                            $personalProfile = $profile;
                            if ($profile instanceof \App\Models\FinanceProfile
                                || $profile instanceof \App\Models\AdminProfile
                                || $profile instanceof \App\Models\BranchHeadProfile) {
                                $personalProfile = $profile->employeeProfile;
                            }
                        ?>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Birthdate</div>
                                <p class="mb-0 fw-semibold">
                                    <?php echo e($personalProfile?->date_of_birth?->format('M d, Y') ?? 'Not specified'); ?>

                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Gender</div>
                                <p class="mb-0 fw-semibold"><?php echo e($personalProfile?->gender ?? 'Not specified'); ?></p>
                            </div>
                        </div>

                        <?php if($profile instanceof \App\Models\EmployeeProfile): ?>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Employee Number</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->employee_number); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Position</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->position ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Department</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->department ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Employment Type</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->employment_type ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Date Hired</div>
                                <p class="mb-0 fw-semibold">
                                    <?php if($profile->date_hired): ?>
                                        <?php echo e(\Carbon\Carbon::parse($profile->date_hired)->format('M d, Y')); ?>

                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Basic Salary</div>
                                <p class="mb-0 fw-semibold">
                                    <?php if($profile->basic_salary): ?>
                                        ₱<?php echo e(number_format($profile->basic_salary, 2)); ?>

                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Branch</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->branch ? $profile->branch->branch_name : 'Not assigned'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Fingerprint Status</div>
                                <p class="mb-0">
                                    <?php if($profile->is_fingerprint_registered): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Registered
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-times-circle me-1"></i>Not Registered
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12">
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-primary mb-0"><i class="fas fa-id-card me-2"></i>Government Numbers</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="edit-government-numbers"><i class="fas fa-pen me-1"></i>Edit</button>
                            </div>
                            <form method="POST" action="<?php echo e(route('profile.update')); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <input type="hidden" name="name" value="<?php echo e($user->name); ?>">
                                <input type="hidden" name="email" value="<?php echo e($user->email); ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="sss-number" class="form-label">SSS Number</label>
                                        <input id="sss-number" name="sss_number" type="text" class="form-control government-number-field" value="<?php echo e(old('sss_number', $profile->sss_number)); ?>" placeholder="e.g. 12-3456789-0" maxlength="30" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="philhealth-number" class="form-label">PhilHealth Number</label>
                                        <input id="philhealth-number" name="philhealth_number" type="text" class="form-control government-number-field" value="<?php echo e(old('philhealth_number', $profile->philhealth_number)); ?>" placeholder="Enter PhilHealth number" maxlength="30" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pagibig-number" class="form-label">Pag-IBIG Number</label>
                                        <input id="pagibig-number" name="pagibig_number" type="text" class="form-control government-number-field" value="<?php echo e(old('pagibig_number', $profile->pagibig_number)); ?>" placeholder="Enter Pag-IBIG number" maxlength="30" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tin-number" class="form-label">TIN Number</label>
                                        <input id="tin-number" name="tin_number" type="text" class="form-control government-number-field" value="<?php echo e(old('tin_number', $profile->tin_number)); ?>" placeholder="Enter TIN number" maxlength="30" disabled>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary d-none" id="save-government-numbers"><i class="fas fa-save me-1"></i>Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php elseif($profile instanceof \App\Models\AdminProfile): ?>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Employee Number</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->employee_number); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Position</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->position ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Department</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->department ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Admin Level</div>
                                <p class="mb-0 fw-semibold"><?php echo e(ucfirst(str_replace('_', ' ', $profile->admin_level ?? 'regular'))); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Date Hired</div>
                                <p class="mb-0 fw-semibold">
                                    <?php if($profile->date_hired): ?>
                                        <?php echo e(\Carbon\Carbon::parse($profile->date_hired)->format('M d, Y')); ?>

                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <?php
                            $isNonBranchAdminRole = $user->role === 'admin' && in_array($user->admin_type ?? '', ['super_admin', 'hr'], true);
                        ?>
                        <?php if(!$isNonBranchAdminRole): ?>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-label text-muted">Branch</div>
                                    <p class="mb-0 fw-semibold"><?php echo e($profile->branch ? $profile->branch->branch_name : 'Not assigned'); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php elseif($profile instanceof \App\Models\FinanceProfile): ?>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Employee Number</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->employee_number); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Position</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->position ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Department</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->department ?? 'Not specified'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Payroll Processing</div>
                                <p class="mb-0">
                                    <?php if($profile->can_process_payroll): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Enabled
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times-circle me-1"></i>Disabled
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Date Hired</div>
                                <p class="mb-0 fw-semibold">
                                    <?php if($profile->date_hired): ?>
                                        <?php echo e(\Carbon\Carbon::parse($profile->date_hired)->format('M d, Y')); ?>

                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-label text-muted">Branch</div>
                                <p class="mb-0 fw-semibold"><?php echo e($profile->branch ? $profile->branch->branch_name : 'Not assigned'); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ID Document Section -->
        <div class="col-lg-4">
            <?php if($profile instanceof \App\Models\EmployeeProfile || $profile instanceof \App\Models\FinanceProfile || $profile instanceof \App\Models\AdminProfile): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-signature text-primary me-2"></i>E-Signature for DTR
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(session('signature_updated')): ?>
                        <div class="alert alert-success py-2" role="alert" data-auto-dismiss="5000">
                            <i class="fas fa-check-circle me-1"></i><?php echo e(session('signature_updated')); ?>

                        </div>
                    <?php endif; ?>
                    <p class="text-muted small">Draw your signature below. It will be used when submitting your DTR.</p>
                    <?php
                        $linkedSignaturePath = null;
                        if ($profile instanceof \App\Models\EmployeeProfile) {
                            $linkedSignaturePath = \App\Models\FinanceProfile::where('employee_profile_id', $profile->id)->value('signature_path')
                                ?? \App\Models\AdminProfile::where('employee_profile_id', $profile->id)->value('signature_path');
                        }
                        $hasSavedSignature = ($profile->signature_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->signature_path))
                            || ($linkedSignaturePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($linkedSignaturePath));
                    ?>
                    <?php if($hasSavedSignature): ?>
                        <div class="border rounded p-2 mb-3 text-center">
                            <img src="<?php echo e(($profile instanceof \App\Models\EmployeeProfile ? route('profile.signature', $profile->id) : route('profile.signature.any', [strtolower(class_basename($profile)), $profile->id])) . '?v=' . $profile->updated_at?->timestamp); ?>" alt="Saved e-signature" class="img-fluid" style="width: 320px; max-width: 100%; height: 100px; object-fit: contain;">
                            <div class="small text-muted mt-1">Saved signature</div>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('profile.signature.save')); ?>" id="signature-form">
                        <?php echo csrf_field(); ?>
                        <canvas id="signature-canvas" width="500" height="180" aria-label="Signature drawing area"></canvas>
                        <input type="hidden" name="signature" id="signature-input">
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clear-signature">
                                <i class="fas fa-eraser me-1"></i>Clear
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save me-1"></i>Save Signature
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs text-primary me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                        <?php if($user->role === 'employee'): ?>
                        <a href="<?php echo e(route('leave.index')); ?>" class="btn btn-outline-success">
                            <i class="fas fa-calendar-alt me-2"></i>Request Leave
                        </a>
                        <a href="<?php echo e(route('employee.payslips')); ?>" class="btn btn-outline-info">
                            <i class="fas fa-file-invoice-dollar me-2"></i>View Payslips
                        </a>
                        <?php endif; ?>
                        <a href="#change-password" class="btn btn-outline-primary" id="quick-change-password">
                            <i class="fas fa-key me-2"></i>Change Password
                        </a>
                        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card border-0 shadow-sm mt-4 d-none" id="change-password">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-lock text-primary me-2"></i>Change Password
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="close-password-form">
                        <i class="fas fa-times me-1"></i>Close
                    </button>
                </div>
                <div class="card-body" id="password-form-container">
                    <?php if(session('password_updated')): ?>
                        <div class="alert alert-success py-2" role="alert" data-auto-dismiss="5000">
                            <i class="fas fa-check-circle me-1"></i><?php echo e(session('password_updated')); ?>

                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('password.update.profile')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="text" name="username" value="<?php echo e($user->email); ?>" autocomplete="username" hidden>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="current_password" name="current_password" required autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="current_password" aria-label="Show current password" title="Show password"><i class="fas fa-eye"></i></button>
                            </div>
                            <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="password" name="password" required minlength="8" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" aria-label="Show new password" title="Show password"><i class="fas fa-eye"></i></button>
                            </div>
                            <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Use at least 8 characters.</small>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation"
                                       name="password_confirmation" required minlength="8" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmation" aria-label="Show password confirmation" title="Show password"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Save New Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#signature-canvas {
    display: block;
    width: 100%;
    height: 150px;
    background: #fff;
    border: 1px dashed #adb5bd;
    border-radius: 4px;
    cursor: crosshair;
    touch-action: none;
}

@media print {
    .btn, .card-header, .menu-toggle, .top-navbar {
        display: none !important;
    }
    .sidebar {
        display: none !important;
    }
    .main-content {
        margin-left: 0 !important;
    }
    .container-fluid {
        max-width: none !important;
    }
}
</style>
<?php if($profile instanceof \App\Models\EmployeeProfile || $profile instanceof \App\Models\FinanceProfile || $profile instanceof \App\Models\AdminProfile): ?>
<script>
    (() => {
        const canvas = document.getElementById('signature-canvas');
        const form = document.getElementById('signature-form');
        const input = document.getElementById('signature-input');
        const clearButton = document.getElementById('clear-signature');
        const context = canvas.getContext('2d');
        let drawing = false;
        let hasInk = false;

        context.strokeStyle = '#111827';
        context.lineWidth = 2;
        context.lineCap = 'round';

        const position = (event) => {
            const bounds = canvas.getBoundingClientRect();
            return {
                x: (event.clientX - bounds.left) * (canvas.width / bounds.width),
                y: (event.clientY - bounds.top) * (canvas.height / bounds.height),
            };
        };

        const start = (event) => {
            event.preventDefault();
            canvas.setPointerCapture?.(event.pointerId);
            drawing = true;
            const point = position(event);
            context.beginPath();
            context.moveTo(point.x, point.y);
        };

        const draw = (event) => {
            if (!drawing) return;
            event.preventDefault();
            const point = position(event);
            context.lineTo(point.x, point.y);
            context.stroke();
            hasInk = true;
        };

        const stop = (event) => {
            drawing = false;
            if (event?.pointerId !== undefined) {
                canvas.releasePointerCapture?.(event.pointerId);
            }
        };
        canvas.addEventListener('pointerdown', start);
        canvas.addEventListener('pointermove', draw);
        canvas.addEventListener('pointerup', stop);
        canvas.addEventListener('pointercancel', stop);
        clearButton.addEventListener('click', () => {
            context.clearRect(0, 0, canvas.width, canvas.height);
            hasInk = false;
        });
        form.addEventListener('submit', (event) => {
            if (!hasInk) {
                event.preventDefault();
                window.showAppToast('Please draw your signature first.', 'warning');
                return;
            }
            input.value = canvas.toDataURL('image/png');
        });
    })();
</script>
<?php endif; ?>
<script>
    document.addEventListener('turbo:load', function () {
        const profilePhotoInput = document.getElementById('profile_photo');
        const profilePhotoForm = document.getElementById('profile-photo-form');
        const profilePhotoStatus = document.getElementById('profile-photo-status');

        profilePhotoInput?.addEventListener('change', async function () {
            const originalFile = this.files?.[0];
            if (!originalFile || !profilePhotoForm) return;

            const maxUploadBytes = 700 * 1024;
            const maxDimension = 1600;
            let imageSource;
            let objectUrl;

            try {
                profilePhotoInput.disabled = true;
                if (profilePhotoStatus) profilePhotoStatus.textContent = 'Preparing photo for upload...';

                if (typeof createImageBitmap === 'function') {
                    try {
                        imageSource = await createImageBitmap(originalFile, { imageOrientation: 'from-image' });
                    } catch {
                        imageSource = null;
                    }
                }

                if (!imageSource) {
                    objectUrl = URL.createObjectURL(originalFile);
                    const image = new Image();
                    image.src = objectUrl;
                    await image.decode();
                    imageSource = image;
                }

                const sourceWidth = imageSource.width || imageSource.naturalWidth;
                const sourceHeight = imageSource.height || imageSource.naturalHeight;
                if (!sourceWidth || !sourceHeight) throw new Error('This image could not be opened. Try a JPG or PNG photo.');

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                if (!context) throw new Error('Photo compression is unavailable in this browser.');

                let scale = Math.min(1, maxDimension / Math.max(sourceWidth, sourceHeight));
                let quality = 0.82;
                let compressedBlob = null;

                for (let attempt = 0; attempt < 8; attempt += 1) {
                    canvas.width = Math.max(1, Math.round(sourceWidth * scale));
                    canvas.height = Math.max(1, Math.round(sourceHeight * scale));
                    context.clearRect(0, 0, canvas.width, canvas.height);
                    context.drawImage(imageSource, 0, 0, canvas.width, canvas.height);
                    compressedBlob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));

                    if (!compressedBlob) throw new Error('The photo could not be compressed. Try another image.');
                    if (compressedBlob.size <= maxUploadBytes) break;

                    if (quality > 0.5) quality -= 0.1;
                    else scale *= 0.8;
                }

                if (!compressedBlob || compressedBlob.size > maxUploadBytes) {
                    throw new Error('This photo is still too large after compression. Try a smaller picture.');
                }

                const compressedFile = new File(
                    [compressedBlob],
                    `${originalFile.name.replace(/\.[^.]+$/, '') || 'profile-photo'}.jpg`,
                    { type: 'image/jpeg', lastModified: Date.now() }
                );
                const transfer = new DataTransfer();
                transfer.items.add(compressedFile);
                profilePhotoInput.files = transfer.files;
                profilePhotoInput.disabled = false;
                if (profilePhotoStatus) profilePhotoStatus.textContent = 'Uploading resized photo...';
                HTMLFormElement.prototype.submit.call(profilePhotoForm);
            } catch (error) {
                profilePhotoInput.disabled = false;
                if (profilePhotoStatus) profilePhotoStatus.textContent = '';
                window.showAppToast(error.message || 'The photo could not be prepared for upload.', 'error');
            } finally {
                imageSource?.close?.();
                if (objectUrl) URL.revokeObjectURL(objectUrl);
            }
        });

        const editButton = document.getElementById('edit-government-numbers');
        const saveButton = document.getElementById('save-government-numbers');
        const fields = document.querySelectorAll('.government-number-field');

        if (editButton && saveButton) {
            editButton.addEventListener('click', function () {
                fields.forEach((field) => field.disabled = false);
                editButton.classList.add('d-none');
                saveButton.classList.remove('d-none');
                fields[0]?.focus();
            });
        }

        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', function () {
                const field = document.getElementById(button.dataset.target);
                const icon = button.querySelector('i');
                const showing = field.type === 'text';

                field.type = showing ? 'password' : 'text';
                icon.classList.toggle('fa-eye', showing);
                icon.classList.toggle('fa-eye-slash', !showing);
                button.title = showing ? 'Show password' : 'Hide password';
                button.setAttribute('aria-label', button.title);
            });
        });

        const passwordToggle = document.getElementById('quick-change-password');
        const passwordContainer = document.getElementById('password-form-container');
        const closePasswordButton = document.getElementById('close-password-form');
        const passwordWasUpdated = <?php echo e(session('password_updated') ? 'true' : 'false'); ?>;

        if (passwordToggle && passwordContainer) {
            passwordToggle.addEventListener('click', function (event) {
                event.preventDefault();
                document.getElementById('change-password')?.classList.remove('d-none');
                passwordContainer.classList.remove('d-none');
                passwordContainer.querySelector('input')?.focus();
            });

            closePasswordButton?.addEventListener('click', function () {
                document.getElementById('change-password')?.classList.add('d-none');
                passwordContainer.classList.add('d-none');
                passwordContainer.querySelector('form')?.reset();
                window.history.replaceState(null, '', window.location.pathname);
            });

            const passwordHasErrors = <?php echo e($errors->updatePassword->any() ? 'true' : 'false'); ?>;

            if (passwordWasUpdated || passwordHasErrors) {
                document.getElementById('change-password')?.classList.remove('d-none');
                passwordContainer.classList.remove('d-none');
                document.getElementById('change-password')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ENIGMA_BREAKER\mtcgs-main_09-06-26\mtcgs-ems\resources\views\profile.blade.php ENDPATH**/ ?>