# Architecture Decision Records

## ADR-001 — Goals do not affect savings

Decision:
Goal contributions are independent from savings accounts.

Reason:
Goals represent intentions/plans rather than actual bank balances.

Date:
2026-10-28

## ADR-002 — Guest-first landing, login on save

Decision:
The `+` page is the landing screen for everyone, including guests. Today, Reports, Goals, and Settings are empty shells until the user is signed in. Financial writes still require authentication. When a guest taps Save, the draft is stored in the server session (not localStorage) and they are prompted to log in or register. After authentication, the pending expense is persisted and they land on Today.

Reason:
Moneo is action-first. Opening the app should ask what to record, not demand an account. Login exists to keep records, not to get in the way of the first tap.

Date:
2026-10-29
