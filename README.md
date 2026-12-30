# Library Search

![CI](https://github.com/SumaP2005/web-lab13-books/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-books-production.up.railway.app

Searches books by title or author, using the [Open Library](https://openlibrary.org/) API through our own PHP backend.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- The hosting platform builds the `Dockerfile` and deploys `main` only after the CI checks are green.
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/SumaP2005/web-lab13-books/actions/runs/52777182475
