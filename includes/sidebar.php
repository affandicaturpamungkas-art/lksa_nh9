<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

$dashboard_active = ($current_page == 'index.php') ? 'active' : '';

$lksa_active = ($current_page == 'lksa.php' || $current_page == 'tambah_lksa.php') ? 'active' : '';
$tambah_pimpinan_active = ($current_page == 'tambah_pimpinan.php') ? 'active' : '';

$users_active = ($current_page == 'users.php' || $current_page == 'tambah_pengguna.php' || $current_page == 'edit_pengguna.php') ? 'active' : '';

$donatur_active = ($current_page == 'donatur.php' || $current_page == 'tambah_donatur.php' || $current_page == 'edit_donatur.php') ? 'active' : '';

$sumbangan_active = ($current_page == 'sumbangan.php' || $current_page == 'tambah_sumbangan.php' || $current_page == 'detail_sumbangan.php') ? 'active' : '';

$verifikasi_active = ($current_page == 'verifikasi-donasi.php' || $current_page == 'edit_sumbangan.php' || $current_page == 'wa-blast-form.php') ? 'active' : '';

$kotak_amal_active = ($current_page == 'kotak-amal.php' || $current_page == 'tambah_kotak_amal.php' || $current_page == 'edit_kotak_amal.php') ? 'active' : '';

$dana_kotak_amal_active = ($current_page == 'dana-kotak-amal.php') ? 'active' : '';

?>

<div class="sidebar">
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 5px; padding: 20px 0;">
        <img src="<?php echo $base_url; ?>assets/img/yayasan.png" alt="Logo Yayasan" style="width: 80px; height: auto;">
        <h3>Yayasan Nurhidayah</h3>
    </div>
    <a href="<?php echo $base_url; ?>index.php" class="<?php echo $dashboard_active; ?>">Dashboard</a>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' && $_SESSION['id_lksa'] == 'Pimpinan_Pusat') { ?>
        <a href="<?php echo $base_url; ?>pages/lksa.php" class="<?php echo $lksa_active; ?>">Manajemen LKSA</a>
        <a href="<?php echo $base_url; ?>pages/tambah_pimpinan.php" class="<?php echo $tambah_pimpinan_active; ?>">Tambah Pimpinan Baru</a>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA') { ?>
        <a href="<?php echo $base_url; ?>pages/users.php" class="<?php echo $users_active; ?>">Manajemen Pengguna</a>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA' || $_SESSION['jabatan'] == 'Pegawai') { ?>
        <a href="<?php echo $base_url; ?>pages/donatur.php" class="<?php echo $donatur_active; ?>">Manajemen Donatur ZIS</a>
        <a href="<?php echo $base_url; ?>pages/sumbangan.php" class="<?php echo $sumbangan_active; ?>">Manajemen Sumbangan</a>
        <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA') { ?>
            <a href="<?php echo $base_url; ?>pages/verifikasi-donasi.php" class="<?php echo $verifikasi_active; ?>">Verifikasi Donasi</a>
        <?php } ?>
    <?php } ?>
    <?php if ($_SESSION['jabatan'] == 'Pimpinan' || $_SESSION['jabatan'] == 'Kepala LKSA' || $_SESSION['jabatan'] == 'Petugas Kotak Amal') { ?>
        <a href="<?php echo $base_url; ?>pages/kotak-amal.php" class="<?php echo $kotak_amal_active; ?>">Manajemen Kotak Amal</a>
        <a href="<?php echo $base_url; ?>pages/dana-kotak-amal.php" class="<?php echo $dana_kotak_amal_active; ?>">Pengambilan Kotak Amal</a>
    <?php } ?>
    <a href="<?php echo $base_url; ?>login/logout.php">Logout</a>
</div>
<div class="content">