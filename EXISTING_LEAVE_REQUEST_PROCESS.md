# Existing Leave Request Process - MTCGS-EMS

## Process Objective

The existing leave request process allows employees, finance staff, and branch heads to submit leave requests, validate overlapping dates and available leave balances, obtain branch and Super Admin approval, and update the employee's leave record and balance.

## Process Diagram

```mermaid
flowchart TD
    START[Start]
    A[Open Leave Request Form]
    B{Is User Authorized to Apply}
    C[Enter Leave Type, Start Date, End Date, and Reason]
    D{Is Leave Date Valid}
    E{Does Leave Overlap Pending or Approved Leave}
    F[Count Working Days Excluding Holidays and Suspensions]
    G[Check Available Leave Balance]
    H{Is New Hire, Exhausted, or Over Available Balance}
    I[Set Leave Status: pending]
    J[Set is_absent as Leave Without Pay]
    K[Create Leave Request Record]
    L[Notify Branch Reviewers]

    M[Branch Admin / Branch Head Review]
    N{Branch Decision}
    O[Status: pending_system_admin]
    P[Status: rejected]

    Q[HR / Super Admin Review]
    R{Super Admin Decision}
    S{Is Leave Paid Leave}
    T[Update Used Leave Balance]
    U[Set Leave as Approved]
    V[Set Leave as Rejected]

    W[Update DTR and Payroll Leave Data]
    END1[End]

    START --> A
    A --> B
    B -->|Yes| C
    B -->|No| B1[Access Denied]
    B1 --> END1

    C --> D
    D -->|Yes| E
    D -->|No| D1[Invalid or Past Date]
    D1 --> END1

    E -->|Yes| E1[Overlapping Leave Detected]
    E1 --> END1
    E -->|No| F

    F --> G
    G --> H
    H -->|Yes| J
    H -->|No| I

    J --> K
    I --> K
    K --> L
    L --> M

    M --> N
    N -->|Yes| O
    N -->|No| P
    P --> P1[Record Rejection and Rejection Remark]
    P1 --> END1

    O --> Q
    Q --> R
    R -->|Yes| S
    R -->|No| V
    V --> V1[Record Rejection and Reviewer]
    V1 --> END1

    S -->|Yes| T
    S -->|No| U
    T --> U
    U --> W
    W --> END1
```

## Process Steps

### 1. Open and Validate Leave Request

Authorized applicants include:

- Employees
- Finance Officers
- Finance Heads
- Branch Heads

The applicant enters:

- Leave type
- Start date
- End date
- Reason

### 2. Date and Overlap Validation

The system checks:

- Start date is not in the past
- End date is not earlier than start date
- The leave period does not overlap another leave with `pending`, `pending_system_admin`, or `approved` status
- Working days are calculated excluding holidays and suspensions

If an overlapping request exists, the process ends without creating a new request.

### 3. Leave Balance Validation

The system retrieves or initializes the employee's leave balance and checks:

- Sick leave
- Vacation leave
- Emergency leave
- Birthday leave
- Maternity leave
- Paternity leave
- Service Incentive Leave

The request can still be submitted when available credits are insufficient.

If the employee is a new hire or has insufficient leave credits, the leave is marked as **leave without pay** using `is_absent = true`.

### 4. Leave Request Submission

If validation succeeds, the system creates a `leave_requests` record with:

- Employee and employee profile
- Leave type
- Start and end dates
- Total working days
- Reason
- Initial status: `pending`
- Paid or unpaid indicator

Branch reviewers are notified after submission.

### 5. Branch Admin / Branch Head Review

The Branch Admin or Branch Head can:

- Approve and forward the request to the Super Admin
- Reject the request

If approved:

- Status changes to `pending_system_admin`
- `branch_approved_by` is recorded
- `branch_approved_at` is recorded

If rejected:

- Status changes to `rejected`
- Rejection reason is recorded
- Process ends

Branch Heads cannot approve their own branch-head leave requests. Those requests require System Administrator approval.

### 6. HR / Super Admin Final Review

The Super Admin reviews requests with:

- `pending`
- `pending_system_admin`

If approved:

- Status changes to `approved`
- `approved_at` is recorded
- `system_admin_approved_by` is recorded
- `system_admin_approved_at` is recorded

If rejected:

- Status changes to `rejected`
- Rejection information is recorded
- Process ends

### 7. Leave Balance Update

If approved paid leave is granted, the system increases the corresponding `leave_balances` field:

- Sick leave used
- Vacation leave used
- Emergency leave used
- Birthday leave used
- Maternity leave used
- Paternity leave used
- Service Incentive Leave used

The used balance is not increased for:

- New-hire leave
- Leave marked as leave without pay

### 8. DTR and Payroll Integration

Approved leave is used by DTR calculations as:

- Paid leave
- Leave without pay

This information affects:

- Working-day totals
- Absence records
- Payroll deductions

## Leave Status Flow

```text
pending
  |
  +--> Branch Admin Approves --> pending_system_admin
  |                                      |
  |                                      +--> Super Admin Approves --> approved
  |                                      |
  |                                      +--> Super Admin Rejects --> rejected --> End
  |
  +--> Branch Admin Rejects --> rejected --> End

approved
  |
  +--> Update Leave Balance
  |
  +--> Reflected in DTR and Payroll

rejected
  |
  +--> End
```

## Data Used

| Data Store | Information |
|---|---|
| Leave Requests | Employee, leave type, dates, working days, reason, status, paid/unpaid flag, approvers |
| Leave Balances | Available and used leave credits per employee and year |
| Calendar Events | Holidays and suspensions used in working-day calculation |
| Employee Profiles | Employment status, date hired, branch, and identity |
| DTR Records | Approved leave used in attendance and total calculations |
| Payroll Records | Leave without pay or paid leave deductions/status |

## Roles and Responsibilities

| Role | Responsibility |
|---|---|
| Employee | Submit and monitor leave requests |
| Finance Officer / Finance Head | Submit leave for own employee profile where applicable |
| Branch Admin / Branch Head | Review leave for assigned branch |
| HR / Super Admin | Perform final approval or rejection |
| Payroll / DTR System | Apply approved leave in calculations |

## Notification Points

- Leave request submitted
- Branch approval forwarding request to HR/Super Admin
- Leave approved
- Leave rejected
- Leave balance updated
- Leave status reflected in DTR/payroll
