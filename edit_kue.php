<?php
session_start();
require 'koneksi.php';
require 'check_session.php';

$message = '';
$alert_type = '';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $koneksi->prepare("SELECT * FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['alert'] = [
        'message' => 'Kue tidak ditemukan.',
        'type' => 'danger'
    ];
    header("Location: dashboard.php");
    exit();
}

$kue = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $foto_lama = $kue['foto'];
    $foto_baru = $foto_lama;


    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $message = "Semua field harus diisi dengan benar.";
        $alert_type = 'danger';
    } else {
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['foto']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $new_filename = uniqid() . '_' . time() . '.' . $ext;
                $upload_path = 'uploads/' . $new_filename;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                    if (file_exists('uploads/' . $foto_lama)) {
                        unlink('uploads/' . $foto_lama);
                    }
                    $foto_baru = $new_filename;
                } else {
                    $message = "Gagal mengupload foto baru.";
                    $alert_type = 'danger';
                }
            } else {
                $message = "Format foto tidak diizinkan.";
                $alert_type = 'danger';
            }
        }

        if (empty($message)) {
            $stmt = $koneksi->prepare("UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
            $stmt->bind_param("siisi", $nama, $harga, $stok, $foto_baru, $id);

            if ($stmt->execute()) {
                $_SESSION['alert'] = [
                    'message' => 'Kue berhasil diupdate!',
                    'type' => 'success'
                ];
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Gagal mengupdate data.";
                $alert_type = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-shop"></i> Toko Roti
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="mb-4">Edit Kue</h2>

                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="edit_kue.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Foto Saat Ini</label>
                                <div>
                                    <img src="uploads/<?php echo htmlspecialchars($kue['foto']); ?>"
                                        alt="<?php echo htmlspecialchars($kue['nama']); ?>" class="img-thumbnail"
                                        style="max-height: 200px;">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Ganti Foto (opsional)</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    value="<?php echo htmlspecialchars($kue['nama']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga"
                                    value="<?php echo $kue['harga']; ?>" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok (pcs)</label>
                                <input type="number" class="form-control" id="stok" name="stok"
                                    value="<?php echo $kue['stok']; ?>" min="0" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Update
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>