<?php
require_once 'config/database.php';

// Disable foreign key checks to allow renaming
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Rename tables and columns if they exist in old format
// Check if 'bookings' table exists
$checkBookings = $conn->query("SHOW TABLES LIKE 'bookings'");
if ($checkBookings->num_rows > 0) {
    $sql = "ALTER TABLE bookings 
            RENAME TO reservasi,
            CHANGE id id_reservasi INT AUTO_INCREMENT,
            CHANGE user_id id_user INT NOT NULL,
            CHANGE field_id id_lapangan INT NOT NULL,
            CHANGE booking_date tanggal_main DATE NOT NULL,
            CHANGE start_time jam_mulai TIME NOT NULL,
            CHANGE end_time jam_selesai TIME NOT NULL,
            CHANGE total_price total_biaya DECIMAL(10, 2) NOT NULL,
            CHANGE status status_reservasi ENUM('pending', 'confirmed', 'cancelled', 'completed', 'rejected') DEFAULT 'pending'";
    if ($conn->query($sql)) {
        echo "Tabel bookings berhasil diubah menjadi reservasi.<br>";
    } else {
        echo "Gagal mengubah tabel bookings: " . $conn->error . "<br>";
    }
}

// Check if 'payments' table exists
$checkPayments = $conn->query("SHOW TABLES LIKE 'payments'");
if ($checkPayments->num_rows > 0) {
    $sql = "ALTER TABLE payments 
            RENAME TO pembayaran,
            CHANGE id id_pembayaran INT AUTO_INCREMENT,
            CHANGE booking_id id_reservasi INT NOT NULL,
            CHANGE amount jumlah_bayar DECIMAL(10, 2) NOT NULL,
            CHANGE payment_method metode_pembayaran VARCHAR(50),
            CHANGE proof_image bukti_pembayaran VARCHAR(255),
            CHANGE status status_pembayaran ENUM('pending', 'verified', 'rejected', 'paid', 'unpaid') DEFAULT 'unpaid',
            CHANGE created_at waktu_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
            
    if ($conn->query($sql)) {
        echo "Tabel payments berhasil diubah menjadi pembayaran.<br>";
    } else {
        echo "Gagal mengubah tabel payments: " . $conn->error . "<br>";
    }
}

// Check if 'fields' table needs update (optional, but good for consistency)
// Let's keep 'fields' as is or rename to 'lapangan' if we want full Indonesian
// The user prompt only specified structure for reservasi and pembayaran.
// But to be consistent with 'id_lapangan', maybe we should check fields id.
// The foreign key in reservasi is id_lapangan.
// In fields table, id is id. It works.

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

echo "Migrasi database selesai.";
?>
