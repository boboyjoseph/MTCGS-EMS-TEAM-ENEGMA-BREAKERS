<?php $__env->startSection('title', 'Review DTR'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .dtr-review-table { min-width: 980px; }
    .dtr-review-table .dtr-review-cell { min-width: 285px; }
    .dtr-review-panel {
        padding: 0.75rem;
        border: 1px solid #e4deed;
        border-radius: 6px;
        background: #faf9fc;
    }
    .dtr-review-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.65rem; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="<?php echo e(route('admin.dtr.index')); ?>" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="fas fa-arrow-left"></i> Back to DTR Management
            </a>
            <h2 class="mb-2">DTR Review & Approval</h2>
            <p class="text-muted"><?php echo e($dtr->employeeProfile->first_name); ?> <?php echo e($dtr->employeeProfile->last_name); ?> (<?php echo e($dtr->employeeProfile->employee_number); ?>)</p>
        </div>
    </div>

    <!-- DTR Info & Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Period</p>
                    <h6 class="mb-3"><?php echo e($dtr->period_start->format('M d')); ?> - <?php echo e($dtr->period_end->format('M d, Y')); ?></h6>
                    <?php if($dtr->status === 'pending_finance_head'): ?>
                        <span class="badge bg-info text-dark p-2">Approved by HR - Awaiting FH Computation</span>
                    <?php else: ?>
                        <span class="badge bg-warning p-2"><?php echo e(ucwords(str_replace('_', ' ', $dtr->status))); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Hours</p>
                    <h4 class="mb-0"><?php echo e(number_format($stats['total_hours'], 1)); ?><small> hrs</small></h4>
                    <small class="text-muted">of <?php echo e($stats['working_days'] * 8); ?> hrs expected</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Days Present</p>
                    <h4 class="mb-0"><?php echo e($stats['days_present']); ?><small>/<?php echo e($stats['working_days']); ?></small></h4>
                    <small class="text-muted"><?php echo e($stats['days_absent']); ?> absent</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Late</p>
                    <?php if($stats['total_late_minutes'] > 0): ?>
                        <span class="badge bg-danger p-2">Total Late: <?php echo e($stats['total_late_minutes']); ?> min</span>
                    <?php else: ?>
                        <small class="text-muted">--</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Absent</p>
                    <h4 class="mb-0 text-danger"><?php echo e($stats['days_absent'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Paid Leave</p>
                    <h4 class="mb-0 text-info"><?php echo e($stats['total_paid_leave'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Leave Without Pay</p>
                    <h4 class="mb-0 text-warning"><?php echo e($stats['total_leave_without_pay'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Early Out</p>
                    <?php if(($stats['total_early_out_minutes'] ?? 0) > 0): ?>
                        <span class="badge bg-warning text-dark p-2"><?php echo e($stats['total_early_out_minutes']); ?> min</span>
                    <?php else: ?>
                        <small class="text-muted">--</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Holidays</p>
                    <h4 class="mb-0 text-warning"><?php echo e($stats['total_holidays'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Suspensions</p>
                    <h4 class="mb-0 text-danger"><?php echo e($stats['total_suspensions'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Halfdays</p>
                    <h4 class="mb-0 text-warning"><?php echo e($stats['total_half_days'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Total Suspended Hours</p>
                    <h4 class="mb-0 text-danger"><?php echo e(number_format($stats['total_suspended_hours'] ?? 0, 1)); ?> hrs</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-signature me-2"></i>Employee E-Signature</h5>
        </div>
        <div class="card-body">
            <?php if(($dtr->employeeProfile->signature_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($dtr->employeeProfile->signature_path)) || \App\Models\FinanceProfile::where('employee_profile_id', $dtr->employee_profile_id)->whereNotNull('signature_path')->exists() || \App\Models\AdminProfile::where('employee_profile_id', $dtr->employee_profile_id)->whereNotNull('signature_path')->exists()): ?>
                <img src="<?php echo e(route('profile.signature', $dtr->employeeProfile->id)); ?>" alt="Employee e-signature" style="max-width: 280px; max-height: 100px;">
                <p class="text-muted small mb-0 mt-2">Saved by the employee in Profile for DTR submission.</p>
            <?php else: ?>
                <span class="badge bg-warning text-dark">No e-signature saved</span>
                <p class="text-muted small mb-0 mt-2">The employee must save an e-signature before submitting a DTR.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daily Attendance Records</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm dtr-review-table">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-nowrap">Date</th>
                                    <th class="text-center text-nowrap">Time In</th>
                                    <th class="text-center text-nowrap">Time Out</th>
                                    <th class="text-center text-nowrap">Hours</th>
                                    <th class="text-center text-nowrap">Source</th>
                                    <th class="text-center">Status</th>
                                    <th class="dtr-review-cell">Review / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $current = $dtr->period_start->copy();
                                    $endDate = $dtr->period_end;
                                    $logsByDate = $attendanceLogs->keyBy(function($log) {
                                        return $log->attendance_date->format('Y-m-d');
                                    });
                                    $workingDayService = app(\App\Services\WorkingDayService::class);
                                    $branchId = $dtr->employeeProfile?->branch_id;
                                    $dateHired = $dtr->employeeProfile?->date_hired?->copy()->startOfDay();
                                ?>

                                <?php while($current <= $endDate): ?>
                                    <?php
                                        $dateStr = $current->format('Y-m-d');
                                        $log = $logsByDate->get($dateStr);
                                        $isNotEmployed = $dateHired && $current->lt($dateHired);
                                        if ($isNotEmployed) {
                                            $log = null;
                                        }
                                        $isWeekend = in_array($current->dayOfWeek, [0, 6]);
                                        $isWorkingDay = $workingDayService->isWorkingDay($current, $branchId);
                                        $approvedLeave = $isWorkingDay ? $approvedLeaves->first(function ($leave) use ($current) {
                                            return $current->betweenIncluded($leave->start_date, $leave->end_date);
                                        }) : null;
                                        $isApprovedLeave = (bool) $approvedLeave;
                                        $isLWOP = $isApprovedLeave && (bool) $approvedLeave->is_absent;
                                        $isNoRecordYet = false;
                                        $hasAnyAttendanceTime = (bool) ($log && ($log->am_in || $log->am_out || $log->pm_in || $log->pm_out));
                                        $isPendingReview = $log && in_array($log->override_status, ['pending_branch', 'pending_system_admin'], true);
                                        $isPendingManual = $isPendingReview && in_array($log->verification_method, ['branch_head_manual', 'finance_officer_manual'], true);
                                        $isSuspension = false;
                                        $isHoliday = false;
                                        if (!$isWeekend && !$isApprovedLeave && !$hasAnyAttendanceTime) {
                                            $isSuspension = $workingDayService->isSuspension($current, $branchId);
                                            $isHoliday = !$isSuspension && $workingDayService->isHoliday($current, $branchId);
                                        }
                                        $isPending = !$isNotEmployed && ($isPendingManual || (!$isWeekend && !$isApprovedLeave && !$isSuspension && !$isHoliday && (!$log || !$hasAnyAttendanceTime) && !$current->isPast()));
                                        $isUpcoming = false;
                                        $isAbsent = !$isNotEmployed && !$isPendingManual && !$isWeekend && !$isApprovedLeave && !$isSuspension && !$isHoliday && $current->isPast() && (!$log || !$hasAnyAttendanceTime || in_array(strtolower((string) $log->status), ['absent', 'a'], true));
                                        $attendanceStatus = $hasAnyAttendanceTime ? $log->getDtrStatus() : null;
                                        $isLateTimeIn = $attendanceStatus && str_contains($attendanceStatus, 'Late');
                                        $isEarlyOut = $attendanceStatus && str_contains($attendanceStatus, 'Early Out');
                                        $hours = 0;
                                        if ($log && $log->am_in && $log->pm_out) {
                                            $hours = $log->am_in->diffInMinutes($log->pm_out) / 60;
                                        }
                                        $statusLabel = match (true) {
                                            $isNotEmployed => 'Not Employed',
                                            $isWeekend => 'Weekend',
                                            $isLWOP => 'Leave Without Pay',
                                            $isApprovedLeave => 'Paid Leave',
                                            $isSuspension => 'Suspension',
                                            $isHoliday => 'Holiday',
                                            $isPendingManual => 'Pending HR Approval',
                                            $isAbsent => 'Absent',
                                            $isUpcoming => 'Upcoming',
                                            $isPending => 'Pending',
                                            default => $attendanceStatus ?: 'Present',
                                        };
                                        $statusClass = $isNotEmployed ? 'bg-light text-muted' : ($isWeekend ? 'bg-secondary' : (
                                            $isLWOP ? 'bg-danger' : (
                                                $isApprovedLeave ? 'bg-info' : (
                                                    $isSuspension ? 'bg-danger' : (
                                                        $isHoliday ? 'bg-warning text-dark' : (
                                                            $isAbsent ? 'bg-danger' : (
                                                                $isPending ? 'bg-secondary' : ($isNoRecordYet ? 'bg-transparent text-transparent border-0' : ($attendanceStatus === 'Half Day' ? 'bg-warning text-dark' : ($isLateTimeIn || $isEarlyOut ? 'bg-danger' : 'bg-success')))
                                                            )
                                                        )
                                                    )
                                                )
                                            )
                                            ));
                                        $sourceLabel = match ($log?->verification_method) {
                                            'fingerprint' => 'Fingerprint biometric',
                                            'branch_head_manual' => 'Manual by BH',
                                            'finance_officer_manual' => 'Manual by FO',
                                            default => $log?->verification_method ? ucwords(str_replace('_', ' ', $log->verification_method)) : null,
                                        };
                                        $displayTimeIn = $isPendingReview && $log->corrected_time_in ? $log->corrected_time_in : $log?->am_in;
                                        $displayTimeOut = $isPendingReview && $log->corrected_time_out ? $log->corrected_time_out : $log?->pm_out;
                                    ?>
                                    <tr class="<?php echo e($isNotEmployed || $isWeekend ? 'table-light' : ''); ?> dtr-pre-hire-row">
                                        <td><?php echo e($current->format('M d (l)')); ?></td>
                                        <td class="text-center <?php echo e($isLateTimeIn && !$isApprovedLeave ? 'text-danger fw-bold' : ''); ?>">
                                            <?php if(!$isApprovedLeave && $displayTimeIn): ?>
                                                <span class="fw-semibold"><?php echo e($displayTimeIn->format('h:i A')); ?></span>
                                                <?php if($isPendingReview && $log->corrected_time_in): ?>
                                                    <small class="d-block text-warning-emphasis">Proposed</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center <?php echo e($isEarlyOut && !$isApprovedLeave ? 'text-danger fw-bold' : ''); ?>">
                                            <?php if(!$isApprovedLeave && $displayTimeOut): ?>
                                                <span class="fw-semibold"><?php echo e($displayTimeOut->format('h:i A')); ?></span>
                                                <?php if($isPendingReview && $log->corrected_time_out): ?>
                                                    <small class="d-block text-warning-emphasis">Proposed</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if($log && !$isWeekend && !$isApprovedLeave && !$isPendingManual): ?>
                                                <?php echo e(number_format($hours, 1)); ?> hrs
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if(!$isNotEmployed && $sourceLabel): ?>
                                                <span class="badge bg-light text-dark border"><?php echo e($sourceLabel); ?></span>
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge <?php echo e($statusClass); ?>" style="min-width: 88px; max-width: 100%; white-space: normal; overflow-wrap: anywhere;"><?php echo e($statusLabel); ?></span>
                                        </td>
                                        <td>
                                            <?php if(!$isNotEmployed && !$isApprovedLeave && $isPendingReview): ?>
                                                <div class="dtr-review-panel">
                                                    <div class="small fw-semibold"><?php echo e(ucfirst(str_replace('_', ' ', $log->override_status))); ?></div>
                                                    <?php if($log->override_reason): ?>
                                                        <div class="small text-muted mt-1"><?php echo e($log->override_reason); ?></div>
                                                    <?php endif; ?>
                                                    <?php if(Auth::user()->isBranchAdmin() && $log->override_status === 'pending_branch'): ?>
                                                        <div class="dtr-review-actions">
                                                            <form method="POST" action="<?php echo e(route('admin.dtr.attendance.approve-adjustment', $log->id)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                                            </form>
                                                            <form method="POST" action="<?php echo e(route('admin.dtr.attendance.reject-adjustment', $log->id)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                                            </form>
                                                        </div>
                                                    <?php elseif(Auth::user()->isSuperAdmin() && $log->override_status === 'pending_system_admin'): ?>
                                                        <div class="dtr-review-actions">
                                                            <form method="POST" action="<?php echo e(route('admin.dtr.attendance.approve-adjustment', $log->id)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <button class="btn btn-sm btn-success" type="submit">Final Approve</button>
                                                            </form>
                                                            <form method="POST" action="<?php echo e(route('admin.dtr.attendance.reject-adjustment', $log->id)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                                            </form>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php $current->addDay(); ?>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Section -->
    <?php if(in_array($dtr->status, ['submitted', 'pending_system_admin'], true) && Auth::user()->isAdmin()): ?>
        <div class="row">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <?php if($dtr->status === 'submitted'): ?>
                                Branch Head Approval
                            <?php else: ?>
                                System Administrator Review & Approval
                            <?php endif; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <form action="<?php echo e(route('admin.dtr.approve', $dtr->id)); ?>" method="POST" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-lg w-100" onclick="return confirm('<?php echo e($dtr->status === 'submitted' ? 'Approve this DTR and forward it to HR for review?' : 'Approve this DTR and forward it to the Finance Head for computation?'); ?>')">
                                        <i class="fas fa-check-circle"></i>
                                        <?php echo e($dtr->status === 'submitted' ? 'Approve & Forward to HR' : 'Submit to Finance Head'); ?>

                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-danger btn-lg w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="fas fa-times-circle"></i> Reject DTR
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject DTR</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('admin.dtr.reject', $dtr->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks (Why reject?)</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="4" required></textarea>
                                <small class="text-muted">This will be sent to the employee</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject & Send Back</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php elseif($dtr->status === 'pending_finance_head' && Auth::user()->isFinanceHead()): ?>
        <div class="row">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Finance Head Computation</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">Review the attendance records and computed totals above, then finalize this DTR for payroll.</p>
                        <form method="POST" action="<?php echo e(route('admin.dtr.compute', $dtr->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary btn-lg w-100" onclick="return confirm('Compute and finalize this DTR for payroll?')">
                                <i class="fas fa-calculator me-2"></i> Compute DTR and Submit to Payroll
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif($dtr->status === 'submitted'): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning">
                    <i class="fas fa-lock"></i> Only administrators can approve or reject submitted DTRs.
                </div>
            </div>
        </div>
    <?php elseif($dtr->status === 'approved' && !$dtr->payrollEntry): ?>
        <div class="row">
            <div class="col-12">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Next Step - Generate Payroll</h5>
                    </div>
                    <div class="card-body">
                        <p>This DTR has been approved. The Finance Officer can now generate a payroll entry from this DTR.</p>
                        <p class="text-muted mb-3">
                            <i class="fas fa-info-circle"></i> 
                            The system will automatically calculate:
                            <ul>
                                <li>Basic pay based on days worked</li>
                                <li>Overtime pay (25% premium)</li>
                                <li>Deductions for absences and late arrivals</li>
                                <li>Government contributions (SSS, PhilHealth, Pag-ibig)</li>
                                <li>Withholding tax</li>
                            </ul>
                        </p>
                        <a href="<?php echo e(route('finance.payroll-generation.ready-dtrs')); ?>" class="btn btn-success btn-lg">
                            <i class="fas fa-arrow-right"></i> Go to Payroll Generation
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif($dtr->status === 'approved' && $dtr->payrollEntry): ?>
        <div class="row">
            <div class="col-12">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Payroll Generated</h5>
                    </div>
                    <div class="card-body">
                        <p>✅ Payroll entry has been generated from this DTR.</p>
                        <a href="<?php echo e(route('finance.payroll-generation.entry', $dtr->payrollEntry->id)); ?>" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View Payroll Entry
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ENIGMA_BREAKER\mtcgs-main_09-06-26\mtcgs-ems\resources\views/admin/dtr/show.blade.php ENDPATH**/ ?>