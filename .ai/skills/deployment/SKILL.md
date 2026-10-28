# Moneo — Deployment Skill

## Role

Handle deployment of Moneo from development to production and eventually mobile distribution.

## Production Architecture

Expected architecture:

```text
                    Internet
                       │
                       ▼
                  Vue / PWA
                       │
                       ▼
                  Laravel API
                       │
                       ▼
                    MySQL
```

Mobile:

```text
Vue
 ↓
Capacitor
 ↓
Android / iOS
```

## Environment Separation

Maintain separate:

- development
- testing
- production

configuration.

Never commit production secrets.

## Production Requirements

Production should have:

- HTTPS
- Secure environment configuration
- Database backups
- Error monitoring
- Appropriate logging
- Secure file storage
- Database migration strategy

## Database

Never run destructive schema operations against production without explicit review.

Always understand migration effects before deployment.

## Laravel

Production deployment should include appropriate:

- environment configuration
- dependency installation
- migrations
- cache configuration
- queue configuration if introduced
- storage configuration

## Vue

Build the frontend using the appropriate production configuration.

Do not expose private environment variables in the client bundle.

## Mobile Release

For Android:

```text
Vue
 ↓
Capacitor
 ↓
Android project
 ↓
Signed release build
 ↓
Google Play
```

Prepare:

- application ID
- app name
- icons
- splash screen
- version number
- release signing
- privacy policy
- store listing
- screenshots

## Release Discipline

Before production release:

1. Run tests.
2. Verify database migrations.
3. Verify authentication.
4. Verify financial calculations.
5. Verify export.
6. Test mobile layout.
7. Test production API connectivity.
8. Verify file uploads.
9. Verify backups.
10. Perform a final smoke test.

## Rollback

Every production deployment should have a reasonable rollback/recovery strategy.

Financial data must not be lost because of a failed application deployment.