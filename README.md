# SANO Daycare Management System

## 1. Project Description

SANO Daycare Management System is a web-based application designed to help daycare administrators manage daily daycare activities.

The system allows administrators to register parents, manage children, record attendance, and manage daycare payments.

## 2. Technologies Used

The project was developed using:

- **HTML5** – Website structure.
- **CSS3** – Website styling and responsive design.
- **JavaScript** – Client-side interactions and validation.
- **PHP** – Server-side programming.
- **MySQL** – Database management.
- **PDO** – Secure database connections and prepared statements.
- **Fetch API** – Asynchronous communication with the server.
- **JSON** – Data exchange between PHP and JavaScript.
- **XAMPP** – Local development server.

## 3. System Features

### Parent Management
- Register parents.
- View parent records.
- Edit parent information.
- Delete parent records.

### Children Management
- Register children.
- View child records.
- Edit child information.
- Delete child records.
- Search children using live search.

### Attendance Management
- Record attendance.
- View attendance records.
- Edit attendance records.
- Delete attendance records.

### Payment Management
- Register payments.
- View payment records.
- Edit payment records.
- Delete payment records.

## 4. Database Structure

**Database name:** `online_daycare`

The system contains five main tables:

1. users
2. parents
3. children
4. attendance
5. payments

The database uses primary keys and foreign keys to establish relationships between tables.

## 5. Installation and Setup

Follow these steps to run the project:

1. Install XAMPP.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Copy the `online_daycare` project folder into the `htdocs` directory.
4. Open phpMyAdmin.
5. Create a database named `online_daycare`.
6. Import `database/schema.sql`.
7. Import `database/seed.sql`.
8. Open the project in your browser.

**Project URL:**

`http://localhost/online_daycare/app/views/auth/login.php`

## 6. Database Connection

Database configuration is stored in:

`app/db.php`

Default local development settings:

- **Host:** localhost
- **Database:** online_daycare
- **Username:** root
- **Password:** blank

Change these settings if your MySQL configuration is different.

## 7. Security Features

The system implements:

- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements.
- CSRF token validation.
- Server-side input validation.
- Output escaping using `htmlspecialchars()`.
- Session-based authentication.
- Administrator access checks.

## 8. JSON API and Fetch API

The system includes a child search API:

`public/api/children.php`

It retrieves child records from the database and returns them in JSON format.

JavaScript Fetch API is used to display matching children without reloading the page.

## 9. Project Demonstration Video

Watch the video demonstration to understand how the SANO Daycare Management System works, including its main features and functionality.

**[▶ Watch the SANO Daycare Project Demonstration Video](https://drive.google.com/file/d/1alA12eUqdomyVeNMNnRixHK30mvOdIaf/view?usp=drive_link)**

## 10. Main Project Structure

```text
online_daycare/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── db.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── docs/
│
├── public/
│   ├── api/
│   ├── assets/
│   └── index.html
│
└── README.md
```

## 11. Conclusion

SANO Daycare Management System provides a centralized platform for managing daycare information. It helps administrators organize parent records, child information, attendance, and payments efficiently.
