<?php
session_start();
require 'koneksi.php';
require 'check_session.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $koneksi->prepare("SELECT foto FROM kue WHERE id = ?");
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

$stmt = $koneksi->prepare("DELETE FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $foto_path = 'uploads/' . $kue['foto'];
    if (file_exists($foto_path)) {
        unlink($foto_path);
    }

    $_SESSION['alert'] = [
        'message' => 'Kue berhasil dihapus!',
        'type' => 'success'
    ];
} else {
    $_SESSION['alert'] = [
        'message' => 'Gagal menghapus kue.',
        'type' => 'danger'
    ];
}

header("Location: dashboard.php");
exit();
?>