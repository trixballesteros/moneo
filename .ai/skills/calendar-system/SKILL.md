# Moneo — Calendar System Skill

## Role

Implement the financial activity calendar.

## MVP Requirement

Calendar is part of the MVP.

## Purpose

Allow users to quickly answer:

"What happened financially on this date?"

## Default View

Monthly calendar.

Users can navigate:

- Previous month
- Current month
- Next month

## Date Selection

Selecting a date should display that day's:

- Expenses
- Gains
- Savings
- Debt payments

along with appropriate totals.

## Example

```text
October 23

Expenses
Food          ₱450
Shopping      ₱900
Transport      ₱80

Gains
Sideline    ₱1,500

Savings
BPI         ₱2,000

Debt
Credit Card  ₱500
```

## Calendar Data

Calendar indicators should be derived from actual records.

Do not store duplicate daily totals simply for calendar display.

## Future Enhancement

Potential spending-intensity indicators:

- Low
- Normal
- High

This is optional.

## Navigation

Calendar may be accessed from the Today experience, Reports, or another appropriate UI location while preserving the primary navigation:

Reports | Today | + | Goals | Settings

Do not add unnecessary bottom-navigation items.