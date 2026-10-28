# Moneo — Product Context Skill

## Product

Moneo is a personal finance tracker focused on quick daily financial entry and useful historical analysis.

The application tracks:

- Expenses
- Gains/income
- Savings
- Debt
- Goals

It also provides:

- Calendar history
- Daily reports
- Weekly reports
- Monthly reports
- Annual reports
- Charts
- Excel export

## Primary Navigation

The application uses:

**Reports | Today | + | Goals | Settings**

The `+` is a floating action button.

The `+` action screen is the default landing page.

## Core Philosophy

Moneo should be:

- Fast
- Simple
- Mobile-first
- Visually appealing
- Easy to understand
- Data-driven
- Reliable with financial calculations

## Fundamental Financial Model

### Expenses

Actual money spent.

Expenses are categorized into:

- Needs
- Wants

Debt payments are tracked separately but appear in reporting.

Savings contributions are also tracked separately but appear in reporting.

### Income/Gains

Actual money received.

Default types:

- Salary
- Sideline
- Other Income

### Savings

Actual money held in savings accounts.

A bank/account is created once.

Subsequent savings entries reference that account.

### Debt

Actual outstanding financial obligations.

A debt is created once.

Subsequent payments reference that debt.

### Goals

Goals are planning/tracking records.

A goal does NOT represent actual money in a bank.

Goal contributions do NOT modify savings balances.

## Critical Rule

If a user has:

BPI Savings = ₱50,000

and:

Phone Goal Progress = ₱20,000

BPI remains ₱50,000.

The goal is independent.

## Goal Statuses

MVP statuses:

- Not Started
- Ongoing
- Completed

Completed goals are never automatically deleted.

## User Experience

The user should be able to open Moneo and record an expense in seconds.

Avoid unnecessary forms, navigation, and typing.

## Reports

Reports must derive information from actual stored records.

The application should allow the user to understand:

- What happened today.
- What happened this week.
- What happened this month.
- What happened this year.
- Where money is going.
- How much money is coming in.
- How savings are progressing.
- How debt is progressing.
- How goals are progressing.