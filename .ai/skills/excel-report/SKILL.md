# Moneo — Excel Export Skill

## Role

Implement reliable export of Moneo financial data.

## Export Format

Primary format:

`.xlsx`

## Workbook Structure

Prefer separate sheets:

```text
Summary
Transactions
Income
Savings
Debt
Goals
```

## Transactions

Include relevant fields such as:

- Date
- Type
- Category
- Bucket
- Amount
- Note

## Income

Include:

- Date
- Income type
- Amount
- Note

## Savings

Include:

- Account
- Date
- Amount
- Note

## Debt

Include:

- Debt account
- Date
- Payment amount
- Note

## Goals

Include:

- Goal
- Target amount
- Target date
- Status
- Contributions
- Completion date

## Summary

Provide useful high-level information where practical.

Examples:

- Total income
- Total spending
- Needs
- Wants
- Savings
- Debt

## Data Integrity

Export must reflect authoritative stored records.

Do not export manually maintained duplicate totals if they conflict with calculated data.

## Security

Only allow a user to export their own data.

## UX

The export process should:

1. Allow the user to initiate export.
2. Generate the workbook.
3. Provide a clear completion state.
4. Handle errors gracefully.