# MTCGS-EMS Project Gantt Chart

## Scope and Evidence

This chart covers the major implemented tasks found in the repository. The schedule uses:

- Migration filenames for database milestones.
- Git commit dates and author names for implementation work.
- README and integration guides for feature completion dates.
- Controller and module inventory for the task breakdown.

The repository evidence shows migration milestones in 2025-2026 and active Git implementation activity from September to November 2026. Because many commits are generic `all update` commits, exact implementation dates and individual ownership should be validated during final paper submission.

## Team and Assignee Legend

| Label | Git or role evidence | Assignment in this chart |
|---|---|---|
| Joseph - Programming | User-specified role; Git author `Ess3x` | Core programming, backend, integrations, and system logic |
| Meg - UI Design | User-specified role | UI/UX design, responsive views, and layout styling |
| Adrian - Paper | User-specified role | Project paper, diagrams, documentation, and references |
| Danica | Git author `DANICA-PC\asus` | Device, attendance, UI, deployment, and technical support |
| Development Team | Repository/module evidence | Testing, integration, debugging, and verification |

## Gantt Chart

```mermaid
gantt
    title MTCGS-EMS Project Implementation Schedule
    dateFormat YYYY-MM-DD
    axisFormat %b %Y

    section Planning and Foundation
    Requirements and system analysis       :done, 2025-01-01, 2025-05-04
    Database foundation and user roles     :done, 2025-05-05, 2025-05-13
    Branch and employee profile setup      :done, 2025-05-13, 2025-05-20

    section Accounts and Administration
    Authentication and account verification :done, 2026-05-04, 2026-08-16
    Employee creation and approval workflow :done, 2026-08-16, 2026-10-27
    Role, permission, and branch authority  :done, 2026-10-27, 2026-11-27

    section Attendance and Device System
    Attendance logs and fingerprint support :done, 2026-05-10, 2026-05-12
    Device registration and MAC security   :done, 2026-08-30, 2026-09-20
    GPS, Wi-Fi, and device metadata        :done, 2026-09-20, 2026-09-23
    Device security and attendance testing :done, 2026-09-23, 2026-10-14

    section DTR and Leave
    DTR database and total computation     :done, 2026-05-11, 2026-05-11
    DTR approval and correction workflow   :done, 2026-05-11, 2026-10-14
    Leave requests and balance management  :done, 2026-08-22, 2026-09-19
    Leave and attendance integration       :done, 2026-09-19, 2026-09-26

    section Scheduling and Calendar
    Shift and work-hour management         :done, 2026-08-27, 2026-09-08
    Employee schedule assignment           :done, 2026-09-08, 2026-09-24
    Calendar, holiday, and event approval  :done, 2026-09-24, 2026-11-28

    section Cash and Payroll
    Payroll periods and deductions         :done, 2026-05-05, 2026-05-11
    Payroll approval and correction stages :done, 2026-09-01, 2026-09-08
    Cash advance workflow                  :done, 2026-09-04, 2026-10-20
    Cash charge and installment processing :done, 2026-09-19, 2026-10-06
    Payslip publishing and delivery        :done, 2026-10-06, 2026-11-12

    section User Interface
    Login, dashboard, and core views       :done, 2026-09-15, 2026-10-15
    Device, calendar, and schedule UI      :done, 2026-10-15, 2026-11-28
    Responsive UI consistency pass         :done, 2026-11-27, 2026-11-29

    section Reporting and Quality
    Reports, notifications, and audit logs :done, 2026-08-27, 2026-10-14
    Security testing and bug fixes         :done, 2026-10-14, 2026-11-25
    Database and deployment verification   :done, 2026-10-14, 2026-11-29

    section Documentation
    Project diagrams and system documents  :done, 2026-11-29, 2026-12-04
    Final Gantt and paper preparation      :done, 2026-12-04, 2026-12-04
```

## Dependencies

| Task | Depends on |
|---|---|
| Branch and employee profiles | Authentication and user setup |
| Attendance logs | User, branch, and employee profiles |
| Biometric registration | Employee profiles and attendance logs |
| MAC/GPS attendance verification | Device registration |
| DTR | Attendance logs, employee profiles, branches |
| DTR approval | DTR calculation |
| Payroll | Employee profiles, DTR, leave, deductions, and attendance |
| Payslip publishing | Payroll approval workflow |
| Leave approval | Employee profiles and leave balances |
| Cash advance/charges | Employee profiles and payroll |
| Shift scheduling | Branches and employee profiles |
| Calendar events | Authentication and role permissions |
| Employee approval | Employee profile, branch assignment, and verification |
| Device management | Branch assignment and authorization |
| Homepage and site settings | Authentication and admin role permissions |

## Assignee View

| Workstream | Primary assignee | Supporting role |
|---|---|---|
| Project paper and diagrams | Adrian - Paper | Development Team |
| UI/UX and responsive design | Meg - UI Design | Danica |
| Authentication and roles | Joseph - Programming | Danica |
| Attendance and biometric | Joseph - Programming | Danica |
| DTR, leave, and cash | Joseph - Programming | Danica |
| Payroll and reports | Joseph - Programming | Danica |
| Branches and schedules | Joseph - Programming | Meg - UI Design |
| Devices and security | Danica | Joseph - Programming |
| Testing and deployment | Development Team | Joseph / Danica |

## Important Note

Git history shows `DANICA-PC\asus` and `Ess3x` as repository contributors, with many generic update commits. Joseph is assigned to programming work, Meg to UI/UX design, and Adrian to the project paper. Individual task ownership should be checked against each member's final contribution record before submission.
