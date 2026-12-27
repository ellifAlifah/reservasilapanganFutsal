<?php
require_once 'config/database.php';
// Check if username column exists
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'username'");
if ($check->num_rows == 0) {
    echo "Adding username column...\n";
    $conn->query("ALTER TABLE users ADD COLUMN username VARCHAR(50) AFTER name");
    $conn->query("ALTER TABLE users ADD UNIQUE (username)");
    echo "Username column added.\n";
} else {
    echo "Username column already exists.\n";
}
// Ensure user Ellip Alifah exists
$name = "Ellip Alifah";
$username = "Ellip Alifah"; // As requested "username Ellip Alifah"
$email = "ellip@example.com"; // Dummy email if needed, or check if exists
$password = "123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
// Check if user exists by username
$check_user = $conn->query("SELECT * FROM users WHERE username = '$username'");
if ($check_user->num_rows == 0) {
    // Check if user exists by name to update
    $check_name = $conn->query("SELECT * FROM users WHERE name = '$name'");
    if ($check_name->num_rows > 0) {
        echo "Updating existing user to have username...\n";
        $conn->query("UPDATE users SET username = '$username', password = '$hashed_password' WHERE name = '$name'");
    } else {
        echo "Creating user Ellip Alifah...\n";
        $conn->query("INSERT INTO users (name, username, email, password, role) VALUES ('$name', '$username', '$email', '$hashed_password', 'user')");
    }
} else {
    echo "User Ellip Alifah already exists. Updating password to be sure...\n";
    $conn->query("UPDATE users SET password = '$hashed_password' WHERE username = '$username'");
}
echo "Done.\n";
?>
