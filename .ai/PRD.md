# Personal Finance Tracker

## Product Requirements Document (PRD)

**Project Type:** Personal Project  
**Primary Platform:** Mobile-first web application, later packaged as Android/iOS  
**Target Stack:** Laravel + Vue + MySQL + Capacitor  
**Document Status:** Initial Product Definition  
**Version:** 1.0

---

# 1. Product Overview

## 1.1 Product Name

Working name: **Personal Finance Tracker**

The final product name can be decided later.

## 1.2 Product Purpose

The application is a personal finance management tool designed to make daily financial tracking quick and easy while providing increasingly useful analysis over time.

The application allows the user to:

- Record expenses quickly.
- Record income/gains such as salary and side income.
- Categorize expenses into Needs, Wants, Savings, and Debt.
- Track actual savings held in different banks/accounts.
- Track debts and payments over time.
- Review financial activity by day using a calendar.
- Analyze spending, income, savings, and debt through reports.
- Create financial goals that are tracked independently from actual savings.
- Track progress toward goals.
- Upload an image when a goal is completed.
- Preserve completed goals as a history of achievements.
- Export financial data to Excel.

The application should feel **simple and fast for daily use**, while becoming more powerful as historical data accumulates.

---

# 2. Core Product Philosophy

The application should follow these principles:

### 2.1 Fast daily entry

Recording an expense should take only a few taps.

The user should not need to navigate through several screens simply to record a ₱100 purchase.

### 2.2 Action-first

The application opens on the **+** action screen.

The primary purpose of opening the app is to record financial activity quickly.

The user can then review today's activity on the **Today** page.

### 2.3 Financial records are the source of truth

Reports, dashboards, totals, charts, and summaries should be calculated from stored financial records.

The application should avoid storing duplicated calculated totals when they can be derived from underlying transactions.

### 2.4 Goals are independent

Goals are **not savings accounts**.

A goal represents an intention or target.

Goal contributions must NOT deduct from or modify the balance of an actual savings account.

### 2.5 Historical data should be preserved

Financial records should not silently disappear.

Editing and deletion should be handled carefully because historical records affect reports.

### 2.6 Mobile-first

The application should primarily be designed for phone usage.

The interface should also work well on desktop browsers.

---

# 3. Primary Navigation

The primary navigation is:

**Reports | Today | + | Goals | Settings**

The **+** button is a floating action button rather than an ordinary navigation item.

The application opens to:

**+**

The + action screen asks what the user wants to record.

Navigation concept:

```text
┌──────────────────────────────────┐
│                                  │
│          CURRENT PAGE            │
│                                  │
│                                  │
│                                  │
├──────────────────────────────────┤
│ Reports   Today    ＋   Goals   ⚙ │
└──────────────────────────────────┘
```

The floating + button should visually stand apart from the navigation bar.

---

# 4. Main Screens

The MVP contains these primary areas:

1. Today
2. Reports
3. Calendar
4. Goals
5. Settings
6. Savings
7. Debt

Savings and Debt may be accessed through the relevant Today actions, Reports, or Settings depending on final UX design.

---

# 5. TODAY PAGE

## 5.1 Purpose

Today is the daily review page.

It is used to inspect today's financial activity after records have been added from the + screen.

It should make it easy to:

1. Review today's activity.
2. Tap an existing transaction to view or edit it.

## 5.2 Information displayed

The page should show:

- Current date.
- Total spending today.
- Today's expenses.
- Today's gains/income.
- Today's savings contributions.
- Today's debt payments.
- Today's net financial position.

Example:

```text
Wednesday
October 28, 2026

Today's Spending
₱1,250

NEEDS
Food             ₱450
Transport         ₱80
Bills            ₱500

WANTS
Coffee           ₱120
Shopping         ₱100

────────────────────

Money In
Salary             ₱0
Sideline           ₱0

────────────────────

Net
-₱1,250
```

## 5.3 Today's transaction list

Transactions should be itemized.

Each item should display at minimum:

- Category/type
- Description or note
- Amount
- Time or date where appropriate

The user should be able to tap a transaction to view/edit it.

---

# 6. FLOATING ADD BUTTON

The **+** action screen is the default landing page.

This is intentional. Moneo is action-oriented.

When the user opens the app, the primary question should be:

**What do you want to add?**

rather than:

**Here is your dashboard.**

The floating + button is one of the most important UI elements.

