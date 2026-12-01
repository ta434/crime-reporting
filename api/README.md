# REST API Design

## Authentication
The included endpoint uses the existing PHP session cookie. Production integration should issue short-lived bearer tokens (JWT or OAuth2/OIDC), enforce rate limits and add API CSRF protections.

## Endpoints
- `GET /api/complaints.php`: current citizen complaints or all complaints for administrative roles.
- Suggested: `POST /api/complaints` create; `GET /api/complaints/{id}` track; `PATCH /api/complaints/{id}/status` update; `POST /api/complaints/{id}/evidence` upload; `POST /api/auth/login` authenticate.

## HTTP Responses
- 200 success
- 401 unauthenticated
- 403 unauthorized
- 404 missing
- 422 validation failure
- 429 rate limited
