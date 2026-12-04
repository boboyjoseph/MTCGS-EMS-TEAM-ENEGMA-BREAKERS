# Data Flow Diagrams - MTCGS-EMS

## DFD Level 0 - Context Diagram

Level 0 nagpapakita ng MTCGS-EMS bilang isang system at ang mga external entities na nakikipagpalitan ng data dito.

```mermaid
flowchart LR
    EMP[Employee]
    HR[HR / System Administrator]
    BH[Branch Head]
    FO[Finance Officer / Finance Head]
    SA[Super Administrator]
    BIO[Biometric Device / Scanner]

    SYSTEM["MTCGS-EMS<br/>Manpower and Time and<br/>Geographic-based Employee<br/>Management System"]

    EMP -->|Login, profile, leave, cash advance, attendance adjustment| SYSTEM
    SYSTEM -->|Dashboard, schedule, DTR, payslip, notifications| EMP

    HR -->|Employee records, leave approval, DTR review, payroll input| SYSTEM
    SYSTEM -->|Employee data, reports, DTR, payroll status| HR

    BH -->|Branch records, DTR approval, payroll review| SYSTEM
    SYSTEM -->|Branch reports, pending approvals, employee data| BH

    FO -->|Payroll processing, deductions, reports, approvals| SYSTEM
    SYSTEM -->|DTR, payroll entries, contributions, payslip reports| FO

    SA -->|System settings, accounts, roles, devices, branches| SYSTEM
    SYSTEM -->|System status, audit logs, verification records| SA

    BIO -->|Fingerprint scan, attendance data, device status| SYSTEM
    SYSTEM -->|Verified identity, clock-in/out result, device command| BIO
```

## DFD Level 1 - Major System Processes

Level 1 hinahati ang MTCGS-EMS sa mga pangunahing processes at ipinapakita ang data stores.

```mermaid
flowchart LR
    EMP[Employee]
    HR[HR / System Administrator]
    BH[Branch Head]
    FO[Finance Officer / Finance Head]
    SA[Super Administrator]
    BIO[Biometric Device / Scanner]

    P1((1.0<br/>Account and<br/>Authorization))
    P2((2.0<br/>Employee and<br/>Branch Management))
    P3((3.0<br/>Attendance and<br/>Biometric Processing))
    P4((4.0<br/>DTR Processing<br/>and Review))
    P5((5.0<br/>Leave and Cash<br/>Management))
    P6((6.0<br/>Shift and Schedule<br/>Management))
    P7((7.0<br/>Payroll Processing))
    P8((8.0<br/>Reporting and<br/>Notifications))

    D1[(D1 Users and<br/>Role Profiles)]
    D2[(D2 Branches and<br/>Employee Records)]
    D3[(D3 Attendance and<br/>Device Records)]
    D4[(D4 DTR Records)]
    D5[(D5 Leave and<br/>Cash Records)]
    D6[(D6 Shift and<br/>Schedule Records)]
    D7[(D7 Payroll and<br/>Deduction Records)]
    D8[(D8 Audit, Calendar,<br/>and Notification Records)]

    EMP -->|Login credentials and profile update| P1
    P1 -->|Account status and dashboard access| EMP
    SA -->|Account, role, permission, and branch input| P1
    P1 -->|Verification and authorization status| SA
    P1 <-->|User profile data| D1

    SA -->|Branch and employee setup| P2
    HR -->|Employee registration and verification| P2
    BH -->|Branch employee review| P2
    P2 -->|Employee records and verification status| EMP
    P2 -->|Employee and branch records| HR
    P2 -->|Branch employee list| BH
    P2 <-->|Employee and branch data| D2

    BIO -->|Fingerprint and clock transaction| P3
    P3 -->|Scan result and attendance status| BIO
    EMP -->|Attendance adjustment request| P3
    P3 -->|Attendance result| EMP
    P3 <-->|Attendance and device data| D3
    P3 -->|Attendance records| P4

    EMP -->|DTR submission and adjustment request| P4
    HR -->|DTR review and approval| P4
    BH -->|Branch DTR approval| P4
    FO -->|Finance DTR review| P4
    P4 -->|DTR status and report| EMP
    P4 -->|Pending DTR records| HR
    P4 -->|Pending DTR records| BH
    P4 <-->|DTR data| D4
    P4 -->|Approved DTR data| P7

    EMP -->|Leave request and cash advance application| P5
    BH -->|Leave and cash approval| P5
    HR -->|HR leave and cash review| P5
    FO -->|Finance cash and payroll review| P5
    P5 -->|Application status| EMP
    P5 -->|Application records| BH
    P5 -->|Leave and cash records| HR
    P5 <-->|Leave, balance, and cash data| D5
    P5 -->|Approved deductions| P7

    HR -->|Shift and schedule setup| P6
    SA -->|Work-hour settings| P6
    P6 -->|Assigned schedule| EMP
    P6 -->|Schedule records| HR
    P6 <-->|Shift and assignment data| D6

    FO -->|Payroll processing and approval| P7
    HR -->|Payroll period and employee input| P7
    BH -->|Payroll period approval| P7
    P7 -->|Payslip and payroll status| EMP
    P7 -->|Payroll reports| FO
    P7 -->|Payroll records| HR
    P7 <-->|Payroll and deduction data| D7
    P7 --> D4

    P8 <-->|Audit and notification data| D8
    P8 <-->|Reporting data| D1
    P8 <-->|Reporting data| D3
    P8 <-->|Reporting data| D4
    P8 <-->|Reporting data| D7
    P8 -->|Dashboard and reports| EMP
    P8 -->|Reports and analytics| HR
    P8 -->|Branch reports| BH
    P8 -->|Financial reports| FO
    P8 -->|Audit and system reports| SA

    P1 --> P8
    P2 --> P8
    P3 --> P8
    P4 --> P8
    P5 --> P8
    P6 --> P8
    P7 --> P8
