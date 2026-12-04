# DFD Level 1 - Manage Cash Advances and Charges

## Process 5.0: Manage Cash Advances and Charges

This DFD decomposes cash advance applications and cash charge management for MTCGS-EMS.

```mermaid
flowchart LR
    EMP[Employee]
    BA[Branch Admin / Branch Head]
    FO[Finance Officer]
    HR[HR / Super Administrator]
    FH[Finance Head]
    SA[Super Administrator]

    P51((5.1<br/>Validate Eligibility<br/>and Balance))
    P52((5.2<br/>Submit Cash<br/>Advance Request))
    P53((5.3<br/>Review Cash<br/>Advance Workflow))
    P54((5.4<br/>Create and Review<br/>Cash Charge))
    P55((5.5<br/>Update Cash<br/>Charge Balance))
    P56((5.6<br/>Apply Payroll<br/>Deductions))
    P57((5.7<br/>Send Status<br/>Notification))

    D1[(D1 Employee and<br/>User Records)]
    D2[(D2 Cash Advance<br/>Applications)]
    D3[(D3 Leave and Cash<br/>Charge Balances)]
    D4[(D4 Cash Charge<br/>Records)]
    D5[(D5 Payroll Period<br/>and Entry Records)]
    D6[(D6 Notification<br/>Records)]

    EMP -->|Cash advance request, amount, and purpose| P51
    EMP -->|View application status or history| P53
    FO -->|Cash advance review decision| P53
    BA -->|Cash advance review decision| P53
    HR -->|HR cash advance approval| P53
    FH -->|Final cash advance approval| P53

    P51 <-->|Employee eligibility and active status| D1
    P51 <-->|Approved and deducting balances| D2
    P51 <-->|Maximum advance and available balance| D1
    P51 -->|Eligible request amount| P52
    P51 -->|Eligibility or balance error| EMP

    P52 <-->|Employee profile and branch| D1
    P52 -->|Cash advance application| D2
    P52 -->|Pending-FO, pending-BH, or pending-HR status| P53

    P53 <-->|Application status and reviewer fields| D2
    P53 -->|Approved cash advance| D2
    P53 -->|Rejected or returned application| D2
    P53 -->|Review status| P57

    BA -->|Cash charge information and evidence| P54
    FO -->|Cash charge balance or employee charge request| P54
    SA -->|Approve, reject, archive, or restore charge| P54
    P54 <-->|Employee and branch data| D1
    P54 -->|Cash charge request or status| D4
    P54 -->|Charge approval status| P57

    BA -->|Requested charge balance update| P55
    FO -->|Requested charge balance update| P55
    SA -->|Approve and set charge balance| P55
    P55 <-->|Employee charge balance| D3
    P55 <-->|Cash charge records| D4
    P55 -->|Updated balance and installment| D3

    P56 <-->|Approved and deducting cash advances| D2
    P56 <-->|Approved cash charges| D4
    P56 <-->|Payroll period and cutoff| D5
    P56 -->|Cash advance deduction| D5
    P56 -->|Cash charge deduction| D5
    P56 -->|Updated deducted-installment count| D2
    P56 -->|Updated charge used balance| D3

    P57 <-->|Recipient and notification status| D6
    P57 <-->|User and employee account data| D1
    P57 -->|Database notification| EMP
    P57 -->|Review or approval notification| BA
    P57 -->|Review or approval notification| FO
    P57 -->|Approval notification| HR
    P57 -->|Final approval notification| FH
    P57 -->|Charge and balance notification| SA

    P53 -->|Approved application for payroll| P56
    P54 -->|Approved charge for payroll| P56
    P55 -->|Updated charge balance| P56

    P52 -->|Application submitted| P57
    P53 -->|Advance status changed| P57
    P54 -->|Charge status changed| P57
    P55 -->|Balance changed| P57
    P56 -->|Payroll deduction completed| P57
```

## Subprocess Details

| Process | Description | Input | Output |
|---|---|---|---|
| 5.1 Validate Eligibility and Balance | Checks employment status, active account, available application limit, and existing advances. | Employee profile, account status, existing advances | Eligibility result and available balance |
| 5.2 Submit Cash Advance Request | Creates a new cash advance application with amount, purpose, and installments. | Approved request amount and purpose | Cash advance application |
| 5.3 Review Cash Advance Workflow | Moves the application through FO, Branch Admin, HR, and Finance Head approval stages. | Review decision and reason | Approved, rejected, or pending application |
| 5.4 Create and Review Cash Charge | Creates a cash charge and manages branch approval, Super Admin approval, archive, and restore. | Employee, amount, reason, evidence, decision | Approved/rejected/archived cash charge |
| 5.5 Update Cash Charge Balance | Updates cash charge total and installment-per-cutoff values. | Charge or balance update request | Updated charge balance |
| 5.6 Apply Payroll Deductions | Includes approved advances and charges in payroll cutoff calculations. | Approved applications, payroll period | Payroll deductions and remaining balances |
| 5.7 Send Status Notification | Sends database/system notifications about application and charge status. | Status change event | Notification for the responsible actor |

## Cash Advance Workflow

Employee / Finance Officer / Branch Admin application:

```text
Employee / Finance Officer / Branch Admin
                    |
                    v
           Pending Finance Officer
                    |
                    v
           Pending Branch Admin
                    |
                    v
             Pending HR / Super Admin
                    |
                    v
            Pending Finance Head
                    |
                    v
            Approved or Rejected
```

Branch Admin applications start at the HR/Super Admin stage. This is modeled according to the existing route and controller logic.

## Cash Charge Workflow

```text
Branch Admin or Finance Officer creates/requests charge
                    |
                    v
         Pending Branch Admin / Pending
                    |
                    v
       Pending Super Admin / Approved or Rejected
                    |
                    v
       Approved Charge included in payroll deductions
                    |
                    v
         Archive or Restore by Super Admin
```

## Data Stores

| Data Store | Description |
|---|---|
| D1 Employee and User Records | Employee profile, branch, account status, and eligibility data |
| D2 Cash Advance Applications | Requested amount, approved amount, installments, deductions, and approval status |
| D3 Leave and Cash Charge Balances | Cash charge total and installment/balance tracking |
| D4 Cash Charge Records | Charge amount, reason, evidence, status, requester, and approver |
| D5 Payroll Period and Entry Records | Payroll cutoff data and advance/charge deductions |
| D6 Notification Records | Database notifications for application and charge status changes |

## Notification Sources

- Cash advance application submitted
- Approved or rejected by Finance Officer
- Approved or rejected by Branch Admin
- Approved or rejected by HR/Super Admin
- Approved or rejected by Finance Head
- Cash charge created or submitted
- Cash charge approved or rejected
- Cash charge balance updated
- Payroll deduction completed
