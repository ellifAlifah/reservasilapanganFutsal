<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'index.php');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $username = cleanInput($_POST['username']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        showAlert('Password tidak cocok!', 'danger');
    } else {
        // Check Email and Username
        $check = $conn->query("SELECT id FROM users WHERE email = '$email' OR username = '$username'");
        if ($check->num_rows > 0) {
            showAlert('Email atau Username sudah terdaftar!', 'danger');
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, username, email, password, phone, role) VALUES ('$name', '$username', '$email', '$hashed_password', '$phone', 'user')";
            
            if ($conn->query($sql)) {
                showAlert('Registrasi berhasil! Silakan login.', 'success');
                redirect('login.php');
            } else {
                showAlert('Terjadi kesalahan: ' . $conn->error, 'danger');
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registrasi Akun</h4>
                </div>
                <div class="card-body">
                    <?php displayAlert(); ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>No. Telepon</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>
                    <div class="mt-3 text-center">
                        <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
