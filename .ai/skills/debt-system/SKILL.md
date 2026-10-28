# Moneo — Debt System Skill

## Role

Implement actual debt tracking.

## Debt Model

A debt account represents an actual outstanding obligation.

Examples:

- Credit card
- Personal loan
- Bank loan
- Other debt

## Account Creation

A debt is created once.

Example:

```text
BPI Credit Card
Original amount: ₱30,000
```

## Payments

Payments reference the existing debt account.

Example:

```text
Oct 05   -₱2,000
Oct 15   -₱1,500
Oct 28   -₱3,000
```

## Required Data

Debt account:

- Name
- Original amount
- Date
- User

Payment:

- Debt account
- Amount
- Date
- Optional note

## Remaining Balance

The remaining balance must be calculated consistently.

Do not maintain multiple conflicting balance values.

## Reporting

Debt should appear in:

- Today
- Calendar
- Daily reports
- Weekly reports
- Monthly reports
- Annual reports
- Excel export

## Future

Potential future support:

- Interest
- Fees
- Due dates
- Minimum payments
- Payment schedules

Do not implement advanced debt calculations without explicit requirements.