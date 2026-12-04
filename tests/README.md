# Calendar tests

The tests cover constructor data, the default Monday-to-Sunday range, optional
date bounds, and annual holiday filtering by country and an inclusive date range.
Holiday cases include year boundaries, intermediate months, leap days, repeated
annual occurrences, and results in chronological order. They also check that
filtering leaves the original holiday list and all supplied dates unchanged.

Appointment and Holiday fixtures use PHPUnit's `createStub()`, which skips their
database-backed constructors. The fixtures initialize the public data fields used
by Calendar. These are Calendar unit tests; they do not exercise persistence or
require a MySQL connection.

Render tests check the selected dates and today's highlight, escaped text,
annual holidays, and appointments that span midnight. The renderer returns an
HTML fragment without changing the Calendar's dates or writing output directly.

## Run with Docker

From the project root:

```bash
docker compose -f infra/docker-compose.yml run --rm --build phpunit
```

This builds a PHP 8.4 CLI image, installs Composer development dependencies, and
runs PHPUnit. It does not need the web service or MySQL. The `test` profile keeps
the PHPUnit service out of normal `docker compose up` runs.

## Run locally

With PHP 8.4 or newer, Composer, and the DOM, mbstring, XML, and XMLWriter extensions:

```bash
composer install
composer test
composer test -- --filter CalendarTest
```

`composer install` uses the versions in `composer.lock`. Dependencies and
PHPUnit's cache are ignored by Git.

## Holiday matching

Calendar matches the holiday's month and day in each year of the requested
range. The year stored on the Holiday object is not used for matching. A holiday
that occurs in two years is returned twice, as the same object; filtering does
not change its stored date. February 29 only matches dates in leap years.
