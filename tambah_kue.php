<?php
session_start();
require 'koneksi.php';
require 'check_session.php';

$message = '';
$alert_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);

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

                if (!file_exists('uploads')) {
                    mkdir('uploads', 0777, true);
                }

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                    $stmt = $koneksi->prepare("INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("siis", $nama, $harga, $stok, $new_filename);

                    if ($stmt->execute()) {
                        $_SESSION['alert'] = [
                            'message' => 'Kue berhasil ditambahkan!',
                            'type' => 'success'
                        ];
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        $message = "Gagal menyimpan data ke database.";
                        $alert_type = 'danger';
                    }
                } else {
                    $message = "Gagal mengupload foto.";
                    $alert_type = 'danger';
                }
            } else {
                $message = "Format foto tidak diizinkan. Gunakan JPG, PNG, atau GIF.";
                $alert_type = 'danger';
            }
        } else {
            $message = "Foto harus diupload.";
            $alert_type = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- Navbar -->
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
                        <h2 class="mb-4">Tambah Kue Baru</h2>

                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="tambah_kue.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Kue</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok (pcs)</label>
                                <input type="number" class="form-control" id="stok" name="stok" min="0" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan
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