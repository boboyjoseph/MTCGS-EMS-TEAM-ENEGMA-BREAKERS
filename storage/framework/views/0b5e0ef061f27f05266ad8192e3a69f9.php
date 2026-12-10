<?php $__env->startSection('title', 'DTR / Attendance'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .dtr-management-page .nav-tabs .nav-link {
        color: #493267 !important;
        background-color: #eee6f7;
        border-color: #ded0ed;
    }

    .dtr-management-page .nav-tabs .nav-link:hover,
    .dtr-management-page .nav-tabs .nav-link.active {
        color: #fff !important;
        background-color: #7048a5;
        border-color: #7048a5 #7048a5 #7048a5;
    }

    .dtr-management-page .dtr-stat-label {
        color: inherit !important;
        font-weight: 600;
        opacity: 0.82;
    }

    body.dark-mode .dtr-management-page .nav-tabs .nav-link {
        color: #d9c8ed !important;
        background-color: #30243c;
        border-color: #5c476e;
    }

    body.dark-mode .dtr-management-page .nav-tabs .nav-link:hover,
    body.dark-mode .dtr-management-page .nav-tabs .nav-link.active {
        color: #ffffff !important;
        background-color: #603c91;
        border-color: #80639d #80639d #603c91;
    }

    .dtr-management-page .dtr-employee-name,
    .dtr-management-page .dtr-time-label {
        color: #30293d;
    }

    body.dark-mode .dtr-management-page .dtr-employee-name,
    body.dark-mode .dtr-management-page .dtr-time-label {
        color: #f8fafc !important;
    }

    .dtr-management-page .dtr-empty-state {
        min-height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: #eef6ff !important;
        border: 1px solid #93c5fd !important;
        color: #1e3a5f !important;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .dtr-management-page #approved-tab-pane .approved-dtr-branch,
    .dtr-management-page #approved-tab-pane .approved-dtr-period {
        color: #493267 !important;
    }

    .dtr-management-page #approved-tab-pane .approved-dtr-table {
        background: #ffffff !important;
        color: #30293d !important;
        border: 1px solid #ded0ed;
    }

    .dtr-management-page #approved-tab-pane .approved-dtr-table th,
    .dtr-management-page #approved-tab-pane .approved-dtr-table td,
    .dtr-management-page #approved-tab-pane .approved-dtr-table tr {
        background: #ffffff !important;
        color: #30293d !important;
        border-color: #ded0ed !important;
    }

    .dtr-management-page #approved-tab-pane .approved-dtr-table thead th {
        background: #eee6f7 !important;
        color: #493267 !important;
        font-weight: 800;
    }

    .dtr-management-page #approved-tab-pane .approved-dtr-table .text-white-50,
    .dtr-management-page #approved-tab-pane .approved-dtr-table .text-muted {
        color: #746d80 !important;
    }

    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-branch,
    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-period {
        color: #f8fafc !important;
    }

    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table,
    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table th,
    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table td,
    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table tr {
        background: #1e293b !important;
        color: #f8fafc !important;
        border-color: #334155 !important;
    }

    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table thead th {
        background: #30243c !important;
        color: #f8fafc !important;
    }

    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table .text-white-50,
    body.dark-mode .dtr-management-page #approved-tab-pane .approved-dtr-table .text-muted {
        color: #cbd5e1 !important;
    }

    body.dark-mode .dtr-management-page .dtr-empty-state {
        background: #1e293b !important;
        border-color: #64748b !important;
        color: #f8fafc !important;
    }

    body.dark-mode .dtr-management-page .dtr-management-hero {
        background: #493267 !important;
    }

    .dtr-management-page .tab-pane,
    .dtr-management-page .tab-pane .table-responsive {
        min-height: 240px;
    }

    .dtr-management-page .table-responsive table {
        background: #ffffff;
        color: #30293d;
    }

    .dtr-management-page #pending-tab-pane .pending-dtr-table {
        width: 100%;
        min-width: 820px;
        background: #ffffff !important;
        color: #30293d !important;
        border: 1px solid #8e6ab8 !important;
        border-collapse: separate !important;
        border-spacing: 0;
    }

    .dtr-management-page #pending-tab-pane .pending-dtr-table th,
    .dtr-management-page #pending-tab-pane .pending-dtr-table td {
        background: #ffffff !important;
        color: #30293d !important;
        border: 1px solid #cbd5e1 !important;
        opacity: 1 !important;
    }

    .dtr-management-page #pending-tab-pane .pending-dtr-table thead th {
        background: #eee6f7 !important;
        color: #493267 !important;
        font-weight: 800 !important;
    }

    .dtr-management-page #pending-tab-pane .pending-dtr-table .dtr-employee-name,
    .dtr-management-page #pending-tab-pane .pending-dtr-table .dtr-time-label {
        color: #30293d !important;
    }

    body.dark-mode .dtr-management-page .tab-pane,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive table,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive tbody,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive tr,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive td {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        border-color: #334155 !important;
    }

    body.dark-mode .dtr-management-page .tab-pane .table-responsive th,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive thead,
    body.dark-mode .dtr-management-page .tab-pane .table-responsive thead th {
        background-color: #30243c !important;
        color: #f8fafc !important;
        border-color: #5c476e !important;
    }

    body.dark-mode .dtr-management-page .tab-pane .text-muted,
    body.dark-mode .dtr-management-page .tab-pane .small {
        color: #cbd5e1 !important;
    }

    body.dark-mode .dtr-management-page .tab-pane .text-dark,
    body.dark-mode .dtr-management-page .tab-pane .fw-bold,
    body.dark-mode .dtr-management-page .tab-pane .fw-semibold,
    body.dark-mode .dtr-management-page .tab-pane td,
    body.dark-mode .dtr-management-page .tab-pane th,
    body.dark-mode .dtr-management-page .tab-pane span,
    body.dark-mode .dtr-management-page .tab-pane div {
        color: #f8fafc !important;
    }

    body.dark-mode .dtr-management-page .tab-pane .text-danger,
    body.dark-mode .dtr-management-page .tab-pane .text-warning,
    body.dark-mode .dtr-management-page .tab-pane .text-success,
    body.dark-mode .dtr-management-page .tab-pane .text-info,
    body.dark-mode .dtr-management-page .tab-pane .text-primary {
        filter: brightness(1.35);
    }
