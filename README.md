# Real-Time Driver Dispatching

A Laravel project for real-time driver dispatching, built with **Laravel 13** + **Filament v5** with responsive design and interactive UI.

## [ 1 ] Prerequisites

> This Project Required Composer To Be Installed And PHP 8.3 Or Above

-   PHP 8.3 Or Above
-   [Composer](https://getcomposer.org/)

## [ 2 ] Installation

### Clone The Project

```bash
git clone https://github.com/Yossif-Hagag/rt-driver-dispatching.git
cd rt-driver-dispatching
```

### Install Composer Dependencies

```bash
composer install

```

### Create .env Then Edit It

```bash
cp .env.example .env
```

### Generate Laravel Key

```bash
php artisan key:generate
```

### Migrate The DB

```bash
php artisan migrate
```

OR

### Migrate The DB With Seed

```bash
php artisan migrate --seed
```

### Link Storage

```bash
php artisan storage:link
```

### Install Node Dependencies & Build Assets

```bash
npm install
npm run build
```
##
## [ 3 ] Testing
To run tests, **you must use a separate MySQL test database**. Do not use your main database, or your data will be deleted. We use MySQL because the project relies on distance calculations that SQLite doesn't support.

### 1. Create a dedicated test database in MySQL:

```bash
CREATE DATABASE rt_driver_dispatching_test;
```

### 2. Update your phpunit.xml file to point to this new test database:
```bash
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="rt_driver_dispatching_test"/>
```

### 3. Ensure taht you update .env.testing file:
```bash
DB_CONNECTION=mysql
DB_DATABASE=rt_drivr_dispatching_test
```

### 4. Run the tests:
```bash
php artisan test --filter=TripTest
```
##
## [ 4 ] Technical Architecture & System Design

### 1. Concurrency Approach (How only 1 driver wins)
To guarantee that only **one** driver successfully accepts a trip when multiple drivers hit the endpoint simultaneously, I used **Pessimistic Locking** (`lockForUpdate()`) wrapped in Database Transactions.

**How it works:**
When a driver tries to accept a trip, the DB opens a transaction and locks the trip row (`SELECT ... FOR UPDATE`). This prevents any other concurrent request from modifying or even reading the record until the transaction is committed. If Drivers A and B hit the endpoint at the exact same millisecond, the database forces one to wait. Once the second request reads the row, the status is already updated to `accepted`, immediately throwing a `422 Trip already accepted` exception.

### 2. Background Processing (Why Queues?)
**What is queued and why?**
*   **`DispatchTripJob`:** Finding nearby drivers (Haversine calculations), saving offers to the DB, and firing real-time events are offloaded to a queue. This keeps the *Create Trip* API fast and responsive for the customer without waiting for heavy calculations or network calls.

**What is kept synchronous and why?**
*   **Accept Trip API:** This MUST be synchronous. The driver needs immediate HTTP feedback on whether they won the trip or lost it to a race condition. Queuing this would make real-time REST response impossible.

### 3. Real-Time Updates
I chose **Laravel Reverb** (WebSockets) for real-time communication.

**Trade-offs:** While short-polling is easier to implement, it spams the server with unnecessary HTTP requests and DB connections. SSE (Server-Sent Events) is good but unidirectional (Server to Client only). WebSockets provide low-latency, two-way communication, which is the standard for ride-hailing apps.

### 4. Production Design & Scaling (100k Drivers)
If traffic increases 10x, the current local design will hit bottlenecks, especially in distance calculations and DB connections. My scaling approach would be:
*   **Database:** Use Read Replicas to separate read/write traffic.
*   **In-Memory Spatial Data:** Replace SQL Haversine calculations with **Redis GEOSEARCH** to store and retrieve active driver locations instantly.
*   **Driver Locations (High Throughput):** Updating GPS coordinates every few seconds will kill a relational DB. I'd offload these high-frequency updates to Redis or a time-series database.
*   **Queues:** Upgrade from standard DB queues to **Redis Horizon** or **RabbitMQ** to process high volumes of background jobs efficiently.

### 5. Azure Migration
I haven't worked directly with Microsoft Azure before. However, conceptually, deploying this backend would involve moving the core services (API App, Queue Workers, MySQL Database, Redis Cache, and WebSocket Server) to managed cloud instances to ensure auto-scaling and high availability.

### 6. Data Model & Database Schema
Besides the core `customers`, `drivers`, and `trips` tables, I introduced:
*   **`trip_driver_offers`:** To keep track of which drivers were offered a specific trip, store their distances, and handle the race condition logically by updating the offer status.
*   **`trip_events`:** To maintain a historical audit trail of a trip's lifecycle (e.g., searching, accepted, arrived) with timestamps.
*   **`driver_locations`:** To store the historical tracking of driver movements, not just their current location, which is useful for future analytics and disputes.

  ![Database Schema ER Diagram](diagrams/RT_Driver_Dispatching-2026-08-23-081720.png)
  


### 7. API Endpoints
*   `POST /api/trips` - Create a trip (Payload: `customer_id`, `pickup_latitude`, `pickup_longitude`)
*   `GET /api/trips/{id}` - Get trip details
*   `POST /api/trips/{id}/accept` - Driver accepts a trip (Payload: `driver_id`)
*   `PATCH /api/trips/{id}/status` - Update trip status (Payload: `driver_id`, `status: arrived|started|completed`)
*   `GET /api/drivers/available` - Find nearby drivers (Params: `latitude`, `longitude`, `radius`)
*   `POST /api/drivers/{id}/location` - Update driver location (Payload: `latitude`, `longitude`)

### 8. System Architecture Diagram (Current Design)
```mermaid
graph TD
    Client[Customer / Driver App] -->|HTTP Requests| API[Laravel API]
    API -->|Read/Write| DB[(MySQL Database)]
    API -->|Dispatch Job| Queue[(Database / Redis Queue)]
    Queue --> Worker[Queue Worker]
    Worker -->|Send Event| Reverb[Laravel Reverb WebSocket]
    Reverb -->|Real-time Push| Client
