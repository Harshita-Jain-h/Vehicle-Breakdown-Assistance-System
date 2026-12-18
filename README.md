# Vehicle Breakdown Assistance System (VehicleAssist)

## 1. Project Overview

**Vehicle Breakdown Assistance System (VehicleAssist)** is a web-based application developed to help users get assistance when their vehicles break down.

The system provides a common platform for users, mechanics, and administrators. Users can register, log in, submit vehicle breakdown requests, track their requests, provide feedback, and access payment-related features.

Mechanics can access their assigned requests and provide assistance, while administrators manage users, mechanics, and service requests.

The main objective of this project is to make vehicle breakdown assistance more organized, accessible, and convenient.

## 2. Objectives

- To provide an online platform for vehicle breakdown assistance.
- To allow users to register and log in securely.
- To enable users to submit vehicle breakdown requests.
- To help users track their service request status.
- To provide a separate login facility for mechanics.
- To allow administrators to manage users, mechanics, and requests.
- To provide feedback functionality after service completion.
- To provide payment-related functionality.
- To maintain application data using a MySQL database.
- To export database tables into CSV files using Python.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development and server-side processing |
| MySQL | Database management |
| HTML | Webpage structure |
| CSS | Website styling and design |
| JavaScript | Client-side functionality |
| Python | Database table export utility |
| XAMPP | Local development server |
| VS Code | Code editor |
| phpMyAdmin | MySQL database management |
| Pandas | CSV data export and processing |
| MySQL Connector/Python | Python connectivity with MySQL |

## 4. System Modules

### A. User Module

The user module provides facilities for customers who need vehicle breakdown assistance.

Features:

- User registration.
- User login and logout.
- Vehicle management.
- Submit vehicle breakdown requests.
- View submitted requests.
- Track request status.
- View assigned mechanic information where available.
- Access payment page.
- Submit feedback after completing a service.

### B. Mechanic Module

The mechanic module provides a separate interface for mechanics.

Features:

- Mechanic login.
- Access mechanic dashboard.
- View assigned service requests.
- View breakdown request details.
- Access the breakdown location through the location option, according to its implementation.
- Update request status where supported.

### C. Admin Module

The administrator module provides management facilities for the system.

Features:

- Admin login.
- Admin dashboard.
- Manage registered users.
- Manage mechanics.
- View and manage service requests.
- Monitor system activities.

### D. Landing Page

The landing page is the main entry point of VehicleAssist.

It displays the project name:

**Vehicle Breakdown Assistance System (VehicleAssist)**

It provides four access options:

1. User Login
2. User Register
3. Mechanic Login
4. Admin Login

Each option redirects the visitor to its respective PHP page.

### E. Feedback Module

The feedback module allows users to submit ratings for completed service requests.

The system checks whether the request belongs to the logged-in user and whether feedback has already been submitted.

### F. Payment Module

The payment module provides the payment-related interface associated with service requests.

The available payment functionality depends on the implementation of the project.

### G. Database Export Module

A Python utility is included to export MySQL database tables into CSV files.

The utility uses:

- MySQL Connector/Python to connect to the database.
- Pandas to read database table records.
- CSV files to store exported data.

## 5. Project Folder Structure

The project is organized into separate folders for different modules.

```text
vehicle_assist/
│
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── mechanics.php
│   └── requests.php
│
├── mechanic/
│   └── Mechanic module files
│
├── user/
│   ├── my_requests.php
│   ├── feedback.php
│   └── payment.php
│
├── tools/
│   └── export_database.py
│
├── database/
│   └── Exported CSV files
│
├── config.php
├── index.php
├── login.php
├── register.php
└── logout.php
```

*Note: This is a representative structure. Additional files may exist in the actual project folders.*

## 6. Database Design

The project uses MySQL as its database management system.

**Database Name:** `vehicle_assist`

The database stores information required for user authentication, vehicle details, breakdown requests, mechanic management, feedback, and other application operations.

The project uses separate tables for administrator and user accounts.

Important database entities include:

- **Users:** Stores registered user information.
- **Admin:** Stores administrator account information.
- **Mechanics:** Stores mechanic information.
- **Vehicles:** Stores user vehicle details.
- **Breakdown Requests:** Stores vehicle assistance requests.
- **Feedback:** Stores feedback submitted by users.

