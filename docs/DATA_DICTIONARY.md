# CargoTrace &mdash; Data Dictionary & Database Specifications

This document provides a comprehensive data dictionary for all database tables, columns, constraints, foreign keys, indexes, and business rules implemented in the **CargoTrace** platform.

---

## 1. Table: `users`
Stores user identities, credentials, and Role-Based Access Control (RBAC) levels.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique system identifier for user. |
| `name` | `VARCHAR(255)` | No | None | None | Full legal name of user or organization. |
| `email` | `VARCHAR(255)` | No | None | Unique Index | User email address used for authentication. |
| `email_verified_at` | `TIMESTAMP` | Yes | `NULL` | None | Timestamp of email verification. |
| `password` | `VARCHAR(255)` | No | None | None | Bcrypt-hashed user password string. |
| `role` | `ENUM` | No | `'customer'` | Index (`role`) | RBAC role: `'admin'`, `'operator'`, `'customer'`. |
| `remember_token` | `VARCHAR(100)` | Yes | `NULL` | None | Session persistence remember-me token. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

**Relationships:**
- `hasMany` `Shipment` as `customer_id`.
- `hasMany` `TrackingEvent` as `created_by`.
- `hasMany` `ShipmentException` as `resolved_by`.
- `hasMany` `Notification` as `user_id`.
- `hasMany` `AuditLog` as `user_id`.

---

## 2. Table: `carriers`
Stores ocean shipping lines and air freight cargo carriers.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique system carrier identifier. |
| `name` | `VARCHAR(255)` | No | None | None | Commercial name of carrier line (e.g. A.P. Moller - Maersk). |
| `code` | `VARCHAR(50)` | No | None | Unique Index | Standardized SCAC / IATA carrier code (e.g. `MSK`, `CMA`, `LH-CARGO`). |
| `contact_email` | `VARCHAR(255)` | Yes | `NULL` | None | Operational dispatch customer contact email. |
| `phone` | `VARCHAR(50)` | Yes | `NULL` | None | Operational customer hotline number. |
| `is_active` | `TINYINT(1)` | No | `1` (true) | Index (`is_active`) | Operational activation flag. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

**Relationships:**
- `hasMany` `Shipment` as `carrier_id`.

---

## 3. Table: `locations`
Stores international logistics nodes along the Southeast Asia &rarr; Europe corridor (seaports, airports, transit hubs, and warehouses).

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique location identifier. |
| `name` | `VARCHAR(255)` | No | None | None | Port, terminal, or airport terminal facility name. |
| `code` | `VARCHAR(20)` | No | None | Unique Index | UN/LOCODE or IATA code (e.g. `IDTPP`, `SGSIN`, `NLRTM`). |
| `city` | `VARCHAR(255)` | No | None | Composite Index (`country`, `city`) | Municipality or metropolitan area. |
| `country` | `VARCHAR(255)` | No | None | Composite Index (`country`, `city`) | Sovereign nation state. |
| `latitude` | `DECIMAL(10, 7)` | No | None | None | Geographic latitude coordinate (WGS84). |
| `longitude` | `DECIMAL(10, 7)` | No | None | None | Geographic longitude coordinate (WGS84). |
| `type` | `ENUM` | No | `'port'` | Index (`type`) | Node type: `'port'`, `'airport'`, `'warehouse'`, `'hub'`. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

**Relationships:**
- `hasMany` `Shipment` as `origin_location_id`.
- `hasMany` `Shipment` as `destination_location_id`.
- `hasMany` `TrackingEvent` as `location_id`.

---

