# Laravel Event Ingestion Demo

Small Laravel API that accepts device/IoT events, handles duplicates properly (idempotency), stores them, and lets you list them with filters. Made as a technical task for a medior Laravel position (multi-tenant SaaS context).

## What’s actually done

- **POST** `/api/events` → receive events
    - validates JSON
    - stores only once (unique on `tenant_key` + `event_uid`)
    - returns 200 even on duplicates (no error)
    - queues a dummy background job after save
- **GET** `/api/events` → list events
    - filter by `tenant_key`, `device_uid`, `type`
    - sorted by `occurred_at DESC`
    - paginated (?page= &per_page=)
- Swagger docs available on the root page [here](http://localhost:8000)

## Quick start (recommended: Docker)

```bash
git clone <your-repo-url>
cd <project-folder>

chmod +x install.sh
./install.sh
```

`install.sh` does:
- starts docker-compose (app + db)
- composer install
- php artisan key:generate
- migrations + unique index
- starts server → [http://localhost:8000](http://localhost:8000)

After that open browser → [http://localhost:8000](http://localhost:8000)  
You’ll see Swagger UI with all endpoints documented.

## Example requests

Create event (repeatable – won’t duplicate):

```bash
curl -X POST http://localhost:8000/api/events \
  -H "Content-Type: application/json" \
  -d '{
    "tenant_key": "acme",
    "device_uid": "DEV-001",
    "event_uid": "evt_abc123",
    "type": "location",
    "occurred_at": "2025-12-15T14:30:00Z",
    "payload": {"lat": 40.1792, "lng": 44.4991, "accuracy": 8}
  }'
```

List events:

```bash
curl "http://localhost:8000/api/events?tenant_key=acme&type=location&per_page=10"
```

## How I thought about real multi-tenancy (not implemented)

Identification:
- Best → `X-Tenant-Key` header
- Also good → subdomain (`acme.myapp.com`)
- Possible → `tenant_id` inside JWT

Isolation:
- Simple way (what I used here) → `tenant_key` on every table + always filter
- Better → separate DB schemas (PostgreSQL)
- Strictest → separate databases per tenant (expensive)

Biggest risks in production:
- forgetting tenant filter → data leak
- queue jobs mixing tenants
- cache keys without tenant prefix
- reports/exports that cross tenants by mistake
- tenant-specific rate limits, configs, custom fields

## What I’d add in real production

- Sanctum or Passport + tenant-scoped policies
- per-tenant rate limiting
- structured JSON logging with tenant context
- Laravel Horizon + failed jobs dashboard
- move to PostgreSQL
- per-event-type stricter validation
- API versioning (`/v1/events`)
- basic metrics (Pulse or Prometheus)
- cleanup old idempotency records

## Time & notes

Spent ≈ 3-4 hours total. Stopped here because core logic + structure + explanation looked solid. Could add tests, better error responses, seeds, etc. — but felt this covers what was asked.

Laravel 12 • PHP 8.2/8.3 • SQLite (easy mode)

## Repository overview

Provide an overview of the directory structure and files, for example:
```
├── app
├── bootstrap
├── config
│   ├── admin.php
│   ├── app.php
│   ├── auth.php
│   ├── backup.php
│   ├── broadcasting.php
│   ├── cache.php
│   ├── cors.php
│   ├── database.php
│   ├── filesystems.php
│   ├── hashing.php
│   ├── l5-swagger.php
│   └── logging.php
│   └── mail.php
│   └── queue.php
│   └── sanctum.php
│   └── services.php
│   └── session.php
│   └── translation-manager.php
│   └── view.php
├── database
│   └── factories
│   └── migrations
│   └── seeders
├── public
├── resources
├── routes
├── storage
└── tests
├── .env.example
├── .gitignore
├── composer.json
├── composer.loc
├── data-preparation
├── README.md
└── phpunit.xml
```

## About Me

- **Contacts**
    - ***[LinkedIn](https://www.linkedin.com/in/karbagh/)***
    - ***[hh](https://hh.ru/resume/edbb565aff0b5cc6070039ed1f376c654d6c6e)***
- **Phone**
    - ***+ (374) 99 93 44 49***
- **Email**
    - ***[karenbaghdasaryan598@gmail.com](mailto:karenbaghdasaryan598@gmail.com)***
