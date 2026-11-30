# CargoTrace &mdash; Global Shipment Visibility & Tracking Platform

[![Laravel](https://img.shields.io/badge/Laravel-10.x%20%2F%2011.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%2F%208.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel%20Sanctum-red?style=for-the-badge)](https://laravel.com/docs/sanctum)

> **Enterprise Global Logistics Tracking & Corridor Visibility Platform**  
> Primary Trade Lane Focus: **Southeast Asia &rarr; Europe International Maritime & Air Corridor**

---

## 1. Project Overview

**CargoTrace** is a production-grade, multi-role cargo visibility and supply chain management web platform engineered to track, evaluate, and monitor international shipments transitioning along the primary global maritime and air corridor connecting **Southeast Asia** (Singapore, Jakarta, Surabaya, Port Klang, Bangkok, Ho Chi Minh City) with major **European distribution hubs** (Rotterdam, Hamburg, Antwerp, Felixstowe, Le Havre, and Frankfurt).

The system enforces deterministic delay detection, finite state machine progression, append-only historical audit trails, live atmospheric telemetry via weather APIs, and responsive interactive mapping via OpenStreetMap & Leaflet.js.

---

## 2. Problem Statement & Solution

### The Logistics Visibility Challenge:
- **Fragmented Milestone Reporting**: Shippers and consignees suffer from opaque tracking updates when cargo moves across international transshipment chokepoints (Malacca Strait, Colombo, Suez Canal, North Sea).
- **Arbitrary Delay Labeling**: Traditional spreadsheets lack mathematical rigor in determining whether a shipment is truly delayed or merely subject to normal maritime buffer variations.
- **Data Tampering & Rollback**: Unaudited manual status reversions frequently corrupt regulatory records and supply chain SLAs.

### The CargoTrace Solution:
- **Deterministic ETA & Delay Engine**: Compares $\text{Estimated Arrival} - \text{Expected Arrival}$ against a configurable threshold ($12.0\text{ hours}$ default) and assigns categorical severity (`LOW`, `MEDIUM`, `HIGH`).
- **Strict Finite State Machine**: Sequential lifecycle lock (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`). Terminal states (`DELIVERED`, `CANCELLED`) are immutable and protected by custom domain exceptions.
- **Append-Only Historical Checkpoints**: Every transit ping is recorded as an immutable timestamped event with operator attribution.
- **Multi-Tenant RBAC Security**: Strict policy-driven data isolation ensuring customers can never inspect or modify competitors' cargo data.

---

## 3. Key Features

1. **Role-Based Access Control (RBAC)**:
   - **Administrator**: Unrestricted superuser access to users, carriers, locations, shipments, and raw immutable `audit_logs`.
   - **Logistics Operator**: Operations console to advance status, log historical checkpoints, raise exceptions, and submit resolution notes.
   - **Customer**: Restricted to their own consignments, interactive Leaflet route maps, in-app delay alerts, and timeline inspections.
2. **Interactive Geo-Spatial Tracking**:
   - Interactive Leaflet.js map with custom SVG map pins (Origin, Checkpoints, Destination) and route polylines.
3. **Live Weather Telemetry Integration**:
   - Seamless integration with **Open-Meteo REST API** for real-time wind speed, temperature, and maritime safety flags with resilient offline fallbacks.
4. **Decoupled Service Layer**:
   - `ShipmentService`, `TrackingService`, `EtaService`, `ExceptionService`, `ExternalApiService`, and `AuditService`.
5. **Full REST API Contract**:
   - Token-based bearer authentication via Laravel Sanctum, formatted API Resources, FormRequest validation, and standardized JSON error payloads.

---

## 4. Tech Stack & Architecture

- **Backend Framework**: PHP 8.2+ / 8.3+, Laravel 10.x / 11.x
- **Database**: MySQL 8.0+ / MariaDB (SQLite in-memory for lightning-fast testing)
- **Authentication**: Laravel Sanctum (Stateful Session for Web, Bearer Tokens for REST API)
- **Frontend**: Laravel Blade, Tailwind CSS, FontAwesome 6, Chart.js, Leaflet.js
- **Design Pattern**: Service Layer Pattern, Policy-based Authorization, Event Sourcing Checkpoint Trail

```
+-------------------------------------------------------------+
|                     HTTP Presentation Layer                 |
|  - Web Controllers (Blade Views)    - REST API Controllers  |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
|                      Authorization Layer                    |
|  - ShipmentPolicy    - ExceptionPolicy    - RoleMiddleware  |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
|                 Decoupled Business Service Layer            |
|  - ShipmentService   - TrackingService   - EtaService       |
|  - ExceptionService  - ExternalApiService- AuditService     |
+-------------------------------------------------------------+
                              |
+-------------------------------------------------------------+
|                      Eloquent Data Layer                    |
|  - Models, Foreign Key Integrity, Cascades, Indexes, Casts  |
+-------------------------------------------------------------+
```

---

## 5. Database Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ shipments : "owns (customer_id)"
    users ||--o{ tracking_events : "created_by"
    users ||--o{ shipment_exceptions : "resolved_by"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "triggers"

    carriers ||--o{ shipments : "transports (carrier_id)"

    locations ||--o{ shipments : "origin_location_id"
    locations ||--o{ shipments : "destination_location_id"
    locations ||--o{ tracking_events : "location_id"

    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "has checkpoints"
    shipments ||--o{ shipment_exceptions : "encounters"
    shipments ||--o{ notifications : "triggers"
```

---

## 6. Delay Rules & Business Configuration

Configuration is centralized in [`config/cargotrace.php`](config/cargotrace.php):

| Rule Parameter | Configuration Key | Default Value | Description |
|---|---|---|---|
| **Delay Threshold** | `cargotrace.delay_threshold_hours` | `12.0` hours | Minimum schedule slippage required before `is_delayed = true`. |
| **LOW Severity** | `cargotrace.severity.low_max_hours` | $0.0 \le t \le 6.0$ hrs | Minor schedule variation. |
| **MEDIUM Severity** | `cargotrace.severity.medium_max_hours` | $6.0 < t \le 24.0$ hrs | Significant operational delay (course diversion, weather). |
| **HIGH Severity** | `> 24.0 hours` | $t > 24.0$ hrs | Critical delay (berth congestion, customs physical hold). |
| **State Machine** | `cargotrace.allowed_transitions` | Strict Graph | Terminal states locked (`DELIVERED`, `CANCELLED`). |

---

## 7. REST API Endpoints Summary

All protected endpoints require `Authorization: Bearer <token>` and `Accept: application/json`.

| Method | Endpoint | Description | Access Scope |
|---|---|---|---|
| `POST` | `/api/register` | Register new customer account & obtain token | Public |
| `POST` | `/api/login` | Authenticate email/password credentials | Public |
| `POST` | `/api/logout` | Revoke active bearer token | Authenticated |
| `GET` | `/api/user` | Fetch authenticated profile & role | Authenticated |
| `GET` | `/api/shipments` | List filtered, sorted, paginated shipments | RBAC Scoped |
| `POST` | `/api/shipments` | Register new cargo shipment order | Authenticated |
| `GET` | `/api/shipments/{id}` | Full shipment details with relations | Customer / Operator / Admin |
| `PUT/PATCH`| `/api/shipments/{id}` | Update shipment operational metrics | Operator / Admin |
| `DELETE` | `/api/shipments/{id}` | Remove shipment order | Admin Only |
| `GET` | `/api/shipments/{id}/tracking` | Chronological checkpoint history | Customer / Operator / Admin |
| `POST` | `/api/shipments/{id}/tracking` | Append new historical tracking event | Operator / Admin |
| `GET` | `/api/carriers` | List transport carriers | Authenticated |
| `POST` | `/api/carriers` | Register new carrier line | Admin Only |
| `GET` | `/api/locations` | List international logistics nodes | Authenticated |
| `POST` | `/api/locations` | Add new port / airport / hub node | Admin Only |
| `GET` | `/api/shipments/{id}/exceptions`| List shipment operational exceptions | Customer / Operator / Admin |
| `POST` | `/api/shipments/{id}/exceptions`| Report operational exception | Operator / Admin |
| `PATCH` | `/api/exceptions/{id}` | Resolve exception with resolution notes | Operator / Admin |

---

## 8. Installation & Setup Instructions

### Prerequisites:
- PHP 8.2 or 8.3 with `pdo_mysql`, `curl`, `mbstring`, `openssl`, and `sqlite3` extensions enabled.
- Composer 2.x
- MySQL 8.0+ or MariaDB running on port 3306

### Step-by-Step Guide:
```bash
# 1. Clone repository & enter workspace
git clone <repo-url> cargotrace
cd cargotrace

# 2. Install PHP Composer dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Configure database credentials in .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=cargotrace
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Execute migrations & load comprehensive seed data
php artisan migrate:fresh --seed

# 6. Start local development server
php artisan serve
```
Access application at: `http://localhost:8000`

---

## 9. Running Automated Tests

CargoTrace includes automated Feature tests covering authentication, multi-tenant RBAC policies, strict state machine lifecycle transitions, deterministic ETA delay calculations, and historical exception logging.

```bash
# Run all automated feature & unit tests
php artisan test

# Or run specific test suites
php artisan test tests/Feature/AuthTest.php
php artisan test tests/Feature/ShipmentAuthorizationTest.php
php artisan test tests/Feature/ShipmentLifecycleTest.php
php artisan test tests/Feature/EtaDelayRuleTest.php
php artisan test tests/Feature/TrackingAndExceptionTest.php
```

---

## 10. Demo User Accounts

All seeded demo accounts are configured with password: `password123`

| Role | Email Address | Password | Permissions & Scope |
|---|---|---|---|
| **Administrator** | `admin@cargotrace.com` | `password123` | Full access to users, carriers, locations, and audit logs. |
| **Logistics Operator 1** | `operator1@cargotrace.com` | `password123` | Southeast Asia Maritime Operations Specialist. |
| **Logistics Operator 2** | `operator2@cargotrace.com` | `password123` | European Gateway & Air Dispatcher. |
| **Customer 1** | `customer1@cargotrace.com` | `password123` | PT Nusantara Global Tech (Electronics & Agro). |
| **Customer 2** | `customer2@cargotrace.com` | `password123` | EuroAsia Industrial Supplies GmbH (Germany). |
| **Customer 3** | `customer3@cargotrace.com` | `password123` | Nordic Retail Distribution BV (Netherlands). |

---

## 11. Known Limitations & Production Considerations

1. **Weather Telemetry Reliability**: Live weather is reliant on Open-Meteo REST service availability; an automated graceful fallback is active during network timeouts.
2. **Reverse Geocoding Rate Limits**: Nominatim OpenStreetMap queries are throttled to 1 request/second per guidelines; bulk updates should utilize local tile caches.
3. **Queue Workers**: In high-throughput production environments, notification emails and audit log writes should be dispatched onto background Redis queue workers (`QUEUE_CONNECTION=redis`).

---

## 12. External Library & Service Attributions

- **Laravel Framework**: Open-source web application framework by Taylor Otwell and the Laravel team.
- **Leaflet.js**: Open-source JavaScript library for mobile-friendly interactive maps by Volodymyr Agafonkin.
- **OpenStreetMap**: Map data &copy; [OpenStreetMap contributors](https://www.openstreetmap.org/copyright), licensed under ODbL.
- **Chart.js**: Open-source data visualization library licensed under MIT.
- **Open-Meteo**: Free weather forecast API for non-commercial and academic telemetry.
![alt text](image.png)