## 4. Table: `shipments`
Primary entity storing consignments, cargo metrics, schedules, delay status, and lifecycle state.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique system shipment identifier. |
| `shipment_number` | `VARCHAR(50)` | No | None | Unique Index | Tracking reference code (e.g. `CT-SEAEU-2026-0001`). |
| `customer_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`users.id`) ON DELETE CASCADE | Shipper or consignee account owner. |
| `carrier_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`carriers.id`) ON DELETE RESTRICT | Shipping line or airline handling cargo. |
| `origin_location_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`locations.id`) ON DELETE RESTRICT | Point of origin loading facility. |
| `destination_location_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`locations.id`) ON DELETE RESTRICT | Final destination discharge facility. |
| `cargo_type` | `VARCHAR(255)` | No | None | None | Cargo commodity description (e.g. Semiconductors). |
| `weight_kg` | `DECIMAL(12, 2)` | No | None | None | Total gross weight in kilograms. |
| `volume_cbm` | `DECIMAL(10, 2)` | Yes | `NULL` | None | Total cubic meter volumetric capacity. |
| `expected_departure` | `DATETIME` | No | None | Index (`expected_departure`) | Contractual scheduled departure timestamp. |
| `expected_arrival` | `DATETIME` | No | None | Index (`expected_arrival`) | Contractual scheduled arrival timestamp. |
| `estimated_arrival` | `DATETIME` | Yes | `NULL` | None | Dynamically projected arrival timestamp (ETA). |
| `current_status` | `ENUM` | No | `'CREATED'` | Index (`current_status`) | State Machine: `'CREATED'`, `'BOOKED'`, `'PICKED_UP'`, `'IN_TRANSIT'`, `'DELIVERED'`, `'CANCELLED'`. |
| `is_delayed` | `TINYINT(1)` | No | `0` (false) | Index (`is_delayed`) | Delayed status flag ($\text{delay\_hours} \ge 12.0\text{h}$). |
| `delay_hours` | `DECIMAL(8, 2)` | No | `0.00` | None | Calculated schedule slippage in hours. |
| `delay_severity` | `ENUM` | Yes | `NULL` | None | Categorical severity: `'LOW'`, `'MEDIUM'`, `'HIGH'`. |
| `delay_reason` | `VARCHAR(500)` | Yes | `NULL` | None | Formal explanation for schedule delay. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

**Indexes:**
- Composite Index: `['current_status', 'is_delayed']` for fast operational filtering.

---

## 5. Table: `shipment_items`
Detailed line items and packing breakdown within a shipment consignment.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique item identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`shipments.id`) ON DELETE CASCADE | Associated parent shipment. |
| `description` | `VARCHAR(255)` | No | None | None | Item name and specification. |
| `quantity` | `INT UNSIGNED` | No | `1` | None | Package or item count. |
| `unit` | `VARCHAR(30)` | No | `'PCS'` | None | Unit of measure (`BOX`, `PALLET`, `CRATE`, `PCS`). |
| `weight_kg` | `DECIMAL(10, 2)` | No | None | None | Gross weight of line item in kilograms. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

---

## 6. Table: `tracking_events`
Append-only historical event stream of transit milestones and location coordinates.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique checkpoint event identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`shipments.id`) ON DELETE CASCADE | Target shipment tracked. |
| `status` | `VARCHAR(50)` | No | None | None | Status snapshot at checkpoint time. |
| `event_time` | `DATETIME` | No | None | Composite Index (`shipment_id`, `event_time`) | Chronological event occurrence timestamp. |
| `location_id` | `BIGINT UNSIGNED` | Yes | `NULL` | Foreign Key (`locations.id`) ON DELETE SET NULL | Associated port/hub facility (if matched). |
| `location_name` | `VARCHAR(255)` | No | None | None | Plaintext facility or coordinate name. |
| `latitude` | `DECIMAL(10, 7)` | Yes | `NULL` | None | WGS84 latitude coordinate for map pin. |
| `longitude` | `DECIMAL(10, 7)` | Yes | `NULL` | None | WGS84 longitude coordinate for map pin. |
| `description` | `TEXT` | No | None | None | Detailed operational comment. |
| `is_exception` | `TINYINT(1)` | No | `0` (false) | Index (`is_exception`) | Flag indicating an exception checkpoint. |
| `created_by` | `BIGINT UNSIGNED` | No | None | Foreign Key (`users.id`) ON DELETE RESTRICT | Operator or admin who recorded the checkpoint. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Audit creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last modification timestamp. |

