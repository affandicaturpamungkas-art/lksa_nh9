<?php
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

$id_lksa = $_SESSION['id_lksa'];

$total_user_lksa = $conn->query("SELECT COUNT(*) AS total FROM User WHERE Id_lksa = '$id_lksa'")->fetch_assoc()['total'];
$total_donatur_lksa = $conn->query("SELECT COUNT(*) AS total FROM Donatur WHERE ID_LKSA = '$id_lksa'")->fetch_assoc()['total'];
$total_sumbangan_lksa = $conn->query("SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total FROM Sumbangan WHERE ID_LKSA = '$id_lksa'")->fetch_assoc()['total'];
?>
<h1 class="dashboard-title">Sistem Informasi ZIS dan Kotak Amal</h1>
<p class="welcome-text">Selamat Datang, Kepala LKSA</p>
<p>Anda dapat mengelola data di LKSA Anda, termasuk pengguna dan donatur.</p>
<h2>Ringkasan Statistik LKSA</h2>
<div class="stats-container">
    <div class="summary-card highlight-card"><h3>Total Sumbangan</h3><h1>Rp <?php echo number_format($total_sumbangan_lksa); ?></h1></div>
    <div class="summary-card"><h3>Total Pengguna</h3><h1><?php echo $total_user_lksa; ?></h1></div>
    <div class="summary-card"><h3>Jumlah Donatur</h3><h1><?php echo $total_donatur_lksa; ?></h1></div>
</div>
<?php
include 'includes/footer.php';
$conn->close();
?>