# Moneo — Income System Skill

## Role

Implement and maintain income/gain tracking.

## Terminology

The user-facing concept may be called:

**Gains**

The internal financial concept may be called:

**Income**

## Default Types

- Salary
- Sideline
- Other Income

## Required Data

An income record requires:

- Amount
- Date
- Income type

Optional:

- Note
- Source

## Add Flow

```text
+
 ↓
Gain / Income
 ↓
Type
 ↓
Amount
 ↓
Optional note
 ↓
Save
```

## Reporting

Income must appear in:

- Today
- Calendar
- Monthly reports
- Annual reports
- Excel export

Weekly income may also be displayed where useful.

## Calculations

Income must be calculated from actual stored income records.

Do not manually maintain a "monthly income" field as the authoritative source.

## Future

Potential future income types:

- Freelance
- Bonus
- Gift
- Refund
- Investment income

Do not add these automatically unless requested.