---

## 7. Table: `shipment_exceptions`
Records operational disruptions, customs holds, weather delays, and resolution audit trails.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique exception record identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`shipments.id`) ON DELETE CASCADE | Affected shipment. |
| `exception_type` | `ENUM` | No | None | Index (`exception_type`) | `'CUSTOMS_HOLD'`, `'WEATHER_DELAY'`, `'PORT_CONGESTION'`, `'DAMAGED'`, `'MISROUTED'`, `'DOCUMENTATION_ISSUE'`. |
| `severity` | `ENUM` | No | None | Index (`severity`) | Categorical severity: `'LOW'`, `'MEDIUM'`, `'HIGH'`. |
| `status` | `ENUM` | No | `'OPEN'` | Index (`status`) | Lifecycle: `'OPEN'`, `'INVESTIGATING'`, `'RESOLVED'`. |
| `description` | `TEXT` | No | None | None | Description of incident and corrective notes. |
| `detected_at` | `DATETIME` | No | None | None | Timestamp when incident was first detected. |
| `resolved_at` | `DATETIME` | Yes | `NULL` | None | Timestamp when incident was successfully resolved. |
| `resolved_by` | `BIGINT UNSIGNED` | Yes | `NULL` | Foreign Key (`users.id`) ON DELETE SET NULL | Operator or administrator who resolved issue. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Last record modification timestamp. |

---

## 8. Table: `notifications`
Customer and operator in-app alerts triggered by delays, exceptions, and lifecycle completions.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique notification identifier. |
| `user_id` | `BIGINT UNSIGNED` | No | None | Foreign Key (`users.id`) ON DELETE CASCADE | Recipient user account. |
| `shipment_id` | `BIGINT UNSIGNED` | Yes | `NULL` | Foreign Key (`shipments.id`) ON DELETE SET NULL | Linked shipment consignment reference. |
| `title` | `VARCHAR(255)` | No | None | None | Brief notification headline. |
| `message` | `TEXT` | No | None | None | Full message body with operational instructions. |
| `is_read` | `TINYINT(1)` | No | `0` (false) | Composite Index (`user_id`, `is_read`) | Read/unread status flag. |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | None | Notification dispatched timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Notification modified timestamp. |

---

## 9. Table: `audit_logs`
Immutable compliance and security ledger capturing critical business operations.

| Column Name | Data Type | Nullable | Default | Key / Constraint | Description & Business Rules |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto Increment | Primary Key | Unique audit log entry identifier. |
| `user_id` | `BIGINT UNSIGNED` | Yes | `NULL` | Foreign Key (`users.id`) ON DELETE SET NULL | Actor user who executed action (`NULL` for system). |
| `action` | `VARCHAR(100)` | No | None | Index (`action`) | Operation identifier (`CREATE`, `STATUS_CHANGE`, `EXCEPTION_RESOLVED`). |
| `entity_type` | `VARCHAR(100)` | No | None | Composite Index (`entity_type`, `entity_id`) | Eloquent model class name (e.g. `App\Models\Shipment`). |
| `entity_id` | `BIGINT UNSIGNED` | No | None | Composite Index (`entity_type`, `entity_id`) | Primary key of modified entity record. |
| `old_values` | `JSON` | Yes | `NULL` | None | JSON snapshot of data attributes prior to update. |
| `new_values` | `JSON` | Yes | `NULL` | None | JSON snapshot of data attributes after update. |
| `ip_address` | `VARCHAR(45)` | Yes | `NULL` | None | Client IP address string (IPv4 / IPv6). |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | Index (`created_at`) | Audit log recorded timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | None | Record update timestamp. |
