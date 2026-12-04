# Existing Cash Charge Process - MTCGS-EMS

## Process Objective

The existing cash charge process allows an authorized user to add an employee charge, obtain branch and Super Admin approval, update the employee cash charge balance, and deduct the approved charge through payroll.

## Process Diagram

```mermaid
flowchart TD
    A[Authorized User<br/>Super Admin, Branch Admin, Finance Head, or Branch Head]
    B[Enter Employee, Amount, Reason, and Evidence]
    C{Validate Employee and Branch Scope}
    D[Determine Initial Status]
    E[Create Cash Charge Record]

    F[Branch Admin Review]
    G{Branch Decision}
    H[Status: pending_super_admin]
    I[Status: rejected]

    J[Super Admin Final Review]
    K{Super Admin Decision}
    L[Status: approved]
    M[Status: rejected]

    N[Update Leave/Cash Charge Balance]
    O[Approved Charge Available for Payroll]
    P[Compute Payroll Deduction]
    Q[Deduct from Total Deductions and Net Pay]
    R[Update Payroll Entry and Remaining Balance]
    S[End]

    A --> B
    B --> C
    C -->|Yes| D
    C -->|No| Z[Reject Request]
    Z --> SZ[End]
    D --> E

    E --> F
    F --> G
    G -->|Yes| H
    G -->|No| I
    I --> SI[End]

    H --> J
    J --> K
    K -->|Yes| L
    K -->|No| M
    M --> SM[End]

    L --> N
    N --> O
    O --> P
    P --> Q
    Q --> R
    R --> S
```

## Process Steps

### 1. Request Creation

An authorized user creates a cash charge by providing:

- Employee
- Charge amount
- Reason
- Optional evidence image

Authorized users include:

- Super Administrator
- Branch Admin / Branch Head
- Finance Head
- Branch Head account type

The evidence is stored in local storage, and the employee and charge branch are determined from the employee or the user's branch profile.

### 2. Branch Validation

For branch-scoped users, the employee must belong to the same branch assigned to the requester.

The system rejects the request if:

- The employee is outside the user's branch scope
- The user is not authorized
- The amount is outside the allowed range
- The reason is missing or invalid
- The evidence file is invalid

### 3. Initial Status

| Requester | Initial Status |
|---|---|
| Super Admin | `pending_super_admin` |
| Branch Admin / Branch Head / Finance Head | `pending` or `pending_branch_admin` |

### 4. Branch Review

The Branch Admin reviews the request and can:

- Approve and forward it to the Super Admin
- Reject the request

When approved at the branch level:

- Status changes to `pending_super_admin`
- Branch reviewer is stored
- Branch review date is recorded

### 5. Super Admin Final Approval

The Super Admin reviews requests with status `pending_super_admin`.

When approved:

- Status changes to `approved`
- Super Admin approver is stored
- Approval date is recorded
- Employee cash charge balance is set in `leave_balances.cash_charge_total`

When rejected:

- Status changes to `rejected`
- Reviewer and review date are stored
- Optional rejection reason is retained

### 6. Payroll Deduction

The payroll computation selects the latest approved cash charge for the employee.

The deduction is calculated using:

- Charge total amount
- `installment_per_cutoff`, if configured
- Previous approved payroll deductions for the charge
- Remaining balance

If no installment value is set, the existing process divides the charge amount by 2.

The payroll entry stores:

- `cash_charge_id`
- `cash_charge_deduction`
- Total deductions
- Net pay

## Cash Charge Status Flow

```text
pending
  |
  +--> approved by Branch Admin
  |         |
  |         v
  |  pending_super_admin
  |         |
  |         +--> approved
  |         |
  |         +--> rejected
  |
  +--> rejected by Branch Admin

pending_super_admin
  |
  +--> approved
  |
  +--> rejected

approved
  |
  +--> included in payroll deductions
  |
  +--> archived

archived
  |
  +--> restored to previous status
```

## Data Used

| Data Store | Information |
|---|---|
| Cash Charge Record | Employee, branch, amount, reason, evidence, requester, approver, status, approval date |
| Leave Balance | Cash charge total and cash charge used balance |
| Payroll Entry | Cash charge ID and deducted amount |
| Payroll Period | Payroll cutoff and approval stage used to count previous deductions |

## Existing Roles and Responsibilities

| Role | Responsibility |
|---|---|
| Super Admin | Creates and finally approves/rejects charges; may archive or restore charges |
| Branch Admin / Branch Head | Creates charges for the branch and performs branch-level review |
| Finance Head | Creates charges within the assigned branch scope |
| Employee | Views applicable charge status/evidence, subject to authorization |
| Payroll System | Computes and records installment deductions during approved payroll |

## Related Process Controls

- Branch scope restriction
- User authorization check
- Amount range validation
- Evidence file validation
- Reviewer and approval date tracking
- Approved-status check before payroll deduction
- Deduction limit based on remaining charge balance
- Payroll period approval and correction checks
