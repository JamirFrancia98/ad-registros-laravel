# AD Registros — iPhone resale inventory & sales

Inventory, sales and profit tracking for a small business in Peru that buys used iPhones and resells them.
Every phone is tracked by its **IMEI** from the day it is bought from a supplier until the day it is sold,
so the owner always knows what is in stock, what each phone earned and which models sell best.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3.3-FDAE4B)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?logo=chartdotjs&logoColor=white)

<!-- Screenshots: add 2–3 images here (admin panel, new sale form, analytics). Example:
![Sales](docs/screenshots/sales.png)
-->

---

## Questions it answers

- Is this IMEI already in stock, and has it been sold?
- How much did we really earn this month, once accessories and services are included?
- Which models sell best, and which supplier did a phone come from?

## What it does

| Area | Details |
|---|---|
| **Purchases** | Register each phone with model, storage and color (colors are filtered by the chosen model), IMEI 1, IMEI 2, serial number and optional photos of the IMEI and the phone. Purchase price, target sale price and a markup tier (+150 / +200 / +250 / +300). |
| **No duplicates** | IMEI 1, IMEI 2 and serial number are unique at database level, so the same phone cannot be registered twice. |
| **Sales** | Pick an unsold phone by IMEI or model; the sale price is pre-filled from the purchase. Create the customer on the spot (name, phone, document). Payment method (cash, Yape, Plin, transfer, card) and sales channel (store, online, marketplace, WhatsApp, Instagram, Facebook). |
| **Accessories & services** | Add any number of accessories or services to a sale; item and grand totals are calculated live. |
| **One phone, one sale** | A unique constraint on `sales.purchase_id` makes it impossible to sell the same phone twice. |
| **Analytics** | Dashboard at `/analisis` with revenue, cost, profit, margin %, average ticket, units sold and top 5 models for the last 7, 30, 90 or 180 days, plus a 30-day purchases chart (Chart.js). |
| **Catalogue** | iPhone models, storage options, colors per model and suppliers, all editable and seeded with real model/color data. |
| **Admin panel** | Filament panel at `/admin` with login, searchable tables and bulk actions. |

The interface is in Spanish and prices are in soles (S/).

## Data model

```mermaid
erDiagram
    SUPPLIERS ||--o{ PURCHASES : sells
    IPHONE_MODELS ||--o{ COLORS : "comes in"
    IPHONE_MODELS ||--o{ PURCHASES : is
    STORAGE_OPTIONS ||--o{ PURCHASES : has
    COLORS ||--o{ PURCHASES : has
    PURCHASES ||--o| SALES : "sold once"
    CUSTOMERS ||--o{ SALES : buys
    SALES ||--o{ SALE_ITEMS : includes
```

## Tech stack

- **Backend:** Laravel 12, PHP 8.2+
- **Admin panel:** Filament 3.3
- **Frontend:** Blade, Tailwind CSS 4, Vite, Chart.js
- **Database:** SQLite by default (MySQL / MariaDB also work)

## Getting started

```bash
git clone https://github.com/JamirFrancia98/ad-registros-laravel.git
cd ad-registros-laravel

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed      # models, storage options, colors and demo suppliers
php artisan storage:link        # needed for the phone and IMEI photos

php artisan make:filament-user  # create your admin user
php artisan serve
```

Open <http://localhost:8000/admin> and log in with the user you just created.

## Team

Built by **Jamir Francia** (data model, purchase and sales flows, analytics dashboard, responsive Blade UI)
together with **Danny Olivera** (Filament admin panel).
