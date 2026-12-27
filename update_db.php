<?php
require_once 'config/database.php';
// Add username column if not exists
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'username'");
if ($check->num_rows == 0) {
    $sql = "ALTER TABLE users ADD COLUMN username VARCHAR(100) NOT NULL UNIQUE AFTER name";
    if ($conn->query($sql)) {
        echo "Kolom username berhasil ditambahkan.<br>";
    } else {
        echo "Gagal menambahkan kolom username: " . $conn->error . "<br>";
    }
}
// Insert Ellip Alifah
$username = 'Ellip Alifah';
$password = '123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$email = 'ellip@example.com'; // Dummy email
$name = 'Ellip Alifah';
$phone = '08123456789';
// Check if user exists
$checkUser = $conn->query("SELECT id FROM users WHERE username = '$username'");
if ($checkUser->num_rows == 0) {
    $sql = "INSERT INTO users (name, username, email, password, phone, role) VALUES ('$name', '$username', '$email', '$hashed_password', '$phone', 'user')";
    if ($conn->query($sql)) {
        echo "User '$username' berhasil dibuat.<br>";
    } else {
        echo "Gagal membuat user: " . $conn->error . "<br>";
    }
} else {
    // Update password if exists
    $sql = "UPDATE users SET password = '$hashed_password' WHERE username = '$username'";
    $conn->query($sql);
    echo "User '$username' sudah ada, password diupdate.<br>";
}
// Update Admin to have username
$conn->query("UPDATE users SET username = 'admin' WHERE email = 'admin@admin.com'");
echo "Selesai.";
?>
