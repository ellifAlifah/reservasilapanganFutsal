<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireAdmin();

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$sql = "SELECT b.*, u.name as user_name, f.name as field_name 
        FROM reservasi b 
        JOIN users u ON b.id_user = u.id 
        JOIN fields f ON b.id_lapangan = f.id 
        WHERE MONTH(b.tanggal_main) = '$month' AND YEAR(b.tanggal_main) = '$year' 
        AND b.status_reservasi IN ('confirmed', 'completed')";
$result = $conn->query($sql);

$total_revenue = 0;
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Laporan Pendapatan Bulanan</span>
            <form class="d-flex gap-2">
                <select name="month" class="form-select form-select-sm">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select name="year" class="form-select form-select-sm">
                    <?php for($y=date('Y'); $y>=2020; $y--): ?>
                        <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th>Lapangan</th>
                            <th>Status</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()): 
                                $total_revenue += $row['total_biaya'];
                        ?>
                        <tr>
                            <td><?php echo $row['tanggal_main']; ?></td>
                            <td><?php echo $row['user_name']; ?></td>
                            <td><?php echo $row['field_name']; ?></td>
                            <td><?php echo $row['status_reservasi']; ?></td>
                            <td class="text-end">Rp <?php echo number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data pendapatan untuk periode ini.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <td colspan="4" class="text-center fw-bold">Total Pendapatan</td>
                            <td class="text-end fw-bold">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="mt-3">
                <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
