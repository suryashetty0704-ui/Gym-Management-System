# Gym Management System — Tech Stack & Project Details

**Project:** Infinity Fitness Den — Gym Management System
**Type:** Web application (public landing page + admin panel)
**Architecture:** Plain (vanilla) PHP — no framework, procedural pages with shared includes

---

## 1. Tech Stack

### Backend
| Layer | Technology | Notes |
|---|---|---|
| Language | PHP (vanilla, no framework) | Procedural page-per-file style |
| Database | MySQL / MariaDB | Database name: `gym_management`, accessed via **PDO** |
| DB Driver | PDO (`pdo_mysql`) | `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, native prepares (emulation off), utf8mb4 |
| Web Server | Apache (XAMPP/WAMP-style local setup) | `.htaccess` rewrite for clean URLs (`/page` → `/page.php`) |
| Sessions | PHP file sessions | Custom save path `./sessions/`, `HttpOnly`, `SameSite=Lax`, strict mode |
| PDF Generation | **dompdf/dompdf ^3.1** (via Composer) | Only Composer dependency; pulls in `masterminds/html5`, `sabberworm/php-css-parser`, `thecodingmachine/safe` |
| Dependency Manager | Composer | `composer.json` / `composer.lock`, `vendor/` committed |

### Frontend
| Layer | Technology | Notes |
|---|---|---|
| Markup/Templating | PHP-rendered HTML | No template engine |
| CSS (landing page) | **Tailwind CSS (CDN)** + large inline custom CSS | `cdn.tailwindcss.com` script tag |
| CSS (admin panel) | Hand-written custom CSS | Per-feature files in `assets/css/` (member, payment, inventory, reports, etc.) |
| JavaScript | Vanilla JS (no framework, no jQuery) | Per-feature files in `assets/js/` (fetch/AJAX to `admin/actions/*`) |
| Fonts | Satoshi via Fontshare CDN | |
| Icons | Font Awesome 6.5 (cdnjs) | |

### Tooling
- VS Code (`.vscode/` settings, launch config present)
- No build step, no bundler, no package.json — assets are served as-is

---

## 2. Directory Structure

```
gym-management/
├── index.php                 # Public landing page (Infinity Fitness Den website)
├── .htaccess                 # Clean-URL rewriting (RewriteBase /gym-management/)
├── composer.json / .lock     # dompdf dependency
├── config/
│   ├── app.php               # APP_NAME, BASE_URL/ADMIN_URL/ASSETS_URL, upload paths,
│   │                         #   timezone (Asia/Kolkata), hardened session bootstrap
│   └── database.php          # PDO connection + safeQuery() (blocks raw DELETE)
├── middleware/
│   └── auth.php              # Admin auth guard (redirects to login), no-cache headers
├── helpers/
│   ├── notification-helper.php  # createNotification() → notifications table
│   └── recycle.php              # Soft delete / restore / force delete (recycle bin)
├── admin/
│   ├── login.php / login_process.php / logout.php / auth.php
│   ├── dashboard.php         # KPI-heavy admin dashboard
│   ├── includes/             # header, sidebar, tab navs, profile modal (shared UI)
│   ├── pages/                # UI pages: members, membership, payments, trainers
│   └── actions/              # AJAX/form endpoints: members, membership, payments,
│                             #   services, trainers, global-search, update-profile
├── assets/
│   ├── css/                  # Feature-scoped stylesheets
│   ├── js/                   # Feature-scoped vanilla JS
│   └── uploads/              # Member photos, gym logo/settings, temp uploads
├── sessions/                 # PHP session files (custom save path)
└── vendor/                   # Composer packages (dompdf + deps)
```

---

## 3. Application Modules & Features

**Public site (`index.php`)**
- Marketing landing page: hero slider, about, pricing plans, membership CTA, ticker
- Fully self-contained single file with Tailwind + custom CSS

**Admin panel (`admin/`)**
- **Authentication** — session-based admin login (`admins` table), guarded by `middleware/auth.php`
- **Dashboard** — stats across members, payments, attendance, staff, plans (revenue, dues, expiry tracking, attendance trends)
- **Members** — add / manage / update / soft-delete / restore members, assign trainer, photo uploads
- **Membership Plans** — CRUD for `membership_plans`, extra `service_plans`, member↔membership linking
- **Payments** — add payment, installment payments (`payment_installments`), payment history, dues
- **Trainers/Staff** — add / view / update / delete trainers (`staff` table), trainer profiles
- **Global Search** — cross-entity search over members, staff, payments, plans
- **Notifications** — per-member notifications via helper
- **Recycle Bin** — soft-delete pattern (`is_deleted`, `deleted_at`); direct `DELETE` blocked by `safeQuery()`
- CSS exists for planned/additional modules: **inventory** (products, suppliers, purchases, sales, stock logs), **reports**, **offline inquiry**

---

## 4. Database (MySQL: `gym_management`)

Tables referenced in code:

| Table | Purpose |
|---|---|
| `admins` | Admin accounts (login, profile photo) |
| `members` | Gym members (photo, plan, trainer, soft-delete columns) |
| `staff` | Trainers/staff |
| `membership_plans` | Membership plan catalog |
| `service_plans` | Extra/add-on services |
| `member_memberships` | Member ↔ membership assignments |
| `payments` | Payment records |
| `payment_installments` | Installment tracking per payment |
| `attendance` | Member attendance logs |
| `notifications` | Per-member notifications |
| `workout_plans` | Workout plans |
| `diet_plans` | Diet plans |
| `gym_settings` | Gym branding/settings (logo etc.) |

Conventions: prepared statements everywhere via PDO; soft-delete columns (`is_deleted`, `deleted_at`) on deletable entities; `ONLY_FULL_GROUP_BY` disabled per-session for legacy GROUP BY queries.

---

## 5. Configuration & Environment

- **Base URL:** auto-detected protocol/host + hard-coded `/gym-management/` path — the app must live in a `gym-management` folder under the web root (e.g. `htdocs/gym-management` in XAMPP)
- **DB credentials:** `config/database.php` — `localhost`, db `gym_management`, user `root`, empty password (typical local XAMPP defaults)
- **Timezone:** Asia/Kolkata
- **Uploads:** `assets/uploads/` (members, gym-settings, temp)

### Local Setup
1. Install XAMPP/WAMP (Apache + MySQL + PHP with `pdo_mysql` enabled, `mod_rewrite` on)
2. Place the project at `<webroot>/gym-management/`
3. Create MySQL database `gym_management` and import the schema (tables listed above)
4. `composer install` (or use the committed `vendor/`)
5. Browse to `http://localhost/gym-management/` (public site) and `http://localhost/gym-management/admin/login.php` (admin)

---

## 6. Security Notes (current state)

- ✅ PDO prepared statements, native prepares, exception mode
- ✅ Hardened session cookies (HttpOnly, strict mode, SameSite=Lax, secure on HTTPS)
- ✅ Auth middleware + no-cache headers on admin pages
- ✅ Soft-delete guard blocking raw `DELETE` statements
- ⚠️ DB credentials hard-coded (root, empty password) — fine locally, must change for deployment
- ⚠️ `sessions/` directory lives inside the web root — should be blocked from HTTP access or moved
- ⚠️ Table names interpolated into SQL in `helpers/recycle.php` — safe only while callers pass constants
- ⚠️ No CSRF tokens observed on forms/AJAX actions
