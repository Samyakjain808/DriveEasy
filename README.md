<div align="center">
  
# 🚗 DriveEasy Car Rental

**A production-ready, zero-dependency Car Rental Web Application built with PHP and SQLite.**

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=flat&logo=sqlite&logoColor=white)](https://www.sqlite.org/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)

</div>

---

> **🔴 LIVE DEMO:** [https://driveeasy.infinityfree.me/](https://driveeasy.infinityfree.me/)

## 📖 Overview
DriveEasy is a fully functional web application designed to handle the end-to-end flow of booking rental cars. It features a robust **Role-Based Access Control (RBAC)** system supporting both **Customers** (who book cars) and **Agencies** (who manage fleets). 

Built with clean MVC architecture, secure session handling, and advanced SQL overlapping-date prevention logic, it serves as a perfect example of a scalable, native PHP application.

## ✨ Key Features

- **👥 Multi-Role System:** Distinct dashboards and permissions for `Customers` and `Agencies`.
- **📅 Smart Booking Engine:** Real-time date overlap prevention ensures a single car cannot be double-booked for the same dates.
- **🛡️ Industry-Standard Security:** Password hashing (bcrypt), complete protection against SQL Injection via PDO Prepared Statements, and strict RBAC route guarding.
- **📊 Agency Fleet Management:** Agencies can add, edit, and delete vehicles, plus view total revenue generated from their fleet.
- **🚀 Zero-Dependency Execution:** Configured to run out-of-the-box using an auto-generating local SQLite database—no need for XAMPP, MySQL, or heavy database installations!
- **📱 Responsive UI:** Built with Bootstrap 5 and custom CSS for a premium, mobile-friendly experience.

---

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3 (Custom Design System), JavaScript, Bootstrap 5 (CDN)
- **Backend:** PHP 8+ (MVC Pattern)
- **Database:** SQLite (via PHP Data Objects - PDO)

---

## 🚀 Quick Start (Run Locally)

Thanks to the SQLite integration, you don't need any complex web server setups (like XAMPP or WAMP) to run this! As long as you have PHP installed on your machine, you can run the app in **seconds**.

### 1. Clone the repository
```bash
git clone https://github.com/Samyakjain808/DriveEasy.git
cd DriveEasy
```

### 2. Start the PHP Built-in Server
Open your terminal in the project root folder and run:
```bash
php -S localhost:8000
```

### 3. Open in Browser
Navigate to **[http://localhost:8000](http://localhost:8000)**

> *Note: By accessing the application for the first time, the system will automatically generate the `database/car_rental.sqlite` file and seed it with demo data! No manual database configuration required.*

---

## 🔑 Demo Credentials

You can test the different role permissions using the pre-seeded demo accounts:

| Role | Email | Password |
|------|-------|----------|
| **Agency** | `agency@demo.com` | `password` |
| **Customer** | `customer@demo.com` | `password` |

---

## 📁 Project Structure

```text
├── index.php                   # Public landing page
├── config/
│   ├── config.php              # App constants (BASE_URL dynamically detects port)
│   ├── db.php                  # PDO SQLite connection & initialization
│   └── auth.php                # Session security & RBAC helpers
├── controllers/                # Thin route entry points handling POST/GET actions
├── models/                     # Business logic & Database queries (UserModel, CarModel, BookingModel)
├── views/                      # HTML templates for Auth, Dashboard, Cars, and Bookings
├── database/                   # Contains the SQLite DB file (auto-generated) + original MySQL schema
└── assets/
    ├── css/style.css           # Premium Custom UI Design System
    └── js/main.js              # Password strength meters, auto-dismiss alerts, etc.
```

---

<div align="center">
  <i>Designed and Built with Clean Architecture Principles.</i>
</div>
