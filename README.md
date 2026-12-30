<div align="center">

<img src="docs/banner-en.webp" alt="NeuroCookie: storefront, admin panel and phone screens" width="100%">

**🔗 Live demo: [neurocooki.vercel.app](https://neurocooki.vercel.app)**

Designed and built by [Jawaher Alsharif](https://www.linkedin.com/in/jawaher-alsharif-5b34b8358) · [LinkedIn](https://www.linkedin.com/in/jawaher-alsharif-5b34b8358)

Laravel 13 · PHP 8.4 · PostgreSQL · Vercel · Neon · Vite · Tailwind · Vanilla JS · 83 tests

> 🌐 **لقراءة وصف المشروع وتعليمات التشغيل بالعربية [اضغط هنا](README.ar.md)**

</div>

## About NeuroCookie

NeuroCookie didn't start as an idea for a cookie shop. It started from two passions brought together by curiosity: biology and how the brain and nerves shape our feelings, and baking cookies, a hobby I went back to whenever I needed a break. The name came from there, an idea I wanted to turn into something tangible.

> We may not be able to change your whole day, but we can be its nicest detail.

## About this project

This is the store's website, built from scratch in Laravel. It's a full working version with sample data, so anyone can try it: browse the menu, place an order, follow it, and run the store from the admin panel.

## Screenshots

| Menu under the microscope | Events as a periodic table |
|---|---|
| ![Microscope](docs/screenshots/microscope.webp) | ![Events](docs/screenshots/events.webp) |
| **Checkout** | **Order tracking** |
| ![Checkout](docs/screenshots/checkout.webp) | ![Tracking](docs/screenshots/account-tracking.webp) |
| **Admin dashboard** | **Admin on a phone** |
| ![Dashboard](docs/screenshots/admin-dashboard.webp) | ![Admin mobile](docs/screenshots/admin-mobile.webp) |

## Features

### General
- Full Arabic and English interface, switched in one tap.
- Responsive design for phones, iPads, laptops and desktops.
- Built on NeuroCookie's visual identity: colours, logo and mascot.

### Home page
A tour of the NeuroCookie lab that opens with an animated scene, followed by:
- **About us:** the NeuroCookie story.
- **Specimens:** the menu as lab slides, with a microscope at three zoom levels.
- **Protocol:** how the cookies are made.
- **Our events:** events shown as a periodic table.
- **Sponsorships:** packages with a cost calculator and a request form.
- **Your stories:** customer photos and messages.

### Ordering
- Visitors can browse and fill the cart without an account. Placing the order needs a verified account, and the cart is kept.
- Four-step checkout: box, details, bank transfer with receipt upload, confirmation.

### Customer account
- Sign up and sign in with a code sent by email.
- Step-by-step order tracking, with an email whenever the status changes.
- Saved addresses and one-tap reorder.

### Admin account (admin panel)

| Section | What it does |
|---|---|
| **Dashboard** | A summary for any period: revenue, orders, average order, best sellers, top districts and upcoming deliveries. |
| **Reports** | Daily sales, sales per product, districts and order statuses, with CSV export. |
| **Orders** | Search and filters, transfer receipt review, one-click status updates and printable invoices. |
| **Customers** | Every customer with their number of orders and total spend. |
| **Menu and add-ons** | Add and edit products with photos, sizes and prices, and control what's visible. |
| **Sponsorships** | Incoming requests, packages and prices, and sponsorship terms. |
| **Site content** | Events in the periodic table, the customer board and the policy pages. |
| **Store settings** | Pause orders, bank details, contact numbers, the announcement bar and the About text. |
| **Team and permissions** | Invite staff by email and choose the sections each one can see. |

## Technical decisions

- **Prices are calculated on the server.** The browser only sends products and quantities, so prices can't be changed from the browser.
- **Two-step sign-in for everyone.** A password alone isn't enough; a 6-digit code is emailed every time.
- **Permissions per section.** Staff can only open the sections they've been given, even if they type a link directly.
- **Demo mode.** The public version works like the real store, except that codes appear on screen instead of being emailed, demo accounts are protected, and the data resets every night. A single setting switches it to a real store.

## Built with

| Area | Tools |
|---|---|
| Server | PHP 8.4 · Laravel 13 (Blade, Eloquent, Mail, Gates, Scheduler) |
| Database | PostgreSQL on Neon for the live site, SQLite for running locally |
| Hosting | Vercel (Docker container with FrankenPHP), Neon (serverless PostgreSQL) |
| Store front end | HTML · CSS · plain JavaScript · SVG with the Web Animations API |
| Admin panel | Tailwind CSS 4 · Chart.js |
| Build | Vite |
| Fonts | IBM Plex Sans Arabic · Space Grotesk via Fontsource |
| Tests and code style | PHPUnit · Laravel Pint |
| Tools | Git · GitHub · VS Code · Composer · npm |

## Run it locally

Requirements: PHP 8.3+, Composer and Node.js 20+.

```bash
git clone https://github.com/JawaherAlsharif/Neurocooki.git
cd Neurocooki
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000 and sign in with a demo account:

| Account | Email | Password |
|---|---|---|
| Store owner | `admin@neurocooki.test` | `password` |
| Customer | `customer@neurocooki.test` | `password` |

Run the tests with `php artisan test`.

## Deployment

The live demo runs on **Vercel** with a **Neon** PostgreSQL database:
- `Dockerfile` and `Caddyfile` build the container Vercel runs; `start.sh` applies new migrations each time it starts.
- `vercel.json` routes every request to it and resets the demo data every night.
- `.env.vercel.example` lists the settings for the Vercel project.
- Vercel keeps no files between requests, so sessions, cache and uploaded files (receipts, menu photos) are stored in the database.

## Next steps

Turning the demo into a real store that takes orders:
- Deploy on the store's own domain with HTTPS and production security settings.
- Connect a payment gateway for cards, mada and Apple Pay.
- Connect an official email address for codes and notifications.
- Calculate delivery fees automatically by district.
- Schedule regular database backups.

---

Designed and built by [Jawaher Alsharif](https://www.linkedin.com/in/jawaher-alsharif-5b34b8358) for NeuroCookie · [@neurocooki](https://www.instagram.com/neurocooki)

The code is © 2026 Jawaher Alsharif, all rights reserved: you're welcome to read it, but please ask before using any of it ([LICENSE](LICENSE)). The NeuroCookie name, logo, mascot and photos belong to NeuroCookie.
