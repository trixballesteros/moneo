# Moneo — Goals System Skill

## Role

Implement Moneo's goal tracking system.

## Critical Product Rule

Goals are NOT Savings.

Goal contributions do not modify actual savings balances.

Example:

```text
BPI Savings = ₱50,000

Phone Goal:
Target = ₱60,000
Progress = ₱20,000

BPI Savings remains ₱50,000.
```

## Goal Fields

A goal may contain:

- Name
- Target amount
- Target date
- Description
- Status
- Created date
- Completed date

## Contributions

A goal may have multiple contributions.

Each contribution contains:

- Goal
- Amount
- Date
- Optional note

## Statuses

MVP:

- Not Started
- Ongoing
- Completed

## Progress

Calculate:

```text
progress = total goal contributions / target amount
```

Cap visual progress at 100%.

## Completion

When the target is reached:

1. Notify the user.
2. Offer completion flow.
3. Allow image upload.
4. Mark goal completed.
5. Preserve the goal permanently in history.

## Completion Image

A completed goal may contain a proof/completion image.

The image should be stored securely.

The user should be able to view it later.

## Target Date

Do not automatically mark a goal completed merely because the target date arrives.

If the target date passes before completion, the goal should require user action.

Future statuses may include:

- Expired
- Extended
- Cancelled

## Goal UI

Separate goals into:

- Not Started
- Ongoing
- Completed

Completed goals should feel celebratory.

## No Automatic Savings Link

Do not automatically connect a goal to a savings account unless the product specification explicitly introduces that feature later.