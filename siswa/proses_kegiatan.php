<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if (!empty($tanggal) && !empty($deskripsi)) {
        $query = "INSERT INTO kegiatan (user_id, tanggal, deskripsi, status) VALUES ('$user_id', '$tanggal', '$deskripsi', 'pending')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Kegiatan berhasil ditambahkan.";
        } else {
            $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data.";
        }
    } else {
        $_SESSION['error'] = "Form tidak boleh kosong.";
    }
}

header('Location: dashboard.php');
exit;
?>
