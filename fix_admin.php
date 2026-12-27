<?php
require_once 'config/database.php';

$password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "UPDATE users SET username='admin', password='$password' WHERE email='admin@admin.com'";

if ($conn->query($sql) === TRUE) {
    echo "Admin updated successfully. Username: admin, Password: admin123";
} else {
    echo "Error updating admin: " . $conn->error;
}
?>
