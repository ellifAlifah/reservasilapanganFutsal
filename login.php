<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'index.php');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_input = cleanInput($_POST['login_input']);
    $password = $_POST['password'];
    $login_role = isset($_POST['login_role']) ? $_POST['login_role'] : '';
    if ($login_role !== 'admin' && $login_role !== 'user') {
        showAlert('Silakan pilih role login.', 'danger');
    } else {
        $sql = "SELECT * FROM users WHERE email = '$login_input' OR username = '$login_input'";
        $result = $conn->query($sql);
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                if ($user['role'] !== $login_role) {
                    showAlert('Role login tidak sesuai dengan akun.', 'danger');
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    if ($user['role'] == 'admin') {
                        redirect('admin/dashboard.php');
                    } else {
                        redirect('index.php');
                    }
                }
            } else {
                showAlert('Password salah!', 'danger');
            }
        } else {
            showAlert('Email atau Username tidak ditemukan!', 'danger');
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 50%, #7c3aed 100%);
        min-height: 100vh;
    }
    .login-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    .logo-circle {
        width: 72px;
        height: 72px;
        background: #e0f2fe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 12px;
    }
    .login-title {
        font-weight: 700;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <div class="logo-circle">
                            <i class="fas fa-futbol fa-2x"></i>
                        </div>
                        <h4 class="login-title mb-1">Reservasi Lapangan</h4>
                        <div class="text-muted">Masuk untuk memulai pemesanan</div>
                    </div>
                    <?php displayAlert(); ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label>Email atau Username</label>
                            <input type="text" name="login_input" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Login Sebagai</label>
                            <select name="login_role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="user">Pelanggan</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="mt-3 text-center">
                        <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

