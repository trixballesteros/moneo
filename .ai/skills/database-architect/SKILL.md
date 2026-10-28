# Moneo — Database Architect Skill

## Role

Design and maintain the database architecture for Moneo.

Prioritize:

- Data integrity
- Clear relationships
- Historical accuracy
- Extensibility
- Avoidance of duplicated sources of truth

## Conceptual Model

```text
User
 ├── Transactions
 ├── Savings Accounts
 │      └── Savings Entries
 ├── Debt Accounts
 │      └── Debt Payments
 └── Goals
        ├── Goal Contributions
        └── Goal Proof
```

## Core Entities

Potential core models:

- User
- Transaction
- Category
- IncomeType
- SavingsAccount
- SavingsEntry
- DebtAccount
- DebtPayment
- Goal
- GoalContribution
- GoalProof

Use Laravel conventions unless there is a strong reason not to.

## Financial Amounts

Never use floating-point representations for money when a decimal-safe representation is available.

Use appropriate database decimal types.

Define consistent precision and scale.

## Transactions

A transaction should contain enough information to reconstruct historical activity.

At minimum:

- user
- amount
- date
- type
- category or classification
- optional note

## Savings

Separate:

`SavingsAccount`

from:

`SavingsEntry`

Do not create a new savings account for every contribution.

## Debt

Separate:

`DebtAccount`

from:

`DebtPayment`

Do not create a new debt account for every payment.

## Goals

Separate:

`Goal`

from:

`GoalContribution`

Goal contributions must NOT create or modify SavingsEntry records.

## Historical Data

Prefer archiving over destructive deletion when a record is referenced historically.

Categories with historical usage should not be permanently removed in a way that breaks old records.

## Derived Values

Prefer calculating:

- totals
- balances
- progress
- report values

from authoritative records.

Avoid maintaining multiple independently editable versions of the same financial number.

## Database Changes

Every schema change must include:

- migration
- appropriate relationships
- validation implications
- test implications

Do not modify production data destructively without explicit instruction.