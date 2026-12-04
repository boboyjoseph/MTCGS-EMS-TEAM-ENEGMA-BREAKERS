# DFD Level 1 - Manage DTR and Corrections

## Process 3.0: Manage DTR and Corrections

This DFD decomposes DTR generation, attendance correction requests, DTR approval, recomputation, and payroll handoff.

```mermaid
flowchart LR
    EMP[Employee]
    BA[Branch Admin / Branch Head]
    HR[HR / Super Administrator]
    FO[Finance Officer]
    FH[Finance Head]
    BIO[Biometric Device]

    P31((3.1<br/>Collect Attendance<br/>and Period Data))
    P32((3.2<br/>Request and Approve<br/>Attendance Correction))
    P33((3.3<br/>Generate DTR<br/>and Calculate Totals))
    P34((3.4<br/>Submit and Review<br/>DTR))
    P35((3.5<br/>Return or Correct<br/>DTR))
    P36((3.6<br/>Approve and Compute<br/>DTR))
    P37((3.7<br/>Generate DTR Reports<br/>and Handoff Payroll))
    P38((3.8<br/>Send DTR Status<br/>Notifications))

    D1[(D1 Employee and<br/>Branch Records)]
    D2[(D2 Attendance<br/>Records)]
    D3[(D3 Leave Request<br/>Records)]
    D4[(D4 Calendar and<br/>Working-Day Records)]
    D5[(D5 DTR Records)]
    D6[(D6 Payroll and<br/>Correction Records)]
    D7[(D7 Notification<br/>Records)]

    EMP -->|View DTR and attendance correction request| P31
    BIO -->|Attendance clock-in/out records| P31
    P31 <-->|Employee and branch data| D1
    P31 <-->|Attendance logs| D2
    P31 <-->|Approved leave records| D3
    P31 <-->|Holidays and suspensions| D4
    P31 -->|Period attendance dataset| P33

    EMP -->|Adjustment details and reason| P32
    BA -->|Approve or reject branch correction| P32
    HR -->|Approve or reject system correction| P32
    P32 <-->|Attendance log and override status| D2
    P32 -->|Corrected attendance time/status| D2
    P32 -->|Pending branch/system correction| D2
    P32 -->|Correction status| P38

    P33 <-->|Employee profile, shift, and branch| D1
    P33 <-->|Approved and corrected attendance| D2
    P33 <-->|Approved leave data| D3
    P33 <-->|Working, holiday, and suspension data| D4
    P33 -->|DTR totals and breakdown| D5

    EMP -->|Submit DTR and E-signature| P34
    P34 <-->|DTR status and totals| D5
    P34 -->|Submitted DTR| D5
    P34 -->|Pending branch review| BA
    P34 -->|DTR submission status| P38

    BA -->|Approve or return DTR| P34
    HR -->|Approve or return DTR| P34
    FO -->|Review DTR for payroll scope| P34

    P34 -->|Branch-approved DTR| HR
    P34 -->|System-approved DTR| FH
    P34 -->|Rejected or returned DTR| P35

    BA -->|Return correction reason| P35
    HR -->|Return correction reason| P35
    FH -->|Return correction for computation| P35
    P35 <-->|DTR status and correction reason| D5
    P35 <-->|Payroll correction stage| D6
    P35 -->|Returned DTR or payroll entry| D5
    P35 -->|Correction notification| P38

    FH -->|Finance DTR computation| P36
    P36 <-->|Approved DTR and attendance totals| D5
    P36 -->|Calculated DTR totals| D5
    P36 -->|Approved DTR for payroll| D6
    P36 -->|Finance computation status| P38

    EMP -->|Request DTR PDF or Excel| P37
    BA -->|Request combined submitted-DTR report| P37
    HR -->|Request DTR export or summary| P37
    FO -->|View approved DTR for payroll| P37
    P37 <-->|DTR, attendance, leave, and employee data| D5
    P37 <-->|Payroll entry and period data| D6
    P37 -->|Individual DTR PDF/Excel| EMP
    P37 -->|Combined submitted DTR Excel| BA
    P37 -->|DTR summary and payroll handoff| FO

    P38 <-->|Recipient and notification status| D7
    P38 <-->|Employee and reviewer account data| D1
    P38 -->|DTR submitted/approved/rejected notification| EMP
    P38 -->|Pending DTR notification| BA
    P38 -->|Pending DTR notification| HR
    P38 -->|Pending DTR notification| FH

    P32 -->|Corrected attendance data| P33
    P33 -->|Generated DTR| P34
    P34 -->|Approved DTR| P36
    P35 -->|Corrected DTR re-submission| P33
    P36 -->|Ready for payroll| P37
```

