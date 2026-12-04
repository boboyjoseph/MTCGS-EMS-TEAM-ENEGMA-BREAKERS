# Entity Relationship Diagram - MTCGS-EMS

The following ERD is based on the Laravel migrations and Eloquent model relationships in the repository.

```mermaid
erDiagram
    USERS ||--o| EMPLOYEE_PROFILES : "has role profile"
    USERS ||--o| ADMIN_PROFILES : "has role profile"
    USERS ||--o| FINANCE_PROFILES : "has role profile"
    USERS ||--o| BRANCH_HEAD_PROFILES : "has role profile"
    USERS }o--o{ BRANCHES : "has branch assignments"

    BRANCHES ||--o{ EMPLOYEE_PROFILES : "employs"
    BRANCHES ||--o{ ADMIN_PROFILES : "assigns"
    BRANCHES ||--o{ FINANCE_PROFILES : "assigns"
    BRANCHES ||--o{ BRANCH_HEAD_PROFILES : "assigns"
    BRANCHES ||--o{ DEVICES : "contains"
    BRANCHES ||--o{ PAYROLL_PERIODS : "generates payroll"
    BRANCHES ||--o{ PAYROLL_ENTRIES : "has payroll entries"
    BRANCHES ||--o{ CASH_CHARGES : "records"

    EMPLOYEE_PROFILES }o--o| SHIFTS : "primary shift"
    EMPLOYEE_PROFILES }o--o{ SHIFTS : "assigned through pivot"

    EMPLOYEE_PROFILES ||--o{ ATTENDANCE_LOGS : "records"
    EMPLOYEE_PROFILES ||--o{ DTRS : "has"
    EMPLOYEE_PROFILES ||--o{ LEAVE_REQUESTS : "submits"
    EMPLOYEE_PROFILES ||--o| LEAVE_BALANCES : "has yearly balances"
    EMPLOYEE_PROFILES ||--o{ CASH_ADVANCE_APPLICATIONS : "requests"
    EMPLOYEE_PROFILES ||--o{ CASH_CHARGES : "receives"
    EMPLOYEE_PROFILES ||--o{ PAYROLL_ENTRIES : "receives"

    DEVICES ||--o{ ATTENDANCE_LOGS : "records attendance"

    DTRS ||--o| PAYROLL_ENTRIES : "generates"
    DTRS }o--o{ ATTENDANCE_LOGS : "summarizes"

    PAYROLL_PERIODS ||--o{ PAYROLL_ENTRIES : "contains"
    PAYROLL_ENTRIES ||--o{ EMPLOYEE_ADDITIONAL_DEDUCTIONS : "has"

    LEAVE_REQUESTS }o--o| LEAVE_BALANCES : "uses"

    CASH_CHARGES ||--o{ PAYROLL_ENTRIES : "deducted in"

    USERS ||--o{ AUDIT_LOGS : "performs"
    USERS ||--o{ LOGIN_HISTORIES : "has"
    USERS ||--o{ CALENDAR_EVENTS : "creates/approves"
    USERS ||--o{ HOMEPAGE_POSTS : "creates"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string admin_type
        bigint profile_id
        string profile_type
        bigint branch_id FK
        string id_verification_status
        boolean is_active
        datetime last_login_at
    }

    BRANCHES {
        bigint id PK
        string branch_name
        string branch_code UK
        string address
    }

    EMPLOYEE_PROFILES {
        bigint id PK
        bigint user_id FK
        bigint branch_id FK
        bigint shift_id FK
        string employee_number UK
        string first_name
        string last_name
        string position
        string department
        decimal basic_salary
        decimal hourly_rate
        string status
        boolean is_fingerprint_registered
    }

    ADMIN_PROFILES {
        bigint id PK
        bigint user_id FK
        bigint branch_id FK
        string admin_type
        boolean can_verify_ids
    }

    FINANCE_PROFILES {
        bigint id PK
        bigint user_id FK
        bigint branch_id FK
        bigint employee_profile_id FK
        decimal basic_salary
        decimal hourly_rate
    }

    BRANCH_HEAD_PROFILES {
        bigint id PK
        bigint user_id FK
        bigint branch_id FK
        bigint employee_profile_id FK
    }

    DEVICES {
        bigint id PK
        bigint branch_id FK
        string device_name
        string device_code UK
        string status
        string mac_address
        string ip_address
    }

    ATTENDANCE_LOGS {
        bigint id PK
        bigint employee_profile_id FK
        bigint device_id FK
        bigint branch_id FK
        date attendance_date
        datetime time_in
        datetime time_out
        string verification_method
        string override_status
    }

    DTRS {
        bigint id PK
        bigint employee_profile_id FK
        bigint approved_by FK
        string period_type
        date period_start
        date period_end
        decimal total_hours
        string status
    }

    LEAVE_REQUESTS {
        bigint id PK
        bigint employee_profile_id FK
        bigint leave_balance_id FK
        bigint user_id FK
        date start_date
        date end_date
        string leave_type
        string status
    }

    LEAVE_BALANCES {
        bigint id PK
        bigint employee_profile_id FK
        int year
        decimal vacation_leave
        decimal sick_leave
        decimal remaining_leave
    }

    CASH_ADVANCE_APPLICATIONS {
        bigint id PK
        bigint employee_profile_id FK
        decimal amount
        string purpose
        string status
        int number_of_installments
    }

    CASH_CHARGES {
        bigint id PK
        bigint employee_profile_id FK
        bigint branch_id FK
        decimal total_amount
        decimal installment_per_cutoff
        decimal remaining_balance
        string status
    }

    SHIFTS {
        bigint id PK
        string name
        time start_time
        time end_time
        string class_code
        string room
    }

    EMPLOYEE_SHIFT_ASSIGNMENTS {
        bigint id PK
        bigint employee_profile_id FK
        bigint shift_id FK
    }

    PAYROLL_PERIODS {
        bigint id PK
        bigint branch_id FK
        bigint processed_by FK
        string name
        date period_start
        date period_end
        string status
    }

    PAYROLL_ENTRIES {
        bigint id PK
        bigint payroll_period_id FK
        bigint employee_profile_id FK
        bigint branch_id FK
        bigint dtr_id FK
        bigint cash_charge_id FK
        decimal gross_pay
        decimal net_pay
        string status
    }

    EMPLOYEE_ADDITIONAL_DEDUCTIONS {
        bigint id PK
        bigint payroll_entry_id FK
        bigint employee_profile_id FK
        string name
        decimal amount
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string table_name
        bigint record_id
        datetime created_at
    }

    LOGIN_HISTORIES {
        bigint id PK
        bigint user_id FK
        string ip_address
        datetime logged_in_at
        datetime logged_out_at
    }

    CALENDAR_EVENTS {
        bigint id PK
        bigint created_by FK
        bigint branch_id FK
        bigint approved_by FK
        string title
        date start_date
        date end_date
        string approval_status
    }
