# Moneo — Expense System Skill

## Role

Implement and maintain expense tracking.

## Expense Definition

An expense represents money spent.

## Required Data

An expense requires:

- Amount
- Date
- Category
- Financial bucket

Optional:

- Note
- Merchant
- Receipt
- Payment method

Only implement optional fields when supported by the current product scope.

## Buckets

Expense reporting uses:

- Needs
- Wants

Savings and Debt are tracked as separate financial activity but are included in reporting.

## Default Categories

Needs:

- Food
- Groceries
- Transportation
- Bills
- Rent
- Healthcare

Wants:

- Shopping
- Entertainment
- Hobbies
- Eating Out
- Subscriptions

The user may modify categories.

## Add Flow

The expense flow should be fast.

Preferred flow:

```text
+
 ↓
Expense
 ↓
Category
 ↓
Amount
 ↓
Optional note
 ↓
Save
```

Do not require unnecessary information.

## Editing

Users may edit an expense.

Reports must update after edits.

## Deletion

Avoid irreversible deletion where it would compromise financial history.

Use appropriate soft-delete, void, or archival behavior according to the established architecture.

## Reporting

Expenses must be available to:

- Today
- Calendar
- Daily report
- Weekly report
- Monthly report
- Annual report
- Excel export