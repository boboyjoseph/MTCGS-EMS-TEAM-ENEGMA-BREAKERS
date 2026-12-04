# MTCGS-EMS Project Gantt Chart

## Scope and Evidence

This chart covers the major implemented tasks found in the repository. The schedule uses:

- Migration filenames for database milestones.
- Git commit dates and author names for implementation work.
- README and integration guides for feature completion dates.
- Controller and module inventory for the task breakdown.

Because Git history was cleaned or merged and some commits are generic `all update` commits, exact per-task dates and assignees cannot always be verified. Items marked **Draft** are inferred from modules or role descriptions.

## Team and Assignee Legend

| Label | Git or role evidence | Assignment in this chart |
|---|---|---|
| Danica | Git author `DANICA-PC\asus` | Major implementation and UI/device work |
| Ess3x | Git author `Ess3x` | Backend, security, approvals, payroll/UI updates |
| Joseph - Programming | User-specified role | Core programming, backend, integration, and system implementation |
| Adrian - Paper | User-specified role | Documentation, project paper, process documentation |
| Meg - UI Design | User-specified role | UI design and view styling |
| Development Team | Repository and module evidence | Integration, testing, and process implementation |

## Gantt Chart

```mermaid
gantt
    title MTCGS-EMS Completed Project Tasks
    dateFormat YYYY-MM-DD
    axisFormat %b %Y

    section Foundation
    Authentication and user setup       :done, f1, 2024-01-01, 2025-01-01
    Branch and employee profiles        :done, f2, 2025-01-01, 2025-05-07
    Role and authorization structure    :done, f3, 2025-01-01, 2025-05-13

    section Attendance
    Attendance logs and time fields     :done, a1, 2025-01-01, 2025-05-10
    Biometric fingerprint support       :done, a2, 2025-01-01, 2026-05-12
    MAC/device attendance verification  :done, a3, 2026-09-10, 2026-09-20
    GPS and device metadata            :done, a4, 2026-09-20, 2026-09-23
    Attendance notifications           :done, a5, 2026-10-13, 2026-10-14

    section DTR
    DTR database and totals            :done, d1, 2026-05-11, 2026-05-11
    DTR approval workflow              :done, d2, 2026-05-11, 2026-10-14
    DTR-to-payroll integration         :done, d3, 2026-05-11, 2026-10-14

    section Payroll
    Payroll periods and entries        :done, p1, 2025-05-05, 2025-05-07
    SSS, PhilHealth, Pag-IBIG, tax     :done, p2, 2025-05-05, 2025-05-07
    Mandatory deduction processing     :done, p3, 2025-05-07, 2026-05-11
    Payroll approval stages            :done, p4, 2026-09-01, 2026-09-06
    Payslip publishing and delivery    :done, p5, 2026-08-15, 2026-09-06
    Payroll corrections                :done, p6, 2026-09-06, 2026-09-08

    section Leave and Cash
    Leave requests and balances        :done, l1, 2025-01-01, 2025-05-09
    Leave approval workflow            :done, l2, 2026-08-22, 2026-09-19
    Leave types and incentive credits  :done, l3, 2026-09-19, 2026-09-26
    Cash advance workflow              :done, c1, 2026-09-04, 2026-10-20
    Cash charge and installments       :done, c2, 2026-09-19, 2026-10-06

    section Scheduling
    Shifts and shift assignments       :done, s1, 2026-08-27, 2026-09-08
    Employee schedule management       :done, s2, 2026-08-27, 2026-11-28
    Calendar and events                :done, s3, 2026-05-12, 2026-09-24
    Event approvals and notifications  :done, s4, 2026-09-24, 2026-11-28

    section Administration
    ID verification and credentials    :done, ad1, 2025-05-05, 2026-08-16
    Employee creation and approval     :done, ad2, 2026-05-13, 2026-11-27
    Employee number change approval    :done, ad3, 2026-11-25, 2026-11-25
    Status change approval             :done, ad4, 2026-08-22, 2026-11-27
    Admin role and permission management :done, ad5, 2026-10-27, 2026-11-27
    Branch heads and assignments       :done, ad6, 2026-08-31, 2026-10-27

    section Devices and Security
    Device registration and management :done, sec1, 2026-08-30, 2026-10-13
    Device security and recovery       :done, sec2, 2026-09-10, 2026-10-14
    Audit logs and notifications       :done, sec3, 2026-08-27, 2026-09-01
    Content Security Policy and tests  :done, sec4, 2026-11-25, 2026-11-25

    section UI and Site
    Admin/finance/employee dashboards  :done, ui1, 2025-05-05, 2026-11-29
    Responsive UI consistency pass     :done, ui2, 2026-11-27, 2026-11-29
    Homepage posts and carousel        :done, ui3, 2026-09-23, 2026-11-29
    Site settings and login history    :done, ui4, 2026-09-20, 2026-11-29

    section Quality and Deployment
    Security testing and verification  :done, q1, 2026-10-14, 2026-11-25
    Database restore rehearsal         :done, q2, 2026-10-14, 2026-10-14
    Production deployment verification :done, q3, 2026-10-14, 2026-10-14
    Paper and project documentation    :done, doc1, 2026-10-13, 2026-12-04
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
| Paper and project documentation | Adrian - Paper | Development Team |
| UI design and responsive views | Meg - UI Design | Danica / Ess3x |
| Authentication and roles | Joseph - Programming | Ess3x |
| Attendance and biometric | Joseph - Programming | Danica |
| DTR and payroll | Joseph - Programming | Ess3x |
| Leave and cash | Joseph - Programming | Ess3x |
| Devices and security | Joseph - Programming | Danica / Ess3x |
| Branches and administration | Joseph - Programming | Danica / Ess3x |
| Calendar and scheduling | Joseph - Programming | Danica / Ess3x |
| Testing and deployment | Joseph - Programming | Danica / Ess3x |

## Important Note

Git history currently shows 821 commits for `DANICA-PC\asus` and 65 for `Ess3x`. However, the repository contains many generic update commits, so this chart should be validated against each member's own task log or the project's documentation. Joseph is now recorded as the programming assignee; exact names for `Adrian - Paper` and `Meg - UI Design` should be confirmed before the chart is submitted as an official project document.
