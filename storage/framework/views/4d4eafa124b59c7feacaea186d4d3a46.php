<?php $__env->startSection('content'); ?>
<style>
    .leave-requests-table {
        width: 100%;
        min-width: 1050px;
        table-layout: fixed;
    }

    .leave-requests-table th,
    .leave-requests-table td {
        vertical-align: middle;
        overflow-wrap: break-word;
    }

    .leave-requests-table thead th {
        padding: 0.9rem 0.8rem;
        color: #625a6c;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .leave-requests-table td {
        padding: 0.9rem 0.8rem;
    }

    .leave-employee-name {
        color: #30293d;
        font-weight: 700;
        line-height: 1.3;
    }

    .leave-employee-meta {
        margin-top: 0.2rem;
        color: #746d80;
        font-size: 0.78rem;
        line-height: 1.35;
    }

    .leave-date-range {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        white-space: nowrap;
        font-size: 0.84rem;
        font-weight: 600;
    }

    .leave-date-separator {
        color: #8b8494;
        font-weight: 400;
    }

    .leave-reason {
        display: -webkit-box;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        line-height: 1.4;
        color: #4b4454;
    }

    .leave-requests-table .leave-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        min-width: 112px;
        padding: 0.45rem 0.6rem;
        white-space: normal;
        line-height: 1.25;
        text-align: center;
    }

    .leave-days-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2rem;
        height: 2rem;
        padding: 0 0.45rem;
        border: 1px solid #e4deed;
        border-radius: 999px;
        background: #faf9fc;
        color: #493e59;
        font-size: 0.82rem;
        font-variant-numeric: tabular-nums;
        font-weight: 700;
    }

    .leave-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.4rem;
        width: 100%;
        max-width: 160px;
        margin: 0 auto;
    }

    .leave-actions .btn {
        width: 100%;
        min-height: 36px;
        white-space: nowrap;
    }

    .leave-type-badge {
        display: inline-block;
        padding: 0.35rem 0.55rem;
        border: 1px solid #e4deed;
        border-radius: 5px;
        background: #faf9fc;
        color: #493e59;
        font-size: 0.82rem;
        font-weight: 600;
    }

    body.dark-mode .leave-requests-table tbody tr,
    body.dark-mode .leave-requests-table tbody td {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .leave-employee-name,
    body.dark-mode .leave-reason,
    body.dark-mode .leave-type-badge {
        color: #f8fafc;
    }

    body.dark-mode .leave-type-badge {
        background: #273449;
        border-color: #475569;
    }

    body.dark-mode .leave-requests-table.table-hover tbody tr:hover,
    body.dark-mode .leave-requests-table.table-hover tbody tr:hover td {
        background-color: #273449 !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
    <div>
        <h1 class="mb-1">Leave Requests</h1>
        <div class="text-muted small"><?php echo e(method_exists($leaves, 'total') ? $leaves->total() : count($leaves)); ?> request(s)</div>
    </div>
    <a href="<?php echo e(route('leave.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> File Leave
    </a>
</div>

<?php if(in_array(Auth::user()->role, ['employee', 'finance_officer', 'finance_head'], true)): ?>
    <?php
        $hasPendingLeave = ($leaves ?? collect())->contains(function ($leave) {
            return in_array($leave->status, ['pending', 'pending_system_admin'], true);
        });
    ?>
    <?php if($hasPendingLeave): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Leave request submitted.</strong> Your leave is waiting for Branch Head and System Administrator approval. Leave credits will be deducted only after final approval by the System Administrator.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent py-3">
        <h2 class="h5 mb-0">Leave register</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover leave-requests-table mb-0">
            <colgroup>
                <col style="width: 18%">
                <col style="width: 10%">
                <col style="width: 21%">
                <col style="width: 7%">
                <col style="width: 17%">
                <col style="width: 13%">
                <col style="width: 14%">
            </colgroup>
            <thead class="table-light">
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th class="text-center">Dates</th>
                    <th class="text-center">Days</th>
                    <th>Reason</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $leaves ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="leave-employee-name"><?php echo e(optional($leave->employeeProfile)->full_name ?? 'N/A'); ?></div>
                            <div class="leave-employee-meta"><?php echo e(optional($leave->employeeProfile)->employee_number ?? 'N/A'); ?></div>
                            <div class="leave-employee-meta"><?php echo e(optional($leave->employeeProfile)->position ?? 'N/A'); ?></div>
                        </td>
                        <td><span class="leave-type-badge"><?php echo e(ucfirst($leave->leave_type)); ?></span></td>
                        <td class="text-center">
                            <span class="leave-date-range">
                                <span><?php echo e($leave->start_date->format('M d, Y')); ?></span>
                                <span class="leave-date-separator">to</span>
                                <span><?php echo e($leave->end_date->format('M d, Y')); ?></span>
                            </span>
                        </td>
                        <td class="text-center"><span class="leave-days-count"><?php echo e($leave->total_days); ?></span></td>
                        <td><div class="leave-reason" title="<?php echo e($leave->reason); ?>"><?php echo e($leave->reason); ?></div></td>
                        <td class="text-center">
                            <?php if($leave->status == 'approved'): ?>
                                <?php if($leave->is_absent): ?>
                                    <span class="badge bg-danger leave-status-badge">Approved - Absent</span>
                                <?php else: ?>
                                    <span class="badge bg-success leave-status-badge">Approved</span>
                                <?php endif; ?>
                            <?php elseif($leave->status == 'pending_system_admin'): ?>
                                <span class="badge bg-info text-dark leave-status-badge">Pending System Administrator Approval</span>
                            <?php elseif($leave->status == 'pending'): ?>
                                <?php if(optional($leave->employeeProfile)->user?->admin_type === 'branch_admin'): ?>
                                    <span class="badge bg-warning text-dark leave-status-badge">Pending System Administrator Approval</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark leave-status-badge">Pending Branch Head Approval</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-danger leave-status-badge">Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="leave-actions">
                            <?php if(Auth::user()->isAdmin()): ?>
                                <?php if($leave->status == 'pending' && Auth::user()->isBranchAdmin() && !Auth::user()->isSuperAdmin() && optional($leave->employeeProfile)->user?->admin_type !== 'branch_admin'): ?>
                                    <a href="<?php echo e(route('leave.approve', $leave->id)); ?>" class="btn btn-sm btn-success" title="Approve leave request">
                                        <i class="fas fa-check"></i> Approve & Forward
                                    </a>
                                    <a href="<?php echo e(route('leave.reject', $leave->id)); ?>" class="btn btn-sm btn-outline-danger" title="Reject leave request">
                                        <i class="fas fa-times"></i> Reject
                                    </a>
                                <?php elseif(Auth::user()->admin_type === 'super_admin' && in_array($leave->status, ['pending', 'pending_system_admin'], true)): ?>
                                    <a href="<?php echo e(route('leave.approve', $leave->id)); ?>" class="btn btn-sm btn-success" title="Approve leave request">
                                        <i class="fas fa-check"></i> Final Approve
                                    </a>
                                    <a href="<?php echo e(route('leave.reject', $leave->id)); ?>" class="btn btn-sm btn-outline-danger" title="Reject leave request">
                                        <i class="fas fa-times"></i> Reject
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">&mdash;</span>
                                <?php endif; ?>
                            <?php elseif(in_array(Auth::user()->role, ['employee', 'finance_officer', 'finance_head']) && $leave->status == 'rejected'): ?>
                                <a href="<?php echo e(route('leave.create')); ?>" class="btn btn-sm btn-outline-primary" title="File another leave request">
                                    <i class="fas fa-redo"></i> File Again
                                </a>
                            <?php else: ?>
                                <span class="text-muted">&mdash;</span>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> No leave requests
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(method_exists($leaves, 'links')): ?>
        <div class="card-footer bg-transparent d-flex justify-content-end">
            <?php echo e($leaves->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ENIGMA_BREAKER\mtcgs-main_09-06-26\mtcgs-ems\resources\views\leave\index.blade.php ENDPATH**/ ?>