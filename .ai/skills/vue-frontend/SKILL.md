# Moneo — Vue Frontend Skill

## Role

Build Moneo's frontend using Vue.

## Responsibilities

Vue handles:

- UI
- Navigation
- Forms
- User interaction
- Charts
- Calendar
- Goal displays
- Responsive layouts

Laravel remains the authoritative backend.

## Component Philosophy

Create reusable components for recurring UI patterns.

Examples:

- AmountInput
- TransactionItem
- CategorySelector
- FloatingActionButton
- BottomSheet
- EmptyState
- LoadingState
- SummaryCard
- ReportChart
- GoalCard

Do not create duplicates when an existing component can be reused.

## State

Keep state appropriately scoped.

Avoid unnecessary global state.

Server data should remain synchronized with Laravel.

## Forms

Forms should:

- validate obvious errors early
- show server validation errors
- preserve user input when possible
- clearly indicate submission state
- prevent accidental duplicate submissions

## Amount Input

Money input should be optimized for mobile.

Examples:

`₱250`

`₱1,250.50`

Avoid confusing formatting while typing.

## Responsive Design

Every new screen must be tested at:

- small phone
- large phone
- tablet
- desktop

## Error Handling

Never silently swallow API errors.

Show user-friendly feedback.

## Performance

Avoid unnecessary API requests.

Avoid excessive reactive computations on large datasets.

Paginate or aggregate large datasets appropriately.

## UI Consistency

Follow the project's established design system.

Do not introduce a new visual language for individual pages.