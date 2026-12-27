<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();
// Initialize Filters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$field_filter = isset($_GET['field_type']) ? $_GET['field_type'] : '';
// Build Query
$sql = "SELECT b.*, u.name as user_name, f.name as field_name, f.type as field_type,
               p.jumlah_bayar, p.metode_pembayaran, p.bukti_pembayaran, p.status_pembayaran, p.waktu_pembayaran 
        FROM reservasi b 
        JOIN users u ON b.id_user = u.id 
        JOIN fields f ON b.id_lapangan = f.id 
        LEFT JOIN pembayaran p ON b.id_reservasi = p.id_reservasi
        WHERE b.tanggal_main BETWEEN '$start_date' AND '$end_date'";
if ($status_filter != '') {
    $sql .= " AND p.status_pembayaran = '$status_filter'";
}

if ($field_filter != '') {
    $sql .= " AND f.type = '$field_filter'";
}

$sql .= " ORDER BY b.tanggal_main DESC, b.jam_mulai ASC";

$result = $conn->query($sql);

// Get Fields for Filter
$fields = $conn->query("SELECT DISTINCT type FROM fields");
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4">
    <h2>Laporan Pembayaran</h2>
    
    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="paid" <?php echo $status_filter == 'paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="verified" <?php echo $status_filter == 'verified' ? 'selected' : ''; ?>>Verified</option>
                        <option value="unpaid" <?php echo $status_filter == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                        <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jenis Lapangan</label>
                    <select name="field_type" class="form-select">
                        <option value="">Semua Jenis</option>
                        <?php while($f = $fields->fetch_assoc()): ?>
                            <option value="<?php echo $f['type']; ?>" <?php echo $field_filter == $f['type'] ? 'selected' : ''; ?>>
                                <?php echo $f['type']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Jadwal Main</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result->num_rows > 0):
                            $no = 1;
                            while ($row = $result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['user_name']; ?></td>
                            <td>
                                <?php echo $row['field_name']; ?><br>
                                <small class="text-muted"><?php echo $row['field_type']; ?></small>
                            </td>
                            <td>
                                <?php echo date('d M Y', strtotime($row['tanggal_main'])); ?><br>
                                <small><?php echo date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai'])); ?></small>
                            </td>
                            <td>Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                            <td>
                                <?php 
                                    $method = $row['metode_pembayaran'] ? $row['metode_pembayaran'] : '-';
                                    if ($method === 'COD') $method = 'Cash';
                                    if ($method === 'E-Wallet') $method = 'Transfer';
                                    echo $method;
                                ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo ($row['status_pembayaran'] == 'paid' || $row['status_pembayaran'] == 'verified') ? 'success' : 
                                        ($row['status_pembayaran'] == 'pending' ? 'warning' : 
                                        ($row['status_pembayaran'] == 'rejected' ? 'danger' : 'secondary')); 
                                ?>">
                                    <?php echo ucfirst($row['status_pembayaran'] ? $row['status_pembayaran'] : 'unpaid'); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['bukti_pembayaran']): ?>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#proofModal<?php echo $row['id_reservasi']; ?>">
                                        Lihat
                                    </button>
                                    
                                    <!-- Modal Bukti -->
                                    <div class="modal fade" id="proofModal<?php echo $row['id_reservasi']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Bukti Pembayaran #<?php echo $row['id_reservasi']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <img src="../assets/uploads/<?php echo $row['bukti_pembayaran']; ?>" class="img-fluid" alt="Bukti Pembayaran">
                                                    <div class="mt-2 text-muted">
                                                        <small>Diupload pada: <?php echo $row['waktu_pembayaran']; ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data pembayaran sesuai filter.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 no-print">
                <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, .card-header, .navbar, form {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<?php include '../includes/footer.php'; ?>
