# 🦍 Primal Training | Elite Performance Platform

Primal Training is a high-impact, premium fitness platform designed for athletes and members of the "Primal Tribe." It features a custom brutalist design, a robust backend ecosystem, and a dedicated portal for tracking elite performance.

## 🚀 Vision
To transition from a simple landing page to a full training ecosystem where members can manage their programs, track progress, and connect with world-class coaches.

---

## 🛠️ Tech Stack
- **Frontend:** HTML5, Tailwind CSS (Brutalist Aesthetic), Vanilla JavaScript.
- **Backend:** PHP (Custom MVC-lite architecture).
- **Database:** MySQL (Structured for Users, Coaches, and Programs).
- **Animations:** Intersection Observer API for scroll-based reveals.
- **Environment:** Laragon / PHP Built-in Server.

---

## ✨ Features (A to Z)

### 🎨 Visual & Experience
- **Exact Design Replication:** Precise 12-column grid layout with interlocking sections.
- **Typography:** Powered by `Archivo Black` for aggressive, high-contrast headings.
- **Mobile First:** Fully responsive navigation and fluid layout scaling (`clamp` utilities).
- **Scroll Reveals:** Modern fade-in-up animations as you explore the site.
- **Warm Blue Theme:** A cohesive brand identity using `#6D8FFF` and high-contrast black elements.

### 🛡️ Core Functionality
- **Authentication System:** Secure registration and login with BCRYPT password hashing.
- **Dynamic Header:** Navigation items change based on your login status.
- **Lead Capture:** High-conversion booking form for gym reservations.

### 🏋️ Training Ecosystem
- **Coaches Directory:** Detailed profiles of trainers including specialties, philosophies, and programs.
- **The "War Room" (Dashboard):** 
    - **PR Tracker:** Track lifetime maxes for Deadlift, Squat, and Bench.
    - **Active Program:** View current training phase and daily focus.
    - **Tailored Recs:** Smart program suggestions based on user profiles.

---

## 📂 Project Structure
```text
/primal-training
├── /app
│   ├── /Config       # Database connection logic
│   ├── /Controllers  # Business logic (Home, Auth, Coaches, Dashboard)
│   └── /Models       # Database Interactions (User)
├── /public
│   ├── /index.php    # Main router & entry point
├── /views
│   ├── /layouts      # Reusable Header & Footer
│   ├── home.php      # Main Landing Page
│   ├── coaches.php   # Coach Profiles
│   ├── dashboard.php # User 'War Room' portal
│   ├── login.php     # High-contrast login card
│   └── register.php  # Registration form
├── migrate_full.php  # Main database setup script
└── README.md         # You are here
```

---

## ⚙️ Installation & Setup

1. **Prerequisites:**
   - PHP 7.4+ 
   - MySQL
   - Laragon (Recommended) or XAMPP.

2. **Database Setup:**
   - Create a database named `primal_db` in MySQL.
   - Configure your credentials in `app/Config/Database.php`.

3. **Run Migrations:**
   Run the following command in your terminal to build the tables:
   ```bash
   php migrate_full.php
   ```

4. **Launch:**
   Start your PHP server (targeting the `public` folder):
   ```bash
   php -S localhost:8000 -t public
   ```

---

## 🛤️ Future Roadmap
- [ ] **PR Leaderboard:** Compare lifts against the entire tribe.
- [ ] **Video Vault:** Member-only technique video library.
- [ ] **Coach Management:** A dashboard specifically for coaches to upload workouts.
- [ ] **Payment Integration:** Stripe/PayPal for program purchases.

---

**Developed for the Tribe. Train Hard. Live Better.** 🦍
