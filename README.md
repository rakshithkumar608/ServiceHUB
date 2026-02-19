# 🏠 ServiceHub — Local Service Portal

A full-stack web application for booking and managing professional local services like home repair, plumbing, painting, car washing, and more. Users can browse 14+ services, book appointments with a multi-step form, and track their bookings through a premium dashboard.

---

## 📸 Preview

|    Login Page     |        Dashboard        |     Services     |     Booking     |
| :---------------: | :---------------------: | :--------------: | :-------------: |
| Dark themed login | Stats + Recent Bookings | 14 Service Cards | Multi-step Form |

---

## ✨ Features

### 🔐 Authentication

- **Signup** — Streamlined form with Name, Email, Phone, Password + Confirm Password
- **Login** — Email & password authentication with `password_hash` / `password_verify`
- **Session Management** — PHP sessions with role-based redirection (user / admin)
- **Logout** — Session destroy with redirect to login

### 📊 User Dashboard

- **Welcome Banner** — Personalized greeting (Good Morning/Afternoon/Evening) with username
- **4 Stat Cards** — Total Bookings, Pending, Confirmed, Completed (live from database)
- **Recent Bookings** — Last 5 bookings with service icon, date, time, city, and status badge
- **Quick Actions** — Direct links to Browse Services and Book a Service
- **My Profile** — Name, Email, Phone, City, Member Since

### 🛠️ Services (14 Available)

| #   | Service                 | Category    | Starting Price |
| --- | ----------------------- | ----------- | -------------- |
| 1   | Home Repair             | 🏠 Home     | ₹499           |
| 2   | Plumbing                | 🏠 Home     | ₹349           |
| 3   | Car Washing             | 🚗 Auto     | ₹299           |
| 4   | Car Interior Cleaning   | 🚗 Auto     | ₹599           |
| 5   | Electrical Repair       | 🏠 Home     | ₹399           |
| 6   | Painting                | 🏠 Home     | ₹1,499         |
| 7   | AC Repair & Servicing   | 🏠 Home     | ₹449           |
| 8   | Pest Control            | 🏠 Home     | ₹799           |
| 9   | Gardening & Landscaping | 🌿 Outdoor  | ₹699           |
| 10  | Appliance Repair        | 🏠 Home     | ₹349           |
| 11  | Deep House Cleaning     | 🧹 Cleaning | ₹1,999         |
| 12  | Carpentry               | 🏠 Home     | ₹549           |
| 13  | Roof Repair             | 🌿 Outdoor  | ₹1,299         |
| 14  | Window Cleaning         | 🧹 Cleaning | ₹249           |

### 📝 Multi-Step Booking

- **Step 1** — Select service type + describe the issue
- **Step 2** — Service location (pre-filled from user profile)
- **Step 3** — Pick date & time + review booking summary
- **Sidebar** — Shows service image, category badge, rating, price, and trust badges
- **Confirmation** — Animated success overlay with Booking ID

### 🎨 Design

- **Dark Premium Theme** — Deep purple/indigo gradient (`#0f0c29 → #1a1a3e → #24243e`)
- **Glassmorphism** — Semi-transparent cards with blur backdrop
- **Micro-Animations** — Staggered fade-in, hover lifts, image zoom, button glow
- **Responsive** — Mobile, tablet, and desktop layouts
- **Google Fonts** — Inter typeface with multiple weights
- **Category Badges** — Color-coded (Blue = Home, Yellow = Auto, Green = Outdoor, Cyan = Cleaning)

---

## 🧰 Tech Stack

| Layer        | Technology                              |
| ------------ | --------------------------------------- |
| **Frontend** | HTML5, CSS3 (Vanilla), JavaScript (ES6) |
| **Backend**  | PHP 8.x                                 |
| **Database** | MySQL / MariaDB                         |
| **Server**   | Apache (via Laragon / XAMPP / WAMP)     |
| **Fonts**    | Google Fonts (Inter)                    |
| **Images**   | Unsplash (royalty-free stock photos)    |

---

## 🚀 Getting Started

### Prerequisites

