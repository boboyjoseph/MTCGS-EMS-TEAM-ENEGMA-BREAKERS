# Existing Cash Advance Process - MTCGS-EMS

## Process Objective

The existing cash advance process allows eligible employees, finance officers, and branch admins to submit a cash advance request, route it through branch and finance approval stages, and deduct approved installments through payroll.

## Process Diagram

```mermaid
flowchart TD
    START[Start]
    A[User Opens Cash Advance Form]
    B{Is User Authorized and Eligible}
    C[Enter Requested Amount and Purpose]
    D{Is Account Active and Employment Valid}
    E{Is Requested Amount within Available Limit}
    F{Determine Applicant Type}

    G[Set Initial Status: pending_fo]
    H[Set Initial Status: pending_bh]
    I[Set Initial Status: pending_hr]

    J[Create Cash Advance Application]
    K[Status: pending_fo - Finance Officer Review]
    L[Status: pending_bh - Branch Admin Review]
    M[Status: pending_hr - HR/Super Admin Review]
    N[Status: pending_fh - Finance Head Review]

    O{FO Decision}
    P{BH Decision}
    Q{HR/Super Admin Decision}
    R{Finance Head Decision}

    S[Set Status: approved]
    T[Set Status: rejected]
    U[Record Approved Amount and 2 Installments]
    V[Available for Payroll Deduction]
    W[Compute Payroll Deduction]
    X[Update Deducted Installments]
    Y[Update Application Status or Completion]
    END1[End]

    START --> A
    A --> B
    B -->|Yes| C
    B -->|No| B1[Access Denied]
    B1 --> END1

    C --> D
    D -->|Yes| E
    D -->|No| D1[Inactive or Ineligible Employee]
    D1 --> END1

    E -->|Yes| F
    E -->|No| E1[Available Limit Exceeded]
    E1 --> END1

    F -->|Employee| G
    F -->|Finance Officer| H
    F -->|Branch Admin| I

    G --> J
    H --> J
    I --> J

    J --> K
    J --> L
    J --> M

    K --> O
    O -->|Yes| L
    O -->|No| T

    L --> P
    P -->|Yes| M
    P -->|No| T

    M --> Q
    Q -->|Yes| N
    Q -->|No| T

    N --> R
    R -->|Yes| U
    R -->|No| T

    U --> S
    S --> V
    V --> W
    W --> X
    X --> Y
    Y --> END1

    T --> T1[Record Rejection Reason and Reviewer]
    T1 --> END1
```

## Process Steps

### 1. Application Request

Authorized applicants include:

- Employees
- Finance Officers
- Branch Admin applicants

The applicant must provide:

- Requested amount
- Purpose

The request amount is limited to:

- Minimum: ₱1
- Maximum: ₱1,000

### 2. Eligibility Validation

The system validates:

- Account authorization
- Eligibility based on employment status
- Active account status
- Existing approved or deducting cash advances
- Maximum remaining available balance

The maximum active cash advance balance is ₱1,000.

Available balance is calculated as:

$$
Available\ Balance = 1000 - Remaining\ Active\ Cash\ Advance
$$

### 3. Initial Approval Route

| Applicant | Initial Status |
|---|---|
| Employee | `pending_fo` |
| Finance Officer | `pending_bh` |
| Branch Admin | `pending_hr` |

The application is divided into two installments by default.

### 4. Finance Officer Review

For employee applications, the Finance Officer reviews the request.

- **Yes / Approve:** Status changes to `pending_bh`
- **No / Reject:** Status changes to `rejected`; process ends

### 5. Branch Admin / Branch Head Review

The Branch Admin reviews applications from the Finance Officer or Employee path.

- **Yes / Approve:** Status changes to `pending_hr`
- **No / Reject:** Status changes to `rejected`; process ends

### 6. HR / Super Admin Review

The Super Admin / HR reviews the application.

- **Yes / Approve:** Status changes to `pending_fh`
- **No / Reject:** Status changes to `rejected`; process ends

### 7. Finance Head Final Approval

The Finance Head performs the final approval.

- **Yes / Approve:** Approved amount and two installments are recorded; status becomes `approved`
- **No / Reject:** Status becomes `rejected`; process ends

## Payroll Deduction Process

The approved cash advance becomes eligible for payroll deduction when:

- Status is `approved` or `deducting`
- Deducted installments are less than total installments
- Finance Head approval occurred before the payroll cutoff

The payroll calculation:

- Deducts the installment amount
- Records the deduction in the payroll entry
- Updates `deducted_installments`
- Starts deduction tracking
- Marks completed applications after final installment

## Cash Advance Status Flow

```text
pending_fo
  |
  +--> Approved --> pending_bh
  |
  +--> Rejected --> End

pending_bh
  |
  +--> Approved --> pending_hr
  |
  +--> Rejected --> End

pending_hr
  |
  +--> Approved --> pending_fh
  |
  +--> Rejected --> End

pending_fh
  |
  +--> Approved --> approved --> payroll deduction --> completed
  |
  +--> Rejected --> End
```

## Data Used

| Data Store | Information |
|---|---|
| Cash Advance Applications | Requested amount, approved amount, purpose, installment data, status, reviewer fields |
| Employee Profiles | Employment status, date hired, branch, salary profile |
| Payroll Periods | Cutoff dates and payroll approval status |
| Payroll Entries | Cash advance deduction amount and installment tracking |
| Notifications | Application submission, approval, rejection, and payroll availability |

## Roles and Responsibilities

| Role | Responsibility |
|---|---|
| Employee | Submit and monitor own cash advance |
| Finance Officer | Perform first-level review for employee applications |
| Branch Admin / Branch Head | Perform branch-level review |
| HR / Super Admin | Perform system-level review |
| Finance Head | Perform final approval |
| Payroll System | Compute and record approved installment deductions |

## Notification Points

- Request submitted
- Finance Officer approved/rejected
- Branch Admin approved/rejected
- HR/Super Admin approved/rejected
- Finance Head approved/rejected
- Cash advance available for payroll deduction
