# C2C — Consumer to Consumer Marketplace

A peer-to-peer marketplace built with the Laravel ecosystem.

## Technologies

| Technology | Version | Purpose |
|---|---|---|
| **PHP** | 8.4 | Runtime |
| **Laravel** | 13.13 | Application framework — routing, Eloquent, auth, Blade |
| **Filament** | 5.6 | Admin & seller panels — CRUD resources, forms, tables |
| **Livewire** | 4.3 | Reactive UI components without JavaScript |
| **Flux UI** | 2.14 | UI component library for Livewire |
| **Laravel Fortify** | 1.37 | Authentication — login, register, 2FA, passkeys |
| **Tailwind CSS** | 4.3 | Utility-first CSS framework |
| **Pest** | 4.7 | Testing framework |
| **SQLite** | — | Database engine |
| **Laravel Herd** | — | Local development server |

## Features

- **Dual panels** — `admin` (sellers) and `superAdmin` (admins) via Filament
- **Product management** — CRUD with categories, images, pricing
- **Shopping cart & checkout** — Add to cart, update quantities, place orders
- **Order management** — Track orders as buyer or seller
- **Reviews** — Rate and review products after purchase
- **Authentication** — Registration (with phone), login, email verification, 2FA, passkeys
- **Contact form** — Submit inquiries stored in the database
- **Responsive frontend** — Bootstrap-based storefront with Swiper sliders

## Database Schema

```
users
├── products
│       └── category_id
│
categories
│
orders
│    ├── buyer_id   → users
│    ├── seller_id  → users
│    └── product_id → products
│
reviews
│    ├── reviewer_id → users
│    └── seller_id   → users
│
contacts