- [Laragon](https://laragon.org/) / [XAMPP](https://www.apachefriends.org/) / [WAMP](https://www.wampserver.com/) installed
- PHP 8.0+ with `mysqli` extension enabled
- MySQL / MariaDB running

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/local-service-portal.git
```

### 2. Place in Server Directory

Copy the project folder into your web server's root directory:

| Server  | Path               |
| ------- | ------------------ |
| Laragon | `C:\laragon\www\`  |
| XAMPP   | `C:\xampp\htdocs\` |
| WAMP    | `C:\wamp64\www\`   |

### 3. Create the Database

Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or use the MySQL CLI:

```sql
CREATE DATABASE service_portal;
USE service_portal;
```

### 4. Create Tables

Run the following SQL to set up all required tables:

```sql
-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    country VARCHAR(100),
    area VARCHAR(100),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services (Bookings) table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_type VARCHAR(100) NOT NULL,
    description TEXT,
    address VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    country VARCHAR(100),
    date DATE,
    time TIME,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Service Requests table
CREATE TABLE IF NOT EXISTS service_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_type VARCHAR(100),
    description TEXT,
    address VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    country VARCHAR(100),
    date DATE,
    time TIME,
    status VARCHAR(50) DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Feedback table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 5. Configure Database Connection

Edit `includes/config.php` with your database credentials:

```php
<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";        // Your MySQL password
$dbname     = "service_portal";
$port       = 3306;      // Default MySQL port (change if different)

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```

> ⚠️ **Note:** The default port is `3306`. If you're using Laragon or a custom setup, your port might be different (e.g., `3307`).

### 6. Access the Application

Open your browser and navigate to:

```
http://localhost/local-service-portal/
```

You'll be redirected to the **Login** page. Create a new account via **Sign Up**, then log in.

---

## 📁 Folder Structure

```
local-service-portal/
│
├── 📄 index.php                  # Entry point — redirects based on role
├── 📄 login.php                  # Login page with session auth
├── 📄 signup.php                 # Signup page (Name, Email, Phone, Password)
├── 📄 logout.php                 # Destroys session and redirects
├── 📄 hash.php                   # Password hashing utility
├── 📄 README.md                  # Project documentation (this file)
│
├── 📂 includes/
│   └── 📄 config.php             # Database connection config
│
├── 📂 css/
│   ├── 📄 login.css              # Login page styles (dark theme)
│   ├── 📄 signup.css             # Signup page styles (dark theme)
│   ├── 📄 services.css           # Services listing page styles
│   ├── 📄 booking.css            # Multi-step booking form styles
│   └── 📄 dashboard.css          # User dashboard styles
│
├── 📂 images/
│   ├── 🖼️ home_rerpair.png       # Home Repair
│   ├── 🖼️ service_2.jpg          # Plumbing
│   ├── 🖼️ service_3.avif         # Car Washing
│   ├── 🖼️ service_4.jpg          # Car Interior Cleaning
│   ├── 🖼️ electrical_repair.jpg  # Electrical Repair
│   ├── 🖼️ painting_service.jpg   # Painting
│   ├── 🖼️ ac_repair.jpg          # AC Repair & Servicing
│   ├── 🖼️ pest_control.jpg       # Pest Control
│   ├── 🖼️ gardening.jpg          # Gardening & Landscaping
│   ├── 🖼️ appliance_repair.jpg   # Appliance Repair
│   ├── 🖼️ deep_cleaning.jpg      # Deep House Cleaning
│   ├── 🖼️ carpentry.jpg          # Carpentry
│   ├── 🖼️ roof_repair.jpg        # Roof Repair
│   └── 🖼️ window_cleaning.jpg    # Window Cleaning
│
├── 📂 user/
│   ├── 📄 dashboard.php          # User dashboard (stats, bookings, profile)
│   ├── 📄 index.php              # Services listing (14 service cards)
│   └── 📄 book_service.php       # Multi-step booking form
│
└── 📂 admin/
    └── 📄 dashboard.php          # Admin dashboard (to be created)
```

---

## 🔄 Application Flow

```
┌─────────────────────────────────────────────────────────┐
│                     ENTRY POINT                         │
│                     index.php                           │
│              (checks session & role)                    │
└────────────┬──────────────────────┬─────────────────────┘
             │                      │
     Not Logged In             Logged In
             │                      │
             ▼                      ▼
        ┌─────────┐         ┌──────────────┐
        │  Login   │         │  Role Check  │
        │  Page    │         └──────┬───────┘
        └────┬────┘                │
             │              ┌──────┴───────┐
             │              │              │
             ▼              ▼              ▼
        ┌─────────┐   ┌──────────┐   ┌──────────┐
        │ Signup  │   │  User    │   │  Admin   │
        │  Page   │   │ Dashboard│   │ Dashboard│
        └─────────┘   └────┬─────┘   └──────────┘
                            │
                  ┌─────────┴─────────┐
                  │                   │
                  ▼                   ▼
            ┌──────────┐       ┌──────────────┐
            │ Services │──────▶│ Book Service  │
            │ Listing  │       │ (Multi-step)  │
            └──────────┘       └──────────────┘
```

---

## 🗄️ Database Schema

### `users` Table

| Column       | Type                 | Key                 | Description                 |
| ------------ | -------------------- | ------------------- | --------------------------- |
| `id`         | INT                  | PRI, AUTO_INCREMENT | Unique user ID              |
| `name`       | VARCHAR(100)         |                     | Full name                   |
| `email`      | VARCHAR(100)         | UNI                 | Email address (unique)      |
| `password`   | VARCHAR(255)         |                     | Bcrypt hashed password      |
| `phone`      | VARCHAR(20)          |                     | Phone number                |
| `address`    | VARCHAR(255)         |                     | Street address              |
| `city`       | VARCHAR(100)         |                     | City                        |
| `state`      | VARCHAR(100)         |                     | State                       |
| `zip`        | VARCHAR(20)          |                     | ZIP / Postal code           |
| `country`    | VARCHAR(100)         |                     | Country                     |
| `area`       | VARCHAR(100)         |                     | Area / Locality             |
| `role`       | ENUM('user','admin') |                     | User role (default: 'user') |
| `created_at` | TIMESTAMP            |                     | Account creation date       |

### `services` Table (Bookings)

| Column         | Type         | Key                 | Description                                 |
| -------------- | ------------ | ------------------- | ------------------------------------------- |
| `id`           | INT          | PRI, AUTO_INCREMENT | Booking ID                                  |
| `user_id`      | INT          | FK → users.id       | Who booked                                  |
| `service_type` | VARCHAR(100) |                     | Service name                                |
| `description`  | TEXT         |                     | Issue description                           |
| `address`      | VARCHAR(255) |                     | Service location                            |
| `city`         | VARCHAR(100) |                     | City                                        |
| `state`        | VARCHAR(100) |                     | State                                       |
| `zip`          | VARCHAR(20)  |                     | ZIP code                                    |
| `country`      | VARCHAR(100) |                     | Country                                     |
| `date`         | DATE         |                     | Preferred date                              |
| `time`         | TIME         |                     | Preferred time                              |
| `status`       | VARCHAR(50)  |                     | pending / confirmed / completed / cancelled |
| `created_at`   | TIMESTAMP    |                     | Booking creation date                       |

### `service_requests` Table

| Column                | Type         | Key                 | Description           |
| --------------------- | ------------ | ------------------- | --------------------- |
| `id`                  | INT          | PRI, AUTO_INCREMENT | Request ID            |
| `user_id`             | INT          | FK → users.id       | Requester             |
| `service_type`        | VARCHAR(100) |                     | Service name          |
| `description`         | TEXT         |                     | Request details       |
| `address` - `country` | VARCHAR      |                     | Location fields       |
| `date`                | DATE         |                     | Requested date        |
| `time`                | TIME         |                     | Requested time        |
| `status`              | VARCHAR(50)  |                     | Request status        |
| `notes`               | TEXT         |                     | Admin notes           |
| `created_at`          | TIMESTAMP    |                     | Request creation date |

### `feedback` Table

| Column       | Type      | Key                      | Description       |
| ------------ | --------- | ------------------------ | ----------------- |
| `id`         | INT       | PRI, AUTO_INCREMENT      | Feedback ID       |
| `request_id` | INT       | FK → service_requests.id | Related request   |
| `user_id`    | INT       | FK → users.id            | Who gave feedback |
| `rating`     | INT       |                          | Star rating (1-5) |
| `comment`    | TEXT      |                          | Feedback comment  |
| `created_at` | TIMESTAMP |                          | Feedback date     |

---

## 📄 Page Reference

### Public Pages (No Auth Required)

| Page       | URL           | Description                                   |
| ---------- | ------------- | --------------------------------------------- |
| **Login**  | `/login.php`  | Email + password login with dark themed UI    |
| **Signup** | `/signup.php` | Create account (Name, Email, Phone, Password) |

### User Pages (Auth Required)

| Page             | URL                      | Description                                          |
| ---------------- | ------------------------ | ---------------------------------------------------- |
| **Dashboard**    | `/user/dashboard.php`    | Welcome banner, stats, recent bookings, profile      |
| **Services**     | `/user/index.php`        | Browse 14 service cards with images, ratings, prices |
| **Book Service** | `/user/book_service.php` | 3-step booking form with sidebar preview             |

### System Pages

| Page       | URL           | Description                                           |
| ---------- | ------------- | ----------------------------------------------------- |
| **Index**  | `/index.php`  | Role-based redirect (user → dashboard, admin → admin) |
| **Logout** | `/logout.php` | Destroys session, redirects to login                  |

---

## 🔒 Session Variables

| Variable                | Type   | Description                    |
| ----------------------- | ------ | ------------------------------ |
| `$_SESSION['user_id']`  | INT    | Logged-in user's database ID   |
| `$_SESSION['username']` | STRING | User's full name (for display) |
| `$_SESSION['role']`     | STRING | `'user'` or `'admin'`          |

---

## 🎨 Design System

### Color Palette

| Color         | Hex       | Usage                            |
| ------------- | --------- | -------------------------------- |
| Deep Navy     | `#0f0c29` | Background gradient start        |
| Dark Indigo   | `#1a1a3e` | Background gradient mid          |
| Dark Purple   | `#24243e` | Background gradient end          |
| Electric Blue | `#667eea` | Primary accent, buttons, links   |
| Royal Purple  | `#764ba2` | Gradient secondary               |
| Soft White    | `#e0e0e0` | Body text                        |
| Muted Grey    | `#8888aa` | Subtle text, descriptions        |
| Nav Text      | `#b0b0cc` | Navigation links                 |
| Success Green | `#22c55e` | Confirmed status, success alerts |
| Warning Amber | `#fbbf24` | Pending status, star ratings     |
| Error Red     | `#ef4444` | Cancelled / error states         |

### Typography

- **Font Family:** Inter (Google Fonts)
- **Weights:** 300 (Light), 400 (Regular), 500 (Medium), 600 (SemiBold), 700 (Bold), 800 (ExtraBold)

### Components

- **Cards:** `rgba(255,255,255,0.04)` background, `rgba(255,255,255,0.06)` border, `20px` radius
- **Buttons:** Gradient `#667eea → #764ba2`, `12px` radius, hover lift + glow
- **Badges:** Category-colored with 15% opacity backgrounds
- **Inputs:** Semi-transparent with purple focus ring

---

## 🛡️ Security Notes

> ⚠️ **This is a learning project.** For production use, consider:

- [ ] Use **prepared statements** (`$stmt->bind_param()`) instead of `real_escape_string` to prevent SQL injection
- [ ] Add **CSRF tokens** to all forms
- [ ] Implement **rate limiting** on login attempts
- [ ] Store `config.php` **outside** the web root
- [ ] Add **input validation** and sanitization on all fields
- [ ] Use **HTTPS** in production
- [ ] Add `.htaccess` rules to protect `includes/` directory

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

## 👤 Author

Built with ❤️ as a full-stack PHP learning project.

---

> **ServiceHub** — _Book trusted professionals for every need._
