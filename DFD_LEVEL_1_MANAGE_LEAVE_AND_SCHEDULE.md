# DFD Level 1 - Manage Leave and Schedule

## Process 4.0: Manage Leave and Schedule

This DFD decomposes leave, leave balance, shift, employee schedule, and calendar event management in MTCGS-EMS.

```mermaid
flowchart LR
    EMP[Employee]
    FO[Finance Officer]
    BA[Branch Admin / Branch Head]
    HR[HR / Super Administrator]
    SA[Super Administrator]

    P41((4.1<br/>View Leave and<br/>Calendar Information))
    P42((4.2<br/>Validate and Submit<br/>Leave Request))
    P43((4.3<br/>Review and Approve<br/>Leave Request))
    P44((4.4<br/>Update Leave<br/>Balances))
    P45((4.5<br/>Manage Shifts and<br/>Work Hours))
    P46((4.6<br/>Assign Employee<br/>Schedule))
    P47((4.7<br/>Manage Calendar<br/>Events))
    P48((4.8<br/>Send Schedule and<br/>Leave Notifications))

    D1[(D1 Employee and<br/>User Records)]
    D2[(D2 Leave Request<br/>Records)]
    D3[(D3 Leave Balance<br/>Records)]
    D4[(D4 Shift and Employee<br/>Shift Assignment Records)]
    D5[(D5 Calendar Event<br/>and Holiday Records)]
    D6[(D6 Notification<br/>Records)]

    EMP -->|View leave, balance, calendar, and schedule| P41
    FO -->|View own leave and calendar| P41
    BA -->|View branch leave and calendar| P41
    HR -->|View leave records and credit data| P41

    P41 <-->|Employee profile and branch| D1
    P41 <-->|Leave requests and status| D2
    P41 <-->|Available leave credits| D3
    P41 <-->|Assigned shifts| D4
    P41 <-->|Calendar events and holidays| D5
    P41 -->|Leave, schedule, and calendar display| EMP
    P41 -->|Branch leave and schedule display| BA
    P41 -->|Leave and schedule display| HR

    EMP -->|Leave type, dates, reason| P42
    FO -->|Leave type, dates, reason| P42
    BA -->|Branch Head leave application| P42
    P42 <-->|Employee profile and balance| D1
    P42 <-->|Existing leave requests| D2
    P42 <-->|Available leave credits| D3
    P42 <-->|Holidays and suspensions| D5
    P42 -->|Validated leave request| D2
    P42 -->|Overlap, balance, or validation error| EMP
    P42 -->|Submission status| P48

    BA -->|Branch approval decision| P43
    HR -->|Super Admin approval decision| P43
    P43 <-->|Pending leave request| D2
    P43 <-->|Leave balance and entitlement| D3
    P43 -->|Approved leave| D2
    P43 -->|Rejected leave| D2
    P43 -->|Approval status| P44
    P43 -->|Approval or rejection status| P48

    P44 <-->|Employee leave balance| D3
    P44 <-->|Approved leave dates and type| D2
    P44 -->|Updated used leave credit| D3
    P44 -->|Leave-without-pay or balance status| D2
    P44 -->|Leave balance update notification| P48

    SA -->|Default work start and end hours| P45
    BA -->|Create, edit, or deactivate shift| P45
    P45 -->|Shift definition| D4
    P45 <-->|Employee and branch records| D1
    P45 -->|Updated work-hour settings| D4

    BA -->|Employee and shift assignment| P46
    SA -->|Employee schedule assignment| P46
    P46 <-->|Employee profiles| D1
    P46 <-->|Available shifts| D4
    P46 -->|Employee shift assignment| D4
    P46 <-->|Employee schedule| D4
    P46 -->|Assigned schedule| EMP
    P46 -->|Schedule update status| P48

    BA -->|Calendar event/activity/holiday/suspension| P47
    SA -->|Calendar event/activity/holiday/suspension| P47
    P47 <-->|Creator, approver, and branch| D1
    P47 -->|Calendar event record| D5
    P47 -->|Pending approval event| D5
    P47 -->|Approved event| D5
    P47 -->|Calendar update status| P48

    P48 <-->|Recipient notification data| D6
    P48 <-->|Employee and reviewer data| D1
    P48 -->|Leave submission notification| BA
    P48 -->|Leave approval notification| EMP
    P48 -->|Leave balance notification| EMP
    P48 -->|Schedule assignment notification| EMP
    P48 -->|Calendar event notification| EMP
    P48 -->|Notification status| D6

    P43 -->|Approved leave| P44
    P44 -->|Used leave reflected in DTR/payroll| D2
    P47 -->|Holidays and suspensions| P42
    P45 -->|Shift work hours| P46
    P46 -->|Assigned schedule| P41
```

