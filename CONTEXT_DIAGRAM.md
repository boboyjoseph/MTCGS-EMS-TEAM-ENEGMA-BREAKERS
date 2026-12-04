# Figure: Context Diagram of MTCGS-EMS

## Context Diagram

```mermaid
flowchart LR
    EMP[Employee]
    BH[Branch Head / Branch Admin]
    HR[HR / Super Administrator]
    FO[Finance Officer]
    FH[Finance Head]
    SA[Super Administrator]
    BIO[Biometric Scanner / Device]
    MAIL[Email Service]

    SYSTEM["MTCGS-EMS<br/>Manpower and Time and<br/>Geographic-based Employee<br/>Management System"]

    EMP -->|Registration data, login credentials, profile, leave, cash advance, DTR submission| SYSTEM
    SYSTEM -->|Dashboard, schedule, leave status, DTR, payslip, attendance and account notifications| EMP

    BH -->|Branch data, employee schedule, leave/DTR/cash review, payroll approval| SYSTEM
    SYSTEM -->|Branch reports, employee records, pending approvals, attendance and DTR data| BH

    HR -->|Employee verification, leave credits, DTR review, payroll processing| SYSTEM
    SYSTEM -->|Employee records, pending verifications, DTR and payroll status| HR

    FO -->|Cash advance review, payroll processing, deductions, report request| SYSTEM
    SYSTEM -->|DTR, payroll data, employee records, contribution and tax reports| FO

    FH -->|DTR computation, payroll and financial approval| SYSTEM
    SYSTEM -->|Approved DTR, payroll records, financial reports| FH

    SA -->|Branch, account, role, permission, device, and system settings| SYSTEM
    SYSTEM -->|System reports, audit logs, login history, verification records| SA

    BIO -->|Fingerprint scan, attendance transaction, device identity, GPS and MAC metadata| SYSTEM
    SYSTEM -->|Verification result, clock-in/out status, device status| BIO

    SYSTEM -->|Account, attendance, leave, payroll, and DTR email| MAIL
    MAIL -->|Email delivery status| SYSTEM
```

## External Entities

| External Entity | Data Sent to the System | Data Received from the System |
|---|---|---|
| Employee | Registration, login, profile, leave, cash advance, DTR, and correction requests | Dashboard, schedule, DTR, payslip, notifications, and status updates |
| Branch Head / Branch Admin | Branch and employee schedules, leave/DTR/cash approvals, payroll review | Branch employee, attendance, DTR, leave, payroll, and pending approval data |
| HR / Super Administrator | Employee verification, leave credit, DTR review, and payroll processing | Employee records, verification records, DTR status, payroll status |
| Finance Officer | Cash advance review, payroll entries, deductions, and report requests | DTR, employee, payroll, contribution, tax, and report data |
| Finance Head | DTR computation, payroll approval, and financial review | DTR totals, payroll records, and financial reports |
| Super Administrator | Branch, account, role, permission, device, and homepage settings | System status, audit logs, login history, and verification records |
| Biometric Scanner / Device | Fingerprint, clock action, serial number, MAC/GPS data, and device status | Match/verification result and attendance response |
| Email Service | Delivery status | Account credentials, attendance, leave, DTR, and payroll emails |
