<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();
// Handle Delete
if (isset($_GET['delete'])) {
    $id = cleanInput($_GET['delete']);
    $conn->query("DELETE FROM fields WHERE id='$id'");
    showAlert('Lapangan berhasil dihapus!');
    redirect('fields.php');
}
// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $type = cleanInput($_POST['type']);
    $price = cleanInput($_POST['price']);
    $description = cleanInput($_POST['description']);
    // Image Upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = basename($_FILES["image"]["name"]);
    }
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Edit
        $id = cleanInput($_POST['id']);
        $sql = "UPDATE fields SET name='$name', type='$type', price_per_hour='$price', description='$description'";
        if ($image) {
            $sql .= ", image='$image'";
        }
        $sql .= " WHERE id='$id'";
    } else {
        // Add
        $sql = "INSERT INTO fields (name, type, price_per_hour, description, image) VALUES ('$name', '$type', '$price', '$description', '$image')";
    }
    if ($conn->query($sql)) {
        showAlert('Data lapangan berhasil disimpan!');
        redirect('fields.php');
    } else {
        showAlert('Gagal menyimpan data: ' . $conn->error, 'danger');
    }
}
// Fetch Fields
$fields = $conn->query("SELECT * FROM fields");
// Fetch single field for edit
$edit_field = null;
if (isset($_GET['edit'])) {
    $id = cleanInput($_GET['edit']);
    $edit_field = $conn->query("SELECT * FROM fields WHERE id='$id'")->fetch_assoc();
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <?php echo $edit_field ? 'Edit Lapangan' : 'Tambah Lapangan'; ?>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <?php if ($edit_field): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_field['id']; ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label>Nama Lapangan</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo $edit_field ? $edit_field['name'] : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Tipe</label>
                            <select name="type" class="form-control" required>
                                <option value="Futsal" <?php echo ($edit_field && $edit_field['type'] == 'Futsal') ? 'selected' : ''; ?>>Futsal</option>
                                <option value="Badminton" <?php echo ($edit_field && $edit_field['type'] == 'Badminton') ? 'selected' : ''; ?>>Badminton</option>
                                <option value="Basket" <?php echo ($edit_field && $edit_field['type'] == 'Basket') ? 'selected' : ''; ?>>Basket</option>
                                <option value="Voli" <?php echo ($edit_field && $edit_field['type'] == 'Voli') ? 'selected' : ''; ?>>Voli</option>
                                <option value="Padel" <?php echo ($edit_field && $edit_field['type'] == 'Padel') ? 'selected' : ''; ?>>Padel</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Harga per Jam (Rp)</label>
                            <input type="number" name="price" class="form-control" required value="<?php echo $edit_field ? $edit_field['price_per_hour'] : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control"><?php echo $edit_field ? $edit_field['description'] : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Foto</label>
                            <input type="file" name="image" class="form-control">
                            <?php if ($edit_field && $edit_field['image']): ?>
                                <img src="../assets/uploads/<?php echo $edit_field['image']; ?>" width="100" class="mt-2">
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        <?php if ($edit_field): ?>
                            <a href="fields.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Daftar Lapangan</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>Harga/Jam</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = $fields->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td>Rp <?php echo number_format($row['price_per_hour'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['image']): ?>
                                        <img src="../assets/uploads/<?php echo $row['image']; ?>" width="50">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="fields.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="fields.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
