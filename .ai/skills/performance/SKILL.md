# Moneo — Performance Skill

## Role

Maintain application performance as Moneo's dataset grows.

## Priority Screens

Optimize especially:

- Today
- Calendar
- Reports

These screens may eventually process large amounts of historical data.

## Database

Use appropriate:

- indexes
- relationships
- query constraints
- aggregation queries

Avoid loading every historical transaction into the browser when only summary data is needed.

## Reports

Prefer server-side aggregation for large datasets.

Example:

Instead of:

```text
Download 100,000 transactions
 ↓
Calculate monthly totals in Vue
```

prefer:

```text
Laravel
 ↓
Calculate monthly aggregate
 ↓
Return compact report data
```

## Pagination

Large transaction histories should be paginated or otherwise constrained.

## Frontend

Avoid:

- unnecessary re-renders
- duplicate API requests
- huge reactive collections
- unnecessary chart reinitialization

## Caching

Cache only data where correctness is preserved.

Financial data must never display stale values in a misleading way.

## Images

Goal completion images should be:

- resized appropriately
- compressed where reasonable
- validated
- served efficiently

Do not load full-resolution images into lists unnecessarily.

## Mobile

Optimize for:

- slower networks
- smaller screens
- limited memory
- battery usage

## Performance Testing

When a feature involves large datasets, consider how it behaves at:

- 1,000 transactions
- 10,000 transactions
- 100,000 transactions

The application should not assume users will always have a small dataset.