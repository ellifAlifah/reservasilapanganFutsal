<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
// Force login before accessing the field list
if (!isLoggedIn()) {
    redirect('login.php');
}
// Fetch Fields
$fields = $conn->query("SELECT * FROM fields");
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<div class="container mt-4">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Daftar Lapangan Tersedia</h1>
        <p class="lead text-muted">Pilih lapangan favoritmu dan booking sekarang juga!</p>
    </div>
    <div class="row">
        <?php while ($field = $fields->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-3">
                <?php if ($field['image']): ?>
                    <img src="assets/uploads/<?php echo $field['image']; ?>" class="card-img-top rounded-top-3" alt="<?php echo $field['name']; ?>" style="height: 220px; object-fit: cover;">
                <?php else: ?>
                    <?php
                        $default_img = 'img/Lapangan-Futsal-Vinyl-indoor.jpg';
                        $candidate = $default_img;
                        $name_lower = strtolower($field['name']);
                        if (strpos($name_lower, 'sintetis') !== false) {
                            $candidate = 'img/sintetis.jpg';
                        } elseif (strpos($name_lower, 'semen') !== false) {
                            $candidate = 'img/semen.jpg';
                        } elseif ($field['type'] == 'Badminton' || strpos($name_lower, 'badminton') !== false) {
                            $candidate = 'img/lapangan badminton.jpg';
                        }
                        $fallback_img = file_exists($candidate) ? $candidate : $default_img;
                    ?>
                    <img src="<?php echo $fallback_img; ?>" class="card-img-top rounded-top-3" alt="<?php echo $field['name']; ?>" style="height: 220px; object-fit: cover;">
                <?php endif; ?>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-<?php echo $field['type'] == 'Futsal' ? 'success' : 'primary'; ?> rounded-pill px-3">
                            <?php echo $field['type']; ?>
                        </span>
                        <small class="text-muted"><i class="fas fa-star text-warning"></i> 4.8</small>
                    </div>
                    <h5 class="card-title fw-bold"><?php echo $field['name']; ?></h5>
                    <p class="card-text text-muted small"><?php echo substr($field['description'], 0, 100); ?>...</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small">Mulai dari</span><br>
                            <span class="fw-bold text-primary">Rp <?php echo number_format($field['price_per_hour'], 0, ',', '.'); ?> <small>/jam</small></span>
                        </div>
                        <a href="user/booking.php?field_id=<?php echo $field['id']; ?>" class="btn btn-dark rounded-pill px-4">
                            Pilih Lapangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
