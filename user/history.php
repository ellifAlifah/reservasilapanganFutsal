<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Handle Cancellation
if (isset($_POST['cancel_booking'])) {
    $booking_id = cleanInput($_POST['booking_id']);
    
    $query = "SELECT tanggal_main, jam_mulai FROM reservasi WHERE id_reservasi='$booking_id' AND id_user='$user_id'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
        $booking_datetime = strtotime($booking['tanggal_main'] . ' ' . $booking['jam_mulai']);
        $current_time = time();
        
        // H-2 Hours Check (2 * 3600 seconds)
        if (($booking_datetime - $current_time) >= 7200) {
            $conn->query("UPDATE reservasi SET status_reservasi='cancelled' WHERE id_reservasi='$booking_id'");
            showAlert('Booking berhasil dibatalkan.');
        } else {
            showAlert('Pembatalan gagal! Hanya bisa dibatalkan maksimal H-2 jam sebelum main.', 'danger');
        }
    }
    redirect('history.php');
}

if (isset($_POST['upload_payment'])) {
    $booking_id = cleanInput($_POST['booking_id']);
    if (isset($_FILES['proof']) && $_FILES['proof']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        $filename = time() . '_' . basename($_FILES["proof"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["proof"]["tmp_name"], $target_file)) {
            $conn->query("UPDATE pembayaran SET bukti_pembayaran='$filename', status_pembayaran='pending' WHERE id_reservasi='$booking_id'");
            showAlert('Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin.', 'success');
            redirect('history.php');
        } else {
            showAlert('Gagal mengupload bukti pembayaran.', 'danger');
            redirect('history.php');
        }
    } else {
        showAlert('File bukti pembayaran tidak ditemukan.', 'danger');
        redirect('history.php');
    }
}

// Fetch History
$sql = "SELECT b.*, f.name as field_name, p.bukti_pembayaran, p.status_pembayaran, p.metode_pembayaran, p.waktu_pembayaran AS payment_date 
        FROM reservasi b 
        JOIN fields f ON b.id_lapangan = f.id 
        LEFT JOIN pembayaran p ON b.id_reservasi = p.id_reservasi
        WHERE b.id_user = '$user_id' 
        ORDER BY b.created_at DESC";
