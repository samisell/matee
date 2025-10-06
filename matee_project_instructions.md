# Matee — Short-Let Management System

> A single-file project specification in markdown for Sonnet (AI coding assistant) to build **Matee**, a transparent short-let management system. Built with **PHP (MVC)**, **Bootstrap CSS**, **jQuery**, and **SweetAlert**. Frontend HTML is separated into `public/pages/`.

---

## Table of Contents

1. Project Summary
2. Tech Stack
3. File Structure (canonical)
4. Environment & Installation
5. Database Schema (tables + sample fields)
6. Routes & Controllers (mapping)
7. Models & Services
8. Frontend Pages & Components
9. UI / Responsive Design Guidelines
10. Payment & Notification Integration
11. Security & Audit
12. Developer Workflow (start → finish)
13. Testing Checklist
14. Deployment Checklist
15. Future Enhancements

---

## 1. Project Summary

**Project name:** Matee

**Goal:** Provide a transparent short-let management system that enforces clear financial flows between Guest → System → Owner & Agent, with immutable audit logs, expense approvals, online payments, and real-time notifications.

**Main actors:** Owner (UK), Agent (Lagos), Guest, Admin

**Key features:**
- Online booking with availability calendar
- Payment gateway integration with commission split
- Agent expense submission + owner approval
- Digital check-in / check-out with QR codes
- Audit trail for all actions
- Owner & Agent dashboards
- Notifications via Email/SMS/WhatsApp (configurable)

---

## 2. Tech Stack

- **Backend:** PHP (structured MVC). Optionally Laravel for quicker scaffolding — but this doc assumes custom MVC layout compatible with Composer.
- **Frontend:** Bootstrap 5, jQuery, SweetAlert2
- **Database:** PostgreSQL (recommended) or MySQL
- **Payments:** Paystack / Flutterwave (Nigeria), Stripe / PayPal (international)
- **Notifications:** Twilio (SMS/WhatsApp), SendGrid (email)
- **Hosting:** VPS (DigitalOcean, AWS, Venihost) + Nginx/Apache + PHP-FPM

---

## 3. File Structure (canonical)

```
shortlet-system-matee/
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   ├── PaymentController.php
│   │   ├── ExpenseController.php
│   │   ├── PropertyController.php
│   │   └── DashboardController.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Property.php
│   │   ├── Booking.php
│   │   ├── Payment.php
│   │   └── Expense.php
│   │
│   ├── Services/
│   │   ├── PaymentService.php
│   │   ├── NotificationService.php
│   │   ├── QRService.php
│   │   └── AuditService.php
│   │
│   └── Helpers/
│       └── functions.php
│
├── config/
│   ├── app.php
│   ├── database.php
│   └── services.php
│
├── database/
│   ├── migrations/
│   └── seeds/
│
├── public/
│   ├── index.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   ├── vendor/ (frontend libs if any)
│   └── pages/
│       ├── home.php
│       ├── login.php
│       ├── register.php
│       ├── property-view.php
│       ├── booking-form.php
│       ├── checkout-success.php
│       ├── dashboard-owner.php
│       ├── dashboard-agent.php
│       ├── dashboard-guest.php
│       ├── expenses.php
│       └── reports.php
│
├── routes/
│   └── web.php
│
├── storage/
│   ├── receipts/
│   └── logs/
│
├── vendor/ (composer)
├── .env
├── composer.json
├── .htaccess
└── README.md
```

> Note: `public/pages/` contains front-end template files only. Keep all business logic inside `app/`.

---

## 4. Environment & Installation

### Required software (dev machine)
- PHP >= 8.0
- Composer
- PostgreSQL or MySQL
- Nginx or Apache
- Node.js (optional for frontend tooling but not required)

### .env (example)

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://matee.example.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=matee_db
DB_USERNAME=matee_user
DB_PASSWORD=secret

PAYSTACK_SECRET=sk_test_xxx
STRIPE_SECRET=sk_test_xxx
TWILIO_SID=xxx
TWILIO_AUTH_TOKEN=xxx
TWILIO_FROM=+234xxx
SENDGRID_API_KEY=SG.xxx