Opening the app, or pressing +, shows the primary financial actions.

```text
What do you want to add?

💸 Expense
💰 Gain / Income
🏦 Savings
💳 Debt Payment
```

The exact presentation may be a floating action menu, bottom sheet, or modal.

The interaction should require minimal taps.

---

# 7. EXPENSES

## 7.1 Expense concept

An expense represents money spent.

Every expense should contain at minimum:

- Amount
- Date
- Category
- Financial bucket
- Optional note/description

Optional future fields:

- Merchant
- Receipt
- Payment method
- Location
- Tags

These are not required for the initial MVP.

---

# 8. EXPENSE BUCKETS

Expenses are organized into four major financial buckets:

### Needs

Examples:

- Food
- Transportation
- Rent
- Utilities
- Healthcare
- Groceries

### Wants

Examples:

- Shopping
- Entertainment
- Hobbies
- Eating out
- Non-essential purchases

### Savings

Savings is treated as a separate financial activity internally, but is included as a major reporting bucket.

### Debt

Debt payments are treated separately from ordinary expenses internally, but appear as a major reporting category.

The system should maintain a clear distinction between:

- Expense
- Savings contribution
- Debt payment

even when reports group them together.

---

# 9. CATEGORIES

Categories should be configurable.

The application should have default categories but allow the user to add/edit categories through Settings.

Example:

```text
NEEDS
Food
Groceries
Transportation
Bills
Rent
Healthcare

WANTS
Shopping
Entertainment
Hobbies
Eating Out
Subscriptions
```

The user should eventually be able to:

- Add category
- Rename category
- Archive category
- Change bucket

Deleting categories should not break historical transactions.

If a category has historical records, it should preferably be archived rather than permanently deleted.

---

# 10. GAINS / INCOME

The application should allow the user to record money coming in.

The user refers to these as **Gains**, but the system may internally use the term `income`.

Default income types:

- Salary
- Sideline
- Other Income

Example:

```text
GAIN

Type:
[ Salary ]

Amount:
₱40,000

Date:
October 1

Note:
October salary
```

The user should be able to add additional income types later.

Income must be included in monthly and annual reports.

---

# 11. SAVINGS

## 11.1 Purpose

Savings represents **actual money saved and held in an account**.

Examples:

- BPI
- BDO
- GCash
- Maya
- Other bank/account

## 11.2 Account creation

A savings account is created once.

Example:

```text
Add Savings Account

Bank / Account Name:
BPI

Starting Balance:
₱10,000

[ Save ]
```

After creation, the user should not have to recreate the bank every time money is saved.

## 11.3 Subsequent contributions

Example:

```text
BPI

Current Balance
₱15,000

[ + Add Savings ]

Amount
₱2,000

Date
October 28

[ Save ]
```

The system creates a savings entry associated with the existing BPI account.

## 11.4 Savings history

Example:

```text
BPI

Oct 01    +₱10,000
Oct 10    +₱2,000
Oct 20    +₱1,000
Oct 28    +₱2,000

Current Balance
₱15,000
```

The application should preserve the individual contribution records.

---

# 12. DEBT

Debt follows a structure similar to Savings.

## 12.1 Debt account

A debt is created once.

Example:

```text
Add Debt

Name:
BPI Credit Card

Original Amount:
₱30,000

[ Save ]
```

## 12.2 Debt payments

Later:

```text
BPI Credit Card

Remaining
₱18,500

[ + Payment ]

Amount:
₱3,000

Date:
October 28
```

The payment should be associated with the existing debt.

## 12.3 Debt history

```text
BPI Credit Card

Original Debt       ₱30,000

Oct 05               -₱2,000
Oct 15               -₱1,500
Oct 28               -₱3,000

Remaining           ₱23,500
```

The exact debt calculation model can be expanded later to support interest, fees, and due dates.

---

# 13. GOALS

## 13.1 Fundamental rule

**Goals are completely separate from Savings.**

Goal contributions do not:

- Deduct from savings.
- Increase savings.
- Modify bank balances.
- Create savings transactions.

A goal is a tracking/planning mechanism.

Example:

```text
BPI Savings
₱50,000

Phone Goal
Target: ₱30,000
Progress: ₱18,000
```

The BPI balance remains:

**₱50,000**

regardless of the goal's progress.

---

# 14. Creating a Goal

A goal should contain:

- Goal name
- Target amount
- Target date
- Optional description
- Optional image
- Goal status

