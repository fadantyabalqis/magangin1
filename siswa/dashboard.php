<?php
session_start();
require_once '../config/database.php';

// Cek apakah siswa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_siswa = $_SESSION['nama_lengkap'];

// Ambil riwayat kegiatan siswa
$query = "SELECT * FROM kegiatan WHERE user_id = $user_id ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Monitoring PKL</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <h1>Monitoring PKL - Area Siswa</h1>
        <div class="user-info">
            <span>Halo, <?php echo htmlspecialchars($nama_siswa); ?></span>
            <a href="../logout.php" class="btn btn-sm btn-secondary">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="card" style="margin-bottom: 30px;">
            <h3>Input Logbook Kegiatan Harian</h3>
            <form action="proses_kegiatan.php" method="POST">
                <div class="form-group">
                    <label for="tanggal">Tanggal Pelaksanaan</label>
                    <input type="date" id="tanggal" name="tanggal" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Kegiatan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan apa yang Anda kerjakan hari ini..."></textarea>
                </div>
                <button type="submit" class="btn">Simpan Kegiatan</button>
            </form>
        </div>

        <div class="card">
            <h3>Riwayat Logbook Saya</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Deskripsi Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                            <td>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <span class="badge pending">Menunggu Approval</span>
                                <?php else: ?>
                                    <span class="badge approved">Disetujui Guru</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Anda belum menginput logbook apapun.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