</style>

<div class="container-fluid py-4 dtr-management-page">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card module-hero dtr-management-hero">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                        <div>
                            <h2 class="mb-1 text-white">DTR / Attendance</h2>
                            <p class="module-hero-subtitle mb-0">Review and manage attendance records and DTR updates for payroll and monitoring.</p>
                        </div>
                        <div class="text-end mt-2 mt-md-0">
                            <span class="badge bg-white text-primary py-2 px-3">Updated <?php echo e(now()->format('M d, Y')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card module-stat-card module-stat-total h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#8e6ab8;">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <p class="dtr-stat-label text-uppercase mb-1 small">Total DTRs</p>
                            <h3 class="mb-0 text-white"><?php echo e($totalDTRs); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card module-stat-card module-stat-soft h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;background: linear-gradient(135deg, #f7b731, #f39c12);">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div>
                            <p class="dtr-stat-label text-uppercase mb-1 small">Pending</p>
                            <h3 class="mb-0 text-warning"><?php echo e($pendingCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card module-stat-card module-stat-primary h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;background: linear-gradient(135deg, #32c787, #28a745);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p class="dtr-stat-label text-uppercase mb-1 small">Approved</p>
                            <h3 class="mb-0 text-success"><?php echo e($approvedDTRsCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card module-stat-card module-stat-secondary h-100">
                <div class="card-body py-4 px-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;background: linear-gradient(135deg, #ff6b6b, #dc3545);">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div>
                            <p class="dtr-stat-label text-uppercase mb-1 small">Rejected</p>
                            <h3 class="mb-0 text-danger"><?php echo e($rejectedDTRs); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 py-3">
                    <div>
                        <p class="text-muted mb-0">Browse pending and approved DTRs in one place.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark py-2 px-3">Pending <?php echo e($pendingCount); ?></span>
                        <span class="badge bg-success py-2 px-3">Approved <?php echo e($approvedDTRsCount); ?></span>
                        <?php if(Auth::user()->isBranchAdmin() || Auth::user()->isSuperAdmin()): ?>
                            <a href="<?php echo e(route('admin.dtr.export-submitted')); ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel me-1"></i> Export DTR Excel
                            </a>
                            <?php if(Auth::user()->isBranchAdmin() && $pendingCount > 0): ?>
                                <form method="POST" action="<?php echo e(route('admin.dtr.submit-all-to-hr')); ?>" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Submit all submitted branch DTRs and the combined Excel report to HR?')">
                                        <i class="fas fa-paper-plane me-1"></i> Submit All to HR
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if(Auth::user()->isSuperAdmin() && $pendingCount > 0): ?>
                                <form method="POST" action="<?php echo e(route('admin.dtr.return-all-to-bh')); ?>" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Return all pending DTRs to the Branch Heads for review?')">
                                        <i class="fas fa-undo me-1"></i> Return All to BH
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.dtr.submit-all-to-finance-head')); ?>" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Submit all HR-reviewed DTRs and the combined Excel report to the Finance Head?')">
                                        <i class="fas fa-paper-plane me-1"></i> Submit All to FH
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-3">
                    <ul class="nav nav-tabs mb-3 dtr-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo e($pendingDTRs->count() > 0 ? 'active' : ''); ?>" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-tab-pane" type="button" role="tab" aria-controls="pending-tab-pane" aria-selected="<?php echo e($pendingDTRs->count() > 0 ? 'true' : 'false'); ?>">Pending DTRs</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo e($pendingDTRs->count() === 0 ? 'active' : ''); ?>" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved-tab-pane" type="button" role="tab" aria-controls="approved-tab-pane" aria-selected="<?php echo e($pendingDTRs->count() === 0 ? 'true' : 'false'); ?>">Approved DTRs</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade <?php echo e($pendingDTRs->count() > 0 ? 'show active' : ''); ?>" id="pending-tab-pane" role="tabpanel" aria-labelledby="pending-tab">
                            <?php if($pendingDTRs->count() > 0): ?>
                                <?php
                            $pendingGroups = Auth::user()->isSuperAdmin() ? $pendingDTRs->groupBy(fn($dtr) => $dtr->employeeProfile?->branch_id ?? 'unassigned') : [null => $pendingDTRs];
                                ?>

                        <?php $__currentLoopData = $pendingGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branchKey => $branchDTRs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $branchName = $branchDTRs->first()?->employeeProfile?->branch?->branch_name ?? 'Unassigned Branch'; ?>
                            <div class="mb-4">
                                        <?php if(Auth::user()->isSuperAdmin()): ?>
                                            <div class="fw-bold text-white mb-2 border-bottom pb-2"><?php echo e($branchName); ?></div>
                                        <?php endif; ?>
                                        <div class="table-responsive border rounded-3 bg-white shadow-sm">
                                            <?php
                                                $firstDtr = $branchDTRs->first();
                                                $periodHeaders = [];
                                                if ($firstDtr) {
                                                    $current = $firstDtr->period_start->copy();
                                                    $end = $firstDtr->period_end;
                                                    while ($current <= $end) {
                                                        if (!in_array($current->dayOfWeek, [0, 6], true)) {
                                                            $periodHeaders[] = $current->copy();
                                                        }
                                                        $current->addDay();
                                                    }
                                                }
                                                $workingDayService = app(\App\Services\WorkingDayService::class);
                                                $branchId = $firstDtr?->employeeProfile?->branch_id;
                                                $today = \Carbon\Carbon::today(config('app.timezone'));
                                                $calendarStatuses = [];
                                                foreach ($periodHeaders as $headerDate) {
                                                    $dateStr = $headerDate->format('Y-m-d');
                                                    $calendarStatuses[$dateStr] = [
                                                        'holiday' => $workingDayService->isHoliday($headerDate, $branchId),
                                                        'suspension' => $workingDayService->isSuspension($headerDate, $branchId),
                                                    ];
                                                }
                                            ?>

                                            <table class="table table-sm align-middle mb-0 pending-dtr-table" style="border-collapse: collapse; border: 1px solid #c8ced6;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-uppercase small text-muted fw-semibold" style="min-width: 180px; border: 1px solid #c8ced6; background-color: #f8f9fa; padding: 0.85rem 0.75rem;">Employee</th>
                                                        <?php $__currentLoopData = $periodHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $headerDate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <th class="text-uppercase small text-muted fw-semibold text-center" style="min-width: 76px; width: 90px; border: 1px solid #c8ced6; background-color: #f8f9fa; padding: 0.85rem 0.2rem; text-align: center; vertical-align: middle;"><?php echo e($headerDate->format('m-d-Y')); ?></th>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <th class="text-uppercase small text-muted fw-semibold text-center" style="border: 1px solid #c8ced6; background-color: #f8f9fa; padding: 0.85rem 0.75rem;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $branchDTRs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dtr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            $logsByDate = $dtr->attendanceLogs()->keyBy(function ($log) {
                                                                return $log->attendance_date->format('Y-m-d');
                                                            });

                                                            $approvedLeaves = \App\Models\LeaveRequest::where('employee_profile_id', $dtr->employee_profile_id)
                                                                ->where('status', 'approved')
                                                                ->whereDate('start_date', '<=', $dtr->period_end)
                                                                ->whereDate('end_date', '>=', $dtr->period_start)
                                                                ->get();

                                                            $approvedLeaveByDate = [];
                                                            $employeeBranchId = $dtr->employeeProfile?->branch_id;
                                                            foreach ($approvedLeaves as $leave) {
                                                                $current = $leave->start_date->copy();
                                                                $end = $leave->end_date->copy();
                                                                while ($current <= $end) {
                                                                    $dateStr = $current->format('Y-m-d');
                                                                    $calendarStatus = $calendarStatuses[$dateStr] ?? [];
                                                                    if (!$current->isWeekend()
                                                                        && !($calendarStatus['holiday'] ?? false)
                                                                        && !($calendarStatus['suspension'] ?? false)) {
                                                                        $approvedLeaveByDate[$dateStr] = $leave;
                                                                    }
                                                                    $current->addDay();
                                                                }
                                                            }
                                                        ?>
                                                        <tr>
                                                            <td class="text-wrap align-middle" style="min-width: 180px; border: 1px solid #c8ced6; padding: 0.8rem 0.75rem; min-height: 72px;">
                                                                <div class="fw-bold dtr-employee-name"><?php echo e($dtr->employeeProfile->first_name); ?> <?php echo e($dtr->employeeProfile->last_name); ?></div>
                                                                <div class="small text-muted"><?php echo e($dtr->employeeProfile->employee_number); ?></div>
                                                            </td>
                                                            <?php $__currentLoopData = $periodHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $headerDate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php
                                                                    $dateStr = $headerDate->format('Y-m-d');
                                                                    $log = $logsByDate->get($dateStr);
                                                                    $approvedLeave = $approvedLeaveByDate[$dateStr] ?? null;
                                                                    $calendarStatus = $calendarStatuses[$dateStr] ?? [];
                                                                    $isHoliday = $calendarStatus['holiday'] ?? false;
                                                                    $isSuspension = $calendarStatus['suspension'] ?? false;
                                                                    if ($isHoliday || $isSuspension) {
                                                                        $approvedLeave = null;
                                                                    }
                                                                    $noAttendanceStatus = $isSuspension
                                                                        ? 'Suspension'
                                                                        : ($isHoliday ? 'Holiday' : ($headerDate->lt($today) ? 'Absent' : 'Pending'));
                                                                    $noAttendanceClass = match ($noAttendanceStatus) {
                                                                        'Absent', 'Suspension' => 'text-danger fw-bold',
                                                                        'Holiday' => 'text-warning fw-bold',
                                                                        default => 'text-muted',
                                                                    };
                                                                    $hasAnyAttendanceTime = $log && ($log->am_in || $log->am_out || $log->pm_in || $log->pm_out);
                                                                    $statusText = '';
                                                                    $statusClass = 'text-muted';
                                                                    $inTimeClass = 'small fw-bold text-dark';
                                                                    $outTimeClass = 'small fw-bold text-dark';
                                                                    if ($log && $log->pm_out) {
                                                                        $outTimeClass = str_contains($log->getDtrStatus(), 'Early Out')
                                                                            ? 'small fw-bold text-danger'
                                                                            : 'small fw-bold text-success';
                                                                    }

                                                                    if ($approvedLeave) {
                                                                        $statusText = (bool) $approvedLeave->is_absent ? 'Leave Without Pay' : 'Paid Leave';
                                                                        $statusClass = (bool) $approvedLeave->is_absent ? 'text-warning fw-bold' : 'text-info fw-bold';
                                                                    } elseif ($log) {
                                                                        $statusText = $hasAnyAttendanceTime ? $log->getDtrStatus() : $noAttendanceStatus;
                                                                        $statusClass = $hasAnyAttendanceTime ? 'text-success fw-bold' : $noAttendanceClass;

                                                                        if ($hasAnyAttendanceTime) {
                                                                            if ($log->am_in) {
                                                                                $scheduledStartTime = \App\Services\AttendanceWorkHours::scheduledStart($log->employeeProfile, $log->am_in);
                                                                                $isLateTimeIn = \App\Services\AttendanceTimeRules::lateMinutes($log->am_in, $scheduledStartTime) > 0;
                                                                                $inTimeClass = $isLateTimeIn ? 'small fw-bold text-danger' : 'small fw-bold text-success';
                                                                            }

                                                                            if ($statusText === 'Half Day') {
                                                                                $statusClass = 'text-primary fw-bold';
                                                                            } elseif (in_array($statusText, ['Late', 'Early Out', 'Late / Early Out', 'Absent'], true)) {
                                                                                $statusClass = 'text-danger fw-bold';
                                                                            } elseif ($statusText === 'Present') {
                                                                                $statusClass = 'text-success fw-bold';
                                                                            }
                                                                        }
                                                                    } else {
                                                                        $statusText = $noAttendanceStatus;
                                                                        $statusClass = $noAttendanceClass;
                                                                    }
                                                                ?>
                                                                <td class="text-center align-middle" style="min-width: 76px; width: 90px; border: 1px solid #c8ced6; padding: 0.5rem 0.2rem; min-height: 72px; text-align: center; vertical-align: middle;">
                                                                    <?php if($log && $hasAnyAttendanceTime && !$approvedLeave): ?>
                                                                        <div class="small fw-semibold dtr-time-label">IN</div>
                                                                        <div class="<?php echo e($inTimeClass); ?>"><?php echo e($log->am_in ? $log->am_in->format('h:i A') : '--'); ?></div>
                                                                        <div class="small fw-semibold dtr-time-label mt-1">OUT</div>
                                                                        <div class="<?php echo e($outTimeClass); ?>"><?php echo e($log->pm_out ? $log->pm_out->format('h:i A') : '--'); ?></div>
                                                                    <?php else: ?>
                                                                        <span class="<?php echo e($statusClass); ?>">
                                                                            <?php echo e($statusText); ?>

                                                                        </span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            <td class="text-center align-middle" style="border: 1px solid #c8ced6; padding: 0.8rem 0.75rem; min-height: 72px;">
                                                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                                    <a href="<?php echo e(route('admin.dtr.show', $dtr->id)); ?>" class="btn btn-sm btn-outline-primary" title="Review">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    <?php if($canApprove): ?>
                                                                        <form action="<?php echo e(route('admin.dtr.approve', $dtr->id)); ?>" method="POST" class="d-inline">
                                                                            <?php echo csrf_field(); ?>
                                                                            <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                                                <i class="fas fa-check"></i>
                                                                            </button>
                                                                        </form>
                                                                        <form action="<?php echo e(route('admin.dtr.reject', $dtr->id)); ?>" method="POST" class="d-inline">
                                                                            <?php echo csrf_field(); ?>
                                                                            <input type="hidden" name="remarks" value="Rejected by administrator" />
                                                                            <button type="submit" class="btn btn-sm btn-danger" title="Reject" onclick="return confirm('Reject this DTR and send back to employee?')">
                                                                                <i class="fas fa-times"></i>
                                                                            </button>
                                                                        </form>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <div class="d-flex justify-content-center mt-3">
                                    <?php echo e($pendingDTRs->links()); ?>

                                </div>
                            <?php else: ?>
                                <div class="alert dtr-empty-state mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <?php if(Auth::user()->isBranchAdmin()): ?>
                                        No submitted DTRs have been received for this branch yet. Once employees submit their DTRs, they will appear here with the employee name.
                                    <?php elseif(Auth::user()->isSuperAdmin()): ?>
                                        No DTRs are waiting for HR review at the moment.
                                    <?php else: ?>
                                        No pending DTRs awaiting approval.
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Approved DTRs Tab -->
                        <div class="tab-pane fade <?php echo e($pendingDTRs->count() === 0 ? 'show active' : ''); ?>" id="approved-tab-pane" role="tabpanel" aria-labelledby="approved-tab">
                            <?php if($approvedDTRs->count() > 0): ?>
                                <?php
                                    $approvedGroups = $approvedDTRs->groupBy(fn($dtr) => $dtr->employeeProfile?->branch_id ?? 'unassigned');
                                ?>

                                <?php $__currentLoopData = $approvedGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branchKey => $branchDTRs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $branchName = $branchDTRs->first()?->employeeProfile?->branch?->branch_name ?? 'Unassigned Branch'; ?>
                                    <div class="mb-4">
                                        <div class="fw-bold approved-dtr-branch mb-2 border-bottom pb-2">
                                            <i class="fas fa-building me-2 text-info"></i><?php echo e($branchName); ?>

                                        </div>
                                        <?php
                                            $periodGroups = $branchDTRs->groupBy(fn($dtr) => $dtr->period_start->format('Y-m-d') . '|' . $dtr->period_end->format('Y-m-d'));
                                        ?>
                                        <?php $__currentLoopData = $periodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periodKey => $periodDTRs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $period = $periodDTRs->first(); ?>
                                            <div class="mb-3">
                                                <?php $periodPanelId = 'approved-period-' . md5($branchKey . '-' . $branchName . '-' . $periodKey); ?>
                                                <button class="btn btn-link text-decoration-none text-start approved-dtr-period small fw-semibold p-0 mb-2 w-100"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#<?php echo e($periodPanelId); ?>"
                                                        aria-expanded="false"
                                                        aria-controls="<?php echo e($periodPanelId); ?>">
                                                    <i class="fas fa-calendar-alt me-2"></i>
                                                    Period: <?php echo e($period->period_start->format('M d')); ?> - <?php echo e($period->period_end->format('M d, Y')); ?>

                                                    <i class="fas fa-chevron-down ms-2"></i>
                                                    <span class="badge bg-secondary ms-2"><?php echo e($periodDTRs->count()); ?> DTR<?php echo e($periodDTRs->count() === 1 ? '' : 's'); ?></span>
                                                </button>
                                                <div id="<?php echo e($periodPanelId); ?>" class="collapse">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-hover table-sm align-middle mb-0 approved-dtr-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Employee</th>
                                                                    <th>Period</th>
                                                                    <th class="text-center">Days Present</th>
                                                                    <th class="text-center">Total Hours</th>
                                                                    <th class="text-center">Overtime</th>
                                                                    <th class="text-center">Status</th>
                                                                    <th class="text-center">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $__currentLoopData = $periodDTRs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dtr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <tr>
                                                                        <td class="text-wrap" style="min-width: 180px;">
                                                                            <strong><?php echo e($dtr->employeeProfile->first_name); ?> <?php echo e($dtr->employeeProfile->last_name); ?></strong>
                                                                            <div class="text-muted small"><?php echo e($dtr->employeeProfile->employee_number); ?></div>
                                                                        </td>
                                                                        <td class="text-wrap" style="min-width: 160px;"><?php echo e($dtr->period_start->format('M d')); ?> - <?php echo e($dtr->period_end->format('M d, Y')); ?></td>
                                                                        <td class="text-center text-nowrap"><?php echo e($dtr->getDaysPresent()); ?>/<?php echo e($dtr->getWorkingDays()); ?></td>
                                                                        <td class="text-center text-nowrap"><?php echo e(number_format($dtr->getTotalHoursWorked(), 1)); ?> hrs</td>
                                                                        <td class="text-center text-nowrap">
                                                                            <?php $ot = $dtr->getTotalOvertimeHours(); ?>
                                                                            <?php if($ot > 0): ?>
                                                                                <span class="badge bg-warning"><?php echo e(number_format($ot, 1)); ?> hrs</span>
                                                                            <?php else: ?>
                                                                                <span class="text-muted">--</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="text-center text-nowrap">
                                                                            <?php if($dtr->status === 'pending_finance_head'): ?>
                                                                                <span class="badge bg-info text-dark">Approved by HR</span>
                                                                                <div class="small text-muted mt-1">Awaiting FH Computation</div>
                                                                            <?php else: ?>
                                                                                <span class="badge bg-success">Approved</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                                                <a href="<?php echo e(route('admin.dtr.show', $dtr->id)); ?>" class="btn btn-sm btn-outline-info" title="View Details">
                                                                                    <i class="fas fa-eye"></i>
                                                                                </a>
                                                                                <?php if(Auth::user()->isFinanceHead() && $dtr->status === 'pending_finance_head'): ?>
                                                                                    <form method="POST" action="<?php echo e(route('admin.dtr.compute', $dtr->id)); ?>" class="d-inline">
                                                                                        <?php echo csrf_field(); ?>
                                                                                        <button type="submit" class="btn btn-sm btn-warning" title="Compute DTR" onclick="return confirm('Compute and finalize this HR-approved DTR for payroll?')">
                                                                                            <i class="fas fa-calculator"></i>
                                                                                        </button>
                                                                                    </form>
                                                                                <?php elseif(Auth::user()->isFinanceOfficer()): ?>
                                                                                    <a href="<?php echo e(route('finance.payroll-generation.ready-dtrs')); ?>" class="btn btn-sm btn-success" title="Generate Payroll">
                                                                                        <i class="fas fa-calculator"></i>
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <div class="d-flex justify-content-center mt-3">
                                    <?php echo e($approvedDTRs->links()); ?>

                                </div>
                            <?php else: ?>
                                <div class="alert dtr-empty-state mb-0">
                                    <i class="fas fa-info-circle me-2"></i> No approved DTRs ready for payroll generation.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ENIGMA_BREAKER\mtcgs-main_09-06-26\mtcgs-ems\resources\views\admin\dtr\index.blade.php ENDPATH**/ ?>