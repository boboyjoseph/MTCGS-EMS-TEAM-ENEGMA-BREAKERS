# Functional Decomposition Diagram - MTCGS-EMS

## System Hierarchy

```mermaid
flowchart TB
    SYS["MTCGS-EMS<br/>Employee Management System"]

    SYS --> F1["1.0 Manage Account and Access"]
    SYS --> F2["2.0 Record Biometric Attendance"]
    SYS --> F3["3.0 Manage DTR and Corrections"]
    SYS --> F4["4.0 Manage Leave and Schedule"]
    SYS --> F5["5.0 Manage Cash Advances and Charges"]
    SYS --> F6["6.0 Manage Employee and Branch"]
    SYS --> F7["7.0 Manage Payroll"]
    SYS --> F8["8.0 Generate Reports and Notifications"]

    F1 --> F11[1.1 Register or Create Account]
    F1 --> F12[1.2 Verify Account and Identity]
    F1 --> F13[1.3 Authenticate Login]
    F1 --> F14[1.4 Determine Role and Branch Access]
    F1 --> F15[1.5 Manage Password and Profile]
    F1 --> F16[1.6 Manage Account Status]
    F1 --> F17[1.7 Manage Roles and Permissions]
    F1 --> F18[1.8 Record Login and Audit History]

    F2 --> F21[2.1 Validate Device Identity]
    F2 --> F22[2.2 Validate Location and Time]
    F2 --> F23[2.3 Verify Fingerprint]
    F2 --> F24[2.4 Match Employee to Branch]
    F2 --> F25[2.5 Determine Attendance Type]
    F2 --> F26[2.6 Record Attendance]
    F2 --> F27[2.7 Generate or Update DTR]
    F2 --> F28[2.8 Send Attendance Notification]

    F3 --> F31[3.1 Collect Attendance and Period Data]
    F3 --> F32[3.2 Request and Approve Attendance Correction]
    F3 --> F33[3.3 Generate DTR and Calculate Totals]
    F3 --> F34[3.4 Submit and Review DTR]
    F3 --> F35[3.5 Return or Correct DTR]
    F3 --> F36[3.6 Approve and Compute DTR]
    F3 --> F37[3.7 Generate DTR Reports]
    F3 --> F38[3.8 Send DTR Notifications]

    F4 --> F41[4.1 View Leave and Calendar Information]
    F4 --> F42[4.2 Validate and Submit Leave Request]
    F4 --> F43[4.3 Review and Approve Leave]
    F4 --> F44[4.4 Update Leave Balances]
    F4 --> F45[4.5 Manage Shifts and Work Hours]
    F4 --> F46[4.6 Assign Employee Schedule]
    F4 --> F47[4.7 Manage Calendar Events]
    F4 --> F48[4.8 Send Leave and Schedule Notifications]

    F5 --> F51[5.1 Validate Eligibility and Balance]
    F5 --> F52[5.2 Submit Cash Advance Request]
    F5 --> F53[5.3 Review Cash Advance Workflow]
    F5 --> F54[5.4 Create and Review Cash Charge]
    F5 --> F55[5.5 Update Cash Charge Balance]
    F5 --> F56[5.6 Apply Payroll Deductions]
    F5 --> F57[5.7 Send Cash Status Notifications]

    F6 --> F61[6.1 Manage Branch Records]
    F6 --> F62[6.2 Manage Employee Records]
    F6 --> F63[6.3 Manage Employee Status]
    F6 --> F64[6.4 Manage Branch Heads]
    F6 --> F65[6.5 Manage Devices]
    F6 --> F66[6.6 Manage Fingerprint Registration]

    F7 --> F71[7.1 Create Payroll Period]
    F7 --> F72[7.2 Collect DTR and Employee Data]
    F7 --> F73[7.3 Compute Gross and Net Pay]
    F7 --> F74[7.4 Compute Government Deductions]
    F7 --> F75[7.5 Apply Advance and Cash Charges]
    F7 --> F76[7.6 Review and Approve Payroll]
    F7 --> F77[7.7 Generate Payslips]
    F7 --> F78[7.8 Submit and Deliver Payslip]

    F8 --> F81[8.1 Select Report Criteria]
    F8 --> F82[8.2 Collect and Filter Data]
    F8 --> F83[8.3 Generate Report and Payslip]
    F8 --> F84[8.4 Create and Deliver Notification]
    F8 --> F85[8.5 Manage Notification Status]
```

## Module Decomposition Description

### 1.0 Manage Account and Access

- Register or create accounts
- Verify identity and account approval
- Authenticate login credentials
- Determine role and branch authorization
- Manage password and profile credentials
- Activate, deactivate, or reactivate accounts
- Manage permissions and employee creation authority
- Record login and audit history

### 2.0 Record Biometric Attendance

- Validate device identity
- Validate location and timestamp
- Verify fingerprint
- Match employee to assigned branch
- Determine clock-in/out or break status
- Save attendance logs and device metadata
- Generate or update DTR
- Send attendance notifications

### 3.0 Manage DTR and Corrections

- Collect attendance and period data
- Request and approve attendance corrections
- Generate DTR totals
- Submit and review DTR
- Return DTR for correction
- Approve and compute DTR
- Generate DTR reports
- Send DTR status notifications

### 4.0 Manage Leave and Schedule

- View leave, calendar, and schedule
- Validate and submit leave requests
- Review and approve leave
- Update leave balances
- Manage shifts and work hours
- Assign employee schedules
- Manage calendar events
- Send leave and schedule notifications

### 5.0 Manage Cash Advances and Charges

- Validate eligibility and available balance
- Submit cash advance requests
- Process the multi-level cash advance approval workflow
- Create and review cash charges
- Update cash charge balances
- Apply approved deductions to payroll
- Send cash status notifications

### 6.0 Manage Employee and Branch

- Manage branches and branch details
- Create, view, update, and archive employees
- Manage employee status and profile changes
- Manage branch head accounts
- Register and manage biometric devices
- Register and validate employee fingerprints

### 7.0 Manage Payroll

- Create payroll periods
- Collect DTR, employee, leave, and attendance data
- Compute gross and net pay
- Compute SSS, PhilHealth, Pag-IBIG, and withholding tax
- Apply cash advance and cash charge deductions
- Review and approve payroll
- Generate payslips
- Submit and deliver payslips

### 8.0 Generate Reports and Notifications

- Select report criteria
- Collect and filter authorized data
- Generate monthly, contribution, tax, BIR, DTR, and payslip reports
- Deliver database, email, and real-time notifications
- Manage read, unread, and delete notification status
