<?php

namespace App\Http\Controllers\Admin;

use App\Models\DTR;
use App\Models\EmployeeProfile;
use App\Models\AttendanceLog;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\SystemNotification;
use App\Services\WorkingDayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DTRManagementController
{
    /**
     * Show DTR management dashboard for admins
     */
    public function index()
    {
        $user = Auth::user();

        // Check authorization - only admins and finance officers can access
        if (!$user->isAdmin() && !$user->isFinanceOfficer()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access');
        }

        $pendingQuery = DTR::query()->with('employeeProfile');
        // Keep HR-approved DTRs visible to the Finance Head while they await computation.
        $approvedStatuses = ($user->isBranchAdmin() || $user->isSuperAdmin() || $user->isFinanceHead())
            ? ['approved', 'pending_finance_head']
            : ['approved'];
        $approvedQuery = DTR::whereIn('status', $approvedStatuses)->with(['employeeProfile.branch', 'payrollEntry']);

        if ($user->isBranchAdmin()) {
            $pendingQuery->where('status', 'submitted');
            $branchId = $user->getEffectiveBranchId();
            if ($branchId) {
                $pendingQuery->whereHas('employeeProfile', function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId);
                });
                $approvedQuery->whereHas('employeeProfile', function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId);
                });
            } else {
                $pendingQuery->whereRaw('0 = 1');
                $approvedQuery->whereRaw('0 = 1');
            }
        } elseif ($user->isSuperAdmin()) {
            $pendingQuery->where('status', 'pending_system_admin');
        } elseif ($user->isFinanceOfficer()) {
            $financeProfile = $user->getFinanceProfile();
            $ownEmployeeId = $financeProfile?->employee_profile_id;
            $branchId = $financeProfile?->branch_id ?? $user->branch_id ?? 1;

            if ($user->isFinanceHead()) {
                $pendingQuery->whereRaw('0 = 1');
                $pendingQuery->whereHas('employeeProfile', function ($query) use ($financeProfile) {
                    $query->where('branch_id', $financeProfile?->branch_id ?? Auth::user()->branch_id ?? 1);
                });
                $approvedQuery->whereHas('employeeProfile', function ($query) use ($financeProfile) {
                    $query->where('branch_id', $financeProfile?->branch_id ?? Auth::user()->branch_id ?? 1);
                });
            } elseif (!$ownEmployeeId) {
                $pendingQuery->whereRaw('0 = 1');
                $approvedQuery->whereRaw('0 = 1');
            } else {
                $pendingQuery->where('employee_profile_id', $ownEmployeeId)->where('status', 'approved');
                $approvedQuery->where('employee_profile_id', $ownEmployeeId)->where('status', 'approved');
            }
        }

        // Get all DTRs with pending approval (for Branch Head / admins)
        $pendingDTRs = $pendingQuery
            ->orderBy('period_end', 'desc')
            ->paginate(20, ['*'], 'pending_dtr_page');

        // Get approved DTRs ready for payroll (for finance officers)
        $approvedDTRs = $approvedQuery
            ->orderBy('period_end', 'desc')
            ->paginate(20, ['*'], 'approved_dtr_page');

        $totalDTRsQuery = DTR::query();
        $approvedDTRsCountQuery = DTR::whereIn('status', $approvedStatuses);
        $pendingCountQuery = DTR::query();
        $rejectedDTRsQuery = DTR::where('status', 'rejected');

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if ($branchId) {
                $totalDTRsQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
                $approvedDTRsCountQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
                $pendingCountQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId))->where('status', 'submitted');
                $rejectedDTRsQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
            } else {
                $totalDTRsQuery->whereRaw('0 = 1');
                $approvedDTRsCountQuery->whereRaw('0 = 1');
                $pendingCountQuery->whereRaw('0 = 1');
                $rejectedDTRsQuery->whereRaw('0 = 1');
            }
        } elseif ($user->isFinanceOfficer()) {
            $financeProfile = $user->getFinanceProfile();
            $ownEmployeeId = $financeProfile?->employee_profile_id;
            $branchId = $financeProfile?->branch_id ?? $user->branch_id ?? 1;
            if ($user->isFinanceHead()) {
                $totalDTRsQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
                $approvedDTRsCountQuery->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
                $pendingCountQuery->whereRaw('0 = 1');
                $rejectedDTRsQuery->whereRaw('0 = 1');
            } elseif ($ownEmployeeId) {
                $totalDTRsQuery->where('employee_profile_id', $ownEmployeeId);
                $approvedDTRsCountQuery->where('employee_profile_id', $ownEmployeeId);
                $pendingCountQuery->where('employee_profile_id', $ownEmployeeId)->where('status', 'approved');
                $rejectedDTRsQuery->whereRaw('0 = 1');
            } else {
                $totalDTRsQuery->whereRaw('0 = 1');
                $approvedDTRsCountQuery->whereRaw('0 = 1');
                $pendingCountQuery->whereRaw('0 = 1');
                $rejectedDTRsQuery->whereRaw('0 = 1');
            }
        }

        // Get DTR stats
        $visibleStatuses = $user->isBranchAdmin()
            ? array_merge($approvedStatuses, ['submitted', 'rejected'])
            : ($user->isSuperAdmin()
                ? array_merge($approvedStatuses, ['pending_system_admin', 'rejected'])
                : $approvedStatuses);
        $totalDTRsQuery->whereIn('status', array_unique($visibleStatuses));
        $totalDTRs = $totalDTRsQuery->count();
        $approvedDTRsCount = $approvedDTRsCountQuery->count();
        $pendingCount = $user->isBranchAdmin()
            ? $pendingCountQuery->count()
            : ($user->isFinanceOfficer() ? $pendingCountQuery->count() : DTR::where('status', 'pending_system_admin')->count());
        $rejectedDTRs = $user->isFinanceOfficer() ? 0 : $rejectedDTRsQuery->count();

        $canApprove = $user->isAdmin() && ($user->isSuperAdmin() || $user->isBranchAdmin());

        return view('admin.dtr.index', compact(
            'pendingDTRs',
            'approvedDTRs',
            'totalDTRs',
            'approvedDTRsCount',
            'pendingCount',
            'rejectedDTRs',
            'canApprove'
        ));
    }

    public function exportSubmittedExcel()
    {
        $user = Auth::user();

        if (!$user->isBranchAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Only Branch Heads and administrators can export submitted DTRs.');
        }

        $query = DTR::with(['employeeProfile.branch', 'employeeProfile.shift'])
            ->orderBy('period_start')
            ->orderBy('employee_profile_id');

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if ($branchId) {
                $query->where('status', 'submitted')
                    ->whereHas('employeeProfile', fn ($profileQuery) => $profileQuery->where('branch_id', $branchId));
            } else {
                $query->whereRaw('0 = 1');
            }
        } elseif ($user->isSuperAdmin()) {
            $query->where('status', 'pending_system_admin');
        } else {
            $query->whereRaw('0 = 1');
        }

        $dtrs = $query->get();
        $workingDayService = app(\App\Services\WorkingDayService::class);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('DTR Table');

        $sheet->setCellValue('A1', 'MOTHER THERESA COLEGIO GROUP OF SCHOOLS - DTR TABLE');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        $periodHeaders = [];
        $firstDtr = $dtrs->first();

        if ($firstDtr) {
            $current = $firstDtr->period_start->copy();
            $end = $firstDtr->period_end->copy();

            while ($current <= $end) {
                if (!in_array($current->dayOfWeek, [0, 6], true)) {
                    $periodHeaders[] = $current->copy();
                }
                $current->addDay();
            }
        }

        $sheet->setCellValue('A3', 'Employee');
        $sheet->setCellValue('B3', 'Employee No.');

        $columnIndex = 3;
        foreach ($periodHeaders as $headerDate) {
            $startColumn = Coordinate::stringFromColumnIndex($columnIndex);
            $endColumn = Coordinate::stringFromColumnIndex($columnIndex + 1);

            $sheet->mergeCells($startColumn . '3:' . $endColumn . '3');
            $sheet->setCellValue($startColumn . '3', $headerDate->format('m-d-Y'));
            $sheet->setCellValue($startColumn . '4', 'TIME-IN');
            $sheet->setCellValue($endColumn . '4', 'TIME-OUT');

            $columnIndex += 2;
        }

        $lastHeaderColumn = Coordinate::stringFromColumnIndex($columnIndex - 1);
        $sheet->mergeCells('A1:' . $lastHeaderColumn . '1');

        $sheet->getStyle('A3:' . $lastHeaderColumn . '4')->getFont()->setBold(true);
        $sheet->getStyle('A3:' . $lastHeaderColumn . '4')->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setRGB('D9EAF7');
        $sheet->getStyle('A3:' . $lastHeaderColumn . '4')->getAlignment()->setWrapText(true);

        $row = 5;
        $redFontCells = [];
        $summaryRows = [];

        foreach ($dtrs as $dtr) {
            $employee = $dtr->employeeProfile;
            $logsByDate = $dtr->attendanceLogs()->keyBy(function ($log) {
                return $log->attendance_date->format('Y-m-d');
            });

            $approvedLeaves = LeaveRequest::where('employee_profile_id', $dtr->employee_profile_id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $dtr->period_end)
                ->whereDate('end_date', '>=', $dtr->period_start)
                ->get();

            $approvedLeaveByDate = [];
            $employeeBranchId = $employee?->branch_id;
            foreach ($approvedLeaves as $leave) {
                $current = $leave->start_date->copy();
                $end = $leave->end_date->copy();
                while ($current <= $end) {
                    if ($workingDayService->isWorkingDay($current, $employeeBranchId)) {
                        $approvedLeaveByDate[$current->format('Y-m-d')] = $leave;
                    }
                    $current->addDay();
                }
            }

            $sheet->setCellValue('A' . $row, $employee?->first_name . ' ' . $employee?->last_name);
            $sheet->setCellValue('B' . $row, $employee?->employee_number);

            $breakdown = $dtr->getCalculationBreakdown();
            $earlyOutMinutes = $logsByDate
                ->reject(fn ($log) => isset($approvedLeaveByDate[$log->attendance_date->format('Y-m-d')]))
                ->sum(function ($log) {
                    if (!$log->pm_out) {
                        return 0;
                    }

                    $scheduledEnd = \App\Services\AttendanceWorkHours::scheduledEnd($log->employeeProfile, $log->pm_out);

                    return $log->pm_out->lt($scheduledEnd)
                        ? (int) $log->pm_out->diffInMinutes($scheduledEnd)
                        : 0;
                });
            $summaryRows[] = [
                'employee' => $employee?->first_name . ' ' . $employee?->last_name,
                'days_present' => $breakdown['days_present'],
                'days_absent' => $breakdown['days_absent'],
                'late_minutes' => $dtr->getTotalLateMinutes(),
                'early_out_minutes' => $earlyOutMinutes,
            ];

            $columnIndex = 3;
            foreach ($periodHeaders as $headerDate) {
                $dateStr = $headerDate->format('Y-m-d');
                $log = $logsByDate->get($dateStr);
                $approvedLeave = $approvedLeaveByDate[$dateStr] ?? null;
                $startColumn = Coordinate::stringFromColumnIndex($columnIndex);
                $endColumn = Coordinate::stringFromColumnIndex($columnIndex + 1);
                $branchId = $employeeBranchId;
                $isHoliday = $workingDayService->isHoliday($headerDate, $branchId);
                $isSuspension = $workingDayService->isSuspension($headerDate, $branchId);
                $hasAttendanceTime = $log && ($log->am_in || $log->am_out || $log->pm_in || $log->pm_out);

                if ($approvedLeave) {
                    $sheet->mergeCells($startColumn . $row . ':' . $endColumn . $row);
                    $sheet->setCellValue($startColumn . $row, (bool) $approvedLeave->is_absent ? 'Leave Without Pay' : 'Paid Leave');
                } elseif ($hasAttendanceTime) {
                    $sheet->setCellValue($startColumn . $row, $log->am_in ? $log->am_in->format('h:i A') : '--');
                    $sheet->setCellValue($endColumn . $row, $log->pm_out ? $log->pm_out->format('h:i A') : '--');

                    $isLate = str_contains($log->getDtrStatus(), 'Late');
                    $isEarlyOut = $log->pm_out
                        && $log->pm_out->lt(\App\Services\AttendanceWorkHours::scheduledEnd($log->employeeProfile, $headerDate));

                    if ($isLate) {
                        $redFontCells[] = $startColumn . $row;
                    }

                    if ($isEarlyOut) {
                        $redFontCells[] = $endColumn . $row;
                    }
                } else {
                    $sheet->mergeCells($startColumn . $row . ':' . $endColumn . $row);
                    $status = $isSuspension
                        ? 'Suspension'
                        : ($isHoliday ? 'Holiday' : ($headerDate->isPast() ? 'Absent' : 'Pending'));
                    $sheet->setCellValue($startColumn . $row, $status);
                }

                $columnIndex += 2;
            }

            $row++;
        }

        $lastColumn = $sheet->getHighestColumn();
        $lastRow = $sheet->getHighestRow();

        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A3:' . $lastColumn . $lastRow)
            ->applyFromArray([
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '7F8C8D'],
                    ],
                ],
            ]);

        $sheet->getStyle('A3:' . $lastColumn . '4')
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9EAF7'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);

        for ($row = 5; $row <= $lastRow; $row++) {
            for ($column = 'A'; $column <= $lastColumn; $column++) {
                $cell = $sheet->getCell($column . $row);
                $value = $cell->getValue();

                if (!is_string($value)) {
                    continue;
                }

                $style = $sheet->getStyle($column . $row);

                if (str_contains($value, 'Leave Without Pay')) {
                    $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $style->getFill()->getStartColor()->setRGB('5CCB5C');
                    $style->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('000000'));
                } elseif (str_contains($value, 'Paid Leave')) {
                    $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $style->getFill()->getStartColor()->setRGB('00B0F0');
                    $style->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('000000'));
                } elseif (str_contains($value, 'Holiday')) {
                    $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $style->getFill()->getStartColor()->setRGB('FFFF00');
                    $style->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('000000'));
                } elseif (str_contains($value, 'Suspension')) {
                    $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $style->getFill()->getStartColor()->setRGB('FF0000');
                    $style->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
                } elseif (str_contains($value, 'Absent')) {
                    $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                    $style->getFill()->getStartColor()->setRGB('FF0000');
                    $style->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
                }
            }
        }

        $sheet->getStyle('A5:' . $lastColumn . $lastRow)->getFont()->setBold(true);

        foreach (array_unique($redFontCells) as $cell) {
            $sheet->getStyle($cell)->applyFromArray([
                'font' => [
                    'color' => ['rgb' => 'FF0000'],
                ],
            ]);
        }

        $summaryTitleRow = $lastRow + 2;
        $summaryHeaderRow = $summaryTitleRow + 1;
        $summaryFirstDataRow = $summaryHeaderRow + 1;
        $summaryTotalRow = $summaryFirstDataRow + count($summaryRows);
        $sheet->mergeCells('A' . $summaryTitleRow . ':E' . $summaryTitleRow);
        $sheet->setCellValue('A' . $summaryTitleRow, 'DTR SUMMARY BY EMPLOYEE');
        $sheet->getStyle('A' . $summaryTitleRow . ':E' . $summaryTitleRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'],
            ],
            'alignment' => ['horizontal' => 'center'],
        ]);

        $summaryHeaders = ['Employee', 'Days Present', 'Total Absent', 'Total Late (min)', 'Total Early Out (min)'];
        foreach ($summaryHeaders as $index => $header) {
            $column = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . $summaryHeaderRow, $header);
        }
        $sheet->getStyle('A' . $summaryHeaderRow . ':E' . $summaryHeaderRow)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9EAF7'],
            ],
            'alignment' => ['horizontal' => 'center', 'wrapText' => true],
        ]);

        $grandTotals = ['days_present' => 0, 'days_absent' => 0, 'late_minutes' => 0, 'early_out_minutes' => 0];
        foreach ($summaryRows as $index => $summary) {
            $summaryRow = $summaryFirstDataRow + $index;
            $sheet->fromArray([
                $summary['employee'],
                $summary['days_present'],
                $summary['days_absent'],
                $summary['late_minutes'],
                $summary['early_out_minutes'],
            ], null, 'A' . $summaryRow);

            foreach ($grandTotals as $key => $total) {
                $grandTotals[$key] += $summary[$key];
            }
        }

        $sheet->fromArray([
            'Grand Total',
            $grandTotals['days_present'],
            $grandTotals['days_absent'],
            $grandTotals['late_minutes'],
            $grandTotals['early_out_minutes'],
        ], null, 'A' . $summaryTotalRow);
        $sheet->getStyle('A' . $summaryTotalRow . ':E' . $summaryTotalRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $summaryTitleRow . ':E' . $summaryTotalRow)->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
            ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('7F8C8D'));
        $sheet->getStyle('B' . $summaryFirstDataRow . ':E' . $summaryTotalRow)
            ->getAlignment()->setHorizontal('center');
        $sheet->getRowDimension($summaryHeaderRow)->setRowHeight(30);
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A5');

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'submitted-dtrs-' . now()->format('Ymd-His') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function submitAllToHr()
    {
        $user = Auth::user();
        abort_unless($user->isBranchAdmin(), 403, 'Only the Branch Head can submit DTRs to HR.');

        $branchId = $user->getEffectiveBranchId();
        abort_unless($branchId, 422, 'Branch is not assigned.');

        $dtrs = DTR::with('employeeProfile')
            ->where('status', 'submitted')
            ->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId))
            ->get();

        if ($dtrs->isEmpty()) {
            return back()->with('error', 'There are no submitted DTRs ready to send to HR.');
        }

        $dtrs->each(function (DTR $dtr) {
            $dtr->update([
                'status' => 'pending_system_admin',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
            $this->notifySystemReviewers($dtr);
        });

        return back()->with('success', $dtrs->count() . ' DTR(s) and the combined attendance report were submitted to HR for review.');
    }

    public function submitAllToFinanceHead()
    {
        $user = Auth::user();
        abort_unless($user->isSuperAdmin(), 403, 'Only HR can submit DTRs to the Finance Head.');

        $dtrs = DTR::with('employeeProfile')
            ->where('status', 'pending_system_admin')
            ->get();

        if ($dtrs->isEmpty()) {
            return back()->with('error', 'There are no DTRs awaiting HR review.');
        }

        $dtrs->each(function (DTR $dtr) {
            $dtr->update(['status' => 'pending_finance_head']);
        });

        $dtrs->each(fn (DTR $dtr) => $this->notifyFinanceHeads($dtr));

        return back()->with('success', $dtrs->count() . ' DTR(s) and the combined Excel report were submitted to the Finance Head.');
    }

    public function returnAllToBranchHead()
    {
        $user = Auth::user();
        abort_unless($user->isSuperAdmin(), 403, 'Only HR can return DTRs to the Branch Head.');

        $dtrs = DTR::with('employeeProfile')
            ->where('status', 'pending_system_admin')
            ->get();

        if ($dtrs->isEmpty()) {
            return back()->with('error', 'There are no DTRs awaiting HR review to return.');
        }

        $dtrs->each(function (DTR $dtr) {
            $dtr->update([
                'status' => 'submitted',
                'approved_by' => null,
                'approved_at' => null,
            ]);
            $this->notifyBranchReviewers($dtr);
        });

        return back()->with('success', $dtrs->count() . ' DTR(s) were returned to the Branch Head for review.');
    }

    public function computeDtr($dtrId)
    {
        $user = Auth::user();
        abort_unless($user->isFinanceHead(), 403, 'Only the Finance Head can compute this DTR.');

        $dtr = DTR::with('employeeProfile')->findOrFail($dtrId);
        $financeProfile = $user->getFinanceProfile();
        $branchId = $financeProfile?->branch_id ?? $user->branch_id ?? 1;
        abort_unless($financeProfile && $dtr->employeeProfile?->branch_id === $branchId, 403);
        abort_unless($dtr->status === 'pending_finance_head', 422, 'This DTR is not awaiting Finance Head review.');

        $dtr->calculateTotals();
        $dtr->approve($user->id, 'finance_head');
        $dtr->employeeProfile?->user?->notify(new SystemNotification(
            'DTR computed by Finance Head',
            'Your DTR was reviewed and computed by the Finance Head.',
            'dtr_computed',
            route('employee.dtr.show', $dtr->id)
        ));

        return back()->with('success', 'DTR attendance and payroll totals computed successfully.');
    }

    public function attendanceManagementIndex()
    {
        $user = Auth::user();
        $employees = collect();

        if (!$user->isAdmin() && $user->role !== 'finance_officer') {
            return redirect('/dashboard')->with('error', 'Unauthorized access');
        }

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            abort_unless($branchId, 422, 'Branch is not assigned.');
            $employees = EmployeeProfile::query()
                ->where('branch_id', $branchId)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();

            $pendingAdjustments = AttendanceLog::query()
                ->with('employeeProfile.branch')
                ->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId))
                ->whereIn('override_status', ['pending_branch', 'pending_system_admin'])
                ->orderBy('attendance_date', 'desc')
                ->orderByDesc('id')
                ->paginate(20);

            $pendingBranchCount = AttendanceLog::query()
                ->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId))
                ->where('override_status', 'pending_branch')
                ->count();
            $pendingSystemAdminCount = AttendanceLog::query()
                ->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId))
                ->where('override_status', 'pending_system_admin')
                ->count();
        } elseif ($user->role === 'finance_officer') {
            $context = $this->manualAttendanceContext($user);
            $employee = $context['employee'];
            $employees = collect([$employee]);

            $pendingAdjustments = AttendanceLog::query()
                ->with('employeeProfile.branch')
                ->where('employee_profile_id', $employee->id)
                ->where('override_status', 'pending_system_admin')
                ->orderByDesc('attendance_date')
                ->orderByDesc('id')
                ->paginate(20);

            $pendingBranchCount = 0;
            $pendingSystemAdminCount = $pendingAdjustments->total();
        } elseif ($user->isSuperAdmin()) {
            $pendingAdjustments = AttendanceLog::query()
                ->with('employeeProfile.branch')
                ->whereIn('override_status', ['pending_branch', 'pending_system_admin'])
                ->orderBy('attendance_date', 'desc')
                ->orderByDesc('id')
                ->paginate(20);

            $pendingBranchCount = AttendanceLog::where('override_status', 'pending_branch')->count();
            $pendingSystemAdminCount = AttendanceLog::where('override_status', 'pending_system_admin')->count();
        } else {
            abort(403, 'You do not have access to attendance management.');
        }

        return view('admin.attendance-management.index', compact(
            'pendingAdjustments',
            'pendingBranchCount',
            'pendingSystemAdminCount',
            'employees'
        ));
    }

    public function submitManualAttendance(Request $request)
    {
        $user = Auth::user();
        $context = $this->manualAttendanceContext($user);
        $branchId = $context['branch_id'];

        $validated = $request->validate([
            'employee_profile_id' => 'required|integer|exists:employee_profiles,id',
            'attendance_date' => 'required|date|before_or_equal:today',
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i',
            'reason' => 'required|string|min:5|max:1000',
        ]);

        if (empty($validated['time_in']) && empty($validated['time_out'])) {
            return back()->withInput()->withErrors([
                'time_in' => 'Enter Time In, Time Out, or both.',
            ]);
        }

        if ($context['employee']) {
            abort_unless((int) $validated['employee_profile_id'] === $context['employee']->id, 403);
            $employee = $context['employee'];
        } else {
            $employee = EmployeeProfile::query()
                ->whereKey($validated['employee_profile_id'])
                ->where('branch_id', $branchId)
                ->firstOrFail();
        }

        $attendanceDate = Carbon::parse($validated['attendance_date'])->toDateString();
        if (!app(WorkingDayService::class)->isWorkingDay($attendanceDate, $branchId)) {
            return back()->withInput()->withErrors([
                'attendance_date' => 'Manual time-in/out is allowed only on working days, not weekends, holidays, or suspensions.',
            ]);
        }

        $attendance = AttendanceLog::forEmployeeProfile(
            $employee->id,
            $employee->user_id,
            $branchId
        )->whereDate('attendance_date', $attendanceDate)->first();
        $isRejectedManualRetry = $this->canRetryRejectedBranchManualAttendance($user, $attendance);

        if (DTR::attendancePeriodIsLocked($employee->id, $attendanceDate) && !$isRejectedManualRetry) {
            return back()->withInput()->with('error', 'This DTR cutoff was submitted and has ended. Attendance can no longer be changed.');
        }

        if ($attendance) {
            if ($isRejectedManualRetry) {
                $proposedTimeIn = !empty($validated['time_in'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_in'], config('app.timezone'))
                    : $attendance->corrected_time_in;
                $proposedTimeOut = !empty($validated['time_out'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_out'], config('app.timezone'))
                    : $attendance->corrected_time_out;

                if (!$proposedTimeIn || !$proposedTimeOut) {
                    return back()->withInput()->with('error', 'Enter both corrected Time In and Time Out before resubmitting this rejected request.');
                }
                if (!$proposedTimeOut->gt($proposedTimeIn)) {
                    return back()->withInput()->withErrors([
                        'time_out' => 'Time Out must be later than Time In.',
                    ]);
                }

                $attendance->update([
                    'override_status' => 'pending_system_admin',
                    'override_reason' => $validated['reason'],
                    'corrected_time_in' => $proposedTimeIn,
                    'corrected_pm_in' => null,
                    'corrected_time_out' => $proposedTimeOut,
                    'override_requested_by' => $user->id,
                    'override_reviewed_by' => null,
                    'override_reviewed_at' => null,
                ]);
                $this->reopenDtrForRejectedManualAttendance($attendance, $validated['reason']);
                $this->notifyAttendanceSystemReviewers(
                    $attendance,
                    'Corrected off-site attendance needs HR review',
                    'attendance_adjustment_pending_system'
                );

                return back()->with('success', 'Rejected off-site attendance corrected and resubmitted for HR approval. The DTR was returned for review.');
            }

            $isPendingManual = in_array($attendance->override_status, ['pending_branch', 'pending_system_admin'], true)
                && in_array($attendance->verification_method, ['branch_head_manual', 'finance_officer_manual'], true)
                && $attendance->corrected_time_in;

            if ($isPendingManual) {
                $requestedTimeIn = !empty($validated['time_in'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_in'], config('app.timezone'))
                    : null;
                $requestedTimeOut = !empty($validated['time_out'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_out'], config('app.timezone'))
                    : null;
                $proposedTimeIn = $requestedTimeIn ?? $attendance->corrected_time_in;
                $proposedTimeOut = $requestedTimeOut ?? $attendance->corrected_time_out;

                if ($proposedTimeOut && !$proposedTimeOut->gt($proposedTimeIn)) {
                    return back()->withInput()->withErrors([
                        'time_out' => 'Time Out must be later than Time In.',
                    ]);
                }

                $attendance->corrected_time_in = $proposedTimeIn;
                $attendance->corrected_time_out = $proposedTimeOut;
                $attendance->override_reason = $validated['reason'];
                $attendance->override_requested_by = $user->id;
                $attendance->override_reviewed_by = null;
                $attendance->override_reviewed_at = null;
                $attendance->save();

                if ($proposedTimeIn && $proposedTimeOut) {
                    $this->notifyAttendanceSystemReviewers(
                        $attendance,
                        'Manual attendance is ready for HR review',
                        'attendance_adjustment_pending_system'
                    );

                    return back()->with('success', 'Manual attendance updated and submitted for HR approval.');
                }

                return back()->with('success', 'Time In saved. Add Time Out later to complete this request for HR approval.');
            }

            $hasRecordedAttendance = $attendance->am_in || $attendance->am_out || $attendance->pm_in || $attendance->pm_out;
            $isAwaitingReview = in_array($attendance->override_status, ['pending_branch', 'pending_system_admin'], true);

            if ($hasRecordedAttendance && !$isAwaitingReview && $user->isBranchAdmin()) {
                $proposedTimeIn = !empty($validated['time_in'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_in'], config('app.timezone'))
                    : null;
                $proposedTimeOut = !empty($validated['time_out'])
                    ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_out'], config('app.timezone'))
                    : null;
                $effectiveTimeIn = $proposedTimeIn ?? $attendance->am_in;
                $effectiveTimeOut = $proposedTimeOut ?? $attendance->pm_out;

                if (!$proposedTimeIn && !$proposedTimeOut) {
                    return back()->withInput()->withErrors([
                        'time_in' => 'Enter at least one corrected time.',
                    ]);
                }
                if (!$effectiveTimeIn || !$effectiveTimeOut) {
                    return back()->withInput()->with('error', 'Both Time In and Time Out must be available before requesting an attendance correction.');
                }
                if (!$effectiveTimeOut->gt($effectiveTimeIn)) {
                    return back()->withInput()->withErrors([
                        'time_out' => 'Time Out must be later than Time In.',
                    ]);
                }

                $attendance->update([
                    'override_status' => 'pending_system_admin',
                    'override_reason' => $validated['reason'],
                    'corrected_time_in' => $proposedTimeIn,
                    'corrected_pm_in' => null,
                    'corrected_time_out' => $proposedTimeOut,
                    'override_requested_by' => $user->id,
                    'override_reviewed_by' => null,
                    'override_reviewed_at' => null,
                ]);
                $this->notifyAttendanceSystemReviewers(
                    $attendance,
                    'Attendance correction needs HR approval',
                    'attendance_adjustment_pending_system'
                );

                return back()->with('success', 'Attendance correction submitted. Recorded times will change only after HR approval.');
            }

            if ($attendance->am_in || $attendance->am_out || $attendance->pm_in || $attendance->pm_out
                || $attendance->corrected_time_in || $attendance->corrected_time_out
                || $isAwaitingReview || $attendance->override_status === 'approved') {
                return back()->withInput()->with('error', 'Attendance already exists or is awaiting approval for this employee and date.');
            }
        }

        if ((!$attendance || !$attendance->corrected_time_in) && empty($validated['time_in'])) {
            return back()->withInput()->withErrors([
                'time_in' => 'Time In is required when starting a new attendance request.',
            ]);
        }

        $attendance ??= new AttendanceLog();
        if (!$attendance->am_in && !$attendance->am_out && !$attendance->pm_in && !$attendance->pm_out
            && !$attendance->corrected_time_in && !$attendance->corrected_time_out
            && !$attendance->override_status) {
            $correctedTimeIn = Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_in'], config('app.timezone'));
            $correctedTimeOut = !empty($validated['time_out'])
                ? Carbon::createFromFormat('Y-m-d H:i', $attendanceDate . ' ' . $validated['time_out'], config('app.timezone'))
                : null;
            if ($correctedTimeOut && !$correctedTimeOut->gt($correctedTimeIn)) {
                return back()->withInput()->withErrors([
                    'time_out' => 'Time Out must be later than Time In.',
                ]);
            }

            $attendance = new AttendanceLog();
            $attendance->fill([
                'employee_id' => $employee->user_id ?? $employee->id,
                'employee_profile_id' => $employee->id,
                'branch_id' => $branchId,
                'attendance_date' => $attendanceDate,
                'status' => 'absent',
                'verification_method' => $context['verification_method'],
                'override_status' => 'pending_system_admin',
                'override_reason' => $validated['reason'],
                'corrected_time_in' => $correctedTimeIn,
                'corrected_pm_in' => null,
                'corrected_time_out' => $correctedTimeOut,
                'override_requested_by' => $user->id,
                'override_reviewed_by' => null,
                'override_reviewed_at' => null,
            ]);
            $attendance->save();
        }

        $this->notifyAttendanceSystemReviewers(
            $attendance,
            'Manual attendance needs HR approval',
            'attendance_adjustment_pending_system'
        );

        return back()->with('success', 'Manual attendance submitted to HR for approval.');
    }

    public function manualAttendanceDateAvailability(Request $request)
    {
        $user = $request->user();
        $context = $this->manualAttendanceContext($user);
        $branchId = $context['branch_id'];

        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'employee_profile_id' => 'nullable|integer|exists:employee_profiles,id',
        ]);
        $isWorkingDay = app(WorkingDayService::class)->isWorkingDay($validated['date'], $branchId);
        $employee = $context['employee'];

        if ($employee && !empty($validated['employee_profile_id'])) {
            abort_unless((int) $validated['employee_profile_id'] === $employee->id, 403);
        } elseif (!$employee && !empty($validated['employee_profile_id'])) {
            $employee = EmployeeProfile::query()
                ->whereKey($validated['employee_profile_id'])
                ->where('branch_id', $branchId)
                ->firstOrFail();
        }

        $attendance = $isWorkingDay && $employee
            ? AttendanceLog::forEmployeeProfile($employee->id, $employee->user_id, $branchId)
                ->whereDate('attendance_date', $validated['date'])
                ->first()
            : null;
        $isRejectedManualRetry = $this->canRetryRejectedBranchManualAttendance($user, $attendance);
        $isLocked = $isWorkingDay && $employee
            ? DTR::attendancePeriodIsLocked($employee->id, $validated['date']) && !$isRejectedManualRetry
            : false;
        $available = $isWorkingDay && !$isLocked;
        $timeIn = $attendance?->corrected_time_in ?? $attendance?->am_in;
        $timeOut = $attendance?->corrected_time_out ?? $attendance?->pm_out;

        return response()->json([
            'available' => $available,
            'message' => $available
                ? ($isRejectedManualRetry
                    ? 'This off-site request was rejected. Correct both times and resubmit it for HR approval.'
                    : ($attendance
                    ? 'Working day. Existing attendance times loaded; any changes still need HR approval.'
                    : 'Working day. You can enter time-in and time-out.')
                    )
                : ($isLocked
                    ? 'This DTR cutoff was submitted and has ended. Attendance can no longer be changed.'
                    : 'Time-in/out is unavailable on weekends, holidays, and suspensions.'),
            'has_attendance' => (bool) $attendance,
            'time_in' => $timeIn?->format('H:i'),
            'time_out' => $timeOut?->format('H:i'),
        ]);
    }

    private function canRetryRejectedBranchManualAttendance(User $user, ?AttendanceLog $attendance): bool
    {
        if (!$user->isBranchAdmin()
            || !$attendance
            || $attendance->verification_method !== 'branch_head_manual'
            || $attendance->override_status !== 'rejected') {
            return false;
        }

        $dtr = DTR::query()
            ->where('employee_profile_id', $attendance->employee_profile_id)
            ->whereDate('period_start', '<=', $attendance->attendance_date)
            ->whereDate('period_end', '>=', $attendance->attendance_date)
            ->first();

        return $dtr
            && in_array($dtr->status, ['rejected', 'submitted', 'pending_system_admin', 'pending_finance_head'], true)
            && !$dtr->payrollEntry()->exists();
    }

    private function reopenDtrForRejectedManualAttendance(AttendanceLog $attendance, string $reason): void
    {
        $dtr = DTR::query()
            ->where('employee_profile_id', $attendance->employee_profile_id)
            ->whereDate('period_start', '<=', $attendance->attendance_date)
            ->whereDate('period_end', '>=', $attendance->attendance_date)
            ->first();

        if (!$dtr || !in_array($dtr->status, ['submitted', 'pending_system_admin', 'pending_finance_head'], true)) {
            return;
        }

        $dtr->update([
            'status' => 'rejected',
            'remarks' => 'Returned for corrected off-site attendance: ' . $reason,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $dtr->employeeProfile?->user?->notify(new SystemNotification(
            'DTR returned for correction',
            'A rejected off-site attendance entry was corrected and resubmitted. Review it and resubmit this DTR after HR approves the attendance correction.',
            'dtr_rejected',
            route('employee.dtr.show', $dtr->id)
        ));
    }

    private function manualAttendanceContext(User $user): array
    {
        if ($user->role === 'finance_officer') {
            $financeProfile = $user->getFinanceProfile();
            $employee = $financeProfile?->employeeProfile
                ?? EmployeeProfile::where('user_id', $user->id)->first();
            abort_unless($employee, 422, 'Your Finance Profile must be linked to an Employee Profile before submitting attendance.');

            $branchId = $employee->branch_id ?? $financeProfile?->branch_id;
            abort_unless($branchId, 422, 'Your employee profile must be assigned to a branch.');
            abort_unless(
                !$financeProfile?->branch_id || (int) $financeProfile->branch_id === (int) $branchId,
                403,
                'Your Finance Profile and Employee Profile must belong to the same branch.'
            );

            return [
                'branch_id' => (int) $branchId,
                'employee' => $employee,
                'verification_method' => 'finance_officer_manual',
            ];
        }

        abort_unless($user->isBranchAdmin(), 403);
        $branchId = $user->getEffectiveBranchId();
        abort_unless($branchId, 422, 'Branch is not assigned.');

        return [
            'branch_id' => (int) $branchId,
            'employee' => null,
            'verification_method' => 'branch_head_manual',
        ];
    }

    /**
     * Show DTR details for approval
     */
    public function show($dtrId)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin() && !$user->isFinanceOfficer()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access');
        }

        $dtr = DTR::findOrFail($dtrId);

        if ($user->isFinanceOfficer()) {
            $financeProfile = $user->getFinanceProfile();
            $branchId = $financeProfile?->branch_id ?? $user->branch_id ?? 1;
            $isOutsideBranch = !$financeProfile || $dtr->employeeProfile?->branch_id !== $branchId;
            $canView = $user->isFinanceHead()
                ? !$isOutsideBranch
                : $dtr->employee_profile_id === $financeProfile?->employee_profile_id;
            if (!$canView) {
                return redirect('/dashboard')->with('error', 'You can only view DTR records in your assigned scope.');
            }
        }
        
        $attendanceLogs = AttendanceLog::forEmployeeProfile(
            $dtr->employee_profile_id,
            $dtr->employeeProfile?->user_id,
            $dtr->employeeProfile?->branch_id
        )
            ->whereBetween('attendance_date', [$dtr->period_start, $dtr->period_end])
            ->orderBy('attendance_date')
            ->get();

        $approvedLeaves = \App\Models\LeaveRequest::where('employee_profile_id', $dtr->employee_profile_id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $dtr->period_end)
            ->whereDate('end_date', '>=', $dtr->period_start)
            ->get();
        $approvedLeaveDates = [];
        foreach ($approvedLeaves as $leave) {
            $current = max($leave->start_date->copy(), $dtr->period_start->copy());
            $end = min($leave->end_date->copy(), $dtr->period_end->copy());
            while ($current <= $end) {
                $approvedLeaveDates[$current->format('Y-m-d')] = true;
                $current->addDay();
            }
        }

        $breakdown = $dtr->getCalculationBreakdown();
        $workingDayService = app(\App\Services\WorkingDayService::class);
        $branchId = $dtr->employeeProfile?->branch_id;
        $logsByDate = $attendanceLogs->keyBy(fn ($log) => $log->attendance_date->format('Y-m-d'));
        $totalEarlyOutMinutes = 0;
        $totalHolidays = 0;
        $totalSuspensions = 0;
        $totalSuspendedHours = 0.0;

        foreach ($attendanceLogs as $log) {
            if (isset($approvedLeaveDates[$log->attendance_date->format('Y-m-d')])) {
                continue;
            }

            if ($workingDayService->isSuspension($log->attendance_date, $branchId)) {
                continue;
            }

            if ($log->pm_out) {
                $scheduledEnd = \App\Services\AttendanceWorkHours::scheduledEnd($log->employeeProfile, $log->pm_out);
                if ($log->pm_out->lt($scheduledEnd)) {
                    $totalEarlyOutMinutes += (int) $log->pm_out->diffInMinutes($scheduledEnd);
                }
            }
        }

        $currentDate = $dtr->period_start->copy();
        while ($currentDate <= $dtr->period_end) {
            $dateKey = $currentDate->format('Y-m-d');
            $isSuspension = $workingDayService->isSuspension($currentDate, $branchId);
            $totalHolidays += $workingDayService->isHoliday($currentDate, $branchId) ? 1 : 0;

            if ($isSuspension) {
                $totalSuspensions++;
                $log = $logsByDate->get($dateKey);
                $minutes = 0;

                if ($log?->am_in && $log?->am_out) {
                    $minutes += $log->am_in->diffInMinutes($log->am_out);
                }
                if ($log?->pm_in && $log?->pm_out) {
                    $minutes += $log->pm_in->diffInMinutes($log->pm_out);
                }
                if (!$minutes && $log?->am_in && $log?->pm_out) {
                    $minutes = $log->am_in->diffInMinutes($log->pm_out);
                }

                $totalSuspendedHours += $minutes / 60;
            }

            $currentDate->addDay();
        }

        $stats = [
            'total_hours' => $breakdown['total_hours'],
            'total_overtime' => $dtr->getTotalOvertimeHours(),
            'total_late_minutes' => $dtr->getTotalLateMinutes(),
            'total_early_out_minutes' => $totalEarlyOutMinutes,
            'days_present' => $breakdown['days_present'],
            'days_absent' => $breakdown['days_absent'],
            'total_paid_leave' => $breakdown['paid_leave'],
            'total_leave_without_pay' => $breakdown['leave_without_pay'],
            'total_holidays' => $totalHolidays,
            'total_suspensions' => $totalSuspensions,
            'total_half_days' => $breakdown['half_day_days'],
            'total_suspended_hours' => round($totalSuspendedHours, 2),
            'working_days' => max(1, $breakdown['days_present'] + $breakdown['days_absent'] + $breakdown['paid_leave'] + $breakdown['leave_without_pay']),
        ];

        return view('admin.dtr.show', compact('dtr', 'attendanceLogs', 'approvedLeaves', 'stats'));
    }

    /**
     * Approve DTR (Admin only)
     */
    public function approve($dtrId)
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Only administrators can approve DTRs');
        }

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            return redirect()->back()->with('error', 'Only the Branch Head or System Administrator can approve DTRs');
        }

        $dtr = DTR::findOrFail($dtrId);

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if (!$branchId || !$dtr->employeeProfile || $dtr->employeeProfile->branch_id !== $branchId) {
                return redirect()->back()->with('error', 'You can only approve DTRs from your branch.');
            }

            if ($dtr->status !== 'submitted') {
                return redirect()->back()->with('error', 'This DTR is no longer pending branch approval.');
            }

            $dtr->approve($user->id, 'branch_admin');
            $this->notifySystemReviewers($dtr);
            return redirect()->back()->with('success', 'DTR approved by Branch Head and forwarded to the System Administrator for review.');
        }

        if ($dtr->status !== 'pending_system_admin') {
            return redirect()->back()->with('error', 'This DTR is not awaiting System Administrator review.');
        }

        $dtr->approve($user->id, 'super_admin');
        $this->notifyFinanceHeads($dtr);

        $dtr->employeeProfile?->user?->notify(new SystemNotification(
            'DTR approved',
            'Your DTR has been approved by the System Administrator.',
            'dtr_approved',
            route('employee.dtr.show', $dtr->id)
        ));

        return redirect()->back()->with('success', 'DTR reviewed and approved by the System Administrator.');
    }

    /**
     * Reject DTR with remarks (Admin only)
     */
    public function reject($dtrId)
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Only administrators can reject DTRs');
        }

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            return redirect()->back()->with('error', 'Only the Branch Head or System Administrator can reject DTRs');
        }

        $dtr = DTR::findOrFail($dtrId);

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if (!$branchId || !$dtr->employeeProfile || $dtr->employeeProfile->branch_id !== $branchId) {
                return redirect()->back()->with('error', 'You can only reject DTRs from your branch.');
            }

            if ($dtr->status !== 'submitted') {
                return redirect()->back()->with('error', 'Only DTRs awaiting Branch Head review can be returned for correction.');
            }
        } elseif ($dtr->status !== 'pending_system_admin') {
            return redirect()->back()->with('error', 'Only DTRs awaiting System Administrator review can be returned for correction.');
        }

        if ($dtr->payrollEntry()->exists()) {
            return redirect()->back()->with('error', 'This DTR already has a payroll entry and cannot be returned for correction.');
        }

        // Keep the rejection visible to the employee until they resubmit.
        $dtr->update([
            'status' => 'rejected',
            'remarks' => request('remarks') ?? 'Rejected by administrator'
        ]);

        $dtr->employeeProfile?->user?->notify(new SystemNotification(
            'DTR rejected',
            'Your DTR was returned for correction. Please review the remarks and submit it again.',
            'dtr_rejected',
            route('employee.dtr.show', $dtr->id)
        ));

        return redirect()->back()->with('success', 'DTR rejected and sent back to employee');
    }

    public function approveAttendanceAdjustment(AttendanceLog $attendance)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || (!$user->isBranchAdmin() && !$user->isSuperAdmin())) {
            abort(403);
        }

        if (DTR::attendancePeriodIsLocked($attendance->employee_profile_id, $attendance->attendance_date)) {
            return back()->with('error', 'This DTR cutoff was submitted and has ended. Attendance can no longer be changed.');
        }

        $requester = User::find($attendance->override_requested_by);
        $requiresCompleteTimes = in_array($attendance->verification_method, ['branch_head_manual', 'finance_officer_manual'], true)
            || $requester?->isBranchAdmin();
        $effectiveTimeIn = $attendance->corrected_time_in ?? $attendance->am_in;
        $effectiveTimeOut = $attendance->corrected_time_out ?? $attendance->pm_out;
        if ($requiresCompleteTimes && (!$effectiveTimeIn || !$effectiveTimeOut)) {
            return back()->with('error', 'This manual attendance is incomplete. Add both Time In and Time Out before approval.');
        }
        if ($requiresCompleteTimes && !$effectiveTimeOut->gt($effectiveTimeIn)) {
            return back()->with('error', 'Time Out must be later than Time In before approval.');
        }

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if (!$branchId || $attendance->employeeProfile?->branch_id !== $branchId) {
                abort(403);
            }
            if ($attendance->override_status !== 'pending_branch') {
                return back()->with('error', 'This adjustment is not awaiting Branch Head review.');
            }

            $attendance->update(['override_status' => 'pending_system_admin', 'override_reviewed_by' => $user->id, 'override_reviewed_at' => now()]);
            $this->notifyAttendanceSystemReviewers($attendance, 'Attendance adjustment needs final approval', 'attendance_adjustment_pending_system');

            return back()->with('success', 'Adjustment forwarded to Super Admin for final approval.');
        }

        if (!in_array($attendance->override_status, ['pending_system_admin'], true)) {
            return back()->with('error', 'This adjustment is not awaiting final review.');
        }

        $updates = [
            'override_status' => 'approved',
            'override_reviewed_by' => $user->id,
            'override_reviewed_at' => now(),
            'status' => 'present',
            'late_minutes' => 0,
        ];
        if ($attendance->corrected_time_in) {
            $updates['am_in'] = $attendance->corrected_time_in;
        }
        if ($attendance->corrected_pm_in) {
            $updates['pm_in'] = $attendance->corrected_pm_in;
        }
        if ($attendance->corrected_time_out) {
            $updates['pm_out'] = $attendance->corrected_time_out;
        }
        if ($requester?->isBranchAdmin()) {
            $updates['verification_method'] = 'branch_head_manual';
        }
        $attendance->update($updates);
        DTR::generateForCurrentPeriod(
            $attendance->employee_profile_id,
            $attendance->attendance_date
        );
        $attendance->employeeProfile?->user?->notify(new SystemNotification(
            'Attendance adjustment approved',
            'Your attendance adjustment was approved. Corrected times are now included in your attendance record.',
            'attendance_adjustment_approved',
            $this->employeeDtrUrlForAttendance($attendance)
        ));

        return back()->with('success', 'Attendance adjustment approved as Present.');
    }

    public function rejectAttendanceAdjustment(AttendanceLog $attendance)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || (!$user->isBranchAdmin() && !$user->isSuperAdmin())) {
            abort(403);
        }

        if (DTR::attendancePeriodIsLocked($attendance->employee_profile_id, $attendance->attendance_date)) {
            return back()->with('error', 'This DTR cutoff was submitted and has ended. Attendance adjustments are locked.');
        }

        if ($user->isBranchAdmin()) {
            $branchId = $user->getEffectiveBranchId();
            if (!$branchId || $attendance->employeeProfile?->branch_id !== $branchId) {
                abort(403);
            }
            if ($attendance->override_status !== 'pending_branch') {
                return back()->with('error', 'This adjustment is not awaiting Branch Head review.');
            }
        }

        if ($user->isBranchAdmin()) {
            $attendance->update(['override_status' => 'rejected', 'override_reviewed_by' => $user->id, 'override_reviewed_at' => now()]);
            $attendance->employeeProfile?->user?->notify(new SystemNotification(
                'Attendance adjustment rejected',
                'Your attendance adjustment was rejected by the Branch Head.',
                'attendance_adjustment_rejected',
                $this->employeeDtrUrlForAttendance($attendance)
            ));

            return back()->with('success', 'Attendance adjustment rejected.');
        }

        if ($attendance->override_status !== 'pending_system_admin') {
            return back()->with('error', 'This adjustment is not awaiting final review.');
        }

        $attendance->update(['override_status' => 'rejected', 'override_reviewed_by' => $user->id, 'override_reviewed_at' => now()]);
        $attendance->employeeProfile?->user?->notify(new SystemNotification(
            'Attendance adjustment rejected',
            'Your attendance adjustment was rejected by HR.',
            'attendance_adjustment_rejected',
            $this->employeeDtrUrlForAttendance($attendance)
        ));

        return back()->with('success', 'Attendance adjustment rejected.');
    }

    private function notifyAttendanceSystemReviewers(AttendanceLog $attendance, string $title, string $type): void
    {
        $dtrId = $this->dtrIdForAttendance($attendance);
        $url = $dtrId
            ? route('admin.dtr.show', $dtrId)
            : route('admin.attendance-management.index');

        User::where('role', 'admin')->where(function ($query) {
            $query->whereIn('admin_type', ['super_admin', 'hr'])->orWhereNull('admin_type');
        })->where('is_active', true)->get()->each(fn ($recipient) => $recipient->notify(new SystemNotification(
            $title,
            'An attendance adjustment was forwarded for final review.',
            $type,
            $url
        )));
    }

    private function dtrIdForAttendance(AttendanceLog $attendance): ?int
    {
        $dtrId = DTR::where('employee_profile_id', $attendance->employee_profile_id)
            ->whereDate('period_start', '<=', $attendance->attendance_date)
            ->whereDate('period_end', '>=', $attendance->attendance_date)
            ->orderByDesc('id')
            ->value('id');

        return $dtrId === null ? null : (int) $dtrId;
    }

    private function employeeDtrUrlForAttendance(AttendanceLog $attendance): string
    {
        $dtrId = $this->dtrIdForAttendance($attendance);

        return $dtrId
            ? route('employee.dtr.show', $dtrId)
            : route('employee.dtr.index');
    }

    private function notifySystemReviewers(DTR $dtr): void
    {
        User::where('role', 'admin')
            ->where(function ($query) {
                $query->where('admin_type', 'super_admin')->orWhereNull('admin_type');
            })
            ->where('is_active', true)
            ->get()
            ->each(fn ($recipient) => $recipient->notify(new SystemNotification(
                'DTR needs final approval',
                'A DTR has been approved by the Branch Head and is waiting for final review.',
                'dtr_pending_system',
                route('admin.dtr.show', $dtr->id)
            )));
    }

    private function notifyFinanceHeads(DTR $dtr): void
    {
        User::where('role', 'finance_head')
            ->where('is_active', true)
            ->get()
            ->each(fn (User $financeHead) => $financeHead->notify(new SystemNotification(
                'DTR ready for Finance Head computation',
                'A DTR and the combined Excel report were submitted by HR for your attendance review and computation.',
                'dtr_pending_finance_head',
                route('admin.dtr.show', $dtr->id)
            )));
    }

    private function notifyBranchReviewers(DTR $dtr): void
    {
        $branchId = $dtr->employeeProfile?->branch_id;

        if (!$branchId) {
            return;
        }

        User::where(function ($query) use ($branchId) {
                $query->where(function ($branchQuery) use ($branchId) {
                    $branchQuery->where('role', 'branch_head')
                        ->where(function ($userQuery) use ($branchId) {
                            $userQuery->where('branch_id', $branchId)
                                ->orWhereHas('profile', fn ($profileQuery) => $profileQuery->where('branch_id', $branchId))
                                ->orWhereHas('assignedBranches', fn ($assignedBranchQuery) => $assignedBranchQuery->whereKey($branchId));
                        });
                })->orWhere(function ($branchQuery) use ($branchId) {
                    $branchQuery->where('role', 'admin')
                        ->where('admin_type', 'branch_admin')
                        ->where(function ($userQuery) use ($branchId) {
                            $userQuery->where('branch_id', $branchId)
                                ->orWhereHas('profile', fn ($profileQuery) => $profileQuery->where('branch_id', $branchId))
                                ->orWhereHas('assignedBranches', fn ($assignedBranchQuery) => $assignedBranchQuery->whereKey($branchId));
                        });
                });
            })
            ->where('is_active', true)
            ->get()
            ->each(fn (User $recipient) => $recipient->notify(new SystemNotification(
                'DTR returned for Branch Head review',
                'A DTR was returned by the System Administrator and needs Branch Head review again.',
                'dtr_returned_branch',
                route('admin.dtr.show', $dtr->id)
            )));
    }

    /**
     * Show all DTRs for a specific employee
     */
    public function employeeDTRs($employeeId)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin() && !$user->isFinanceOfficer()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access');
        }

        $employeeProfile = EmployeeProfile::findOrFail($employeeId);

        if ($user->isFinanceOfficer()) {
            $financeProfile = $user->getFinanceProfile();
            if (!$financeProfile || $employeeProfile->id !== $financeProfile->employee_profile_id) {
                return redirect('/dashboard')->with('error', 'You can only view your own DTR records.');
            }
        }
        
        $dtrs = DTR::where('employee_profile_id', $employeeId)
            ->orderBy('period_start', 'desc')
            ->paginate(20);

        return view('admin.dtr.employee-dtrs', compact('employeeProfile', 'dtrs'));
    }
}
