# DFD Level 1 - Manage Account and Access

## Process 1.0: Manage Account and Access

This DFD decomposes user registration, login, account verification, role and branch authorization, password maintenance, account status management, and access logging.

```mermaid
flowchart LR
    USER[User / Applicant]
    EMP[Employee]
    ADM[Admin / HR]
    SA[Super Administrator]
    BH[Branch Head]
    FO[Finance Officer]

    P11((1.1<br/>Register or Create<br/>Account))
    P12((1.2<br/>Verify Account<br/>and Identity))
    P13((1.3<br/>Authenticate<br/>Login Credentials))
    P14((1.4<br/>Determine Role and<br/>Branch Access))
    P15((1.5<br/>Manage Password and<br/>Profile Credentials))
    P16((1.6<br/>Manage Account<br/>Status))
    P17((1.7<br/>Manage Roles,<br/>Permissions, and Authority))
    P18((1.8<br/>Record Login and<br/>Audit History))

    D1[(D1 User and<br/>Account Records)]
    D2[(D2 Role Profile<br/>Records)]
    D3[(D3 Branch and<br/>Branch Assignment Records)]
    D4[(D4 Verification and<br/>Pending Credential Records)]
    D5[(D5 Login History<br/>Records)]
    D6[(D6 Audit Log<br/>Records)]

    MAIL[(Email Service)]

    USER -->|Registration details and selected branch| P11
    EMP -->|Profile and password update| P15
    FO -->|Finance profile update| P15
    ADM -->|Create employee/admin account| P11
    SA -->|Create or manage account| P11

    P11 <-->|User account and employee profile| D1
    P11 <-->|Role profile data| D2
    P11 <-->|Branch assignment| D3
    P11 -->|Pending account| D4
    P11 -->|Registration confirmation or error| USER
    P11 -->|Email approval notification| MAIL

    ADM -->|Approve or reject identity| P12
    SA -->|Approve or reject identity/account| P12
    BH -->|Verify branch account| P12
    P12 <-->|Pending verification and ID document| D4
    P12 <-->|User account and branch scope| D1
    P12 -->|Approved account status| D1
    P12 -->|Generated temporary password| D4
    P12 -->|Credentials email| MAIL
    P12 -->|Verification result| USER

    USER -->|Email and password| P13
    EMP -->|Email and password| P13
    ADM -->|Email and password| P13
    SA -->|Email and password| P13
    FO -->|Email and password| P13
    BH -->|Email and password| P13

    P13 <-->|User credentials and active status| D1
    P13 <-->|Verification status| D4
    P13 -->|Authenticated user session| P14
    P13 -->|Invalid or unapproved login result| P18

    P14 <-->|Role profile| D2
    P14 <-->|Primary and assigned branches| D3
    P14 <-->|Account role and branch| D1
    P14 -->|Dashboard and module authorization| EMP
    P14 -->|Branch-scoped authorization| BH
    P14 -->|Finance or HR authorization| FO
    P14 -->|System-wide authorization| SA

    EMP -->|Current password and new password| P15
    ADM -->|Reset or update credentials| P15
    SA -->|Reset or update credentials| P15
    P15 <-->|Password hash and pending password| D1
    P15 <-->|Profile information| D2
    P15 -->|Password updated| D1
    P15 -->|Credentials email| MAIL

    ADM -->|Activate, deactivate, or reactivate account| P16
    SA -->|Activate, deactivate, or permanently remove account| P16
    P16 <-->|Account status and verification state| D1
    P16 <-->|Role profile data| D2
    P16 -->|Updated account status| D1
    P16 -->|Status change notification| P18

    SA -->|Grant or revoke verification permission| P17
    SA -->|Grant or revoke employee creation authority| P17
    SA -->|Assign or update branch| P17
    SA -->|Create, update, or change role| P17
    P17 <-->|Admin/finance permissions and authority| D2
    P17 <-->|User and branch assignments| D3
    P17 -->|Updated permission| D2
    P17 -->|Updated branch assignment| D3

    P18 <-->|Login attempts and account events| D5
    P18 <-->|Administrative actions| D6
    P13 -->|Login success or failure| P18
    P16 -->|Account status event| P18
    P17 -->|Permission or role change event| P18
    P18 -->|Login history and audit report| SA
    P18 -->|Login history and audit report| ADM
```

## Subprocess Details

| Process | Description | Input | Output |
|---|---|---|---|
| 1.1 Register or Create Account | Handles employee self-registration or admin-created users. | Personal, account, branch, and role details | Pending user and role profile |
| 1.2 Verify Account and Identity | Approves or rejects account/ID verification and delivers credentials. | ID verification request and reviewer decision | Approved/rejected account and temporary password |
| 1.3 Authenticate Login Credentials | Checks email/password, account verification, active status, and login throttling. | Email and password | Authenticated session or login error |
| 1.4 Determine Role and Branch Access | Resolves role profile and primary/assigned branch access. | Authenticated user and role profile | Dashboard and module authorization |
| 1.5 Manage Password and Profile Credentials | Updates passwords and account/profile credential fields. | Current/new password or credential changes | Updated credentials and optional email |
| 1.6 Manage Account Status | Activates, deactivates, rejects, or reactivate accounts. | Account status action | Updated account status |
| 1.7 Manage Roles, Permissions, and Authority | Grants verification permission, employee creation authority, and branch assignments. | Role/permission/branch request | Updated role and authorization data |
| 1.8 Record Login and Audit History | Stores login attempts and administrative/audit events. | Login and account action data | Login/audit history and reports |

## Registration and Verification Workflow

```text
User submits registration
           |
           v
Pending user and employee profile created
           |
           v
Admin / Branch / HR verifies account
           |
           v
Approved or Rejected
           |
           v
Approved: credentials generated and emailed
           |
           v
User can log in
```

## Authentication Workflow

```text
Enter email and password
           |
           v
Validate credentials and throttling
           |
           v
Check verification and active status
           |
           v
Resolve role profile and branch access
           |
           v
Create authenticated session
           |
           v
Record login history
```

## Permission and Access Workflow

```text
Super Admin manages permissions
           |
           v
Verification permission granted or revoked
           |
           v
Employee creation authority granted or revoked
           |
           v
Branch assignment updated
           |
           v
Admin/Finance/Branch access scope applied
```

## Data Stores

| Data Store | Description |
|---|---|
| D1 User and Account Records | Email, password hash, role, verification status, active status, branch, and timestamps |
| D2 Role Profile Records | Employee, admin, finance, and branch head profile and role permissions |
| D3 Branch and Branch Assignment Records | Primary and assigned branch access |
| D4 Verification and Pending Credential Records | Pending status, ID document, temporary password, and credential delivery state |
| D5 Login History Records | Successful and failed login attempts, IP/device information, and timestamps |
| D6 Audit Log Records | Administrative account, role, permission, branch, and status changes |

## Account and Access Notifications

- Registration submitted and awaiting approval
- Account approved or rejected
- Login credentials sent or credential retry required
- Account activated, deactivated, or reactivated
- Password updated or reset
- Verification permission granted or revoked
- Employee creation authority granted or revoked
- Role or branch assignment changed
