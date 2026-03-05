# 📚 Notes Management System (PHP + AntiGravity)

[![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge\&logo=php\&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-blue?style=for-the-badge\&logo=mysql\&logoColor=white)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

A **folder-based notes management system** built with PHP and MySQL for schools and institutions. Supports **role-based access**, **secure multi-file uploads**, and **scalable structure**.

----------------

## 📌 Table of Contents

1. [Features](#features)
2. [User Roles & Permissions](#user-roles--permissions)
3. [Notes System](#notes-system)
4. [Information Page](#information-page)
5. [Member List](#member-list)
6. [Database Schema](#database-schema)
7. [Folder Structure](#folder-structure)
8. [Security & Validation](#security--validation)
9. [Scalability](#scalability)
10. [Installation](#installation)
11. [Technology Stack](#technology-stack)
12. [Future Enhancements](#future-enhancements)
13. [License](#license)

---

## 🌟 Features

* Secure login (Username + 4-digit PIN)
* Role-based access: Admin / User
* Upload multiple files at once
* Edit / delete own notes
* Folder-based structure: Class → Subject → Lesson → Files
* Search notes by Subject
* Admin can manage users, notes, and system structure
* Scalable for ~450 users per institution

---

## 👤 User Roles & Permissions

**Admin**

* Create/manage Classes, Subjects, Lessons
* Approve, block, or remove users
* Upload/update Information Page (text + banner)
* View/delete all notes
* Manage system structure

**User**

* Secure login with Username + PIN
* Upload multiple files
* Edit/delete own notes
* View notes by Class → Subject → Lesson
* Download all notes from a lesson
* View Information Page
* View Members List

---

## 📝 Notes System

* Folder-based structure
* Unlimited file size
* Allowed formats: `PDF`, `JPG`, `PNG`
* Duplicate filenames auto-overwrite
* Metadata stored in MySQL:

| Column      | Description         |
| ----------- | ------------------- |
| lesson_id   | Lesson reference    |
| uploaded_by | User ID of uploader |
| file_name   | Original file name  |
| file_path   | Server path         |
| uploaded_at | Timestamp           |

* Users can **edit/delete their own files**
* Search functionality: **Search by Subject → All Lessons**

---

## 📄 Information Page

* Single page for all users
* Admin-only editing
* Content: Text + Banner Image
* Stored in MySQL

---

## 👥 Member List

* Shows: `Username + Class`
* Admin can remove/block users
* Users can only view

---

## 🗄 Database Schema (MySQL)

### Classes

```sql
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);
```

### Subjects

```sql
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id)
);
```

### Lessons

```sql
CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);
```

### Users

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    class_id INT NOT NULL,
    pin_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    status ENUM('pending','active') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id)
);
```

### Notes

```sql
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    uploaded_by INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id),
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);
```

### Information Page

```sql
CREATE TABLE information_page (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    image_path VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## 📁 Folder Structure

```
uploads/
 └── class_name/
      └── subject_name/
           └── lesson_name/
                └── uploaded_files
```

* Users can upload multiple files
* Duplicate filenames auto-overwrite
* Validated formats: PDF / JPG / PNG

---

## 🔒 Security & Validation

* SQL Injection prevention (prepared statements)
* PIN hashed (`password_hash()`)
* Role-based access control
* Session management + timeout
* File type validation
* Users can **only edit/delete their own notes**

---

## 🚀 Scalability

* Supports ~450 users per institution
* Extendable for multiple schools, +2 level, Bachelor level

---

## ⚙️ Installation

1. Clone the repository:

```bash
git clone https://github.com/<username>/notes-management-system.git
```

2. Import MySQL database schema
3. Configure credentials in `config.php`
4. Upload to PHP-enabled server
5. Create the first Admin user

---

## 🛠 Technology Stack

* **Backend:** PHP (AntiGravity framework)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JS
* **File Storage:** Folder-based uploads
* **Authentication:** Username + 4-digit PIN

---

## 💡 Future Enhancements

* Multi-school / multi-institution support
* Extended file type support
* Lesson-level access permissions
* Notifications on new uploads

---

## 📄 License

MIT License © 2026
