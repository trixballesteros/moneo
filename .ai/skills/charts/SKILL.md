# Moneo — Chart System Skill

## Role

Design and implement useful financial visualizations.

## Principle

Charts exist to communicate information, not decorate the interface.

Every chart should answer a useful question.

## Weekly

Primary chart:

**Spending by day**

Example:

```text
Mon █████
Tue ███
Wed ███████
Thu ██
Fri ███████████
Sat █████
Sun ███
```

The user should be able to identify the highest-spending day.

## Monthly

Potential charts:

- Spending distribution
- Income vs spending
- Savings
- Category breakdown

## Annual

Potential charts:

- Monthly spending
- Monthly income
- Monthly savings
- Monthly debt payments

## Interaction

Charts should support interaction when useful.

Example:

Tap Friday.

Display:

```text
Friday

Food          ₱450
Transport      ₱80
Shopping      ₱900

Total       ₱1,430
```

## Accessibility

Charts must have an accessible textual representation.

Do not make critical financial information available only through color or graphical interpretation.

## Responsive Behavior

Charts must work on small phone screens.

Avoid unreadable legends and excessive labels.

## Consistency

Use one charting library throughout the application unless a specific visualization requires another solution.