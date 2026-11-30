# CargoTrace — Global Shipment Visibility & Real-Time Tracking Platform

[![Laravel Version](https://img.shields.io/badge/Laravel-8.83-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=flat&logo=php)](https://php.net)
[![Database](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)](https://mysql.com)
[![Tests](https://img.shields.io/badge/PHPUnit-12%20Passed-brightgreen?style=flat&logo=checkmarx)](https://phpunit.de)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> **Academic Portfolio Project:** Web Programming 2 — UAS Final Project Specification  
> **Core Architecture:** Service Layer Pattern &bull; Role-Based Access Control (RBAC) &bull; Leaflet.js 3D Perspective Geolocation &bull; Open-Meteo Weather API &bull; REST API with Laravel Sanctum

---

## 🌐 Live Deployment (Wasmer)

- **Live Application URL:** [https://cargotrace.wasmer.app](https://cargotrace.wasmer.app)
- **Quick Demo Access:**
  - **1-Click Quick Demo Login:** Access the `/login` page and click any of the quick login buttons (**Admin**, **Operator**, or **Customer**) to explore role-specific consoles without manual credentials.
  - **Live Tracking Verification:** Directly track active demo consignments on the homepage using tracking codes `CT-20261107-JKTSBY001` (On-Time maritime voyage) and `CT-20261108-SGSUB999` (Automated 32-hour weather delay exception).

---

## 1. Problem Statement & Business Solution

### Industry Problem
- In global intermodal logistics, shipment tracking data is traditionally fragmented across disparate carrier systems, shipping portals, and terrestrial manifests.
- Enterprise shippers and end-customers lack unified real-time visibility, deterministic delivery timeline predictions, and reliable Estimated Time of Arrival (ETA).
- Operational anomalies—such as severe maritime weather, customs inspections, and harbor berth congestion—are rarely communicated proactively, resulting in expensive demurrage and reactive exception management.

### The CargoTrace Solution
- **State Machine-Governed Lifecycle:** A centralized, deterministic state machine controlling shipment progression (`CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> OUT_FOR_DELIVERY -> DELIVERED`), strictly preventing illegal jumps and locking terminal states (`DELIVERED`) against post-facto tampering.
- **Append-Only Chronological Event Timeline:** Audit-grade event ledger enforcing chronological validity (`occurred_at >= last_event_timestamp`), preventing retroactive timeline falsification.
- **Deterministic ETA & Delay Engine:** Automated mathematical delay calculation against a configurable threshold (default: 12 hours) with automated severity grading (`LOW`, `MEDIUM`, `HIGH`).
- **3D Geospatial Visualization & Maritime Routing:** Interactive routing on **Leaflet.js + OpenStreetMap** enhanced with an isometric 3D radar perspective tilt, high-resolution satellite bathymetry reliefs (Esri World Imagery), neon-glow linear polylines, and dynamic coordinate markers.
- **Real-Time Maritime Weather Telemetry:** Live meteorological integration with the **Open-Meteo REST API** delivering atmospheric temperature, wind speed, and squall conditions at the cargo vessel's current GPS coordinates.
- **Structured Exception Management:** Formal workflow for capturing, investigating, and resolving operational bottlenecks (`OPEN -> INVESTIGATING -> RESOLVED`).

---

## 2. Technology Stack & External Services

| Architectural Layer | Technology | Engineering Details |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 8.83.29 (PHP 7.4 / 8.x) | Eloquent ORM, Service Layer Pattern, Form Request Validation, Sanctum Tokens |
| **Database Engine** | MySQL 8.0+ / Serverless MySQL | InnoDB, Strict Foreign Key Constraints, Composite & Unique Indexing |
| **Frontend UI** | Blade + Tailwind CSS (CDN) | Maritime Logistics Palette (`#F8F3EA`, `#0B1957`, `#9ECCFA`, `#D1E8FF`), Bento Grid Layout |
| **Geospatial Engine** | Leaflet.js + OpenStreetMap | Custom Polyline Layers, 3D Isometric Perspective Tilt, Satellite / Default OSM Switcher |
| **Data Analytics** | Chart.js | Cargo Status Doughnut Distribution & Carrier Allocation Bar Charts |
| **External Weather API**| Open-Meteo REST API | Real-Time Temperature, Wind Velocity, and Maritime Marine Telemetry |
| **External Geocoding** | Nominatim OpenStreetMap | Reverse Geocoding & Port/Hub Coordinate Resolution |
| **Automated Testing** | PHPUnit 9.6 | Feature & Integration Test Suites for Auth, RBAC Authorization, and Business Rules |
| **API Testing Suite** | Postman Collection v2.1 | Pre-configured environment variables and full endpoints collection |

---

## 3. System Architecture: The Service Layer Pattern

CargoTrace strictly adheres to the **Thin Controller, Fat Service** architectural pattern to ensure separation of concerns, high testability, and framework decoupling:

```mermaid
flowchart TD
    Client["Browser / REST API Client"] --> MW["Middleware: RoleMiddleware & Sanctum"]
    MW --> Ctrl["HTTP Controllers (Entry Point / Validation)"]
    Ctrl --> Svc["Service Layer Engine (Business Logic)"]
    
    subgraph Services ["app/Services/"]
        S1["ShipmentService\n(State Machine & DB Transactions)"]
        S2["EtaService\n(Deterministic Delay & Severity Engine)"]
        S3["TrackingService\n(Append-Only Chronological Timeline)"]
        S4["ExceptionService\n(Operational Bottlenecks & Escalation)"]
        S5["ExternalApiService\n(Open-Meteo Weather & Geospatial Data)"]
    end
    
    Svc --> Services
    Services --> Models["Eloquent ORM Models & MySQL Database"]
```

---

## 4. Entity Relationship Diagram (ERD) & Data Dictionary

The database schema is structured with strict referential integrity, foreign key cascading rules, and optimized indexes:

```mermaid
erDiagram
    users ||--o{ shipments : "owns / creates"
    users ||--o{ tracking_events : "records"
    users ||--o{ shipment_exceptions : "reports / resolves"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "triggers"

    carriers ||--o{ shipments : "assigned carrier"
    locations ||--o{ shipments : "origin / destination hub"
    locations ||--o{ tracking_events : "checkpoint location"

    shipments ||--|{ shipment_items : "contains cargo goods"
    shipments ||--o{ tracking_events : "chronological ledger"
    shipments ||--o{ shipment_exceptions : "operational exceptions"
    shipments ||--o{ notifications : "generates alerts"

    users {
        bigint id PK
        string name
        string email UK
        enum role "admin, operator, customer"
        string phone
        boolean is_active
    }

    shipments {
        bigint id PK
        string shipment_number UK
        string tracking_number UK
        bigint user_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        enum cargo_type "general, dangerous_goods, reefer, liquid_bulk, dry_bulk"
        enum status "created, booked, picked_up, in_transit, out_for_delivery, delivered, exception, cancelled"
        timestamp expected_departure_at
        timestamp expected_arrival_at
        timestamp estimated_delivery_at
        boolean is_delayed
        decimal delay_hours
        enum delay_severity "LOW, MEDIUM, HIGH"
    }

    tracking_events {
        bigint id PK
        bigint shipment_id FK
        bigint location_id FK
        enum status_update
        string title
        decimal latitude
        decimal longitude
        timestamp occurred_at
    }

    shipment_exceptions {
        bigint id PK
        bigint shipment_id FK
        enum exception_type "customs_hold, weather_delay, port_congestion, damaged, misrouted, documentation_issue"
        enum severity "LOW, MEDIUM, HIGH, CRITICAL"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        timestamp detected_at
        timestamp resolved_at
    }
```

### Data Dictionary

| Table Name | Column Name | Data Type | Nullable | Description / Constraint |
| :--- | :--- | :--- | :---: | :--- |
| **`users`** | `id` | BIGINT (PK) | No | Auto-increment primary identifier |
| | `name` | VARCHAR(255) | No | User's full name |
| | `email` | VARCHAR(255) | No | Unique login credential identifier |
| | `password` | VARCHAR(255) | No | Bcrypt hashed security string |
| | `role` | ENUM | No | `admin`, `operator`, or `customer` |
| **`carriers`** | `id` | BIGINT (PK) | No | Auto-increment primary key |
| | `name` | VARCHAR(255) | No | Logistics partner legal company name |
| | `code` | VARCHAR(50) | No | Unique operational carrier code (e.g., `MAEU`, `DHLX`) |
| **`locations`** | `id` | BIGINT (PK) | No | Auto-increment primary key |
| | `name` | VARCHAR(255) | No | Harbor, port, or terminal facility name |
| | `type` | ENUM | No | `port`, `airport`, `warehouse`, or `checkpoint` |
| | `latitude` / `longitude` | DECIMAL(10,7) | No | GPS geographic coordinates |
| **`shipments`** | `id` | BIGINT (PK) | No | Auto-increment primary key |
| | `tracking_number` | VARCHAR(100) | No | Unique public tracking code (Indexed) |
| | `status` | ENUM | No | `created`, `booked`, `picked_up`, `in_transit`, `out_for_delivery`, `delivered`, `exception`, `cancelled` |
| | `is_delayed` | BOOLEAN | No | Automated flag (`true` when delay $\ge$ 12 hours) |
| | `delay_hours` | DECIMAL(8,2) | No | Mathematical delta between expected arrival and estimated delivery |
| | `delay_severity` | ENUM | No | `NONE`, `LOW`, `MEDIUM`, `HIGH` |
| **`tracking_events`** | `id` | BIGINT (PK) | No | Primary key |
| | `shipment_id` | BIGINT (FK) | No | Cascades on shipment deletion |
| | `occurred_at` | TIMESTAMP | No | Enforces `occurred_at >= last_event` chronological rule |
| **`shipment_exceptions`** | `id` | BIGINT (PK) | No | Primary key |
| | `exception_type` | ENUM | No | `customs_hold`, `weather_delay`, `port_congestion`, `damaged`, `misrouted`, `documentation_issue` |
| | `status` | ENUM | No | `OPEN`, `INVESTIGATING`, `RESOLVED` |

---

## 5. Role-Based Access Control (RBAC Matrix)

All routes, controller actions, and API endpoints enforce strict server-side authorization:

| Application Feature & Module | Administrator | Logistics Operator | Customer |
| :--- | :---: | :---: | :---: |
| **Public Tracking & Global Live Map** | ✅ | ✅ | ✅ |
| **View All Shipments Directory** | ✅ | ✅ | ❌ *(Own shipments only)* |
| **Create New Cargo Booking** | ✅ | ✅ | ❌ |
| **Append Tracking Timeline Events** | ✅ | ✅ | ❌ |
| **Report & Resolve Operational Exceptions**| ✅ | ✅ | ❌ |
| **Manage Carrier Partners (Carriers Hub)** | ✅ | ❌ | ❌ |
| **Manage Port & Hub Terminals (Locations)**| ✅ | ❌ | ❌ |
| **Inspect System Security Logs (Audit Trail)**| ✅ | ❌ | ❌ |
| **Receive Cargo Delay & Status Notifications**| ✅ | ✅ | ✅ |

---

## 6. Live Demonstration & Verification Walkthrough

Follow this scenario when demonstrating the platform to evaluators or stakeholders:

### Scenario 1: Public Landing Page & Global 3D Interactive Map
1. Navigate to the root URL (`/` or live domain).
2. The **Global Live Map** visualizes real-time maritime corridors across Southeast Asia with dynamic 3D perspective tilt toggling and **Satellite 3D vs. Default OSM** layer switching.
3. Test Demo Tracking Code **`CT-20261107-JKTSBY001`**:
   - The browser automatically smooth-scrolls directly to the shipment summary card.
   - Shows the linear voyage polyline from Port of Tanjung Priok (Jakarta) to Port of Tanjung Perak (Surabaya).
   - Displays the **Open-Meteo Live Weather Widget** at the vessel's current sea coordinates.
4. Test Demo Tracking Code **`CT-20261108-SGSUB999`**:
   - Demonstrates automated delay detection: **`DELAY 32.00h (HIGH)`**.
   - Displays a red exception pin at the Karimun Strait caused by extreme weather conditions.

### Scenario 2: Multi-Role Demonstration (1-Click Quick Demo Login)
Access the Login page (`/login`) and utilize the pre-configured 1-click authentication triggers:
- **Operator Role:** Navigate to *All Shipments*, open any shipment detail, and click *Add Tracking Event*. Prove the **append-only rule**: new events must have a timestamp greater than or equal to the previous event, maintaining ledger integrity.
- **Admin Role:** Access master data consoles (*Carriers Management*, *Locations Hub*), and open the *Audit Trail Logs* (`/dashboard/audit-logs`) to review operational events, IP addresses, and user-agent stamps.
- **Customer Role:** Notice the UI automatically adapts to a spacious **Top Navigation Bar** layout. Query filtering is enforced on the database layer (`where user_id = auth->id`), preventing insecure direct object reference (IDOR 403 Forbidden).

---

## 7. Local Installation & Development Setup

### System Prerequisites
- PHP 7.4.x or 8.x with `pdo_mysql`, `bcmath`, `curl`, and `zip` extensions enabled
- Composer
- MySQL 8.0+ (Local XAMPP or Cloud MySQL)

### Step-by-Step Installation:
1. **Clone the repository:**
   ```bash
   git clone https://github.com/sasidaraaisyah4-spec/cargotrace.git
   cd cargotrace
   ```
2. **Install Composer dependencies:**
   ```bash
   composer install
   ```
3. **Configure Environment:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. **Set up database parameters in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Run database migrations and seed official demo records:**
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Start local development server:**
   ```bash
   php artisan serve
   ```
   Open your browser at: `http://127.0.0.1:8000`

---

## 8. Postman Collection & REST API Testing

A complete Postman Collection file is available at the repository root:
📄 **`CargoTrace.postman_collection.json`**

### Included API Request Endpoints:
- `POST /api/login` & `POST /api/register` (Sanctum Authentication Token)
- `GET /api/user` (Current Authenticated User Context)
- `GET /api/shipments` & `POST /api/shipments` (Full CRUD with pagination & multi-filter)
- `GET /api/shipments/{id}` (Eager-loaded shipment detail with waypoints & weather)
- `POST /api/shipments/{id}/tracking` (Append-only timeline insertion)
- `POST /api/shipments/{id}/exceptions` (Report logistics exceptions)
- `PATCH /api/exceptions/{id}` (Resolve exceptions & resume status)
- `GET /api/carriers` & `GET /api/locations` (Master data endpoints)

---

## 9. Automated Testing Suite & Test Verification

CargoTrace includes a comprehensive suite of automated feature integration tests powered by **PHPUnit**:

```bash
./vendor/bin/phpunit tests/Feature
```

### Verified Test Coverage:
- **`AuthTest.php`**: Validates login credentials, route guards, and Laravel Sanctum bearer token issuance.
- **`ShipmentAuthorizationTest.php`**: Enforces strict customer ownership isolation, preventing unauthorized cross-tenant data access (HTTP 403 Forbidden).
- **`BusinessRulesTest.php`**: Asserts deterministic state machine transitions, append-only timestamp chronological order, and mathematical ETA delay severity classifications.

### Automated Test Output Proof:
```text
PHPUnit 9.6.38 by Sebastian Bergmann and contributors.

............                                                      12 / 12 (100%)

Time: 00:03.142, Memory: 26.00 MB

OK (12 tests, 32 assertions)
```

---

## 10. Demo Credentials (Default Seed Data)

| Role | User Name | Email Address | Password |
| :--- | :--- | :--- | :--- |
| **Administrator** | Alexander Pierce (Admin) | `admin@cargotrace.test` | `password123` |
| **Logistics Operator** | Bambang Sudiro (Operator) | `operator.jkt@cargotrace.test` | `password123` |
| **Customer** | Siti Nurhaliza (Customer) | `customer.siti@example.com` | `password123` |

*(Convenient 1-Click Quick Demo Login buttons are available directly on the `/login` screen).*

---

## 11. Known Limitations & Future Roadmap

### Known Limitations
1. **Third-Party Weather Quota:** The Open-Meteo API is called directly without a paid key. Under severe request rates (>10,000 req/day), the application gracefully falls back to deterministic cached weather data.
2. **Simplified AIS Simulation:** Live vessel positions in the current MVP are mapped based on waypoint checkpoint coordinates rather than continuous satellite AIS transponders.

### Future Roadmap
- [ ] Integration with real-time AIS Satellite telemetry via MarineTraffic API.
- [ ] Automated PDF Bill of Lading (B/L) and Customs Declaration generation.
- [ ] Push notification webhooks for logistics ERPs (SAP, Oracle SCM).
- [ ] Real-time WebSocket timeline broadcast using Laravel Echo & Pusher.

---

## 12. Academic Integrity, Code Ownership & AI Usage Disclosure

In compliance with the **UAS Web Programming 2 Anti-Plagiarism & AI Collaboration Policy (Slide 20)**:

### 1. Statement of Code Ownership & Comprehension
- All core business logic, relational Eloquent models, validation policies, and state machine transitions implemented in this repository have been developed, thoroughly verified, manually tested, and fully comprehended by the author.
- The author is fully prepared to defend, explain line-by-line, and trace the execution lifecycle of every module during the **Code Ownership Interview (Slide 19)**.

### 2. Generative AI Collaboration Disclosure
- Generative AI assistants were utilized transparently as developer-productivity and scaffolding tools (for drafting architectural boilerplate, regex expressions, and styling inspirations).
- Every AI-suggested code block was strictly verified against Laravel 8 best practices, audited for security vulnerabilities (preventing SQL injection, XSS, CSRF, and mass-assignment), adapted to local project requirements, and verified via automated PHPUnit feature tests.

### 3. External Library & Third-Party Attributions
The following third-party libraries, icons, and open-source assets are gratefully acknowledged and attributed:
- **Backend Framework:** [Laravel 8.x](https://laravel.com) (Taylor Otwell & Laravel Team) — Core framework and Eloquent ORM.
- **Mapping & GIS:** [Leaflet.js](https://leafletjs.com) (Vladimir Agafonkin) & [OpenStreetMap](https://www.openstreetmap.org) — Geospatial coordinate mapping.
- **Satellite Tiles:** [Esri World Imagery](https://server.arcgisonline.com) & [Carto Voyager](https://carto.com) — High-resolution maritime relief and label tiles.
- **Meteorology Telemetry:** [Open-Meteo REST API](https://open-meteo.com) — Real-time temperature and maritime wind telemetry.
- **Icons & Typography:** [FontAwesome 6](https://fontawesome.com) & [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans) — UI vector icons and typography.
- **Charts Engine:** [Chart.js](https://www.chartjs.org) — Doughnut and Bar analytic visualizations.

---

## 13. License & Copyright
Developed as an academic software engineering portfolio project for Web Programming 2.  
Released under the **MIT License**.
