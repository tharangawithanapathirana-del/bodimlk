# 🏠 BodimLK — Smart Boarding Place Finder for Sri Lanka

**BodimLK** is a web-based platform that helps students and workers in Sri Lanka find, compare, and request boarding places (*bodim*) online. Users can search by their campus or workplace and view admin-verified listings sorted by straight-line distance on a list or map.

---

## 📌 Problem Statement

Finding a boarding place near a campus or workplace usually means walking around, asking friends, or scrolling through scattered social media posts. Prices, facilities, and distances are hard to compare, and many listings are outdated.

**BodimLK** solves this by offering a centralized, verified, and distance-aware search experience.

---

## ✨ Key Features

### 👤 Guest / Public
- Search boarding places by **campus or workplace** or town
- Filter by **monthly rent, gender, room type, meals, Wi-Fi, and attached bathroom**
- Sort results by **distance, rent, or rating**
- Toggle between **List view** and **Interactive Map view** (Leaflet + OpenStreetMap)
- View detailed listing pages with photo carousel, rent, key money, facilities, rules, location, and availability
- Contact owner phone number visible **only to logged-in users** (privacy)

### 🎓 Seeker
- Register and log in as a Seeker
- **Save listings** and **compare up to 3 side by side**
- Send **visit requests** with a chosen date and message
- Track visit request status (*Pending / Accepted / Rejected*)
- Write a **1–5 star review** only after an **accepted visit**

### 🏠 Owner
- Register and log in as an Owner
- Add, edit, and delete listings with **up to 8 photos** and a **map pin**
- Set **free places**; listings with zero places are marked **Full**
- Accept or reject incoming visit requests

### 🛡️ Admin
- Dashboard with counts of **users, listings, pending approvals, visit requests, and reports**
- Approve or reject **new/edited listings** (new listings stay hidden until approved)
- Suspend or reactivate user accounts
- Resolve reported listings (dismiss report or remove listing)

### 📱 Extra Frontend Features
- Fully responsive mobile-first design (works from 360px width)
- Custom brand theme (Orange `#FF6A00`, Yellow `#FFC107`, White)
- Home page with Hero Search, Services, Gallery (Owl Carousel), About Us, and Contact sections
- Image preview modal for service/gallery photos
- Show/Hide password toggle on Login, Register, and Profile pages
- Active navbar highlighting

---

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5, Owl Carousel |
| **Backend** | PHP 8.3, Laravel 13 |
| **Database** | MySQL |
| **Maps** | Leaflet.js + OpenStreetMap |
| **Auth** | Laravel Breeze (Blade) |
| **Assets** | Vite |
| **Local Dev** | Laragon (Apache/MySQL/PHP), HeidiSQL, Cmder |
| **Version Control** | Git + GitHub |

---

## 🗄️ Database Schema

The system uses 8 main tables built around `listings`:

- `users` — id, name, email, phone, password, role (`seeker`, `owner`, `admin`), status (`active`, `suspended`)
- `listings` — id, user_id (owner), title, description, rent, key_money, room_type, gender, facilities (JSON), rules, latitude, longitude, free_places, status (`pending`, `approved`, `rejected`)
- `listing_photos` — id, listing_id, path
- `places` — id, name, town, latitude, longitude (campuses & workplaces for distance search)
- `visit_requests` — id, user_id, listing_id, visit_date, message, status (`pending`, `accepted`, `rejected`)
- `reviews` — id, user_id, listing_id, rating (1–5), comment
- `reports` — id, user_id, listing_id, reason, status (`open`, `resolved`)
- `saved_listings` — pivot table (`user_id`, `listing_id`)

---

## 🚀 Installation & Setup (Local)

### Prerequisites
- PHP >= 8.2
- Composer 2.x
- MySQL (via Laragon / XAMPP)
- Node.js & NPM

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/tharangawithanapathirana-del/bodimlk.git
cd bodimlk

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install

# 4. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env
# Create a MySQL database named `bodimlk`
# Then update .env:
# DB_CONNECTION=mysql
# DB_DATABASE=bodimlk
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Run migrations and seeders
php artisan migrate:fresh --seed

# 7. Link storage for uploaded photos
php artisan storage:link

# 8. Start the servers (use two terminals)
npm run dev          # Terminal 1 — Vite
php artisan serve    # Terminal 2 — Laravel (http://localhost:8000)