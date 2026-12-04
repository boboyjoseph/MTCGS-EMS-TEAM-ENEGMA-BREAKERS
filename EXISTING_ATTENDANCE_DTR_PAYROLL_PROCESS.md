# Existing Attendance, DTR, and Payroll Process - MTCGS-EMS

## Process Objective

The existing process records employee attendance through the biometric device, generates and approves the Daily Time Record (DTR), creates payroll entries from approved DTRs, processes payroll, and submits payslips to employees.

## Process Diagram

```mermaid
flowchart TD
    START[Start]
    A[Biometric Device Captures Attendance]
    B{Is Device Registered and Active}
    C{Is Fingerprint Recognized}
    D{Does Employee Match Device Branch}
    E[Determine AM/PM Clock Action]
    F{Is Attendance Action Valid and Not Duplicate}
    G[Save Attendance Log and Metadata]
    H[Calculate Late, Overtime, and Status]
    I[Generate or Update DTR for Current Period]

    J[Collect Attendance, Leave, Holiday, and Shift Data]
    K[Calculate DTR Totals]
    L{Does Employee Request Attendance Correction}
    M[Submit Attendance Correction Request]
    N{Branch/Super Admin Correction Decision}
    O[Apply Corrected Attendance]
    P[Recalculate DTR]

    Q[Employee Reviews DTR]
    R{Is E-Signature Saved}
    S[Submit DTR for Approval]
    T[Branch Head / Branch Admin Review]
    U{Branch Decision}
    V[Forward DTR to HR/Super Admin]
    W[HR/Super Admin Review]
    X{HR/Super Admin Decision}
    Y[Forward DTR to Finance Head]
    Z[Finance Head Computes DTR]
    AA{DTR Computation and Approval Valid}
    AB[Status: approved DTR]

    AC{Create Payroll Period from Approved DTR}
    AD[Create Payroll Entries]
    AE[Compute Gross Pay and Deductions]
    AF[Include Leave, Cash Advance, Cash Charge, SSS, PhilHealth, Pag-IBIG, and Tax]
    AG[Finance Head Reviews Payroll]
    AH{Is Payroll Approved}
    AI[Submit Payroll to HR]
    AJ[HR Reviews Payroll]
    AK{HR Decision}
    AL[Submit Payroll to Branch Head]
    AM[Branch Head Approves Payroll]
    AN{Branch Approval Decision}
    AO[Submit Payroll to Finance]
    AP[Generate and Submit Payslip]

    REJECTDTR[Status: rejected DTR]
    CORRECT[Return to Employee or Reviewer for Correction]
    REJECTPAY[Status: rejected or returned Payroll]
    END1[End]

    START --> A
    A --> B
    B -->|Yes| C
    B -->|No| END1

    C -->|Yes| D
    C -->|No| END1

    D -->|Yes| E
    D -->|No| END1

    E --> F
    F -->|Yes| G
    F -->|No| END1

    G --> H
    H --> I
    I --> J
    J --> K

    K --> L
    L -->|Yes| M
    L -->|No| Q

    M --> N
    N -->|Yes| O
    N -->|No| CORRECT
    O --> P
    P --> Q

    Q --> R
    R -->|Yes| S
    R -->|No| R1[Require E-Signature]
    R1 --> END1

    S --> T
    T --> U
    U -->|Yes| V
    U -->|No| REJECTDTR

    V --> W
    W --> X
    X -->|Yes| Y
    X -->|No| REJECTDTR

    Y --> Z
    Z --> AA
    AA -->|Yes| AB
    AA -->|No| CORRECT

    REJECTDTR --> CORRECT
    CORRECT --> Q

    AB --> AC
    AC -->|Yes| AD
    AC -->|No| END1

    AD --> AE
    AE --> AF
    AF --> AG
    AG --> AH
    AH -->|Yes| AI
    AH -->|No| REJECTPAY

    AI --> AJ
    AJ --> AK
    AK -->|Yes| AL
    AK -->|No| REJECTPAY

    AL --> AM
    AM --> AN
    AN -->|Yes| AO
    AN -->|No| REJECTPAY

    AO --> AP
    AP --> END1

    REJECTPAY --> CORRECT
    CORRECT --> AG
```

## Process Steps

### 1. Record Biometric Attendance

The attendance process begins when the biometric scanner sends:

- Fingerprint data
- Device serial number
- MAC address
- Optional Wi-Fi/laptop/GPS metadata
- Attendance timestamp

The system validates:

- Registered and active device
- Device credential
- Fingerprint match
- Employee branch
- Location and timestamp
- Duplicate attendance action

If valid, it determines:

- AM IN
- AM OUT
- PM IN
- PM OUT
- Break actions

The attendance log stores attendance date, times, status, late/overtime values, device identity, verification method, and location metadata.

