# Ocean View Resort - Setup & Execution Guide

This document explains how to run the application, the architecture, and how to push it to a GitHub repository.

## Installation & Setup

1. **Install XAMPP or WAMP**: Ensure Apache and MySQL are running.
2. **Move Files**: Move the entire `hotel ocean` directory into your server's web root (`htdocs` for XAMPP or `www` for WAMP).
   - Expected Path: `C:\xampp\htdocs\hotel ocean\`
3. **Database Setup**:
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Import the `database.sql` file located in the root folder.
   - This creates `ocean_view_db` and inserts dummy users/rooms.
4. **Access the Application**:
   - Open a browser and go to: `http://localhost/hotel%20ocean/frontend/index.html`
   - **Login Credentials**: `admin` / `admin123`

## Architecture & Design Patterns Used

1. **3-Tier Architecture**:
   - **Presentation**: Frontend HTML, CSS, Vanilla JS.
   - **Business/Logic Layer**: PHP APIs (`api/`) and Services (`services/`).
   - **Data Access Layer**: PHP Objects (`dao/`) separating DB logic.
2. **Singleton Pattern**: `config/Database.php` strictly controls MySQL connection instances.
3. **DAO Pattern**: `dao/UserDAO.php`, `ReservationDAO.php`, etc., manage all direct SQL queries.
4. **Strategy & Factory Pattern**: `services/BillingStrategy.php` handles billing rules. The `BillingFactory.php` instantiates the `StandardBillingStrategy` allowing easy addition of VIP/Seasonal strategies.

## Running Tests
Run the PHP automation script via CLI:
```bash
php hotel_ocean/tests/api_tests.php
```

## GitHub Setup Instructions
To push this code to GitHub:
1. Create a new empty repository on GitHub.
2. Open terminal in the `hotel ocean` directory.
3. Run the following commands:
```bash
git init
git add .
git commit -m "Initial commit of Ocean View Resort Reservation System"
git branch -M main
git remote add origin https://github.com/YourUsername/YourRepositoryName.git
git push -u origin main
```
