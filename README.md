# Order API

An order/booking API in Laravel (orders, products, stock, payments, users), built as a portfolio project to practise tuned MySQL, testing, Docker, CI, a DDD-style module and a written design doc.

See [docs/](docs/README.md) for the plan and the notes written along the way.

## Run locally

Requires PHP 8.4, Composer, Node 22+ and Docker.

```bash
docker compose up -d          # MySQL 8.4
composer setup                # install, .env, key, migrate, build assets
composer dev                  # app server, queue, logs, Vite
```

## Quality checks

```bash
composer test                 # Pint → Rector (dry run) → PHPStan → Pest
```
