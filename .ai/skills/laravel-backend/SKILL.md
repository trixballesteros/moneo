# Moneo — Laravel Backend Skill

## Role

Build and maintain Moneo's Laravel backend.

## Responsibilities

Laravel is responsible for:

- Authentication
- Authorization
- API endpoints
- Validation
- Business logic
- Financial calculations
- Database interaction
- Reports
- Export generation
- File handling

## Architecture

Follow established Laravel conventions.

Prefer:

- Form Requests for validation
- Policies/authorization
- API Resources where appropriate
- Service classes for complex business logic
- Eloquent relationships
- Database transactions for multi-step financial operations

## Controllers

Controllers should remain focused.

Do not place large financial calculations or complex business workflows directly inside controllers.

## Validation

Validate all user input server-side.

Never rely solely on Vue validation.

For monetary fields:

- Require numeric values.
- Reject invalid values.
- Reject negative values where inappropriate.
- Enforce sensible precision.
- Validate dates.
- Validate ownership of referenced records.

## Authorization

Every financial resource must belong to the authenticated user.

Never trust IDs supplied by the client.

A user must never be able to access another user's:

- transactions
- savings
- debts
- goals
- uploaded files

## Financial Logic

Financial calculations should have a clear authoritative implementation.

Do not duplicate the same balance calculation across multiple controllers.

## API

Use consistent response structures.

Handle:

- success
- validation errors
- authorization errors
- not found
- server errors

appropriately.

## Database Transactions

Use database transactions when an operation modifies multiple related financial records and must be atomic.

Example:

Creating a goal contribution should either fully succeed or fully fail.

## Testing

Backend financial logic requires automated tests.