Example:

```text
Create Goal

Goal:
New Phone

Target Amount:
₱60,000

Target Date:
December 31, 2026

[ Create Goal ]
```

---

# 15. Goal Progress

A goal can receive contributions.

Example:

```text
PHONE

₱18,000 / ₱60,000

████████░░░░░░░

Remaining
₱42,000
```

Contribution history:

```text
Oct 01    ₱5,000
Oct 10    ₱3,000
Oct 20    ₱5,000
Oct 28    ₱5,000
```

These contributions are goal records only.

---

# 16. Goal Status

Goals should have clear visual states.

### Not Started

```text
🎯 New Phone

₱0 / ₱60,000

NOT STARTED
```

### Ongoing

```text
🎯 New Phone

₱35,000 / ₱60,000

██████████░░░░

ONGOING
```

### Completed

```text
🏆 New Phone

₱60,000 / ₱60,000

GOAL COMPLETED

Completed October 28, 2026

[ View Completion Image ]
```

Completed goals must remain visible in the user's goal history.

They should never be automatically deleted.

---

# 17. Goal Completion

When the target amount is reached, the application should recognize that the goal is eligible for completion.

The user should be asked to submit a completion image.

Example:

```text
🎉 Goal Reached!

New Phone
₱60,000 / ₱60,000

Upload a photo of your completed goal.

[ Upload Image ]

[ Complete Goal ]
```

The uploaded image should be stored against the goal.

The completed goal should remain accessible in the Completed Goals section.

---

# 18. Goal Expiration

Reaching the target date does not automatically mean the goal was completed.

If the target date arrives and the target amount has not been reached, the system should identify the goal as needing attention.

Possible future statuses:

- Expired
- Extended
- Cancelled

The MVP may use:

- Not Started
- Ongoing
- Completed

and allow the user to extend or manage unfinished goals manually.

---

# 19. CALENDAR

Calendar is part of the MVP.

## 19.1 Purpose

The calendar provides an easy way to inspect historical daily activity.

## 19.2 Calendar view

The default view is a monthly calendar.

Example:

```text
          October 2026

Mon Tue Wed Thu Fri Sat Sun
             1   2   3   4
 5   6   7   8   9  10  11
12  13  14  15  16  17  18
19  20  21  22  23  24  25
26  27  28  29  30  31
```

Selecting a date displays that day's activity.

Example:

```text
October 23

Expenses
Food             ₱450
Shopping         ₱900
Transport         ₱80

Gains
Sideline        ₱1,500

Savings
BPI             ₱2,000

Debt
Credit Card      ₱500

Total Spending  ₱1,430
```

---

# 20. Future Calendar Enhancement

The calendar may eventually display spending intensity.

For example:

- Low spending
- Average spending
- High spending

This can be represented visually.

This is optional for MVP.

---

# 21. REPORTS

Reports should provide progressively broader analysis.

Primary report periods:

- Daily
- Weekly
- Monthly
- Annual

The Reports section should allow the user to switch between these periods.

For the initial reports experience, Today remains the detailed daily activity
view. Reports focus on broader patterns:

- Weekly reports show spending by day.
- Monthly reports show total spending by week within the month.
- Annual reports show total spending by month within the year.

The report period navigation uses the current day as its initial anchor and
allows moving to the previous or next week, month, or year.

---

# 22. DAILY REPORT

The Daily report should prioritize detailed information.

Example:

```text
October 28

NEEDS
Food                ₱450
Transport             ₱80
Bills                ₱500
                    ─────
                   ₱1,030

WANTS
Coffee               ₱120
Shopping             ₱100
                    ─────
                     ₱220

SAVINGS
BPI                ₱2,000

DEBT
Credit Card          ₱500

────────────────────────

TOTAL OUT           ₱3,750
```

The user should be able to expand categories to see itemized transactions.

---

# 23. WEEKLY REPORT

The weekly report should focus on patterns.

Primary visualization:

**Spending by day**

Example:

```text
Mon   █████
Tue   ███
Wed   ████████
Thu   ██
Fri   ████████████
Sat   █████
Sun   ███
```

The report should identify:

- Highest spending day
- Lowest spending day
- Total spending
- Average daily spending
- Needs spending
- Wants spending
- Savings
- Debt
- Income

The user should be able to click/tap a day to inspect its transactions.

---

# 24. MONTHLY REPORT

