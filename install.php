<?php
$host = 'localhost';
$user = 'root';
$pass = '';
// Create connection
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Create database
$sql = "CREATE DATABASE IF NOT EXISTS db_futsal";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully\n";
} else {
    die("Error creating database: " . $conn->error);
}
// Select database
$conn->select_db("db_futsal");
// Read SQL file
$sql = file_get_contents('database.sql');
// Execute multi query
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Check if there are more result-sets
    } while ($conn->next_result());
    echo "Tables imported successfully!";
} else {
    echo "Error creating tables: " . $conn->error;
}
$conn->close();
?>
