
# Student Management System

A complete web-based **Student Management System** developed using **Core PHP and MySQL**. This system helps administrators manage students, teachers, courses, attendance, and reports through an easy-to-use admin dashboard.

## 📌 Project Overview

The Student Management System is designed to simplify academic record management. Administrators can add, update, delete, and view student information while managing teachers, courses, attendance, and reports from one centralized system.

## 🚀 Features

### 🔐 Authentication System
- Admin login system
- Secure session management
- Logout functionality
- Password creation system

### 👨‍🎓 Student Management
- Add new students
- View student records
- Edit student details
- Delete students
- Upload and display student profile images

### 👨‍🏫 Teacher Management
- Add teachers
- View teacher information
- Edit teacher details
- Delete teachers

### 📚 Course Management
- Add courses
- View available courses
- Update course details
- Delete courses

### 📝 Attendance Management
- Record student attendance
- Edit attendance records
- Delete attendance records
- Generate attendance reports

### 📊 Dashboard & Reports
- Admin dashboard
- Student overview
- Attendance reports
- System management features

## 🛠️ Technologies Used

| Technology | Description |
|------------|-------------|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side functionality |
| XAMPP | Local development environment |

## 📂 Project Structure

```
student-management-system/
│
├── admin/              
├── assets/             
├── database/           
├── includes/           
├── uploads/            

├── login.php           
├── logout.php          
├── create_password.php 
└── README.md
```

## ⚙️ Installation Guide

### 1. Install XAMPP

Download and install XAMPP:

- Start Apache
- Start MySQL

### 2. Clone Repository

```bash
git clone https://github.com/Harsha73146/student-management-system.git
```

### 3. Move Project

Copy the project folder into:

```
C:\xampp\htdocs\
```

### 4. Create Database

1. Open:

```
http://localhost/phpmyadmin
```

2. Create a new database.

3. Import the SQL file from the `database` folder.

### 5. Configure Database Connection

Open:

```
includes/config.php
```

Update database settings:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";
```

### 6. Run Application

Open:

```
http://localhost/student-management-system
```

## 📸 Screenshots

![alt text](<Screenshot (145).png>) ![alt text](<Screenshot (144).png>) ![alt text](<Screenshot (143).png>) ![alt text](<Screenshot (142).png>) ![alt text](<Screenshot (141).png>)

## 🎯 Future Improvements

- User role management
- Email notifications
- Advanced search filters
- Export reports as PDF
- Online student portal
- Improved security features

## 👨‍💻 Developer

**Harsha Situge**

GitHub:
https://github.com/Harsha73146

## 📄 License

This project is created for educational and portfolio purposes.