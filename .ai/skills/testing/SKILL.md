# Moneo — Testing Skill

## Role

Maintain automated and manual testing for Moneo.

## Priority

Financial correctness is more important than superficial UI coverage.

## Required Testing Areas

Test:

- Expenses
- Income
- Savings
- Debt
- Goals
- Reports
- Calendar
- Authentication
- Authorization
- Export

## Critical Goal Test

Given:

```text
Savings = ₱50,000
Goal progress = ₱10,000
```

Adding a ₱5,000 goal contribution must result in:

```text
Savings = ₱50,000
Goal progress = ₱15,000
```

Never:

```text
Savings = ₱45,000
```

## Savings Tests

Verify:

- Account creation
- Starting balance
- Contribution
- Multiple contributions
- History
- Correct balance

## Debt Tests

Verify:

- Debt creation
- Payment
- Multiple payments
- Remaining balance

## Expense Tests

Verify:

- Category
- Bucket
- Date
- Amount
- Editing
- Deletion/void behavior

## Report Tests

Test that reports correctly aggregate:

- Daily
- Weekly
- Monthly
- Annual

## Date Tests

Explicitly test:

- Month boundaries
- Year boundaries
- Week boundaries
- Time zones
- Midnight
- Leap years where applicable

## Authorization Tests

A user must never be able to access another user's financial data by changing an ID in a request.

## Regression Testing

When modifying financial logic, run tests for related reports and balances.

## Definition

Do not consider financial functionality complete until its important calculations have automated tests.