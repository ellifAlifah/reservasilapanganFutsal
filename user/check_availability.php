<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Permintaan tidak valid.',
    'available_slots' => []
];

if (isset($_GET['field_id']) && isset($_GET['date'])) {
    $field_id = cleanInput($_GET['field_id']);
    $date = cleanInput($_GET['date']);
    $duration = isset($_GET['duration']) ? (int)cleanInput($_GET['duration']) : 1;

    // Jam operasional dari 08:00 hingga 23:00
    $start_hour = 8;
    $end_hour = 23;

    // Ambil semua pemesanan untuk lapangan dan tanggal yang dipilih
    $sql = "SELECT jam_mulai, jam_selesai FROM reservasi 
            WHERE id_lapangan = ? AND tanggal_main = ? AND status_reservasi NOT IN ('cancelled', 'rejected')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $field_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();

    $booked_slots = [];
    while ($row = $result->fetch_assoc()) {
        $start = (int)date('H', strtotime($row['jam_mulai']));
        $end = (int)date('H', strtotime($row['jam_selesai']));
        for ($i = $start; $i < $end; $i++) {
            $booked_slots[] = $i;
        }
    }

    $available_slots = [];
    for ($hour = $start_hour; $hour < $end_hour; $hour++) {
        $is_available = true;
        // Periksa apakah slot selama durasi yang diminta tersedia
        for ($j = 0; $j < $duration; $j++) {
            if (in_array($hour + $j, $booked_slots) || ($hour + $j) >= $end_hour) {
                $is_available = false;
                break;
            }
        }
        if ($is_available) {
            $available_slots[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
        }
    }

    $response = [
        'status' => 'success',
        'message' => 'Ketersediaan berhasil diambil.',
        'available_slots' => $available_slots
    ];
}

echo json_encode($response);
?>
