<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();
// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = cleanInput($_GET['id']);
    $action = cleanInput($_GET['action']);
    
    if ($action == 'confirm') {
        $conn->query("UPDATE reservasi SET status_reservasi='confirmed' WHERE id_reservasi='$id'");
        $conn->query("UPDATE pembayaran SET status_pembayaran='paid', waktu_pembayaran=NOW() WHERE id_reservasi='$id'");
        showAlert('Booking dan pembayaran dikonfirmasi!');
    } elseif ($action == 'reject') {
        $conn->query("UPDATE reservasi SET status_reservasi='rejected' WHERE id_reservasi='$id'");
        $conn->query("UPDATE pembayaran SET status_pembayaran='rejected' WHERE id_reservasi='$id'");
        showAlert('Booking ditolak!');
    } elseif ($action == 'complete') {
        $conn->query("UPDATE reservasi SET status_reservasi='completed' WHERE id_reservasi='$id'");
        showAlert('Booking selesai!');
    } elseif ($action == 'cancel') { // Admin can cancel anytime
        $conn->query("UPDATE reservasi SET status_reservasi='cancelled' WHERE id_reservasi='$id'");
        $conn->query("UPDATE pembayaran SET status_pembayaran='unpaid' WHERE id_reservasi='$id'");
        showAlert('Booking dibatalkan!');
    } elseif ($action == 'set_unpaid') {
        $conn->query("UPDATE pembayaran SET status_pembayaran='unpaid' WHERE id_reservasi='$id'");
        showAlert('Status pembayaran diubah menjadi belum dibayar.');
    }
    redirect('bookings.php');
}
// Fetch Bookings with User, Field, and Payment info
$sql = "SELECT b.*, u.name as user_name, u.phone as user_phone, f.name as field_name, p.bukti_pembayaran, p.status_pembayaran, p.metode_pembayaran 
        FROM reservasi b 
        JOIN users u ON b.id_user = u.id 
        JOIN fields f ON b.id_lapangan = f.id 
        LEFT JOIN pembayaran p ON b.id_reservasi = p.id_reservasi
        ORDER BY b.created_at DESC";
$bookings = $conn->query($sql);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Daftar Pemesanan</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Total Harga</th>
                            <th>Pembayaran</th>
                            <th>Status Reservasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id_reservasi']; ?></td>
                            <td><?php echo $row['user_name']; ?></td>
                            <td><?php echo $row['field_name']; ?></td>
                            <td><?php echo $row['tanggal_main']; ?></td>
                            <td><?php echo date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai'])); ?></td>
                            <td>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                            <td>
                                <div>
                                    <?php 
                                        $method = $row['metode_pembayaran'] ? $row['metode_pembayaran'] : '-';
                                        if ($method === 'COD') $method = 'Cash';
                                        if ($method === 'E-Wallet') $method = 'Transfer';
                                    ?>
                                    <small>Metode: <?php echo $method; ?></small>
                                </div>
                                <div>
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
                                    <?php if ($row['bukti_pembayaran']): ?>
                                        <div class="mt-1">
                                            <button type="button" class="btn btn-link p-0 small" data-bs-toggle="modal" data-bs-target="#proofModal<?php echo $row['id_reservasi']; ?>">
                                                Lihat Bukti
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $row['status_reservasi'] == 'confirmed' ? 'success' : 
                                        ($row['status_reservasi'] == 'pending' ? 'warning' : 
                                        ($row['status_reservasi'] == 'rejected' || $row['status_reservasi'] == 'cancelled' ? 'danger' : 'secondary')); 
                                ?>">
                                    <?php echo ucfirst($row['status_reservasi']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status_reservasi'] == 'pending'): ?>
                                    <a href="bookings.php?action=confirm&id=<?php echo $row['id_reservasi']; ?>" class="btn btn-success btn-sm mb-1" onclick="return confirm('Konfirmasi booking ini sekaligus tandai pembayaran sudah diterima?')">Terima + Konfirmasi Bayar</a>
                                    <a href="bookings.php?action=reject&id=<?php echo $row['id_reservasi']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Tolak booking ini?')">Tolak</a>
                                <?php elseif ($row['status_reservasi'] == 'confirmed'): ?>
                                    <a href="bookings.php?action=complete&id=<?php echo $row['id_reservasi']; ?>" class="btn btn-primary btn-sm mb-1" onclick="return confirm('Tandai selesai?')">Selesai</a>
                                <?php endif; ?>

                                <?php if ($row['status_reservasi'] != 'cancelled' && $row['status_reservasi'] != 'rejected'): ?>
                                    <a href="bookings.php?action=cancel&id=<?php echo $row['id_reservasi']; ?>" class="btn btn-dark btn-sm mb-1" onclick="return confirm('Batalkan booking ini?')">Batal</a>
                                <?php endif; ?>

                                <?php 
                                if (!empty($row['user_phone'])) {
                                    $booking_time = strtotime($row['tanggal_main'] . ' ' . $row['jam_mulai']);
                                    $formatted_date = date('d M Y', strtotime($row['tanggal_main']));
                                    $formatted_time = date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai']));
                                    $status_pembayaran = $row['status_pembayaran'] ? $row['status_pembayaran'] : 'unpaid';
                                    $message = "Halo {$row['user_name']}, ini pengingat booking lapangan {$row['field_name']} pada {$formatted_date} pukul {$formatted_time}. Status pembayaran saat ini: {$status_pembayaran}. Terima kasih.";
                                    $wa_link = buildWhatsAppLink($row['user_phone'], $message);
                                ?>
                                    <a href="<?php echo $wa_link; ?>" target="_blank" class="btn btn-success btn-sm mb-1">WhatsApp</a>
                                <?php } ?>
                            </td>
                        </tr>

                        <?php if ($row['bukti_pembayaran']): ?>
                        <div class="modal fade" id="proofModal<?php echo $row['id_reservasi']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Bukti Pembayaran #<?php echo $row['id_reservasi']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="../assets/uploads/<?php echo $row['bukti_pembayaran']; ?>" class="img-fluid mb-2" alt="Bukti Pembayaran">
                                        <div class="text-muted">
                                            <small><?php echo $row['tanggal_main']; ?> | <?php echo date('H:i', strtotime($row['jam_mulai'])); ?></small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