## Subprocess Details

| Process | Description | Input | Output |
|---|---|---|---|
| 3.1 Collect Attendance and Period Data | Retrieves attendance logs, employee profile, shift, branch, leave, holidays, and suspensions for the DTR period. | Employee profile and period | Period attendance dataset |
| 3.2 Request and Approve Attendance Correction | Handles employee requests to correct missing, late, early-out, or half-day attendance. | Correction reason and requested status/time | Corrected or rejected attendance record |
| 3.3 Generate DTR and Calculate Totals | Calculates work hours, present/absent days, overtime, late, early-out, leave, and suspension totals. | Attendance, leave, holiday, and shift data | DTR totals and calculation breakdown |
| 3.4 Submit and Review DTR | Submits DTR for Branch Head and HR/Super Admin review. | Employee submission and E-signature | Submitted, approved, or rejected DTR |
| 3.5 Return or Correct DTR | Returns DTR/payroll for attendance or computation correction and records the reason. | Reviewer decision and correction reason | Returned or corrected DTR record |
| 3.6 Approve and Compute DTR | Finance Head validates and computes the final DTR totals for payroll. | HR-approved DTR | Finance-approved DTR ready for payroll |
| 3.7 Generate DTR Reports and Handoff Payroll | Produces individual or combined DTR reports and hands approved DTR data to payroll. | DTR and payroll period data | PDF/Excel reports and payroll entries |
| 3.8 Send DTR Status Notifications | Sends database notifications for submission, review, approval, rejection, and correction. | DTR status event | Notification to employee or reviewer |

## DTR Lifecycle

```text
Attendance/leave/shift data
           |
           v
Generate DTR totals
           |
           v
Employee submits DTR
           |
           v
Branch Head review
           |
           v
HR / Super Admin review
           |
           v
Finance Head computation
           |
           v
Approved DTR -> Payroll
```

## DTR Correction States

```text
Employee requests attendance correction
           |
           v
Branch Head review
           |
           v
Super Admin review, if required
           |
           v
Corrected attendance reflected in DTR

DTR or payroll returned for correction
           |
           v
Correct attendance or payroll values
           |
           v
Re-submit for reviewer approval
```

## Data Stores

| Data Store | Description |
|---|---|
| D1 Employee and Branch Records | Employee profile, account, branch, shift, and role scope |
| D2 Attendance Records | Clock-in/out, attendance status, device metadata, correction, and override fields |
| D3 Leave Request Records | Approved paid leave and leave without pay dates |
| D4 Calendar and Working-Day Records | Holidays, suspensions, working days, and default work hours |
| D5 DTR Records | Period, totals, status, signatures, approval, and calculation breakdown |
| D6 Payroll and Correction Records | Payroll entry, correction stage, reason, and resubmission status |
| D7 Notification Records | DTR submission, review, approval, rejection, and correction notifications |

## Notifications

- Attendance correction submitted
- Correction approved or rejected
- DTR submitted to Branch Head
- DTR submitted to HR/Super Admin
- DTR submitted to Finance Head
- DTR approved, rejected, or computed
- DTR/payroll returned for correction
- Corrected DTR/payroll resubmitted
