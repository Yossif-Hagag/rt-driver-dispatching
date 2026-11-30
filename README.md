<h1 align="center">🚖 Real-Time Driver Dispatching</h1>

<p align="center">
  Ride-hailing dispatch backend — matches trips to the nearest available drivers, pushes offers over WebSockets,
  and guarantees that <b>exactly one driver</b> wins each trip under concurrent requests.
</p>

<p align="center">
  <a href="https://github.com/Yossif-Hagag/rt-driver-dispatching/actions/workflows/tests.yml"><img src="https://github.com/Yossif-Hagag/rt-driver-dispatching/actions/workflows/tests.yml/badge.svg" alt="Tests"/></a>
  <img src="https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel"/>
  <img src="https://img.shields.io/badge/Filament-v5-FDAE4B" alt="Filament"/>
  <img src="https://img.shields.io/badge/Reverb-WebSockets-FF2D20?logo=laravel&logoColor=white" alt="Reverb"/>
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white" alt="MySQL"/>
</p>

---

## ✨ Features

- **Nearest-driver matching** — Haversine distance query finds available drivers within a radius, ordered by distance
- **Race-safe trip acceptance** — pessimistic locking (`SELECT … FOR UPDATE`) inside a DB transaction; one winner, everyone else gets `422`
- **Background dispatching** — matching and offer fan-out run in a queued job, so trip creation returns immediately
- **Real-time push** — trip offers, status changes, and live driver location over private channels with Laravel Reverb
- **Full trip audit trail** — every lifecycle transition is recorded in `trip_events`
- **Admin dashboard** — Filament v5 panel with resources for trips, drivers, customers, offers, and live statistics widgets

---

## 🏗️ Architecture

```mermaid
graph TD
    Client[Customer / Driver App] -->|HTTP| API[Laravel API]
    API -->|Read / Write| DB[(MySQL)]
    API -->|Dispatch job| Queue[(Queue)]
    Queue --> Worker[Queue Worker]
    Worker -->|Find nearby drivers<br/>create offers| DB
    Worker -->|Broadcast| Reverb[Laravel Reverb]
    Reverb -->|WebSocket push| Client
    Admin[Admin] -->|Filament panel| API
```

### Trip lifecycle

```mermaid
sequenceDiagram
    participant C as Customer
    participant API as API
    participant Q as Queue Worker
    participant D as Drivers
    C->>API: POST /api/trips
    API-->>C: 201 Created (status: searching)
    API->>Q: DispatchTripJob
    Q->>Q: Find nearest available drivers
    Q-->>D: new-trip-offer (private channel)
    D->>API: POST /api/trips/{id}/accept
    API->>API: Transaction + lockForUpdate()
    API-->>D: 200 to the winner / 422 to the rest
    D->>API: PATCH /api/trips/{id}/status (arrived → started → completed)
    API-->>C: trip-status-updated (private channel)
```

---

## 🧠 Design Decisions

### 1. Concurrency — how only one driver wins

Trip acceptance runs inside `DB::transaction()` and locks the trip row with `lockForUpdate()`.
If two drivers hit the endpoint at the same moment, the database makes the second request wait until the first commits.
When it reads the row, the status is already `accepted`, so it gets `422 Trip already accepted`.
In the same transaction, the winning offer is marked `accepted`, all other offers `rejected`, and the driver becomes unavailable —
so the system never ends up in a half-updated state.

### 2. What is queued — and what is not

| Operation | Mode | Why |
|-----------|------|-----|
| Driver matching + offer creation + broadcasting (`DispatchTripJob`) | **Queued** | Distance calculation and network calls shouldn't block the customer's request |
| Trip acceptance | **Synchronous** | The driver needs an immediate answer: won or lost the race |

### 3. Real-time transport — why WebSockets

| Option | Verdict |
|--------|---------|
| Short polling | Simple, but floods the server with requests and DB connections |
| Server-Sent Events | Server → client only |
| **WebSockets (Reverb)** | Low latency, bidirectional, first-party Laravel support — the standard for ride-hailing |

### 4. Data model

![Database ER Diagram](diagrams/RT_Driver_Dispatching-2026-08-23-081720.png)

Beyond `customers`, `drivers`, and `trips`:

- **`trip_driver_offers`** — which drivers were offered each trip, at what distance, and the outcome (`pending` / `accepted` / `rejected`)
- **`trip_events`** — append-only audit trail of trip status transitions with timestamps
- **`driver_locations`** — location history, not just the latest point — useful for analytics and disputes

---

## 📡 API

