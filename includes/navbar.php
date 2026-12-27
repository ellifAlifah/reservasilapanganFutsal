<?php
// Auto-detect prefix
$script_name = $_SERVER['SCRIPT_NAME'];
$prefix = '';
if (strpos($script_name, '/admin/') !== false || strpos($script_name, '/user/') !== false) {
    $prefix = '../';
}

// Determine current page for active nav
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $prefix; ?><?php echo (isAdmin() ? 'admin/dashboard.php' : 'index.php'); ?>">SportBooking</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'fields.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/fields.php">Kelola Lapangan</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/bookings.php">Pemesanan</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo ($current_page == 'reports.php' || $current_page == 'payment_reports.php') ? 'active' : ''; ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Laporan
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item <?php echo $current_page == 'payment_reports.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/payment_reports.php">Laporan Pembayaran</a></li>
                                <li><a class="dropdown-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/reports.php">Laporan Pendapatan</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>admin/profile.php">Profil</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>index.php">Pilih Lapangan</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'history.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>user/history.php">Riwayat</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>user/profile.php">Profil</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-white ms-2" href="<?php echo $prefix; ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'login.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'register.php' ? 'active' : ''; ?>" href="<?php echo $prefix; ?>register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
    <?php displayAlert(); ?>
</div>

<style>
/* Active navigation styles */
.nav-link.active {
    color: #ffffff !important;
    font-weight: 600;
    border-bottom: 2px solid #ffffff;
}
</style>