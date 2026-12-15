# Moneo

Moneo is a mobile-first personal finance tracker built with Laravel, Inertia, and Vue.

## Local setup

On a fresh checkout, install PHP and Composer, plus Node.js and npm. Then run:

```sh
composer setup
composer dev
```

Open the URL printed by the development server. On existing installations, run `php artisan migrate` to apply outstanding migrations. The `FINANCE_TIMEZONE` setting defaults to `Asia/Manila` and controls the dates used for Today, new entries, and report defaults.

## Checks

```sh
composer ci:check
npm run build
```

For a mobile smoke test on a test account, choose a currency before adding records. Record an expense and confirm the same amount and date in Today, Reports, Calendar, and the Excel export. Record a savings deposit and withdrawal, then verify the balance and net savings. Edit, archive, and restore a goal. On a phone, install Moneo from a browser over HTTPS, open it once online, then go offline and reload to verify the offline page. Reconnect and confirm online navigation resumes.
