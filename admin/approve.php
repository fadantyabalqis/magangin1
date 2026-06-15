<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_kegiatan'])) {
    $id_kegiatan = intval($_POST['id_kegiatan']);
    
    $query = "UPDATE kegiatan SET status = 'approved' WHERE id = $id_kegiatan";
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "Kegiatan berhasil di-approve.";
    } else {
        $_SESSION['message'] = "Gagal mengubah status kegiatan.";
    }
}

header('Location: dashboard.php');
exit;
?>
