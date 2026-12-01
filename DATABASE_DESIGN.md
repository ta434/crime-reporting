# Database & Deployment Design

## ER Diagram (Text)
```mermaid
erDiagram
  USERS ||--o{ COMPLAINTS : submits
  USERS ||--o{ CASE_NOTES : writes
  USERS ||--o{ CASE_STATUS_HISTORY : changes
  USERS ||--o{ NOTIFICATIONS : receives
  USERS }o--|| POLICE_STATIONS : belongs_to
  POLICE_STATIONS ||--o{ COMPLAINTS : handles
  CRIME_CATEGORIES ||--o{ COMPLAINTS : classifies
  COMPLAINTS ||--o{ EVIDENCE : has
  COMPLAINTS ||--o{ CASE_NOTES : has
  COMPLAINTS ||--o{ CASE_STATUS_HISTORY : has
  COMPLAINTS ||--o{ NOTIFICATIONS : triggers
```

## Indexing Strategy
- Unique: user email, complaint code, category name.
- Foreign-key columns are indexed.
- Dashboard queries use status, category, citizen, officer, station and created-at indexes.
- User and notification read filtering use composite indexes.
- Audit and status timeline queries use complaint and created-at indexes.

## State Transition Workflow
`pending → under_investigation → resolved`, `pending/under_investigation → closed/rejected`. The server should restrict transition combinations and retain history.

## Deployment
- PHP-FPM 8.3+ with Nginx/Apache; TLS 1.3.
- Separate least-privilege MySQL account.
- Automated database backups and encrypted evidence storage.
- Redis for session and notification queues in a scaled deployment.
- Run migrations and use prepared SQL releases; never expose `database/schema.sql` over HTTP.
