<?php $__env->startSection('title', 'Attendance Management'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .attendance-management-page .attendance-management-hero { background: #493267; }
    .attendance-management-page .attendance-hr-icon { background: #7048a5 !important; }
    .attendance-management-page .employee-picker { position: relative; }
    .attendance-management-page .employee-picker-options {
        position: absolute;
        top: calc(100% + 0.25rem);
        left: 0;
        right: 0;
        z-index: 1105;
        max-height: 16rem;
        overflow-y: auto;
        padding: 0.3rem;
        border: 1px solid #d5cde0;
        border-radius: 6px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(48, 36, 67, 0.18);
    }
    .attendance-management-page .employee-picker-option {
        display: block;
        width: 100%;
        padding: 0.5rem 0.65rem;
        border: 0;
        border-radius: 4px;
        background: transparent;
        color: #30293d;
        text-align: left;
        overflow-wrap: anywhere;
    }
    .attendance-management-page .employee-picker-option:hover,
    .attendance-management-page .employee-picker-option:focus-visible {
        outline: none;
        background: #f0eaf7;
    }
    .attendance-management-page .employee-picker-option[hidden] { display: none; }
    .attendance-management-page .employee-picker-options[hidden] { display: none; }
</style>

<div class="container-fluid py-4 attendance-management-page">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card module-hero attendance-management-hero">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                        <div>
                            <h2 class="mb-1 text-white">Attendance Management</h2>
                            <p class="module-hero-subtitle mb-0">Review attendance corrections and approved off-site time submissions.</p>
                        </div>
                        <div class="text-end mt-2 mt-md-0">
                            <span class="badge bg-white text-primary py-2 px-3">Updated <?php echo e(now()->format('M d, Y')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(Auth::user()->isBranchAdmin() || Auth::user()->role === 'finance_officer'): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="mb-0">Submit Off-Site Attendance</h5>
            </div>
            <div class="card-body">
                <form id="manual-attendance-form" method="POST" action="<?php echo e(route('admin.dtr.attendance.submit-manual')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-4">
                        <?php
                            $isFinanceOfficer = Auth::user()->role === 'finance_officer';
                            $selectedEmployeeId = old('employee_profile_id', $isFinanceOfficer ? $employees->first()?->id : '');
                            $selectedEmployee = $employees->firstWhere('id', (int) $selectedEmployeeId);
                        ?>
                        <label for="employee-search" class="form-label"><?php echo e($isFinanceOfficer ? 'Your Employee Profile' : 'Employee'); ?></label>
                        <div class="employee-picker">
                            <input id="employee-search" type="search" class="form-control" placeholder="<?php echo e($isFinanceOfficer ? 'Your linked employee profile' : 'Search name or employee number'); ?>" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="employee-picker-options" value="<?php echo e($selectedEmployee ? $selectedEmployee->last_name . ', ' . $selectedEmployee->first_name . ' (' . $selectedEmployee->employee_number . ')' : ''); ?>" required>
                            <input id="employee_profile_id" type="hidden" name="employee_profile_id" value="<?php echo e($selectedEmployeeId); ?>">
                            <div id="employee-picker-options" class="employee-picker-options" role="listbox" aria-label="Employees" hidden>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" class="employee-picker-option" role="option" aria-selected="false" data-employee-id="<?php echo e($employee->id); ?>" data-search="<?php echo e(strtolower($employee->last_name . ' ' . $employee->first_name . ' ' . $employee->employee_number)); ?>">
                                    <?php echo e($employee->last_name); ?>, <?php echo e($employee->first_name); ?> (<?php echo e($employee->employee_number); ?>)
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <div class="employee-picker-empty text-muted small px-2 py-2" hidden>No matching employees.</div>
                            </div>
                        </div>
                        <?php if($isFinanceOfficer): ?>
                            <small class="form-text text-muted">Only your own attendance can be submitted from this account.</small>
                        <?php endif; ?>
                        <?php $__errorArgs = ['employee_profile_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-2">
                        <label for="attendance_date" class="form-label">Date</label>
                        <input id="attendance_date" type="date" name="attendance_date" class="form-control" value="<?php echo e(old('attendance_date', today()->toDateString())); ?>" max="<?php echo e(today()->toDateString()); ?>" data-availability-url="<?php echo e(route('admin.dtr.attendance.manual-availability')); ?>" required>
                        <small id="attendance-date-availability" class="d-block mt-1 text-muted" aria-live="polite">Checking calendar...</small>
                        <small class="form-text text-muted">Past working days are allowed. Weekends, holidays, and future dates are unavailable.</small>
                        <?php $__errorArgs = ['attendance_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-2">
                        <label for="time_in" class="form-label">Time In</label>
                        <input id="time_in" type="time" name="time_in" class="form-control" value="<?php echo e(old('time_in')); ?>">
                        <?php $__errorArgs = ['time_in'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-2">
                        <label for="time_out" class="form-label">Time Out</label>
                        <input id="time_out" type="time" name="time_out" class="form-control" value="<?php echo e(old('time_out')); ?>">
                        <small class="form-text text-muted">Submit both together, or Time In first and Time Out later. Existing times change only after HR approves your correction.</small>
                        <?php $__errorArgs = ['time_out'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-12">
                        <label for="reason" class="form-label">Reason / Off-Site Work Details</label>
                        <textarea id="reason" name="reason" class="form-control" rows="2" minlength="5" maxlength="1000" required><?php echo e(old('reason')); ?></textarea>
                        <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-12 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <small class="text-muted">The entry will not count as approved attendance until HR reviews it.</small>
                        <button type="submit" class="btn btn-primary">Submit for HR Approval</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card module-stat-card module-stat-soft h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;background: linear-gradient(135deg, #f7b731, #f39c12);">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div>
                            <p class="text-uppercase text-muted mb-1 small">Pending Branch Review</p>
                            <h3 class="mb-0"><?php echo e($pendingBranchCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card module-stat-card module-stat-primary h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center attendance-hr-icon" style="width:48px;height:48px;">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <p class="text-uppercase text-muted mb-1 small">Pending HR Review</p>
                            <h3 class="mb-0"><?php echo e($pendingSystemAdminCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-xl-4">
            <div class="card module-stat-card module-stat-secondary h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center attendance-total-icon" style="width:48px;height:48px;background:#7048a5;">
                            <i class="fas fa-list-alt"></i>
                        </div>
                        <div>
                            <p class="text-uppercase text-muted mb-1 small">Total Pending Requests</p>
                            <h3 class="mb-0"><?php echo e($pendingAdjustments->total()); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 py-3">
            <h5 class="mb-0">Attendance Adjustment Requests</h5>
        </div>
        <div class="card-body p-0">
            <?php if($pendingAdjustments->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th>Date</th>
                                <th>Current Time</th>
                                <th>Requested Correction</th>
                                <th>Review Stage</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pendingAdjustments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($log->employeeProfile?->first_name); ?> <?php echo e($log->employeeProfile?->last_name); ?></strong>
                                        <div class="text-muted small"><?php echo e($log->employeeProfile?->employee_number); ?></div>
                                    </td>
                                    <td><?php echo e($log->attendance_date->format('M d, Y')); ?></td>
                                    <td>
                                        <div class="small text-muted">Time In: <?php echo e($log->am_in ? $log->am_in->format('h:i A') : '--'); ?></div>
                                        <div class="small text-muted">Time Out: <?php echo e($log->pm_out ? $log->pm_out->format('h:i A') : '--'); ?></div>
                                    </td>
                                    <td>
                                        <div class="small text-muted">Corrected In: <?php echo e($log->corrected_time_in ? $log->corrected_time_in->format('h:i A') : '--'); ?></div>
                                        <div class="small text-muted">Corrected PM In: <?php echo e($log->corrected_pm_in ? $log->corrected_pm_in->format('h:i A') : '--'); ?></div>
                                        <div class="small text-muted">Corrected Out: <?php echo e($log->corrected_time_out ? $log->corrected_time_out->format('h:i A') : '--'); ?></div>
                                    </td>
                                    <td>
                                        <?php if(in_array($log->verification_method, ['branch_head_manual', 'finance_officer_manual'], true) && (!$log->corrected_time_in || !$log->corrected_time_out)): ?>
                                            <span class="badge bg-warning text-dark">Awaiting Time Out</span>
                                        <?php elseif($log->override_status === 'pending_branch'): ?>
                                            <span class="badge bg-warning text-dark">Pending Branch Review</span>
                                        <?php else: ?>
                                            <span class="badge bg-info text-dark">Pending HR Review</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if(in_array($log->verification_method, ['branch_head_manual', 'finance_officer_manual'], true) && (!$log->corrected_time_in || !$log->corrected_time_out)): ?>
                                            <span class="small text-muted">Approval is available after both times are submitted.</span>
                                        <?php elseif(Auth::user()->isBranchAdmin() && $log->override_status === 'pending_branch'): ?>
                                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                <form method="POST" action="<?php echo e(route('admin.dtr.attendance.approve-adjustment', $log->id)); ?>" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                                </form>
                                                <form method="POST" action="<?php echo e(route('admin.dtr.attendance.reject-adjustment', $log->id)); ?>" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button class="btn btn-sm btn-danger" type="submit">Reject</button>
                                                </form>
                                            </div>
                                        <?php elseif(Auth::user()->isSuperAdmin() && in_array($log->override_status, ['pending_branch', 'pending_system_admin'], true)): ?>
                                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                <form method="POST" action="<?php echo e(route('admin.dtr.attendance.approve-adjustment', $log->id)); ?>" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button class="btn btn-sm btn-success" type="submit"><?php echo e($log->override_status === 'pending_system_admin' ? 'Final Approve' : 'Approve'); ?></button>
                                                </form>
                                                <form method="POST" action="<?php echo e(route('admin.dtr.attendance.reject-adjustment', $log->id)); ?>" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button class="btn btn-sm btn-danger" type="submit">Reject</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Awaiting review</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3 pb-3">
                    <?php echo e($pendingAdjustments->links()); ?>

                </div>
            <?php else: ?>
                <div class="alert alert-info m-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>No attendance adjustment requests are currently pending.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const searchInput = document.getElementById('employee-search');
        const selectedEmployeeInput = document.getElementById('employee_profile_id');
        const optionsPanel = document.getElementById('employee-picker-options');

        if (!searchInput || !selectedEmployeeInput || !optionsPanel) return;

        const employeeOptions = Array.from(optionsPanel.querySelectorAll('.employee-picker-option'));
        const emptyMessage = optionsPanel.querySelector('.employee-picker-empty');

        const filterEmployees = () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            employeeOptions.forEach((option) => {
                const matches = option.dataset.search.includes(query);
                option.hidden = !matches;
                visibleCount += matches ? 1 : 0;
            });

            emptyMessage.hidden = visibleCount > 0;
        };

        const openOptions = () => {
            filterEmployees();
            optionsPanel.hidden = false;
            searchInput.setAttribute('aria-expanded', 'true');
        };

        const closeOptions = () => {
            optionsPanel.hidden = true;
            searchInput.setAttribute('aria-expanded', 'false');
        };

        searchInput.addEventListener('focus', openOptions);
        searchInput.addEventListener('input', () => {
            selectedEmployeeInput.value = '';
            searchInput.setCustomValidity('');
            selectedEmployeeInput.dispatchEvent(new Event('change'));
            openOptions();
        });

        optionsPanel.addEventListener('click', (event) => {
            const option = event.target.closest('.employee-picker-option');
            if (!option) return;

            selectedEmployeeInput.value = option.dataset.employeeId;
            searchInput.value = option.textContent.trim();
            employeeOptions.forEach((employeeOption) => {
                employeeOption.setAttribute('aria-selected', employeeOption === option ? 'true' : 'false');
            });
            searchInput.setCustomValidity('');
            closeOptions();
            selectedEmployeeInput.dispatchEvent(new Event('change'));
        });

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeOptions();
            if (event.key === 'ArrowDown' && !optionsPanel.hidden) {
                event.preventDefault();
                optionsPanel.querySelector('.employee-picker-option:not([hidden])')?.focus();
            }
        });

        optionsPanel.addEventListener('keydown', (event) => {
            const options = employeeOptions.filter((option) => !option.hidden);
            const currentIndex = options.indexOf(document.activeElement);

            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const direction = event.key === 'ArrowDown' ? 1 : -1;
                options[(currentIndex + direction + options.length) % options.length]?.focus();
            }
            if (event.key === 'Escape') {
                closeOptions();
                searchInput.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.employee-picker')) closeOptions();
        });

        searchInput.form?.addEventListener('submit', (event) => {
            if (!selectedEmployeeInput.value) {
                event.preventDefault();
                searchInput.setCustomValidity('Select an employee from the list.');
                searchInput.reportValidity();
            }
        });
    })();

    (() => {
        const dateInput = document.getElementById('attendance_date');
        const selectedEmployeeInput = document.getElementById('employee_profile_id');
        const availabilityMessage = document.getElementById('attendance-date-availability');
        const timeInputs = [document.getElementById('time_in'), document.getElementById('time_out')];

        if (!dateInput || !selectedEmployeeInput || !availabilityMessage || timeInputs.some((input) => !input)) return;

        let latestRequest = 0;
        const clearTimes = () => timeInputs.forEach((input) => {
            input.value = '';
            input.defaultValue = '';
        });
        const checkAvailability = async () => {
            const requestId = ++latestRequest;
            const date = dateInput.value;
            dateInput.dataset.workingDay = 'false';
            dateInput.setCustomValidity('');
            timeInputs.forEach((input) => { input.disabled = true; });
            availabilityMessage.textContent = 'Checking calendar...';
            availabilityMessage.className = 'd-block mt-1 text-muted';

            if (!date) return;

            try {
                const url = new URL(dateInput.dataset.availabilityUrl, window.location.origin);
                url.searchParams.set('date', date);
                if (selectedEmployeeInput.value) {
                    url.searchParams.set('employee_profile_id', selectedEmployeeInput.value);
                }
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                const result = await response.json();
                if (requestId !== latestRequest) return;

                if (!response.ok) throw new Error(result.message || 'Unable to verify this date.');

                dateInput.dataset.workingDay = result.available ? 'true' : 'false';
                timeInputs.forEach((input) => { input.disabled = !result.available; });
                availabilityMessage.textContent = result.message;
                availabilityMessage.className = result.available
                    ? 'd-block mt-1 text-success'
                    : 'd-block mt-1 text-danger';
                if (result.available && result.has_attendance) {
                    timeInputs[0].value = result.time_in || '';
                    timeInputs[0].defaultValue = result.time_in || '';
                    timeInputs[1].value = result.time_out || '';
                    timeInputs[1].defaultValue = result.time_out || '';
                }
                if (!result.available) dateInput.setCustomValidity(result.message);
            } catch {
                if (requestId !== latestRequest) return;
                availabilityMessage.textContent = 'Could not verify the date. Please try again.';
                availabilityMessage.className = 'd-block mt-1 text-danger';
            }
        };

        const refreshSelection = () => {
            clearTimes();
            checkAvailability();
        };
        dateInput.addEventListener('change', refreshSelection);
        selectedEmployeeInput.addEventListener('change', refreshSelection);
        dateInput.form?.addEventListener('submit', (event) => {
            if (dateInput.dataset.workingDay !== 'true') {
                event.preventDefault();
                dateInput.reportValidity();
            }
        });
        checkAvailability();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\MTCGS-EMS-TEAM-ENEGMA-BREAKERS\resources\views/admin/attendance-management/index.blade.php ENDPATH**/ ?>