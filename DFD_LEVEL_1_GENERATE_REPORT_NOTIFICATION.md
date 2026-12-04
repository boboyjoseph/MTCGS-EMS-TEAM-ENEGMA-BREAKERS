# DFD Level 1 - Generate Reports and Notifications

## Process 8.0: Generate Report and Notification

This diagram decomposes report and notification generation for the MTCGS-EMS. It is based on the Laravel reporting controllers, notification model, mail classes, and real-time attendance event.

```mermaid
flowchart LR
    EMP[Employee]
    HR[HR / Super Administrator]
    BH[Branch Head]
    FO[Finance Officer]
    FH[Finance Head]
    SA[Super Administrator]

    P81((8.1<br/>Select Report<br/>Criteria))
    P82((8.2<br/>Collect and<br/>Filter Data))
    P83((8.3<br/>Generate Report<br/>and Payslip))
    P84((8.4<br/>Create and Deliver<br/>Notification))
    P85((8.5<br/>Manage Notification<br/>Status))

    D1[(D1 Attendance<br/>and DTR Records)]
    D2[(D2 Employee and<br/>Leave Records)]
    D3[(D3 Payroll Period<br/>and Entry Records)]
    D4[(D4 Contribution and<br/>Deduction Records)]
    D5[(D5 Branch Records)]
    D6[(D6 Database<br/>Notifications)]
    D7[(D7 Login and<br/>Audit Records)]

    MAIL[(Email Service)]
    LIVE[(Broadcast /<br/>Real-Time Event)]

    EMP -->|View-request and notification request| P81
    HR -->|Report period, branch, and employee filters| P81
    BH -->|Branch report filters| P81
    FO -->|Monthly, contribution, tax, payslip, BIR filters| P81
    FH -->|Finance report filters| P81
    SA -->|Audit/login report filters| P81

    P81 -->|Normalized report criteria| P82

    P82 <-->|Attendance and DTR data| D1
    P82 <-->|Employee and leave data| D2
    P82 <-->|Payroll period and entry data| D3
    P82 <-->|Contribution and deduction data| D4
    P82 <-->|Branch data| D5
    P82 <-->|Audit/login data| D7

    P82 -->|Filtered report dataset| P83
    P83 <-->|Payroll entry details| D3
    P83 <-->|Employee identity and branch details| D2
    P83 <-->|Branch name and branch details| D5

    P83 -->|PDF payslip| EMP
    P83 -->|Monthly payroll PDF| HR
    P83 -->|Monthly payroll and attendance PDF| BH
    P83 -->|Monthly, contribution, tax, and BIR reports| FO
    P83 -->|Finance and BIR reports| FH
    P83 -->|System report output| SA

    P84 <-->|Recipient and notification event data| D6
    P84 <-->|Employee and account data| D2

    D3 -->|Processed payroll event| P84
    D1 -->|Recorded attendance event| P84
    D2 -->|Account, leave, or status event| P84

    P84 -->|Database notification| D6
    P84 -->|Email notification| MAIL
    P84 -->|Real-time attendance notification| LIVE

    MAIL -->|Email delivery status| P84
    LIVE -->|Broadcast delivery status| P84

    P84 -->|Unread notification| EMP
    P84 -->|Approval/status notification| HR
    P84 -->|Approval/status notification| BH
    P84 -->|Payroll notification| FO
    P84 -->|Payroll notification| FH

    EMP -->|Mark read, mark all read, delete| P85
    HR -->|Mark read, mark all read, delete| P85
    BH -->|Mark read, mark all read, delete| P85
    FO -->|Mark read, mark all read, delete| P85
    FH -->|Mark read, mark all read, delete| P85

    P85 <-->|Notification read/delete status| D6
    P85 -->|Unread count and updated status| EMP
    P85 -->|Unread count and updated status| HR
    P85 -->|Unread count and updated status| BH
    P85 -->|Unread count and updated status| FO
    P85 -->|Unread count and updated status| FH
```

## Process Details

| Process | Description | Inputs | Outputs |
|---|---|---|---|
| 8.1 Select Report Criteria | Accepts report type, period, month, year, branch, and employee filters. | Employee/user role, report parameters | Normalized report criteria |
| 8.2 Collect and Filter Data | Retrieves only the authorized and applicable records. | Criteria, employee, payroll, DTR, leave, branch, audit data | Filtered report dataset |
| 8.3 Generate Report and Payslip | Builds PDF/printable report views and bulk payslips. | Filtered records, branch and employee details | Monthly payroll, contribution, tax, BIR, attendance, and payslip reports |
| 8.4 Create and Deliver Notification | Creates database notifications and optional email/broadcast delivery. | Payroll, attendance, leave, DTR, account events | Database notification, email, or real-time broadcast |
| 8.5 Manage Notification Status | Tracks read, unread, mark-all-read, and delete actions. | User notification actions | Updated notification status and unread count |

## Report Types

- Monthly payroll report
- Government contribution report
- Tax report
- Bulk employee payslips
- Individual payslip
- BIR annual compensation report
- DTR or attendance report
- Audit and login history report

## Notification Sources

- Attendance recorded
- DTR submitted, approved, or rejected
- Leave submitted, approved, or rejected
- Cash advance status changed
- Payroll period processed or approved
- Payslip submitted to employee
- Employee account verified or rejected
- Employee status or employee number change approved or rejected
- Calendar event created or approved
