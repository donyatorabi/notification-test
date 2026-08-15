# Notification

Laravel service for creating and sending notifications over SMS, email, and push. Recipients are stored separately, send is queued, and OTP traffic goes on its own queue.

PHP 8.4, Laravel 13.

## Setup

```bash
make start
```

Copies `.env` if missing, starts Docker, installs deps, generates the app key, then migrates and seeds.

If the stack is already set up:

```bash
make up
```

OTP jobs sit on `otp`, everything else on `notifications`. Consume OTP first:

```bash
php artisan queue:work --queue=otp,notifications
```

Useful env:

| Variable | Default | What it does |
|---|---|---|
| `NOTIFICATION_QUEUE` | `notifications` | Normal traffic |
| `NOTIFICATION_OTP_QUEUE` | `otp` | OTP traffic |
| `NOTIFICATION_SEND_CHUNK_SIZE` | `1000` | Recipients per chunk job |

## API

Base path: `/api`.

| Method | Path | |
|---|---|---|
| `GET` | `/api/notifications` | List, with filters |
| `POST` | `/api/notifications` | Create (draft) |
| `GET` | `/api/notifications/{id}` | Show + recipients |
| `POST` | `/api/notifications/{id}/send` | Queue send |

Postman collection: [`postman/Notification.postman_collection.json`](postman/Notification.postman_collection.json).

### Create

`preferred_type` is a **channel id**. A provider on that channel is assigned to the recipient.

```json
{
  "user_id": 1,
  "preferred_type": 1,
  "content": "Hello world",
  "priority": "normal"
}
```

OTP (own queue + idempotency):

```json
{
  "user_id": 1,
  "preferred_type": 1,
  "content": "Your code is 4821",
  "priority": "otp",
  "idempotency_key": "login-otp-1"
}
```

`priority`: `normal` | `otp` (default `normal`).

Same `idempotency_key` does not create another notification.

### List filters

All optional.

| Query | Values |
|---|---|
| `status` | `draft`, `sent` |
| `priority` | `normal`, `otp` |
| `user_id` | recipient user |
| `recipient_status` | see statuses below |
| `idempotency_key` | exact match |
| `from` / `to` | `created_at` date range |
| `per_page` | 1–100 |

### Send

Only drafts can be sent. HTTP marks the notification `sent` and queues work; recipients move through their own statuses.

## How send works

1. `SendNotificationJob` pages draft recipient ids (`NOTIFICATION_SEND_CHUNK_SIZE`).
2. Each page is a `ProcessUserNotificationChunk` job (marks them `dispatched`).
3. Channel is taken from the assigned provider. That fires `Sms` / `Email` / `Push` events.
4. Queued listeners call the provider chain. Assigned provider first, then others on the same channel.
5. Recipient becomes `sent` and gets `sent_at`. Already-sent rows are skipped.

Jobs and listeners for `priority=otp` use the `otp` queue. Everything else uses `notifications`.

### Recipient statuses

`draft` → `dispatched` → `prepared_for_sent` → `sent`

Also in the enum (not all are used on the happy path): `in_queue`, `delivered`.

## Channels and providers

Seeded channels: SMS, Email, Push.

| Provider | Channel |
|---|---|
| Twilio, Plivo | SMS |
| SES, SendGrid | Email |

A new sender is a class on `ProviderInterface`, then add it to the `notification.providers` tag in `NotificationProviderServiceProvider`. No factory/switch.

If the first provider throws, the next one on that channel is tried.

## Tests

```bash
php artisan test
```

SQLite in-memory, `QUEUE_CONNECTION=sync`.
