<?php
require_once 'config/database.php';
$fields = [
    [
        'name' => 'Lapangan Badminton A',
        'type' => 'Badminton',
        'price' => 50000,
        'description' => 'Lapangan badminton dengan karpet standar PBSI. Pencahayaan terang dan sirkulasi udara baik.',
        'image' => '' 
    ]
];
echo "Menambahkan data lapangan badminton...\n";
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