### 2. Generate DTR

After attendance is recorded, the system generates or updates the employee DTR for the current period.

The DTR calculation uses:

- Attendance logs
- Approved paid leave
- Leave without pay
- Holiday and suspension records
- Employee shift and work hours
- Date hired
- Corrected attendance, if approved

The DTR totals include:

- Total work hours
- Present days
- Absent days
- Paid leave days
- Leave without pay days
- Late minutes
- Early-out minutes
- Overtime hours
- Half-day and suspension totals

### 3. Attendance Correction

An employee may request correction when attendance is missing, late, early-out, or half-day.

The adjustment is routed to:

- Branch Head / Branch Admin
- Super Admin, if required

If approved, corrected time fields are applied and the DTR is recalculated.

If rejected, the employee or attendance record remains pending for correction or may continue to the normal DTR process.

### 4. Submit DTR

The employee must save an electronic signature before submission.

A DTR can be submitted only when its status is:

- `draft`
- `rejected`

Submission changes the DTR status to:

- `submitted`

### 5. DTR Approval Workflow

#### Branch Head / Branch Admin

The Branch Head reviews DTR records from the assigned branch.

- **Yes / Approve:** Forward to HR/Super Admin
- **No / Reject:** Status becomes `rejected`

#### HR / Super Admin

The Super Admin reviews pending DTR records.

- **Yes / Approve:** Forward to Finance Head
- **No / Reject:** Status becomes `rejected`

#### Finance Head

The Finance Head:

- Recalculates DTR totals
- Reviews the DTR
- Approves or computes it for payroll

An approved DTR is ready to generate payroll entries.

## DTR Status Flow

```text
draft
  |
  +--> Employee submits --> submitted
                              |
                              +--> Branch Head approves --> pending_system_admin
                              |                                    |
                              |                                    +--> HR approves --> pending_finance_head
                              |                                    |
                              |                                    +--> HR rejects --> rejected
                              |
                              +--> Branch rejects --> rejected

pending_finance_head
  |
  +--> Finance Head computes --> approved
  |
  +--> Finance Head returns --> correction/submission cycle

rejected
  |
  +--> Employee corrections/resubmission --> draft/submitted
```

### 6. Payroll Period Creation

The Finance Officer or authorized payroll user creates a payroll period using approved DTR records.

For each approved DTR, the system creates a payroll entry containing:

- Employee profile
- Branch
- DTR
- Payroll period
- Basic pay
- Gross pay
- Deductions
- Net pay

### 7. Payroll Computation

Payroll calculation includes:

- Basic salary/hourly rate
- Attendance totals
- Late deduction
- Early-out deduction
- Absent and leave-without-pay deduction
- Overtime or holiday amounts
- SSS
- PhilHealth
- Pag-IBIG
- Withholding tax
- Cash advance deduction
- Cash charge deduction
- Additional deductions

### 8. Payroll Approval Workflow

The payroll process generally follows:

```text
Finance Head creates/completes payroll
           |
           v
Payroll submitted to HR/Super Admin
           |
           v
HR submits payroll to Branch Head
           |
           v
Branch Head approves payroll
           |
           v
Payroll submitted to Finance
           |
           v
Approved payroll/payslip submitted to employee
```

A payroll period or selected payroll entry may be returned for correction.

Correction stages include:

- Branch Head correction review
- HR correction review
- Finance Head correction

### 9. Payslip Delivery

After approval and submission requirements are satisfied:

- The payslip is generated
- The employee receives the submitted payslip
- Email or system notification may be sent
- The employee can view or download the payslip

## Data Used

| Data Store | Information |
|---|---|
| Attendance Logs | Clock times, status, late/overtime, device, location, verification, correction |
| DTR Records | Period, work totals, leave totals, status, approval, signature state |
| Leave Records | Paid leave and leave without pay used in DTR |
| Payroll Periods | Period dates, approval stages, statuses, reviewer fields |
| Payroll Entries | Gross pay, deductions, net pay, DTR, employee, and charge links |
| Notifications | Attendance, DTR, payroll, correction, and payslip notifications |

## Roles and Responsibilities

| Role | Responsibility |
|---|---|
| Employee | Attendance, attendance correction request, DTR submission, payslip view |
| Branch Head | Attendance/DTR review and payroll approval |
| HR / Super Admin | DTR review, payroll submission, and leave/account administration |
| Finance Officer | DTR/payroll processing and deductions |
| Finance Head | DTR computation, payroll approval, and final correction review |
| Biometric Device | Sends fingerprint and attendance transactions |

## Notification Points

- Attendance recorded
- Attendance correction approved/rejected
- DTR submitted
- DTR approved/rejected/computed
- DTR or payroll returned for correction
- Payroll submitted for HR/branch/finance review
- Payslip submitted to employee
