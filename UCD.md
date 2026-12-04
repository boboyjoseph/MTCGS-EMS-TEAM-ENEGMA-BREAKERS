# UML Use Case Diagram - MTCGS-EMS

## Actors

- **Employee**: Regular employee or user with an employee profile.
- **Branch Head**: Manages branch-level employee, DTR, leave, and payroll activities.
- **HR / Super Admin**: Handles employee verification, leave credits, DTR submission, and payroll processing.
- **Finance Officer**: Processes payroll, deductions, DTR-based payroll, and reports.
- **Finance Head**: Approves or reviews finance-level payroll and DTR activities.
- **Super Administrator**: Manages branches, accounts, permissions, devices, settings, and system-wide operations.
- **Biometric Scanner / Device**: Sends registered fingerprint attendance transactions to the system.

## Use Case Diagram

```mermaid
flowchart LR
    EMP((Employee))
    BH((Branch Head))
    HR((HR / Super Admin))
    FO((Finance Officer))
    FH((Finance Head))
    SA((Super Administrator))
    BIO((Biometric Scanner))

    subgraph SYSTEM["MTCGS-EMS"]
        UC1([Login / Logout])
        UC2([Manage Profile])
        UC3([View Dashboard])
        UC4([View Schedule and Calendar])
        UC5([Record Fingerprint Attendance])
        UC6([View DTR])
        UC7([Submit DTR])
        UC8([Request Attendance Adjustment])
        UC9([Apply for Leave])
        UC10([Apply for Cash Advance])
        UC11([View Leave / Cash Status])
        UC12([View Payslip])
        UC13([Receive Notifications])

        UC14([Manage Employees])
        UC15([Verify Employee Account])
        UC16([Approve / Reject Status Change])
        UC17([Approve / Reject Employee Number Change])
        UC18([Manage Leave Credits])
        UC19([Manage Cash Charges])

        UC20([Review Attendance])
        UC21([Approve / Reject Attendance Adjustment])
        UC22([Review DTR])
        UC23([Approve / Reject DTR])
        UC24([Submit DTR to HR])

        UC25([Manage Branch Employees])
        UC26([Approve Leave])
        UC27([Review Cash Advance])
        UC28([Approve Branch Payroll])
        UC29([View Branch Reports])

        UC30([Create Payroll Period])
        UC31([Generate and Process Payroll])
        UC32([Compute Deductions])
        UC33([Edit Payroll Entry])
        UC34([Submit Payslip])
        UC35([Generate Finance Reports])
        UC36([Approve Finance Payroll])

        UC37([Manage Branches])
        UC38([Manage Devices])
        UC39([Manage Roles and Permissions])
        UC40([Manage Employee Creation Authority])
        UC41([Manage Homepage / Site Settings])
        UC42([View Audit and Login Logs])
        UC43([Manage Shifts and Schedules])
        UC44([Approve Calendar Events])
        UC45([Manage User Accounts])

        UC46([Authenticate Fingerprint])
        UC47([Validate Device Credentials])
        UC48([Apply Leave Credits])
        UC49([Calculate Net Pay])
        UC50([Approve Request Workflow])
    end

    EMP --> UC1
    EMP --> UC2
    EMP --> UC3
    EMP --> UC4
    EMP --> UC6
    EMP --> UC7
    EMP --> UC8
    EMP --> UC9
    EMP --> UC10
    EMP --> UC11
    EMP --> UC12
    EMP --> UC13

    BH --> UC1
    BH --> UC3
    BH --> UC20
    BH --> UC21
    BH --> UC22
    BH --> UC23
    BH --> UC24
    BH --> UC25
    BH --> UC26
    BH --> UC27
    BH --> UC28
    BH --> UC29

    HR --> UC1
    HR --> UC3
    HR --> UC14
    HR --> UC15
    HR --> UC16
    HR --> UC17
    HR --> UC18
    HR --> UC19
    HR --> UC22
    HR --> UC23
    HR --> UC24
    HR --> UC30
    HR --> UC31
    HR --> UC43

    FO --> UC1
    FO --> UC3
    FO --> UC27
    FO --> UC31
    FO --> UC32
    FO --> UC33
    FO --> UC34
    FO --> UC35

    FH --> UC1
    FH --> UC3
    FH --> UC22
    FH --> UC23
    FH --> UC31
    FH --> UC36
    FH --> UC35

    SA --> UC1
    SA --> UC14
    SA --> UC15
    SA --> UC16
    SA --> UC17
    SA --> UC18
    SA --> UC19
    SA --> UC37
    SA --> UC38
    SA --> UC39
    SA --> UC40
    SA --> UC41
    SA --> UC42
    SA --> UC43
    SA --> UC44
    SA --> UC45

    BIO --> UC5
    BIO --> UC46
    BIO --> UC47

    UC5 -.->|includes| UC46
    UC5 -.->|includes| UC47
    UC9 -.->|uses| UC48
    UC10 -.->|may require| UC50
    UC26 -.->|uses| UC50
    UC27 -.->|uses| UC50
    UC31 -.->|includes| UC49
    UC31 -.->|includes| UC32
    UC33 -.->|uses| UC49
    UC23 -.->|includes| UC50
    UC28 -.->|includes| UC50
    UC36 -.->|includes| UC50

    UC7 -.->|uses| UC6
    UC8 -.->|includes| UC6
    UC12 -.->|uses| UC31
    UC24 -.->|uses| UC22
    UC34 -.->|uses| UC31
```

## Actor-Specific Use Case Summary

### Employee

- Login, logout, profile, and dashboard
- View schedule and calendar
- Record attendance through the biometric scanner
- View and submit DTR
- Request attendance adjustment
- Apply for leave and cash advance
- View leave/cash status and payslip
- Receive notifications

### Branch Head

- Review employee attendance and adjustment requests
- Approve or reject DTR
- Submit DTR to HR
- Manage branch employee records
- Approve leave requests
- Review cash advances
- Approve branch payroll
- View branch reports

### HR / Super Admin

- Manage employee accounts and verification
- Approve employee status or employee number changes
- Manage leave credits and cash charges
- Review DTR and submit payroll to branch
- Create and process payroll periods
- Manage shifts and schedules

### Finance Officer

- Review cash advance requests
- Generate and process payroll
- Compute deductions
- Edit payroll entries
- Submit payslips
- Generate financial and contribution reports

### Finance Head

- Review and approve DTR or payroll
- Process finance-level payroll actions
- Generate financial reports
- Apply approval workflow decisions

### Super Administrator

- Manage branches, accounts, roles, and permissions
- Manage employee creation authority
- Manage biometric devices
- Manage homepage and site settings
- View audit and login history
- Manage shifts and calendar events

### Biometric Scanner / Device

- Send attendance transactions
- Validate fingerprint and device credential
- Return clock-in/clock-out status
