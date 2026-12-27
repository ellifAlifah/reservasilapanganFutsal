<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$check_photo = $conn->query("SHOW COLUMNS FROM users LIKE 'photo'");
if ($check_photo && $check_photo->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN photo VARCHAR(255) AFTER phone");
}
$success_msg = '';
$error_msg = '';

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name = cleanInput($_POST['name']);
    $phone = cleanInput($_POST['phone']);
    $sql = "UPDATE users SET name='$name', phone='$phone' WHERE id='$user_id'";
    if ($conn->query($sql)) {
        $_SESSION['name'] = $name;
        $success_msg = "Profil berhasil diperbarui.";
    } else {
        $error_msg = "Gagal memperbarui profil: " . $conn->error;
    }
}

// Handle Photo Update
if (isset($_POST['update_photo'])) {
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed_ext = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed_ext)) {
            $target_dir = "../assets/uploads/";
            $filename = "user_" . $user_id . "_" . time() . "." . $ext;
            $target_file = $target_dir . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $conn->query("UPDATE users SET photo='$filename' WHERE id='$user_id'");
                $success_msg = "Foto profil berhasil diperbarui.";
            } else {
                $error_msg = "Gagal mengupload foto profil.";
            }
        } else {
            $error_msg = "Format foto tidak didukung.";
        }
    } else {
        $error_msg = "File foto tidak ditemukan.";
    }
}

// Handle Password Update
if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $result = $conn->query("SELECT password FROM users WHERE id='$user_id'");
    $user = $result->fetch_assoc();

    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed_password' WHERE id='$user_id'");
            $success_msg = "Password berhasil diubah.";
        } else {
            $error_msg = "Konfirmasi password baru tidak cocok.";
        }
    } else {
        $error_msg = "Password saat ini salah.";
    }
}

// Fetch User Data
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Profil Pelanggan</h2>
        
        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert alert-danger"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Edit Profil
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <?php $hasPhoto = !empty($user['photo']); ?>
                    <?php if ($hasPhoto): ?>
                        <img src="<?php echo "../assets/uploads/" . $user['photo']; ?>" alt="Foto Profil" class="rounded-circle me-3" style="width:80px;height:80px;object-fit:cover;">
                    <?php else: ?>
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;background:#e9ecef;color:#6c757d;font-weight:600;">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
                        <input type="file" name="photo" accept="image/*" class="form-control form-control-sm me-2" required>
                        <button type="submit" name="update_photo" class="btn btn-outline-primary btn-sm">Ubah Foto</button>
                    </form>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                Ganti Password
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="update_password" class="btn btn-secondary">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