The exact columns and relationships depend on the database schema implemented in the project.

## 7. Installation and Setup

Follow these steps to run the project locally.

### Step 1: Install Required Software

Install the following:

- XAMPP
- Visual Studio Code
- Python
- MySQL Connector/Python
- Pandas

### Step 2: Copy the Project

Copy the `vehicle_assist` project folder into the XAMPP `htdocs` directory.

Example:

```text
D:\soft\xampp\htdocs\vehicle_assist\
```

### Step 3: Start XAMPP

Open the XAMPP Control Panel.

Start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open your browser.
2. Visit `http://localhost/phpmyadmin/`.
3. Create a database named:

```sql
vehicle_assist
```

4. Import or create the required project tables using the database SQL file or the schema prepared for this project.

### Step 5: Configure Database Connection

Open `config.php` and verify the database connection settings.

Example local configuration:

```php
<?php

$conn = new mysqli(
    "localhost",
    "username",
    "passward",
    "vehicle_assist"
);

if ($conn->connect_error) {
    die("Database connection failed: " .
        $conn->connect_error);
}

?>
```

Use the actual MySQL username, password, and port configured in your XAMPP installation.

### Step 6: Install Python Dependencies

Open the terminal in the project directory and install the required packages:

```bash
pip install mysql-connector-python pandas
```

### Step 7: Run the Project

Open your browser and enter:

```text
http://localhost/vehicle_assist/
```

The VehicleAssist landing page will appear.

Choose the required option:

- User Login
- User Register
- Mechanic Login
- Admin Login

## 8. Running the Python Database Export Utility

The project includes a Python script:

`tools/export_database.py`

This script exports MySQL database tables into individual CSV files.

### Steps to execute

1. Start MySQL in XAMPP.
2. Open the terminal.
3. Navigate to the tools folder.

```bash
cd D:\soft\xampp\htdocs\vehicle_assist\tools
```

4. Execute the script.

```bash
python export_database.py
```

5. The exported CSV files are stored in the project's `database/` folder.

**Note:** CSV files are exported copies of database records. MySQL remains the primary database used by the application.

## 9. Security Features

The project uses several security practices:

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- PHP sessions for maintaining authenticated user access.
- Prepared statements for database queries.
- Separate access modules for different system roles.
- Server-side validation for important operations.

## 10. Application Workflow

1. A visitor opens the VehicleAssist landing page.
2. The visitor selects the appropriate login or registration option.
3. A new user creates an account through the registration page.
4. The registered user logs in.
5. The user adds or manages vehicle information and submits a breakdown request.
6. The mechanic accesses assigned requests through the mechanic module.
7. The mechanic provides assistance and updates the request status where supported.
8. The user can view the request status.
9. After completion, the user can submit feedback.
10. The administrator manages users, mechanics, and requests.

## 11. Advantages

- Provides a centralized vehicle breakdown assistance platform.
- Offers separate access for users, mechanics, and administrators.
- Makes service request management easier.
- Maintains application information in a MySQL database.
- Provides request tracking facilities.
- Supports feedback collection.
- Includes a Python-based database export utility.
- Uses a modular project structure.

## 12. Future Enhancements

The system can be improved by adding:

- Live GPS location tracking.
- Google Maps integration for sharing breakdown locations.
- Real-time notifications.
- Online payment gateway integration.
- Mechanic availability tracking.
- Improved reporting and analytics.
- Mobile application support.
- Automated mechanic assignment.

## 13. Conclusion

The Vehicle Breakdown Assistance System (VehicleAssist) is designed to provide an organized online platform for vehicle breakdown assistance.

The application connects users, mechanics, and administrators through separate modules. It simplifies the process of submitting and managing breakdown requests while maintaining application information using MySQL.

The integration of PHP, MySQL, HTML, CSS, JavaScript, and Python demonstrates the use of different technologies in developing a practical web-based application.

VehicleAssist can be further enhanced with real-time location tracking, notifications, and online payment integration to improve the overall user experience.

---

**Project Name:** Vehicle Breakdown Assistance System (VehicleAssist)

**Project Type:** Web-Based Application

**Backend:** PHP

**Database:** MySQL

**Frontend:** HTML, CSS, JavaScript

**Additional Tool:** Python Database Export Utility
