<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
// Redirect to index if no field selected
if (!isset($_GET['field_id'])) {
    redirect('../index.php');
}
$field_id = cleanInput($_GET['field_id']);
$field = $conn->query("SELECT * FROM fields WHERE id='$field_id'")->fetch_assoc();
if (!$field) {
    redirect('../index.php');
}
// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $date = cleanInput($_POST['date']);
    $start_time = cleanInput($_POST['start_time']);
    $duration = cleanInput($_POST['duration']);
    $payment_method = cleanInput($_POST['payment_method']);
    
    $start_datetime = new DateTime("$date $start_time");
    $end_datetime = clone $start_datetime;
    $end_datetime->modify("+$duration hours");
    $end_time = $end_datetime->format('H:i');
    // Check Availability
    $check = $conn->query("SELECT * FROM reservasi WHERE id_lapangan = '$field_id' AND tanggal_main = '$date' AND status_reservasi != 'cancelled' AND status_reservasi != 'rejected' AND 
        ((jam_mulai < '$end_time' AND jam_selesai > '$start_time'))"); 
    if ($check->num_rows > 0) {
        showAlert('Jadwal bentrok! Silakan pilih waktu lain.', 'danger');
    } else {
        // Calculate Price
        $total_price = $field['price_per_hour'] * $duration;
        $user_id = $_SESSION['user_id'];  
        // Insert Reservasi
        $sql = "INSERT INTO reservasi (id_user, id_lapangan, tanggal_main, jam_mulai, jam_selesai, total_biaya, status_reservasi) 
                VALUES ('$user_id', '$field_id', '$date', '$start_time', '$end_time', '$total_price', 'pending')";  
        if ($conn->query($sql)) {
            $reservation_id = $conn->insert_id;  
            // Handle Payment Status based on Method (Transfer, Cash, QRIS)
            $payment_status = 'unpaid';
            if ($payment_method == 'Transfer') {
                $payment_status = 'unpaid';
            } elseif ($payment_method == 'Cash') {
                $payment_status = 'unpaid';
            } elseif ($payment_method == 'QRIS (ShopeePay)') {
                $payment_status = 'unpaid';
            }
            // Insert Pembayaran
            $sql_pay = "INSERT INTO pembayaran (id_reservasi, jumlah_bayar, metode_pembayaran, status_pembayaran) 
                        VALUES ('$reservation_id', '$total_price', '$payment_method', '$payment_status')";
            $conn->query($sql_pay);
            showAlert('Booking berhasil dibuat! Silakan cek riwayat.', 'success');
            redirect('history.php');
        } else {
            showAlert('Gagal booking: ' . $conn->error, 'danger');
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="row g-0">
                    <div class="col-md-5">
                        <?php if ($field['image']): ?>
                            <img src="../assets/uploads/<?php echo $field['image']; ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?php echo $field['name']; ?>">
                        <?php else: ?>
                            <?php
                                $root = dirname(__DIR__);
                                $default_web = '../img/Lapangan-Futsal-Vinyl-indoor.jpg';
                                $default_fs = $root . '/img/Lapangan-Futsal-Vinyl-indoor.jpg';
                                $candidate_web = $default_web;
                                $candidate_fs = $default_fs;
                                $name_lower = strtolower($field['name']);
                                if (strpos($name_lower, 'sintetis') !== false) {
                                    $candidate_web = '../img/sintetis.jpg';
                                    $candidate_fs = $root . '/img/sintetis.jpg';
                                } elseif (strpos($name_lower, 'semen') !== false) {
                                    $candidate_web = '../img/semen.jpg';
                                    $candidate_fs = $root . '/img/semen.jpg';
                                } elseif ($field['type'] == 'Badminton' || strpos($name_lower, 'badminton') !== false) {
                                    $candidate_web = '../img/lapangan badminton.jpg';
                                    $candidate_fs = $root . '/img/lapangan badminton.jpg';
                                }
                                $fallback_web = file_exists($candidate_fs) ? $candidate_web : $default_web;
                            ?>
                            <img src="<?php echo $fallback_web; ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?php echo $field['name']; ?>">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <h3 class="card-title fw-bold"><?php echo $field['name']; ?></h3>
                            <span class="badge bg-info mb-3"><?php echo $field['type']; ?></span>
                            <p class="text-muted"><?php echo $field['description']; ?></p>
                            <h4 class="text-primary fw-bold mb-4">Rp <?php echo number_format($field['price_per_hour'], 0, ',', '.'); ?> / Jam</h4>
                            
                            <hr>

                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tanggal Main</label>
                                        <input type="date" name="date" id="date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jam Mulai</label>
                                        <select name="start_time" id="start_time" class="form-select" required>
                                            <option value="">Pilih Tanggal Dulu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Durasi (Jam)</label>
                                    <input type="number" name="duration" id="duration" class="form-control" min="1" max="5" value="1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran</label>
                                    <select name="payment_method" class="form-select" required>
                                        <option value="Transfer">Transfer Bank</option>
                                        <option value="QRIS (ShopeePay)">QRIS (ShopeePay)</option>
                                        <option value="Cash">Cash (Bayar di Tempat)</option>
                                    </select>
                                    <?php 
                                        $qr_web = '../img/QRIS PEMBAYARAN.jpeg';
                                    ?>
                                    <div id="qris_box" class="mt-2" style="display:none">
                                        <div class="alert alert-info py-2 mb-2">Scan QRIS ShopeePay untuk pembayaran, lalu lanjutkan proses booking.</div>
                                        <div class="text-center">
                                            <img src="<?php echo $qr_web; ?>" alt="QRIS ShopeePay" class="img-fluid" style="max-height:260px">
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="d-grid gap-2">
                                    <button type="submit" name="book" class="btn btn-primary btn-lg">
                                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Booking
                                    </button>
                                    <a href="../index.php" class="btn btn-outline-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date');
    const durationInput = document.getElementById('duration');
    const startTimeSelect = document.getElementById('start_time');
    const fieldId = <?php echo $field_id; ?>;
    const paymentSelect = document.querySelector('select[name="payment_method"]');
    const qrisBox = document.getElementById('qris_box');

    function fetchAvailability() {
        const date = dateInput.value;
        const duration = durationInput.value;

        if (!date) {
            startTimeSelect.innerHTML = '<option value="">Pilih Tanggal Dulu</option>';
            return;
        }

        // Show loading state
        startTimeSelect.innerHTML = '<option value="">Memeriksa...</option>';
        startTimeSelect.disabled = true;

        fetch(`check_availability.php?field_id=${fieldId}&date=${date}&duration=${duration}`)
            .then(response => response.json())
            .then(data => {
                startTimeSelect.innerHTML = ''; // Clear existing options
                if (data.status === 'success' && data.available_slots.length > 0) {
                    data.available_slots.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot;
                        option.textContent = slot;
                        startTimeSelect.appendChild(option);
                    });
                } else {
                    startTimeSelect.innerHTML = '<option value="">Tidak ada jadwal tersedia</option>';
                }
            })
            .catch(error => {
                console.error('Error fetching availability:', error);
                startTimeSelect.innerHTML = '<option value="">Gagal memuat jadwal</option>';
            })
            .finally(() => {
                startTimeSelect.disabled = false;
            });
    }

    function toggleQris() {
        if (!paymentSelect || !qrisBox) return;
        qrisBox.style.display = paymentSelect.value === 'QRIS (ShopeePay)' ? 'block' : 'none';
    }

    // Set default date to today and trigger fetch
    if (!dateInput.value) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.value = today;
    }
    
    // Add event listeners
    dateInput.addEventListener('change', fetchAvailability);
    durationInput.addEventListener('change', fetchAvailability);

    // Initial fetch
    fetchAvailability();
    if (paymentSelect) {
        paymentSelect.addEventListener('change', toggleQris);
        toggleQris();
    }
});
</script>

<?php include '../includes/footer.php'; ?>
