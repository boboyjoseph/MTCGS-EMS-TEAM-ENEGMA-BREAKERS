# DFD Level 1 - Record Biometric Attendance

## Process 2.0: Record Biometric Attendance

This DFD decomposes biometric fingerprint attendance processing, including device and location validation, fingerprint matching, attendance recording, DTR synchronization, and notification delivery.

```mermaid
flowchart LR
    EMP[Employee]
    BIO[Biometric Scanner / Device]
    ADM[Admin / Finance Staff]

    P21((2.1<br/>Validate Device<br/>Identity))
    P22((2.2<br/>Validate Attendance<br/>Location and Time))
    P23((2.3<br/>Verify Registered<br/>Fingerprint))
    P24((2.4<br/>Match Employee to<br/>Branch))
    P25((2.5<br/>Determine Attendance<br/>Type and Status))
    P26((2.6<br/>Record Attendance<br/>and Metadata))
    P27((2.7<br/>Generate or Update<br/>DTR))
    P28((2.8<br/>Send Attendance<br/>Notification))

    D1[(D1 Device and<br/>Branch Records)]
    D2[(D2 Employee, Admin,<br/>and Finance Profiles)]
    D3[(D3 Attendance<br/>Records)]
    D4[(D4 DTR Records)]
    D5[(D5 Notification<br/>Records)]

    MAIL[(Email Service)]
    LIVE[(Broadcast /<br/>Real-Time Event)]

    BIO -->|Device serial, MAC, Wi-Fi, laptop MAC, credential, timestamp| P21
    BIO -->|GPS coordinates and location metadata| P22
    BIO -->|Fingerprint template and clock action| P23

    P21 <-->|Registered device, serial, MAC, branch, credential, status| D1
    P21 -->|Device identity accepted| P22
    P21 -->|Device rejected or unregistered| BIO

    P22 <-->|Device GPS location and allowed settings| D1
    P22 -->|Location/time validation accepted| P23
    P22 -->|Outside location or stale timestamp| BIO

    P23 <-->|Registered fingerprint templates| D2
    P23 -->|Fingerprint match result| P24
    P23 -->|Fingerprint not recognized| BIO

    P24 <-->|Employee/admin/finance profile and branch| D2
    P24 <-->|Assigned device branch| D1
    P24 -->|Matched profile and branch| P25
    P24 -->|Branch mismatch or inactive employee| BIO

    EMP -->|Clock-in or clock-out action| P25
    ADM -->|Admin/finance attendance action| P25
    P25 <-->|Existing attendance log for the date| D3
    P25 -->|AM In, AM Out, PM In, PM Out, or break status| P26
    P25 -->|Duplicate or invalid attendance action| BIO

    P26 <-->|Attendance record| D3
    P26 -->|Late, overtime, status, and verification method| D3
    P26 -->|Device MAC, serial, GPS, location, and timestamp metadata| D3
    P26 -->|Recorded attendance confirmation| BIO
    P26 -->|Recorded attendance data| P27

    P27 <-->|Employee DTR period| D4
    P27 <-->|Attendance log totals| D3
    P27 -->|Created or updated DTR| D4
    P27 -->|DTR synchronization status| P28

    P28 <-->|Employee account and notification recipient| D2
    P28 -->|Database notification| D5
    P28 -->|Email notification| MAIL
    P28 -->|Real-time broadcast| LIVE

    P28 -->|Attendance result and notification status| EMP
    P28 -->|Email delivery status| MAIL
    P28 -->|Broadcast status| LIVE
    P28 -->|Notification record| D5
```

## Subprocess Details

| Process | Description | Input | Output |
|---|---|---|---|
| 2.1 Validate Device Identity | Verifies that the scanner is registered, active, signed, and authorized for the branch. | Device serial, MAC address, credential, and device ID | Verified or rejected device |
| 2.2 Validate Attendance Location and Time | Checks GPS/Wi-Fi/laptop location and timestamp freshness when configured. | GPS/Wi-Fi/laptop metadata and device location | Location/time validation result |
| 2.3 Verify Registered Fingerprint | Compares the scanned fingerprint against registered templates. | Fingerprint template | Matched profile or unrecognized fingerprint |
| 2.4 Match Employee to Branch | Confirms that the matched profile belongs to the device's assigned branch. | Matched profile and device branch | Authorized employee profile |
| 2.5 Determine Attendance Type and Status | Determines AM/PM in/out or break action and checks duplicate entries. | Employee profile, action, existing attendance | Valid attendance type and status |
| 2.6 Record Attendance and Metadata | Updates the attendance log and stores device/location/verification metadata. | Validated attendance transaction | Saved attendance record |
| 2.7 Generate or Update DTR | Generates or updates the employee DTR for the current period. | Saved attendance and period | DTR record |
| 2.8 Send Attendance Notification | Sends database, email, and real-time notifications. | Saved attendance and employee account | Notification delivery status |

## Biometric Attendance Workflow

```text
Biometric scanner sends attendance transaction
                    |
                    v
Validate registered device and credential
                    |
                    v
Validate location and timestamp
                    |
                    v
Match fingerprint template
                    |
                    v
Verify employee belongs to assigned branch
                    |
                    v
Determine AM/PM clock action
                    |
                    v
Save attendance log and metadata
                    |
                    v
Generate/update DTR
                    |
                    v
Send email and real-time notification
```

## Fingerprint Registration Workflow

```text
Authorized admin or finance staff scans fingerprint
                    |
                    v
Check fingerprint duplicate across profiles
                    |
                    v
Store fingerprint template
                    |
                    v
Mark profile fingerprint as registered
                    |
                    v
Allow future biometric attendance
```

## Data Stores

| Data Store | Description |
|---|---|
| D1 Device and Branch Records | Device serial, MAC address, credential, status, branch, location, and GPS settings |
| D2 Employee, Admin, and Finance Profiles | Registered fingerprint templates, profile branch, and account status |
| D3 Attendance Records | Attendance date, AM/PM times, breaks, status, device, GPS, and verification method |
| D4 DTR Records | Period totals generated or updated from attendance logs |
| D5 Notification Records | Database notifications created for attendance and account events |

## External Systems

- **Biometric Scanner / C# Attendance Application**: Sends fingerprint and attendance transaction data.
- **Email Service**: Sends attendance recorded email notifications.
- **Broadcasting / Real-Time Channel**: Updates employee dashboard after successful attendance recording.

## Validation Rules

- Device serial and MAC address must match a registered active device.
- The device must be assigned to a branch.
- The attendance fingerprint must match an active registered profile.
- Employee/admin/finance profile must belong to the device's branch.
- Attendance timestamp must be sufficiently current.
- GPS/Wi-Fi/laptop verification must satisfy configured device requirements.
- Duplicate AM/PM and break actions must be prevented.