MAIL_FROM=info@matee.example.com
```

### Installation steps
1. `git clone <repo>`
2. `composer install`
3. Copy `.env.example` to `.env` and fill values
4. Create database and run migrations (see migrations folder)
5. Configure web server root to `public/`
6. `php -S localhost:8000 -t public` (for local dev) or configure Nginx/Apache

---

## 5. Database Schema

> Minimal tables and the most important fields. Add indices and foreign keys as required.

### `users`
- `id` (PK)
- `name`
- `email` (unique)
- `phone`
- `password_hash`
- `role` (owner | agent | guest | admin)
- `created_at`, `updated_at`

### `properties`
- `id`
- `owner_id` (FK -> users.id)
- `title`
- `description`
- `address`
- `nightly_rate` (decimal)
- `min_nights`, `max_nights`
- `checkin_time`, `checkout_time`
- `amenities` (json)
- `images` (json)
- `created_at`, `updated_at`

### `bookings`
- `id`
- `property_id` (FK)
- `guest_id` (nullable FK -> users)
- `start_date`, `end_date`
- `total_amount`
- `status` (pending, confirmed, checked_in, checked_out, cancelled)
- `payment_id` (FK)
- `created_at`, `updated_at`

### `payments`
- `id`
- `booking_id` (FK)
- `gateway` (paystack/stripe/paypal)
- `amount`
- `currency`
- `status` (success, failed, refunded)
- `gateway_response` (json)
- `created_at`

### `expenses`
- `id`
- `property_id`
- `agent_id`
- `amount`
- `currency`
- `category` (cleaning, repair, utility)
- `receipt_path`
- `status` (pending, approved, rejected)
- `notes`
- `created_at`, `updated_at`

### `audit_logs`
- `id`
- `user_id`
- `action` (string)
- `meta` (json)
- `created_at`

---

## 6. Routes & Controllers (mapping)

### Public Routes (no auth)
- `GET /` → `PropertyController@index` (home)
- `GET /property/{id}` → `PropertyController@show`
- `GET /login` → `AuthController@showLogin`
- `POST /login` → `AuthController@login`
- `GET /register` → `AuthController@showRegister`
- `POST /register` → `AuthController@register`

### Guest actions (auth)
- `POST /booking` → `BookingController@store` (creates booking + initiates payment)
- `GET /booking/{id}` → `BookingController@show`

### Owner & Agent actions (auth + role checks)
- `GET /dashboard/owner` → `DashboardController@owner`
- `GET /dashboard/agent` → `DashboardController@agent`
- `POST /expense` → `ExpenseController@store` (agent uploads receipt)
- `POST /expense/{id}/approve` → `ExpenseController@approve` (owner approves)
- `POST /booking/{id}/checkin` → `BookingController@checkin` (agent)
- `POST /booking/{id}/checkout` → `BookingController@checkout` (agent)

### Payment webhooks
- `POST /webhook/paystack` → `PaymentController@handlePaystackWebhook`
- `POST /webhook/stripe` → `PaymentController@handleStripeWebhook`

---

## 7. Models & Services

- **Models**: keep them thin — only DB mapping + basic relations (e.g. `Property->bookings()`).
- **Services**: contain complex logic.
  - `PaymentService` — charge guest, verify payment, do commission split (create payment records and schedule payout if needed).
  - `NotificationService` — send emails/SMS/WhatsApp.
  - `AuditService` — record `user_id`, `action`, `meta` for each meaningful event.
  - `QRService` — generate check-in QR codes (can be simple token + URL that maps to booking and is verified by agent).

---

## 8. Frontend Pages & Components

> Each `public/pages/*.php` page is mostly markup + minimal JS. All heavy logic via AJAX to `/api` endpoints or `web.php` actions.

### Shared Header & Footer
- `public/pages/_header.php` — navbar with links (Home, Login/Register, Contact). Show role-based links after login.
- `public/pages/_footer.php` — copyright, contact details.

### Pages
- `home.php` — property listing with search and availability calendar.
- `property-view.php` — property detail, gallery, `booking-form.php` modal.
- `booking-form.php` — booking form with date picker, guest details, payment button.
- `checkout-success.php` — booking confirmation, QR code for check-in.
- `dashboard-owner.php` — earnings summary, pending expenses, recent bookings, audit log viewer.
- `dashboard-agent.php` — upcoming check-ins, expense submission form, assigned bookings.
- `dashboard-guest.php` — current bookings, booking history.
- `expenses.php` — list of expenses with upload (agent) and approve/reject (owner).
- `reports.php` — filterable reports (by date range) with CSV export.

### Frontend Libraries
- **Bootstrap 5** for layout and components.
- **jQuery** for DOM/AJAX interactions.
- **SweetAlert2** for friendly alerts & confirmations (use for expense submissions, approvals, and destructive actions).

### Important UI patterns
- Use modals for booking and expense upload.
- Use AJAX for form submissions and consume JSON responses.
- Show loading states and friendly error messages via SweetAlert2.

---

## 9. UI / Responsive Design Guidelines

- Mobile-first design. Use Bootstrap grid and utilities.
- Key breakpoints: 576px (sm), 768px (md), 992px (lg), 1200px (xl).
- Dashboard layout:
  - Small screens: vertical stack — KPI cards stacked, recent items list.
  - Larger screens: two-column layout — left side list (bookings/expenses), right side details.
- Buttons: primary (booking/payment), secondary (cancel), danger (delete).
- Forms: use inline validation; highlight invalid fields and show errors with SweetAlert if needed.
- Accessibility: ensure aria labels for modals and inputs.

---

## 10. Payment & Notification Integration

### Payment
- Implement PaymentService with adapters for each gateway.
- Booking flow: create `booking` (status = pending) → create payment intent/transaction → redirect user to payment gateway or process via API → on webhook, verify payment and set booking `status = confirmed`.
- Immediately create `payment` record and compute commission: `agent_commission = amount * commission_rate`.
- Payouts: leave owner’s funds recorded; actual payout can be manual or scheduled via bank transfer or the gateway’s payout API.

### Webhooks
- Always verify webhook signatures before processing.
- Log raw webhook payloads to `storage/logs/webhooks.log` for debugging.

### Notifications
- Fire notifications on these events:
  - New booking (owner + agent)
  - Payment success (guest, owner)
  - Expense submitted (owner)
  - Expense approved/rejected (agent)
  - Check-in/Check-out (owner)
- NotificationService should support multiple channels and a fallback (e.g., email if SMS fails).

---

## 11. Security & Audit

- Use prepared statements or ORM to prevent SQL injection.
- Hash passwords (bcrypt/argon2).
- Role-based authorization checks in controllers.
- 2FA for owner login (optional but recommended).
- Keep an immutable `audit_logs` with `user_id`, `action`, `meta`.
- File uploads (receipts) should be scanned/validated and stored outside webroot (`storage/receipts`) with generated filenames.

---

## 12. Developer Workflow (start → finish)

### Phase 0 — Project setup
1. Initialize repo and composer.
2. Create `.env` and configs.
3. Scaffold DB schema migrations.

### Phase 1 — Core backend
1. Implement User auth (register/login/roles).
2. Implement Properties CRUD (owner creates property; agent can edit gallery).
3. Implement Booking model & controller (create + view).

### Phase 2 — Payments
1. Implement PaymentService for at least one gateway (Paystack or Stripe for dev).
2. Add webhooks and verification.
3. Implement commission split logic and payment records.

### Phase 3 — Agent & Expense workflow
1. Expense model + upload.
2. Expense approval flow (owner approves).
3. Audit logging for each action.

### Phase 4 — Check-in / Check-out
1. QR token generation & validation.
2. Agent check-in endpoint.
3. Notification triggers.

### Phase 5 — Frontend & UX polish
1. Build Bootstrap templates in `public/pages/`.
2. Wire up AJAX endpoints using jQuery.
3. Use SweetAlert2 for confirmations and alerts.

### Phase 6 — Reports & Exports
1. Implement earnings & expense reports.
2. CSV/PDF export endpoints.

### Phase 7 — Tests & Deployment
1. Unit tests for services, integration tests for critical flows (payment, webhook, expense approval).
2. Prepare production env, SSL, and Cron jobs (e.g., nightly reconciliation).

---

## 13. Testing Checklist

- User registration/login for all roles
- Booking flow: create → pay → webhook → confirmed
- Commission calculation accuracy
- Expense upload & approval workflow
- Check-in & check-out (QR validation)
- Audit logs exist for every state-changing action
- Webhook replay handling (idempotency)
- File upload validation and access permissions

---

## 14. Deployment Checklist

- Configure environment variables on server
- Set up DB backups & periodic dumps
- Set up HTTPS (Let's Encrypt)
- Configure Nginx/Apache to point to `public/` as webroot
- Configure cronjobs (e.g., cleanup, reconciliation)
- Setup monitoring (basic uptime and error logs)

---

## 15. Future Enhancements

- Multi-property management with aggregated reports
- Integration with Airbnb/Booking.com for calendar sync
- Smart locks / IoT integration for contactless check-in
- Mobile app (React Native) using same API
- Payout automation via bank API

---

## Quick Snippets

### Example: `routes/web.php` (snippet)

```php
// web.php
$router->get('/', 'PropertyController@index');
$router->get('/property/{id}', 'PropertyController@show');
$router->post('/login', 'AuthController@login');
$router->post('/register', 'AuthController@register');
$router->post('/booking', 'BookingController@store');
$router->post('/expense', 'ExpenseController@store');
```

### Example: `public/pages/booking-form.php` (snippet)

```html
<!-- booking-form.php (partial) -->
<form id="bookingForm">
  <input type="hidden" name="property_id" value="<?= $property->id ?>">
  <div class="mb-3">
    <label>Check-in</label>
    <input type="date" name="start_date" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Check-out</label>
    <input type="date" name="end_date" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Pay & Book</button>
</form>

<script>
$(document).ready(function(){
  $('#bookingForm').on('submit', function(e){
    e.preventDefault();
    $.post('/booking', $(this).serialize())
      .done(function(res){
        Swal.fire('Success', res.message, 'success')
        // redirect to payment flow
      })
      .fail(function(err){
        Swal.fire('Error', err.responseJSON.message || 'Something went wrong', 'error')
      })
  });
});
</script>
```

---

## Deliverables Sonnet should produce

1. Full project repo complying with the file structure above.
2. Working authentication & role system.
3. Booking + payment flow with at least one gateway implemented.
4. Agent expense upload + owner approval flow.
5. Owner & Agent dashboards (responsive) using Bootstrap.
6. Audit logging for key system events.
7. Documentation (README + deployment instructions).

---

_If anything in this spec is unclear, Sonnet should make reasonable decisions and document those decisions in the repo's `README.md`._

---

**End of Matee specification.**

