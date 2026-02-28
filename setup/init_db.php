<?php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$dbname = 'notes_sys_db';

try {
    // Connect to MySQL server without selecting a database first
    $pdo = new PDO("mysql:host=$host;port=3307", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database created successfully.<br>";

    // Connect to the new database
    $pdo->exec("USE `$dbname`");

    // 1. Classes Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS classes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL
        )
    ");
    echo "Classes table created.<br>";

    // 2. Subjects Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS subjects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            class_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
        )
    ");
    echo "Subjects table created.<br>";

    // 3. Lessons Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS lessons (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subject_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
        )
    ");
    echo "Lessons table created.<br>";

    // 4. Users Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            class_id INT NULL,
            pin_hash VARCHAR(255) NOT NULL,
            role ENUM('admin','user') NOT NULL DEFAULT 'user',
            status ENUM('pending','active') NOT NULL DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
        )
    ");
    echo "Users table created.<br>";

    // 5. Notes Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            lesson_id INT NOT NULL,
            uploaded_by INT NOT NULL,
            file_name VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    echo "Notes table created.<br>";

    // 6. Information Page Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS information_page (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            content TEXT,
            image_path VARCHAR(500),
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "Information Page table created.<br>";

    // Insert Default Information Page Record if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM information_page");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO information_page (title, content, image_path) 
            VALUES ('Welcome to Notes System', 'This is the default information page content. Admin can edit this.', '')
        ");
        echo "Default information page record inserted.<br>";
    }

    // Insert Default Admin User
    $adminUsername = 'admin';
    $adminPin = '1234'; 
    $adminPinHash = password_hash($adminPin, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$adminUsername]);
    if ($stmt->rowCount() == 0) {
        // Admin doesn't necessarily need a class, but class_id is NOT NULL in original schema.
        // Modified schema to allow NULL class_id for admin, or we create a dummy class.
        // I've set class_id INT NULL above.
        $stmt = $pdo->prepare("
            INSERT INTO users (username, class_id, pin_hash, role, status)
            VALUES (?, NULL, ?, 'admin', 'active')
        ");
        $stmt->execute([$adminUsername, $adminPinHash]);
        echo "Default Admin user created (Username: admin, PIN: 1234).<br>";
    } else {
        echo "Admin user already exists.<br>";
    }

    echo "Database initialization completed successfully!";

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
