<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if (!isset($_GET['id'])) {
    redirect('history.php');
}

$booking_id = cleanInput($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch booking details, ensuring it belongs to the logged-in user or user is admin
$sql = "SELECT b.*, f.name as field_name, u.name as user_name, p.metode_pembayaran, p.status_pembayaran, p.waktu_pembayaran as payment_date
        FROM reservasi b 
        JOIN fields f ON b.id_lapangan = f.id 
        JOIN users u ON b.id_user = u.id
        LEFT JOIN pembayaran p ON b.id_reservasi = p.id_reservasi
        WHERE b.id_reservasi = ?";

// Add user restriction if not admin
if (!isAdmin()) {
    $sql .= " AND b.id_user = ?";
}

$stmt = $conn->prepare($sql);

if (isAdmin()) {
    $stmt->bind_param("i", $booking_id);
} else {
    $stmt->bind_param("ii", $booking_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    showAlert('Struk tidak ditemukan atau Anda tidak memiliki akses.', 'danger');
    redirect('history.php');
}

$booking = $result->fetch_assoc();

// Ensure payment is successful to view receipt
if ($booking['status_pembayaran'] !== 'paid' && $booking['status_pembayaran'] !== 'verified') {
    showAlert('Struk hanya tersedia untuk pembayaran yang berhasil.', 'warning');
    redirect('history.php');
}
?>

<?php include '../includes/header.php'; ?>
<style>
    body {
        background-color: #f4f4f4;
    }
    .receipt-container {
        max-width: 450px;
        margin: 50px auto;
        border: 2px dashed #ccc;
        padding: 30px;
        background: #fff;
        font-family: 'Courier New', Courier, monospace;
    }
    .receipt-header {
        text-align: center;
        margin-bottom: 20px;
    }
    .receipt-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
    }
    .receipt-header p {
        margin: 0;
        font-size: 14px;
    }
    .receipt-body table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .receipt-body th, .receipt-body td {
        padding: 8px 0;
        font-size: 14px;
    }
    .receipt-body .item {
        text-align: left;
    }
    .receipt-body .price {
        text-align: right;
    }
    .receipt-footer {
        text-align: center;
        margin-top: 30px;
    }
    .receipt-footer p {
        margin: 5px 0;
        font-size: 14px;
    }
    .print-button {
        display: block;
        width: 100%;
        margin-top: 20px;
    }
    @media print {
        body {
            background-color: #fff;
        }
        .receipt-container {
            margin: 0;
            border: none;
            width: 100%;
            max-width: 100%;
        }
        .no-print {
            display: none;
        }
    }
</style>

<div class="receipt-container">
    <div class="receipt-header">
        <h2>SportBooking</h2>
        <p>Bukti Pembayaran</p>
    </div>
    <hr>
    <div class="receipt-body">
        <table>
            <tr>
                <td class="item">No. Transaksi</td>
                <td class="price">#<?php echo $booking['id_reservasi']; ?></td>
            </tr>
            <tr>
                <td class="item">Tanggal Bayar</td>
                <td class="price"><?php echo date('d M Y H:i', strtotime($booking['payment_date'])); ?></td>
            </tr>
            <tr>
                <td class="item">Pelanggan</td>
                <td class="price"><?php echo $booking['user_name']; ?></td>
            </tr>
        </table>
        <hr>
        <table>
            <thead>
                <tr>
                    <th class="item">Deskripsi</th>
                    <th class="price">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Booking <?php echo $booking['field_name']; ?><br>
                        <small>
                            <?php echo date('d M Y', strtotime($booking['tanggal_main'])); ?>, 
                            <?php echo date('H:i', strtotime($booking['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($booking['jam_selesai'])); ?>
                        </small>
                    </td>
                    <td class="price">Rp <?php echo number_format($booking['total_biaya'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
        <hr>
        <table>
            <tr>
                <td class="item"><strong>Total Bayar</strong></td>
                <td class="price"><strong>Rp <?php echo number_format($booking['total_biaya'], 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
                <td class="item">Metode Bayar</td>
                <td class="price">
                    <?php 
                        $m = $booking['metode_pembayaran'];
                        if ($m === 'COD') $m = 'Cash';
                        if ($m === 'E-Wallet') $m = 'Transfer';
                        echo $m;
                    ?>
                </td>
            </tr>
        </table>
    </div>
    <hr>
    <div class="receipt-footer">
        <p class="fw-bold">LUNAS</p>
        <p>Terima kasih atas pembayaran Anda!</p>
    </div>

    <div class="no-print mt-4 text-center">
        <a href="history.php" class="btn btn-secondary">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
