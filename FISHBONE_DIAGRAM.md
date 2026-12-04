# Fishbone Diagram - MTCGS-EMS

## Problem Statement

**Inefficient Employee Attendance, Payroll, and Administrative Processing**

```mermaid
flowchart LR
    P[People]
    PR[Process]
    T[Technology]
    D[Data]
    EN[Environment]
    PO[Policy]

    C1[Inaccurate employee data entry]
    C2[Delay in approval and verification]
    C3[Manual attendance monitoring]
    C4[Limited technical knowledge]

    C5[Long DTR approval workflow]
    C6[Unclear multi-level cash advance approval]
    C7[Payroll corrections returned repeatedly]
    C8[Leave or DTR submissions completed late]

    C9[Fingerprint recognition failure]
    C10[Biometric device or network failure]
    C11[Inaccurate MAC, GPS, or Wi-Fi validation]
    C12[System or email service downtime]

    C13[Duplicate or incomplete employee records]
    C14[Inconsistent attendance logs]
    C15[Stale DTR or payroll values]
    C16[Incorrect deductions or leave balances]

    C17[Weak network in some branches]
    C18[Branch or device location restrictions]
    C19[Hardware availability limitations]
    C20[Power interruption]

    C21[Inconsistent approval rules]
    C22[Delayed account verification policy]
    C23[Incomplete documentation or audit trail]
    C24[Unclear authority and role permissions]

    PROBLEM[INEFFICIENT EMPLOYEE ATTENDANCE,<br/>PAYROLL, AND ADMINISTRATIVE PROCESSING]

    P --> C1
    P --> C2
    P --> C3
    P --> C4

    PR --> C5
    PR --> C6
    PR --> C7
    PR --> C8

    T --> C9
    T --> C10
    T --> C11
    T --> C12

    D --> C13
    D --> C14
    D --> C15
    D --> C16

    EN --> C17
    EN --> C18
    EN --> C19
    EN --> C20

    PO --> C21
    PO --> C22
    PO --> C23
    PO --> C24

    C1 --> PROBLEM
    C2 --> PROBLEM
    C3 --> PROBLEM
    C4 --> PROBLEM
    C5 --> PROBLEM
    C6 --> PROBLEM
    C7 --> PROBLEM
    C8 --> PROBLEM
    C9 --> PROBLEM
    C10 --> PROBLEM
    C11 --> PROBLEM
    C12 --> PROBLEM
    C13 --> PROBLEM
    C14 --> PROBLEM
    C15 --> PROBLEM
    C16 --> PROBLEM
    C17 --> PROBLEM
    C18 --> PROBLEM
    C19 --> PROBLEM
    C20 --> PROBLEM
    C21 --> PROBLEM
    C22 --> PROBLEM
    C23 --> PROBLEM
    C24 --> PROBLEM
```

## Cause Categories

### People

- Human errors in employee and attendance data entry
- Delays in verification and approval
- Dependence on manual attendance monitoring
- Limited knowledge of system and biometric processes

### Process

- Long DTR approval stages
- Complex cash advance and cash charge workflows
- Payroll returns and repeated corrections
- Late leave or DTR submission

### Technology

- Fingerprint recognition or device registration failure
- Scanner, network, or email service interruption
- MAC, GPS, or Wi-Fi validation problems
- Incorrect or unavailable system data synchronization

### Data

- Duplicate or incomplete employee records
- Attendance logs with incomplete AM/PM/break records
- Stale DTR or payroll calculations
- Incorrect deductions, leave balances, or employee status

### Environment

- Weak network connectivity in branches
- Biometric device location restrictions
- Limited device or backup hardware availability
- Power interruption

### Policy

- Unclear or inconsistent approval rules
- Delayed account verification
- Weak audit trail or documentation
- Unclear role and branch authority

## Proposed Solutions

| Cause Category | Proposed Solution |
|---|---|
| People | Training, clear responsibility assignments, and approval reminders |
| Process | Standardize DTR, leave, payroll, and cash workflows |
| Technology | Device health monitoring, secure credentials, backup network, and email retry |
| Data | Validation rules, duplicate checks, and authoritative recalculation from attendance logs |
| Environment | Branch network and power backup; tested location settings |
| Policy | Role-based permissions, documented approval stages, and audit logging |

## Main Goal

The MTCGS-EMS should reduce delays and data errors by providing secure biometric attendance, standardized approvals, accurate DTR and payroll computation, and centralized employee records.
