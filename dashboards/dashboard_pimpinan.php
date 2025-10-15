<?php
include 'includes/header.php';
include 'includes/sidebar.php';
include 'config/database.php';

// Menentukan bulan dan tahun saat ini sebagai default
$selected_month = isset($_POST['bulan']) ? $_POST['bulan'] : date('m');
$selected_year = isset($_POST['tahun']) ? $_POST['tahun'] : date('Y');

// Query untuk total sumbangan berdasarkan bulan dan tahun yang dipilih
$total_sumbangan_bulan_ini = $conn->query("SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total FROM Sumbangan WHERE MONTH(Tgl) = '$selected_month' AND YEAR(Tgl) = '$selected_year'")->fetch_assoc()['total'];

// Menghitung total sumbangan tahunan
$total_sumbangan_tahun_ini = $conn->query("SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total FROM Sumbangan WHERE YEAR(Tgl) = '$selected_year'")->fetch_assoc()['total'];

// Menghitung total donatur
$total_donatur = $conn->query("SELECT COUNT(*) AS total FROM Donatur")->fetch_assoc()['total'];

// Menghitung total kotak amal
$total_kotak_amal = $conn->query("SELECT COUNT(*) AS total FROM KotakAmal")->fetch_assoc()['total'];

// Menghitung total sumbangan ZIS dari Donatur
$total_sumbangan_donatur = $conn->query("SELECT SUM(Zakat_Profesi + Zakat_Maal + Infaq + Sedekah + Fidyah) AS total FROM Sumbangan")->fetch_assoc()['total'];

// Menghitung total dana yang diambil dari Kotak Amal
$total_dana_kotak_amal = $conn->query("SELECT SUM(JmlUang) AS total FROM Dana_KotakAmal")->fetch_assoc()['total'];

// Menghitung total sumbangan keseluruhan (Donatur + Kotak Amal)
$total_sumbangan = $total_sumbangan_donatur + $total_dana_kotak_amal;

?>
<h1 class="dashboard-title">Sistem Informasi ZIS dan Kotak Amal</h1>
<p class="welcome-text">Selamat Datang, Pimpinan</p>
<p>Anda memiliki akses penuh ke seluruh data dan fitur di sistem.</p>
<h2>Ringkasan Statistik Global</h2>
<div class="stats-container">
    <div class="summary-card"><h3>Jumlah Donatur</h3><h1><?php echo $total_donatur; ?></h1></div>
    <div class="summary-card"><h3>Total Sumbangan Donatur</h3><h1>Rp <?php echo number_format($total_sumbangan_donatur); ?></h1></div>
    <div class="summary-card"><h3>Total Kotak Amal</h3><h1><?php echo $total_kotak_amal; ?></h1></div>
    <div class="summary-card"><h3>Total Sumbangan Kotak Amal</h3><h1>Rp <?php echo number_format($total_dana_kotak_amal); ?></h1></div>
</div>

<h2>Sumbangan Berdasarkan Periode</h2>
<form method="POST" action="">
    <div style="display: flex; gap: 10px; margin-bottom: 20px; justify-content: flex-end; align-items: center;">
        <label for="bulan">Pilih Bulan:</label>
        <select name="bulan" id="bulan">
            <?php
            $bulan_indonesia = [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ];
            foreach ($bulan_indonesia as $num => $name) {
                $selected = ($num == $selected_month) ? 'selected' : '';
                echo "<option value='$num' $selected>$name</option>";
            }
            ?>
        </select>

        <label for="tahun">Pilih Tahun:</label>
        <select name="tahun" id="tahun">
            <?php
            $current_year = date('Y');
            for ($i = $current_year; $i >= $current_year - 5; $i--) { // Tampilkan 5 tahun terakhir
                $selected = ($i == $selected_year) ? 'selected' : '';
                echo "<option value='$i' $selected>$i</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </div>
</form>

<div class="stats-container">
    <div class="summary-card highlight-card"><h3>Sumbangan Bulan Terpilih</h3><h1>Rp <?php echo number_format($total_sumbangan_bulan_ini); ?></h1></div>
    <div class="summary-card highlight-card"><h3>Sumbangan Tahun Terpilih</h3><h1>Rp <?php echo number_format($total_sumbangan_tahun_ini); ?></h1></div>
</div>

<div class="stats-container">
    <div class="summary-card highlight-card" style="flex: 2;"><h3>Total Sumbangan Keseluruhan</h3><h1>Rp <?php echo number_format($total_sumbangan); ?></h1></div>
</div>
<?php
include 'includes/footer.php';
$conn->close();
?>