## Subprocess Details

| Process | Description | Input | Output |
|---|---|---|---|
| 4.1 View Leave and Calendar Information | Displays leave records, leave credits, schedule, and approved calendar events. | Authenticated user and branch/profile | Leave, balance, schedule, and calendar view |
| 4.2 Validate and Submit Leave Request | Checks dates, overlap, working days, holidays, and leave credit. | Leave type, dates, reason | Validated pending leave request |
| 4.3 Review and Approve Leave Request | Processes branch and/or Super Admin review decisions. | Pending request and reviewer decision | Approved or rejected leave |
| 4.4 Update Leave Balances | Deducts approved paid leave and tracks unpaid leave or exhausted balances. | Approved leave and leave type | Updated leave balance |
| 4.5 Manage Shifts and Work Hours | Creates or updates shifts and school-wide default work hours. | Shift details and work hours | Shift and work-hour records |
| 4.6 Assign Employee Schedule | Assigns one or multiple shifts to an employee. | Employee and selected shift IDs | Employee-shift assignment |
| 4.7 Manage Calendar Events | Creates, updates, approves, or views activities, holidays, and suspensions. | Event details and branch | Calendar event record |
| 4.8 Send Schedule and Leave Notifications | Sends status notifications to employees and reviewers. | Leave, balance, schedule, or calendar event | Database/system notification |

## Leave Workflow

```text
Employee / Finance Officer / Branch Head
                 |
                 v
       Validate Dates and Balance
                 |
                 v
          Leave Request Submitted
                 |
                 v
       Branch / System Review
                 |
                 v
       Approved or Rejected
                 |
                 v
       Update Leave Balance / DTR
```

Branch and HR/Super Admin review stages depend on the leave request route and approval logic.

## Schedule Workflow

```text
Super Admin sets default work hours
                 |
                 v
Branch Admin creates or updates shifts
                 |
                 v
Branch Admin assigns shifts to employees
                 |
                 v
Employee views assigned schedule
```

## Calendar Workflow

```text
Authorized user creates calendar event
                 |
                 v
Holiday / Suspension from Branch Admin
                 |
                 v
Pending Super Admin Approval
                 |
                 v
Approved event appears in calendar and leave validation
```

## Data Stores

| Data Store | Description |
|---|---|
| D1 Employee and User Records | Employee profile, branch, account, and reviewer information |
| D2 Leave Request Records | Leave type, dates, working days, reason, status, and absence flag |
| D3 Leave Balance Records | Sick, vacation, emergency, birthday, maternity, paternity, SIL, and used credits |
| D4 Shift and Employee-Shift Assignment Records | Shift time, break, working days, class/room, and assigned employees |
| D5 Calendar Event and Holiday Records | Activities, holidays, suspensions, approval status, branch, and date |
| D6 Notification Records | Database notifications for leave and schedule changes |

## Notifications

- Leave request submitted
- Leave request approved or rejected
- Leave credits updated or reset
- Shift assigned or removed
- Calendar event created or approved
- Holiday or suspension affecting working days