$bookings = $conn->query($sql);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4">
    <h2>Riwayat Pemesanan</h2>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Status Reservasi</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = $bookings->fetch_assoc()): 
                            $booking_datetime = strtotime($row['tanggal_main'] . ' ' . $row['jam_mulai']);
                            $can_cancel = ($booking_datetime - time()) >= 7200; // 2 hours
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['field_name']; ?></td>
                            <td>
                                <?php echo date('d M Y', strtotime($row['tanggal_main'])); ?><br>
                                <small><?php echo date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai'])); ?></small>
                            </td>
                            <td>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $row['status_reservasi'] == 'confirmed' ? 'success' : 
                                        ($row['status_reservasi'] == 'pending' ? 'warning' : 
                                        ($row['status_reservasi'] == 'completed' ? 'primary' : 'danger')); 
                                ?>">
                                    <?php echo ucfirst($row['status_reservasi']); ?>
                                </span>
                            </td>
                            <td>
                                <div>
                                    <?php 
                                        $method = $row['metode_pembayaran'] ? $row['metode_pembayaran'] : '-';
                                        if ($method === 'COD') $method = 'Cash';
                                        if ($method === 'E-Wallet') $method = 'Transfer';
                                    ?>
                                    <small>Metode: <?php echo $method; ?></small>
                                </div>
                                <?php
                                $pay_status = $row['status_pembayaran'];
                                if ($pay_status == 'paid' || $pay_status == 'verified') {
                                    $badge_class = 'success';
                                    $label = 'Pembayaran Berhasil';
                                } elseif ($pay_status == 'pending') {
                                    $badge_class = 'warning';
                                    $label = 'Menunggu Konfirmasi';
                                } elseif ($pay_status == 'rejected') {
                                    $badge_class = 'danger';
                                    $label = 'Pembayaran Ditolak';
                                } else {
                                    $badge_class = 'warning';
                                    $label = 'Belum Dibayar';
                                }
                                ?>
                                <span class="badge bg-<?php echo $badge_class; ?>">
                                    <?php echo $label; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (($row['status_reservasi'] == 'pending' || $row['status_reservasi'] == 'confirmed') && $can_cancel): ?>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan? (H-2 jam)');">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['id_reservasi']; ?>">
                                        <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm mb-1">Batal</button>
                                    </form>
                                <?php endif; ?>
                                
                                <button class="btn btn-info btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id_reservasi']; ?>">
                                    Detail
                                </button>

                                <?php if (in_array($row['metode_pembayaran'], ['Transfer','QRIS (ShopeePay)']) && $row['status_reservasi'] != 'cancelled' && $row['status_reservasi'] != 'rejected'): ?>
                                    <button class="btn btn-primary btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#payModal<?php echo $row['id_reservasi']; ?>">
                                        Upload Bukti
                                    </button>
                                <?php endif; ?>

                                <?php if ($row['status_pembayaran'] == 'paid' || $row['status_pembayaran'] == 'verified'): ?>
                                    <a href="receipt.php?id=<?php echo $row['id_reservasi']; ?>" class="btn btn-success btn-sm mb-1">
                                        Cetak Struk
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal<?php echo $row['id_reservasi']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Booking #<?php echo $row['id_reservasi']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Lapangan:</strong> <?php echo $row['field_name']; ?></p>
                                        <p><strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($row['tanggal_main'])); ?></p>
                                        <p><strong>Jam:</strong> <?php echo date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai'])); ?></p>
                                        <p><strong>Total Harga:</strong> Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></p>
                                        <p><strong>Status Reservasi:</strong> <?php echo ucfirst($row['status_reservasi']); ?></p>
                                        <p><strong>Status Pembayaran:</strong> <?php echo ucfirst($row['status_pembayaran']); ?></p>
                                        <?php 
                                            $detail_method = $row['metode_pembayaran'] ? $row['metode_pembayaran'] : '-';
                                            if ($detail_method === 'COD') $detail_method = 'Cash';
                                            if ($detail_method === 'E-Wallet') $detail_method = 'Transfer';
                                        ?>
                                        <p><strong>Metode Pembayaran:</strong> <?php echo ucfirst($detail_method); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Bukti Modal -->
                        <div class="modal fade" id="payModal<?php echo $row['id_reservasi']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Upload Bukti Pembayaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="booking_id" value="<?php echo $row['id_reservasi']; ?>">
                                            
                                            <?php if ($row['bukti_pembayaran']): ?>
                                                <div class="mb-3 text-center">
                                                    <img src="../assets/uploads/<?php echo $row['bukti_pembayaran']; ?>" class="img-fluid mb-2" alt="Bukti Pembayaran">
                                                    <div class="text-muted">
                                                        <small>Status saat ini: <?php echo ucfirst($row['status_pembayaran']); ?></small><br>
                                                        <small><?php echo $row['payment_date'] ? date('d M Y H:i', strtotime($row['payment_date'])) : ''; ?></small>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <div class="mb-3">
                                                <?php if ($row['metode_pembayaran'] == 'Transfer'): ?>
                                                    <div class="alert alert-info py-2 mb-2">
                                                        Silakan transfer ke nomor rekening: <strong>0987645268366</strong>, lalu upload bukti di bawah ini.
                                                    </div>
                                                <?php elseif ($row['metode_pembayaran'] == 'QRIS (ShopeePay)'): ?>
                                                    <div class="alert alert-info py-2 mb-2">
                                                        Silakan scan QRIS ShopeePay berikut dan selesaikan pembayaran, lalu upload bukti di bawah ini.
                                                    </div>
                                                    <div class="text-center mb-2">
                                                        <img src="../img/QRIS PEMBAYARAN.jpeg" alt="QRIS ShopeePay" class="img-fluid" style="max-height:260px">
                                                    </div>
                                                <?php endif; ?>
                                                <label class="form-label">Pilih file bukti pembayaran</label>
                                                <input type="file" name="proof" class="form-control" required accept="image/*">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" name="upload_payment" class="btn btn-primary">Upload</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
