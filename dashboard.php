<?php
session_start();
require 'koneksi.php';
require 'check_session.php';

$message = '';
$alert_type = '';

if (isset($_SESSION['alert'])) {
    $message = $_SESSION['alert']['message'];
    $alert_type = $_SESSION['alert']['type'];
    unset($_SESSION['alert']);
}

$query = "SELECT * FROM kue ORDER BY created_at DESC";
$result = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Roti</title>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard Katalog Kue</h2>
            <a href="tambah_kue.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Kue
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($kue = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <img src="uploads/<?php echo htmlspecialchars($kue['foto']); ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($kue['nama']); ?>" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($kue['nama']); ?></h5>
                                <p class="card-text mb-2">
                                    <strong>Harga:</strong> Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?>
                                </p>
                                <p class="card-text mb-3">
                                    <strong>Stok:</strong> <?php echo $kue['stok']; ?> pcs
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="edit_kue.php?id=<?php echo $kue['id']; ?>"
                                        class="btn btn-warning btn-sm flex-fill">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="hapus_kue.php?id=<?php echo $kue['id']; ?>" class="btn btn-danger btn-sm flex-fill"
                                        onclick="return confirm('Yakin ingin menghapus kue ini?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> Belum ada data kue. Silakan tambah kue baru.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>