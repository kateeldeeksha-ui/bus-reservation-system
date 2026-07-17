# 🚌 Bus Reservation System

A simple web-based bus ticket booking system built with **PHP** and **MySQL**. Users can search for buses, book seats, and make payments, while admins can manage buses, view bookings, and generate reports.

## Features

**User side**
- Register and log in (secure password hashing with `password_hash`)
- Search buses by source, destination, and date
- Book available seats on a bus
- View booking history and payment status on a personal dashboard
- Cancel bookings
- Forgot/reset password flow

**Admin side**
- Separate admin login
- Add, edit, and delete buses
- View and manage all bookings
- View reports (total buses, total revenue, etc.)

## Tech Stack

- **Backend:** PHP (procedural, `mysqli`)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, vanilla JS
- **Server:** Apache (via XAMPP)

## Project Structure

```
myproject/
├── admin/              # Admin panel (login, dashboard, manage buses/bookings/reports)
├── user/                # User-facing pages (register, login, dashboard, booking, payment)
├── includes/
│   └── db.php            # Database connection config
├── image/               # Static images (logo, background)
├── css/
├── index.php             # Homepage
├── book.php              # Bus listing & booking
├── search.php             # Search buses
├── booking_success.php
├── logout.php
└── bus_reservation_schema.sql   # Base database schema
```

## Setup Instructions

### Requirements
- [XAMPP](https://www.apachefriends.org) (or any Apache + PHP + MySQL stack)

### 1. Clone the repository
```bash
git clone https://github.com/kateeldeeksha-ui/bus-reservation-system.git
```

### 2. Move the project into your server's web root
Copy the cloned folder into:
```
C:\xampp\htdocs\myproject   (Windows)
/Applications/XAMPP/htdocs/myproject   (Mac)
```

### 3. Start Apache and MySQL
Open the XAMPP Control Panel and start both services.

### 4. Create the database
- Open `http://localhost/phpmyadmin`
- Create a new database named `bus_reservation`
- Import `bus_reservation_schema.sql` into it (**Import** tab)

This creates three tables: `users`, `buses`, `bookings`.

> Note: some pages reference extra columns (`buses.price`, `bookings.payment_status`, `bookings.discount_applied`) that aren't in the base schema file. If you hit an "Unknown column" error, run:
> ```sql
> ALTER TABLE bookings 
>   ADD COLUMN payment_status VARCHAR(10) DEFAULT 'Unpaid',
>   ADD COLUMN discount_applied TINYINT(1) DEFAULT 0;
>
> ALTER TABLE buses 
>   ADD COLUMN price DECIMAL(10,2) DEFAULT NULL;
> ```

### 5. Configure database credentials
`includes/db.php` defaults match a stock XAMPP install:
```php
$host = "localhost";
$username = "root";
$password = "";
$database = "bus_reservation";
```
Update if your MySQL setup differs.

### 6. Create an admin account
```sql
INSERT INTO users (name, email, password) 
VALUES ('Admin User', 'admin@example.com', MD5('admin123'));
```

### 7. Run it
Visit:
```
http://localhost/myproject/index.php
```

Admin login:
```
http://localhost/myproject/admin/login.php
```
- Email: `admin@example.com`
- Password: `admin123`

## Known Limitations

- Admin login uses MD5 password hashing (legacy), while user login uses `password_hash`/`password_verify` — these are intentionally separate systems.
- `user/cancel_bookings.php` is currently a stub.

## License

This project is for educational purposes.
