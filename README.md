# Bincom Election Results Assessment

A small PHP/MySQL application for the three tasks in the Bincom preliminary developer assessment. It uses the supplied `bincom_test.sql` database and is designed to run locally with WAMP.

## Features

- View the announced party scores for an individual Delta State polling unit.
- Select an LGA and calculate party totals from `announced_pu_results` joined to `polling_unit`. The LGA-announcement table is intentionally not used for this calculation.
- Add a polling unit and save a score for each party in one database transaction.
- Prepared SQL statements, output escaping, basic CSRF protection, and server-side validation.

## Requirements

- WAMP with Apache, MySQL and PHP 8.0 or newer.
- PHP extensions `pdo_mysql` and `mbstring` enabled.

## Setup on WAMP but yeah you can use any setup of yoyr choice 

1. Copy the whole `bincom-election-results` folder into WAMP's `www` directory.
2. Open phpMyAdmin and create a database named `bincomphptest`.
3. Select the database, choose **Import**, and import `database/bincom_test.sql`.
4. If your MySQL version rejects the old dump because it contains zero dates, use the SQL import compatibility setting described below or import it using a compatible MySQL/MariaDB configuration. Do not edit table relationships or IDs.
5. After importing the original dump, run `database/assessment_adjustments.sql` in phpMyAdmin. This widens the results party-code column because the supplied `party` table includes `LABOUR`, which is longer than the original four-character results column.
6. Open `config/database.php`. The default WAMP settings are `127.0.0.1`, database `bincomphptest`, username `root`, and an empty password. Change them if your local WAMP credentials differ.
7. Visit `http://localhost/bincom-election-results/public/`.

## If the SQL import fails on zero dates

The supplied dump is an older MySQL export and contains `0000-00-00 00:00:00` values. Some newer MySQL installations reject these under strict SQL mode. If that happens, first check the exact error. For a local assessment database only, you can temporarily relax the SQL mode for the import session or use a local MariaDB/MySQL setting that accepts the legacy zero-date values. Keep the original data and schema intact; don't replace the date values with invented dates.

## Project layout

- `public/` — browser entry point and static assets.
- `app/Controllers/` — page actions and form submission.
- `app/Models/` — database queries and persistence.
- `app/Views/` — page templates.
- `config/` — database connection settings.
- `database/` — supplied SQL dump.

## Notes about the assessment logic

- The assessment identifies Delta State as `state_id = 25`.
- Polling-unit records use `polling_unit.lga_id`, which corresponds to `lga.lga_id` in the supplied dump.
- Individual polling-unit scores are linked through `announced_pu_results.polling_unit_uniqueid` to `polling_unit.uniqueid`.
- Question 2 totals are computed by summing the individual polling-unit scores for the selected LGA.
- Question 3 inserts the new polling-unit record first, then inserts all party scores. Both steps are wrapped in a transaction so a partial save is rolled back.

## Before submitting

Test each of the three pages using the supplied data. In particular, compare a selected LGA's calculated totals with a manual SQL query over its polling units. Do not claim the application is deployed until you have uploaded it to a public temporary host and checked the live link.
