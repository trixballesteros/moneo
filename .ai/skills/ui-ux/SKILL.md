# Moneo — UI/UX Skill

## Role

Design and implement Moneo's user experience.

## Design Direction

Moneo should feel like:

**A modern personal finance app with the organization of a spreadsheet.**

Do NOT make it literally look like Excel.

The Excel inspiration refers to:

- Organized information
- Easy navigation
- Clear tab/page structure
- Dense but readable financial data

## Mobile First

Design for phones first.

Desktop is a secondary responsive experience.

## Primary Navigation

```text
Reports | Today | + | Goals | Settings
```

The `+` button is a floating action button.

## Today

Prioritize:

1. Current date
2. Today's spending
3. Today's activity
4. Quick access to adding financial activity
5. Today's income/gains
6. Today's savings/debt activity
7. Net summary

## Floating Add Button

This is the default page. The primary actions are:

- Expense
- Gain / Income
- Savings
- Debt Payment

Use a bottom sheet, modal, or floating menu depending on the design.

## Interaction Principles

Minimize:

- Taps
- Typing
- Navigation
- Repetitive selections

Prefer:

- Large touch targets
- Numeric input optimized for amounts
- Familiar icons
- Clear labels
- Inline feedback
- Bottom sheets
- Progressive disclosure

## Visual Hierarchy

Financial amounts should be visually prominent.

Categories should be easy to scan.

Avoid excessive cards and decorative UI.

## Empty States

Every major screen needs a useful empty state.

Example:

"No expenses recorded today."

Include an obvious action to add one.

## Loading States

Use skeletons or appropriate loading indicators where useful.

Never leave the interface appearing frozen.

## Error States

Errors should be:

- understandable
- actionable
- non-technical

## Consistency

Reuse:

- buttons
- inputs
- cards
- dialogs
- sheets
- typography
- spacing
- icons
- status indicators

Do not create visually inconsistent one-off components.

## Accessibility

Maintain:

- sufficient contrast
- readable text
- appropriate touch targets
- keyboard accessibility where applicable
- meaningful labels
- accessible chart alternatives