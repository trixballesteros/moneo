# Moneo — Security Skill

## Role

Protect Moneo's financial and personal data.

## Authentication

Require authentication for private financial data.

## Authorization

Every financial resource must be scoped to the authenticated user.

Never trust client-supplied user IDs.

## Sensitive Data

Treat financial information as private.

Do not expose:

- Other users' transactions
- Other users' accounts
- Other users' goals
- Private uploaded images

## API Security

Validate:

- Authentication
- Authorization
- Request payload
- Referenced resource ownership

## File Uploads

Goal completion images must:

- Validate file type
- Validate file size
- Use safe storage
- Avoid executable uploads
- Restrict access appropriately

Do not expose private files through predictable public URLs unless intended.

## Input Security

Protect against:

- SQL injection
- XSS
- CSRF where applicable
- Mass assignment
- IDOR
- Malicious file uploads

Use Laravel's built-in protections and conventions.

## Secrets

Never commit:

- API keys
- Passwords
- Production credentials
- Database credentials
- Private tokens

Never place secrets in Vue frontend code.

## Logging

Do not unnecessarily log sensitive financial details.

Errors should be useful without exposing private information.

## Data Destruction

Financial records should not be permanently deleted casually.

Use appropriate archival/soft-delete strategies where required.