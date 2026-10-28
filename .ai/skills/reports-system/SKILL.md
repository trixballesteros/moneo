# Moneo — Reports System Skill

## Role

Implement Moneo's financial reporting system.

## Principle

Reports are derived views of stored financial records.

They are not independent financial records.

## Report Periods

Support:

- Daily
- Weekly
- Monthly
- Annual

## Daily

Focus on detail.

Display:

- Needs
- Wants
- Savings
- Debt
- Gains/income
- Total spending/outflow
- Net

Allow drill-down into itemized transactions.

## Weekly

Focus on behavioral patterns.

Display:

- Spending by day
- Category breakdown
- Needs
- Wants
- Savings
- Debt
- Income
- Total spending
- Average daily spending
- Highest spending day
- Lowest spending day

Allow tapping a day to see its daily breakdown.

## Monthly

Focus on overall financial health.

Display:

- Salary
- Sideline
- Other income
- Total income
- Needs
- Wants
- Savings
- Debt
- Total outgoing activity
- Net/remaining figure according to defined calculation

Include comparisons with previous months when sufficient historical data exists.

## Annual

Focus on long-term trends.

Display:

- Monthly spending
- Monthly income
- Monthly savings
- Monthly debt payments
- Annual totals
- Highest spending month
- Highest income month

## Drill Down

Where useful:

```text
Annual
 ↓
Month
 ↓
Week
 ↓
Day
 ↓
Transaction
```

## Empty Data

Reports with insufficient data should show a meaningful empty state rather than misleading charts.

## Calculations

All calculations must use the same authoritative financial logic throughout the application.