| Method | Endpoint | Description | Body / Params |
|--------|----------|-------------|---------------|
| `POST` | `/api/trips` | Create a trip and start dispatching | `customer_id`, `name`, `pickup_latitude`, `pickup_longitude` |
| `GET` | `/api/trips/{id}` | Trip details with driver, offers, and events | — |
| `POST` | `/api/trips/{id}/accept` | Driver accepts a trip (race-safe) | `driver_id` |
| `PATCH` | `/api/trips/{id}/status` | Update trip status | `driver_id`, `status`: `arrived` \| `started` \| `completed` |
| `GET` | `/api/drivers/available` | Nearby available drivers | `latitude`, `longitude`, `radius` |
| `POST` | `/api/drivers/{id}/location` | Update driver location | `latitude`, `longitude` |

### Real-time events

| Event | Channel | Broadcast as | Fired when |
|-------|---------|--------------|------------|
| `NewTripOffer` | `private-driver.{driverId}` | `new-trip-offer` | A driver is offered a trip |
| `TripAccepted` | `private-customer.{customerId}` | `trip-accepted` | A driver wins the trip |
| `TripStatusUpdated` | `private-trip.{tripId}` | `trip-status-updated` | Status changes (arrived / started / completed) |
| `DriverLocationUpdated` | `private-trip.{tripId}` | `driver-location-updated` | The assigned driver's location changes |

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.4 or above
- [Composer](https://getcomposer.org/)
- Node.js & npm
- MySQL 8

### 1. Clone the project

```bash
git clone https://github.com/Yossif-Hagag/rt-driver-dispatching.git
cd rt-driver-dispatching
```

### 2. Install Composer dependencies

```bash
composer install
```

### 3. Create the `.env` file, then edit it

```bash
cp .env.example .env
```

Set your database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and the Reverb keys (`REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET`).

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Migrate the database

```bash
php artisan migrate
```

**or** migrate with demo data (admin, customers, drivers, trips):

```bash
php artisan migrate --seed
```

### 6. Link storage

```bash
php artisan storage:link
```

### 7. Install Node dependencies & build assets

```bash
npm install
npm run build
```

### 8. Run the services

Each command in a separate terminal:

```bash
php artisan serve        # API + admin panel
php artisan queue:work   # processes DispatchTripJob
php artisan reverb:start # WebSocket server
```

Admin panel: `http://localhost:8000/admin`

---

## 🧪 Testing

Tests use **MySQL** (not SQLite), because the distance query relies on MySQL math functions (`acos`, `radians`, …).

> ⚠️ Use a **separate** test database. `RefreshDatabase` wipes it on every run — never point tests at your main database.

### 1. Create a dedicated test database

```sql
CREATE DATABASE rt_driver_dispatching_test;
```

### 2. Make sure `phpunit.xml` points to it

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="rt_driver_dispatching_test"/>
```

If your MySQL user has a password, add it as well:

```xml
<env name="DB_PASSWORD" value="your_password"/>
```

### 3. Run the tests

```bash
php artisan test
```

Or only the trip acceptance tests:

```bash
php artisan test --filter=TripTest
```

Coverage includes:
- normal acceptance assigns the driver and marks them unavailable
- a second driver gets `422` on an already-accepted trip
- 100 drivers offered the same trip → exactly **1** success and **99** rejections
- model relationships for trips, drivers, customers, offers, events, and locations

Tests run on every push via GitHub Actions against a MySQL 8 service.

---

## 📈 Scaling to 100k Drivers

| Bottleneck | Current | At scale |
|------------|---------|----------|
| Nearby-driver search | SQL Haversine | **Redis `GEOSEARCH`** on active driver locations |
| High-frequency GPS writes | MySQL rows | Redis (latest position) + time-series store (history) |
| Queue throughput | Database queue | **Redis + Horizon** (or RabbitMQ) |
| Read load | Single DB | Read replicas for reads, primary for writes |
| WebSockets | Single Reverb node | Horizontally scaled Reverb with Redis pub/sub |

---

## 🗺️ Roadmap

- [ ] Sanctum token auth on API routes — resolve the driver from the token instead of `driver_id` in the payload
- [ ] Separate broadcast guards for drivers and customers
- [ ] Offer expiry + automatic re-dispatch with a wider radius when nobody accepts
- [ ] Bounding-box pre-filter before Haversine so the query can use an index
- [ ] OpenAPI documentation and a Postman collection
- [ ] Docker / Sail setup

---

<p align="center">
  Built by <a href="https://github.com/Yossif-Hagag">Youssef Hagag</a> · Laravel 13 · Filament v5 · Reverb
</p>
