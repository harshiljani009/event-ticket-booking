# MusicFest Project

A Laravel-based music festival application with events, performers, merchandise store, and Stripe payments. Integrated with Spotify API for top tracks display and discount code support.

---
## Features

### Events & Performers
- Events with date, time, venue, and category.
- Performers linked to events with images and bios.
- Countdown timer to event date using Blade component.
- Featured performers displayed on listing and event pages.

## Tech Stack

- Laravel 10
- PHP 8.2
- MySQL
- Eloquent Relationships

### Dependencies & Packages
- Stripe (stripe/stripe-php)
- GuzzleHTTP (guzzlehttp/guzzle) for Spotify API requests
- Faker (fakerphp/faker) for generating dummy data

---

## 🛠️ Setup Instructions

### 1. Clone the repository

```bash
git clone https://github.com/eqpracticals/eq-harshil-j-laravel-practical-12-08-2025.git
cd eq-harshil-j-laravel-practical-12-08-2025
```
### 2. Install dependencies

```bash
composer install
npm install
npm run dev
```

### 3. Configure Environment

```bash
cp .env.example .env
```
Then update the .env file with your values:
```bash
# Stripe API Keys (Test Mode)
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key

# Spotify API Keys
SPOTIFY_CLIENT_ID=your_spotify_client_id
SPOTIFY_CLIENT_SECRET=your_spotify_client_secret
SPOTIFY_REDIRECT_URI=http://127.0.0.1:8000/callback
```
#### How to get your keys:
#### Stripe:
- Go to Stripe Dashboard (sign up if needed).
- Copy your Publishable Key and Secret Key.
- Paste them in STRIPE_KEY and STRIPE_SECRET.
#### Spotify:
- Go to Spotify Developer Dashboard.
- Create a new app.
- Copy Client ID and Client Secret.
- Paste them in SPOTIFY_CLIENT_ID and SPOTIFY_CLIENT_SECRET.
- Set the Redirect URI (in Spotify app settings) to http://127.0.0.1:8000/callback and in .env as SPOTIFY_REDIRECT_URI.


### 4. Generate Application Key
```bash
php artisan key:generate
```
### 5. Run Migrations
```bash
php artisan migrate
```
### 6. Seed Database (Optional)
```bash
php artisan db:seed
```
### 7. Start Local Server
```bash
php artisan serve
```
Access the app at http://127.0.0.1:8000

### 8. API Reference

The application exposes a RESTful API for retrieving event information. All endpoints return JSON responses.

#### Get All Events
```http
  GET /api/events
```
#### Description:
Fetches a list of all events along with their categories and performers.

#### Get Single Event
```http
  GET /api/events/{id}
```
#### Description:
Fetches details for a single event by its ID, including category and performers.

### 9. Project Structure
```css
app/
├── Console/
│   └── Jobs/
│       └── SendTicketEmail.php
├── Http/
│   ├── Controllers/
│   │   ├── EventController.php
│   │   ├── ProfileController.php
│   │   ├── StoreController.php
│   │   ├── CheckoutController.php
│   │   └── Api/
│   │       └── EventController.php
│   └── Resources/
│       └── EventResource.php
├── Models/
│   ├── Event.php
│   ├── Performer.php
│   ├── Category.php
│   ├── Product.php
│   ├── ProductImage.php
│   ├── Order.php
│   └── Discount.php
├── Services/
│   └── SpotifyService.php
├── View/Components/
│   ├── EventCountdown.php
│   └── FeaturedPerformer.php
├── config/
│   ├── stripe.php
│   └── spotify.php
routes/
├── web.php
├── api.php
database/
├── factories/
│   └── ProductFactory.php
├── seeders/
│   ├── EventSeeder.php
│   ├── PerformerSeeder.php
│   ├── ProductSeeder.php
│   ├── DiscountSeeder.php
│   └── CategorySeeder.php
```
---

### Additional Notes
#### Discount Codes
Discounts can be applied to both events and merchandise.
Usage is tracked to prevent multiple uses if configured.

#### Orders
Orders are saved after successful payment.
Emails sent via queue jobs to confirm ticket/merch purchases.

#### Spotify API
Displays top tracks for each performer on event detail pages.
Cached for performance and to minimize API calls.

#### Queue System
Laravel queue used for email notifications.
Run queue worker:
```bash
php artisan queue:work --queue=emails
```

### Approach
- Modular Blade components for countdown timers and performer cards.
- Separate models and migrations for Events, Performers, Categories, Merchandise, Orders, and Discounts.
- Stripe integrated for test payments with client-side card forms.
- Spotify API integrated with service class and caching.
- Discount codes validated both in checkout pages for events and merchandise.
- Orders saved with user info, product/event details, quantity, discount, and payment status.
- Queued email notifications for ticket confirmation.