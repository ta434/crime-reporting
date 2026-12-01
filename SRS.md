# Software Requirements Specification

## 1. Introduction
The Crime Reporting & Management System enables citizens to submit and track complaints and gives authorized police personnel tools for investigations. It uses role-based access, traceability and auditability.

## 2. Scope
Citizen, officer and administrator roles; complaint intake; evidence handling; investigation workflow; station and user management; reporting; notifications; audit logging.

## 3. Functional Requirements
### Authentication
FR-1 Registration shall validate unique email and hash passwords with bcrypt.
FR-2 Login shall restrict inactive/blocked accounts and regenerate session IDs.
FR-3 Password reset shall use a short-lived hashed token and reveal no account existence.
FR-4 Each operation shall enforce role authorization.

### Citizen
FR-5 Submit a complaint with title, category, description, address, date/time, priority and optional coordinates.
FR-6 Upload approved image, video, PDF or document evidence up to 10 MB each.
FR-7 View complaint history and status progression.

### Officer
FR-8 Officers may view only assigned cases.
FR-9 Update case status and add timestamped investigation notes.
FR-10 Generate printable case reports.

### Administrator
FR-11 Manage users, roles and stations.
FR-12 Assign stations and officers.
FR-13 View analytics and audit logs.

## 4. Non-Functional Requirements
NFR-1 Password cost shall use bcrypt.
NFR-2 Database access shall use PDO prepared statements.
NFR-3 UI output shall escape HTML context.
NFR-4 Mutating HTTP forms shall use CSRF tokens.
NFR-5 Session inactivity shall be 30 minutes and session cookies HTTP-only/SameSite.
NFR-6 Mobile layout shall support Bootstrap breakpoints.
NFR-7 Database operations shall be indexed and use InnoDB foreign keys.

## 5. Use Cases
- **Register/Sign in:** Citizen creates account or authenticates.
- **Report Crime:** Citizen enters incident, uploads evidence, receives complaint code.
- **Track Complaint:** Citizen retrieves status and investigation timeline.
- **Assign Case:** Admin chooses station/officer and records assignment in audit logs.
- **Investigate:** Officer changes status and adds notes/evidence.
- **Resolve/Close/Reject:** Authorized officer/admin updates final workflow status.
- **Analyze:** Administrator reviews totals, categories and audit trail.

## 6. System Architecture
Browser → Apache/PHP Router Pages → Models/Business Logic → PDO → MySQL. Static assets are served directly. Optional REST endpoint exposes session-protected JSON. A production deployment shall add load balancing, TLS termination, Redis sessions and object storage.

## 7. Data Entities
`users`, `police_stations`, `crime_categories`, `complaints`, `evidence`, `case_notes`, `case_status_history`, `notifications`, `password_resets`, `audit_logs`.

Relationships:
- One citizen has many complaints.
- One category has many complaints.
- One station/officer may have many complaints.
- One complaint has many evidence, notes and status histories.
- One user has many notifications and audit records.

## 8. External Interfaces
Google Maps API may provide map selection and geocoding. SMTP sends status and password notifications. No third-party secrets are committed.

## 9. Constraints and Assumptions
Online, unique complaint IDs, InnoDB foreign-key support, PHP file uploads enabled, and timezone synchronized. Emergency calls remain outside the application scope.

## 10. Acceptance Criteria
User registration and login work; authorized roles cannot access other role modules; complaint evidence is validated; status changes are recorded; assignments work; reports and audit data render; database foreign keys and indexes exist.
