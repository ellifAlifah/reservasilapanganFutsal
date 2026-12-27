<?php
require_once 'config/database.php';
$fields = [
    [
        'name' => 'Lapangan A (Vinyl)',
        'type' => 'Futsal',
        'price' => 100000,
        'description' => 'Lapangan standar internasional dengan lantai vinyl berkualitas tinggi. Cocok untuk pertandingan profesional.',
        'image' => '' 
    ],
    [
        'name' => 'Lapangan B (Rumput Sintetis)',
        'type' => 'Futsal',
        'price' => 120000,
        'description' => 'Lapangan rumput sintetis yang nyaman dan aman. Mengurangi resiko cedera saat bermain.',
        'image' => ''
    ],
    [
        'name' => 'Lapangan C (Semen Halus)',
        'type' => 'Futsal',
        'price' => 80000,
        'description' => 'Lapangan outdoor dengan lantai semen halus. Pilihan ekonomis untuk latihan rutin.',
        'image' => ''
    ]
];
echo "Menambahkan data lapangan...\n";
foreach ($fields as $field) {
    $name = $field['name'];
    $type = $field['type'];
    $price = $field['price'];
    $desc = $field['description'];
    // Check if exists
    $check = $conn->query("SELECT id FROM fields WHERE name = '$name'");
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO fields (name, type, price_per_hour, description) VALUES ('$name', '$type', '$price', '$desc')";
        if ($conn->query($sql)) {
            echo "[OK] Berhasil menambahkan $name\n";
        } else {
            echo "[ERROR] Gagal menambahkan $name: " . $conn->error . "\n";
        }
    } else {
        echo "[SKIP] $name sudah ada.\n";
    }
}
echo "Selesai.\n";
?>
