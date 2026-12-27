<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();
// Get counts
$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$fields_count = $conn->query("SELECT COUNT(*) as count FROM fields")->fetch_assoc()['count'];
$bookings_pending = $conn->query("SELECT COUNT(*) as count FROM reservasi WHERE status_reservasi='pending'")->fetch_assoc()['count'];
$bookings_confirmed = $conn->query("SELECT COUNT(*) as count FROM reservasi WHERE status_reservasi='confirmed'")->fetch_assoc()['count'];
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<div class="container mt-4">
    <h2>Dashboard Admin</h2>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total User</h5>
                    <p class="card-text display-4"><?php echo $users_count; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Lapangan</h5>
                    <p class="card-text display-4"><?php echo $fields_count; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Booking Pending</h5>
                    <p class="card-text display-4"><?php echo $bookings_pending; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Booking Confirmed</h5>
                    <p class="card-text display-4"><?php echo $bookings_confirmed; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