The monthly report should combine financial analysis and trends.

It should display:

### Income

- Salary
- Sideline
- Other income
- Total income

### Spending

- Needs
- Wants
- Debt
- Total spending

### Savings

- Savings contributions
- Savings by account

### Net

The report should calculate an appropriate monthly net figure based on the application's financial model.

Possible summary:

```text
OCTOBER

Income             ₱45,000

Needs              ₱14,000
Wants               ₱5,000
Debt                ₱3,500

Savings             ₱10,000

Total Out           ₱32,500

Remaining           ₱12,500
```

The exact definition of "Remaining" should be documented in implementation so it is not confused with actual bank balances.

---

# 25. MONTHLY VISUALIZATIONS

Potential MVP visualizations:

### Spending distribution

Needs vs Wants vs Debt.

### Income vs spending

Compare total monthly income against outgoing financial activity.

### Savings

Display savings contributions and/or savings growth.

### Category breakdown

Show which categories consumed the most money.

The application should avoid displaying charts simply for decoration.

Every visualization should answer a useful question.

---

# 26. ANNUAL REPORT

The annual report should primarily show monthly trends.

The annual report's primary breakdown is one total per month within the year.
Its period heading should use a clear label such as `Year 2026`.

Example:

```text
2026 Spending

Jan   ███████
Feb   █████
Mar   █████████
Apr   ██████
May   ███████
Jun   █████
Jul   ███████████
...
```

The user should be able to switch between:

- Spending
- Income
- Savings
- Debt

The report should show annual totals.

Example:

```text
2026 SUMMARY

Total Income       ₱540,000
Total Spending     ₱290,000
Total Savings      ₱120,000
Total Debt Paid     ₱45,000

Highest Spending Month
December

Highest Income Month
December
```

---

# 27. REPORT INTERACTION

Reports should be interactive where appropriate.

Example:

User taps:

**Friday**

↓

```text
Friday — October 23

Food                ₱450
Transport             ₱80
Shopping             ₱900
Entertainment         ₱500

Total              ₱1,930
```

The user should be able to drill down from:

**Annual → Month → Week → Day → Transaction**

where practical.

---

# 28. SETTINGS

Settings should initially contain:

### Categories

- Manage expense categories
- Manage income types

### Savings

- Manage savings accounts

### Debt

- Manage debt accounts

### Export

- Export data to Excel

### Application

- Currency
- Appearance
- Other basic preferences

Additional settings can be added later.

---

# 29. EXCEL EXPORT

The application must support exporting the user's financial data.

The exported workbook should ideally contain separate sheets:

```text
Finance_2026.xlsx

Summary
Transactions
Income
Savings
Debt
Goals
```

The export should preserve:

- Dates
- Categories
- Amounts
- Notes
- Accounts
- Goal information
- Contribution history

The export should be readable and useful outside the application.

---

# 30. DATA MODEL

The initial conceptual data model is:

```text
User
 │
 ├── Transactions
 │
 ├── Savings Accounts
 │      │
 │      └── Savings Entries
 │
 ├── Debt Accounts
 │      │
 │      └── Debt Payments
 │
 └── Goals
        │
        ├── Goal Contributions
        └── Goal Completion Image
```

Potential core entities:

### User

Represents the application user.

### Transaction

Represents ordinary financial activity.

### Category

Represents an expense category.

### Income Type

Represents salary, sideline, etc.

### Savings Account

Represents a real savings account/bank.

### Savings Entry

Represents a contribution or adjustment to a savings account.

### Debt Account

Represents an actual debt.

### Debt Payment

Represents a payment toward a debt.

### Goal

Represents a financial target.

### Goal Contribution

Represents progress toward a goal.

### Goal Proof

Represents the completion image.

---

# 31. Important Data Integrity Rules

These rules must be treated as application-level requirements.

1. Goals must never modify actual savings balances.

2. Goal contributions must remain independent from savings transactions.

3. Creating a savings contribution must reference an existing savings account.

4. Creating a debt payment must reference an existing debt account.

5. Reports must derive totals from financial records.

6. Historical records must not be silently modified by unrelated records.

7. Archived categories must remain usable for displaying historical transactions.

8. Completed goals must remain in the database.

9. Completion images must remain associated with their goals.

10. Financial calculations must use decimal-safe monetary representations.

11. The application should never use floating-point arithmetic for monetary calculations where avoidable.

