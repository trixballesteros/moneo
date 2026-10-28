# Moneo — Savings System Skill

## Role

Implement actual savings-account tracking.

## Critical Rule

Savings represents actual money held in savings accounts.

A savings account is created once.

Subsequent contributions reference that account.

## Example

```text
BPI
Starting balance: ₱10,000

Savings entries:
Oct 10 +₱2,000
Oct 20 +₱1,000
Oct 28 +₱2,000
```

## Do Not

Never create a new bank/account entity for every contribution.

## Account

A SavingsAccount should represent:

- Bank/account name
- Starting/opening balance
- Current derived balance
- User ownership

## Entry

A SavingsEntry represents an individual financial event associated with the account.

At minimum:

- Account
- Amount
- Date
- Optional note

## Balance

The displayed balance should derive from the account's authoritative financial records.

The exact formula must be consistent across the application.

## Goal Separation

Goal contributions MUST NOT:

- create savings entries
- modify savings balances
- deduct from savings accounts

## UI

Savings should display:

- Accounts
- Current balances
- Recent entries
- Entry history
- Add savings action

## Future

Potential future features:

- Transfers
- Withdrawals
- Interest
- Multiple account types
- Bank icons

Do not implement unless requested.