12. Dates must be stored consistently and interpreted according to the user's configured timezone.

---

# 32. Authentication

The MVP should support basic user authentication.

Required:

- Registration
- Login
- Logout
- Password reset

The system should ensure that one user's financial records cannot be accessed by another user.

---

# 33. Mobile UX Requirements

The application should be designed primarily for phone screens.

Requirements:

- Responsive layout
- Touch-friendly controls
- Large tap targets
- Bottom navigation
- Floating action button
- Bottom sheets where appropriate
- Minimal typing
- Clear numeric input
- Mobile-friendly date selection
- Mobile-friendly image upload
- Fast loading
- Appropriate loading states
- Clear error messages

---

# 34. Desktop UX

Desktop should be supported but is secondary to mobile.

On larger screens:

- Content may use a wider dashboard layout.
- Tables may display more columns.
- Reports may show multiple visualizations simultaneously.
- Calendar can use a larger layout.
- Excel-like data presentation may be used where appropriate.

The desktop interface should still use the same underlying navigation and product concepts.

---

# 35. Technology Architecture

Target architecture:

```text
                    Mobile / Web
                         │
                         ▼
                     Vue.js
                         │
                    Capacitor
                   /           \
              Android          iOS
                         │
                         ▼
                    Laravel API
                         │
                         ▼
                       MySQL
```

Laravel is responsible for:

- Authentication
- API
- Business logic
- Database
- Financial calculations
- Reports
- Export generation
- File management

Vue is responsible for:

- UI
- Navigation
- Forms
- Charts
- Interactive reports
- Calendar
- Goal displays

Capacitor is responsible for:

- Mobile packaging
- Native device integration
- Camera/file capabilities
- Android/iOS builds

---

# 36. PWA

The Vue application should also be designed to function as a Progressive Web App where practical.

The PWA should support:

- Installable experience
- Responsive interface
- Appropriate app icon
- Mobile-friendly layout
- Fast loading

The PWA is not required to replace the eventual Android/iOS application.

---

# 37. Android Distribution

The application should eventually be packaged using Capacitor and prepared for Android distribution through Google Play.

The project should be structured so that the web application remains the primary frontend rather than maintaining a completely separate Android implementation.

---

# 38. MVP Scope

The MVP includes:

## Daily Finance

- Add expense
- Add gain/income
- Categorize expenses
- View today's activity
- Edit transactions
- Delete/void transactions safely

## Calendar

- Monthly calendar
- Navigate months
- Select day
- View daily activity

## Savings

- Create savings account
- Add savings contribution
- View balance
- View history

## Debt

- Create debt account
- Add payment
- View remaining balance
- View payment history

## Goals

- Create goal
- Target amount
- Target date
- Add goal contribution
- View progress
- Not Started
- Ongoing
- Completed
- Completion image
- Completed goal history

## Reports

- Daily
- Weekly
- Monthly
- Annual
- Basic visualizations
- Drill-down into underlying data

## Settings

- Categories
- Income types
- Accounts
- Export
- Basic preferences

## Export

- Excel export

---

# 39. Explicitly OUT OF MVP

The following should not be implemented unless specifically decided later:

- Automatic bank synchronization
- Open banking integrations
- Receipt OCR
- AI financial advice
- Investment tracking
- Cryptocurrency tracking
- Family/shared accounts
- Multiple-user household budgets
- Advanced debt interest calculations
- Automatic financial forecasting
- Automatic bill detection
- Bank transaction importing
- Complex recurring transaction automation
- Credit score tracking
- Tax calculations

These may become future versions.

---

# 40. Future Features

Potential future versions may include:

### Smart Insights

```text
"You spent 18% more on Wants this month."

"Friday is consistently your highest-spending day."

"Your average monthly savings increased by 12%."
```

### Recurring transactions

Examples:

- Salary
- Rent
- Netflix
- Internet
- Monthly savings

### Receipt scanning

Take a photo of a receipt and automatically extract:

- Merchant
- Date
- Total
- Items
- Category

### Advanced goals

- Automatic monthly contribution recommendation
- Multiple milestones
- Goal deadlines
- Goal priority
- Goal categories

### Financial forecasting

Predict:

- End-of-month spending
- Expected savings
- Goal completion date

---

# 41. Non-Functional Requirements

The application should be:

### Reliable

Financial records must be persisted correctly.

### Secure

Users must only access their own data.

### Maintainable

Backend and frontend code should use clear architecture and conventions.

### Testable

Financial calculations should have automated tests.

### Responsive

The application should work on common mobile and desktop screen sizes.

### Accessible

Text, buttons, controls, and charts should be usable by people with different accessibility needs.

### Performant

The Today page should load quickly even when the user has a large transaction history.

---

# 42. AI Development Rules

AI coding agents working on this project must follow these rules.

### Rule 1 — Read before changing

Before modifying code, inspect the existing implementation.

### Rule 2 — Do not rewrite unnecessarily

Do not replace working architecture simply because another approach is available.

### Rule 3 — Preserve product rules

The PRD is the source of truth for financial behavior.

### Rule 4 — No invented financial behavior

If a behavior is not defined, do not silently invent financial logic.

Ask for clarification or identify the ambiguity.

### Rule 5 — Protect financial data

Never implement destructive database operations without considering historical records.

### Rule 6 — Test financial calculations

Changes affecting money, reports, balances, or goals require appropriate tests.

### Rule 7 — Keep frontend and backend responsibilities clear

Laravel handles authoritative business logic.

Vue handles presentation and interaction.

### Rule 8 — Maintain mobile-first design

New interfaces must work well on mobile.

### Rule 9 — Reuse existing components

Do not create duplicate buttons, cards, modals, input components, or chart wrappers when reusable components already exist.

### Rule 10 — Keep the application visually consistent

Follow the established design system.

---

# 43. Definition of Done

A feature is not considered complete merely because the UI exists.

A feature is complete when:

1. The UI works.
2. Validation works.
3. Backend validation works.
4. Data is persisted correctly.
5. Authentication/authorization is respected.
6. Financial calculations are correct.
7. Relevant reports update correctly.
8. Mobile layout works.
9. Error states are handled.
10. Loading states are handled.
11. Relevant automated tests pass.
12. Existing functionality remains intact.

---

# 44. Primary User Flow

The ideal everyday experience is:

```text
OPEN APP
   │
   ▼
+ ACTION SCREEN
   │
   ├── Expense
   ├── Gain
   ├── Savings
   └── Debt Payment
         │
         ▼
   Save transaction
         │
         ▼
     TODAY updates
```

The user can open **Today** at any time to review the day's activity.

For historical analysis:

```text
Reports
   │
   ├── Daily
   ├── Weekly
   ├── Monthly
   └── Annual
         │
         ▼
      Chart
         │
         ▼
      Tap data
         │
         ▼
     Drill down
         │
         ▼
      Transactions
```

For goals:

```text
Goals
  │
  ▼
Create Goal
  │
  ▼
Set target + date
  │
  ▼
Add goal contributions
  │
  ▼
Progress increases
  │
  ├── Target reached
  │       │
  │       ▼
  │   Upload proof
  │       │
  │       ▼
  │    COMPLETED
  │
  └── Target not reached
          │
          ▼
       Ongoing
```

---

# 45. Product Success Criteria

The first version should succeed if the user can comfortably answer:

### "What did I spend today?"

Yes.

### "Where did my money go this week?"

Yes.

### "What did I spend this month?"

Yes.

### "How much did I earn this month?"

Yes.

### "How much did I put into savings?"

Yes.

### "How much do I still owe?"

Yes.

### "What are my savings accounts and their balances?"

Yes.

### "What am I currently saving toward?"

Yes.

### "How close am I to my goals?"

Yes.

### "What did I spend on October 10?"

Yes.

### "Can I take my data out of the application?"

Yes.

---

# 46. Final Product Definition

The application is a **personal financial tracking and analysis system** centered around a fast daily transaction-entry experience.

Its core model is:

```text
             PERSONAL FINANCES
                    │
       ┌────────────┼────────────┐
       │            │            │
      MONEY IN    MONEY OUT    PLANNING
       │            │            │
   Salary       Needs          Goals
   Sideline     Wants
   Other        Debt
                Savings
                    │
                    ▼
                REPORTS
                    │
       ┌────────────┼────────────┐
       │            │            │
      Daily       Weekly      Monthly
                                  │
                                  ▼
                               Annual
```

The most important distinction in the entire system is:

**Actual financial records and future intentions are separate.**

Savings represents actual money.

Debt represents actual obligations.

Expenses represent actual spending.

Income represents actual money received.

Goals represent what the user wants to accomplish with their money.

This distinction should remain intact throughout the entire implementation.
