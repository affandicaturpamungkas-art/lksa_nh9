<?php
session_start();
include '../config/database.php';

// Verifikasi sesi pemilik kotak amal
if (!isset($_SESSION['is_pemilik_kotak_amal'])) {
    header("Location: ../login/login.php");
    exit;
}

$id_kotak_amal = $_SESSION['id_kotak_amal'];
$nama_pemilik = $_SESSION['nama_pemilik'];

$total_uang_diambil = 0;
$result_history = null;

// Query untuk mendapatkan total uang yang diambil
$sql_total = "SELECT SUM(JmlUang) AS total FROM Dana_KotakAmal WHERE ID_KotakAmal = ?";
$stmt_total = $conn->prepare($sql_total);
if ($stmt_total) {
    $stmt_total->bind_param("s", $id_kotak_amal);
    $stmt_total->execute();
    $result_total = $stmt_total->get_result();
    $total_uang_diambil = $result_total->fetch_assoc()['total'] ?? 0;
    $stmt_total->close();
}

// Query untuk mendapatkan riwayat pengambilan
$sql_history = "SELECT dka.*, u.Nama_User 
                FROM Dana_KotakAmal dka
                LEFT JOIN User u ON dka.Id_user = u.Id_user
                WHERE dka.ID_KotakAmal = ?
                ORDER BY dka.Tgl_Ambil desc";
$stmt_history = $conn->prepare($sql_history);
if ($stmt_history) {
    $stmt_history->bind_param("s", $id_kotak_amal);
    $stmt_history->execute();
    $result_history = $stmt_history->get_result();
    $stmt_history->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Kotak Amal</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('../assets/img/bg.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            color: #333;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.7); /* Ubah ini */
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            width: 100%;
            text-align: center;
            backdrop-filter: blur(8px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1, h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .greeting {
            font-size: 1.1em;
            color: #555;
        }

        .stats-section {
            background-color: #e9f5e9;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .stats-section h3 {
            margin: 0 0 10px 0;
            color: #2e8b57;
        }

        .stats-section .total-amount {
            font-size: 3.5em;
            font-weight: 700;
            color: #2e8b57;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            color: #444;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
        }

        .highlight-card {
            background-color: #2c7744;
            color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .highlight-card h3, .highlight-card h1 {
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="dashboard-title">Sistem Informasi ZIS dan Kotak Amal</h1>
        <div class="header">
            <h1 style="text-align: left;">Ringkasan Kotak Amal</h1>
            <div class="greeting">
                <span style="font-weight: 500;">Halo, <?php echo htmlspecialchars($nama_pemilik); ?>!</span> |
                <a href="../login/logout.php">Logout</a>
            </div>
        </div>

        <p style="text-align: left;">Selamat datang di dashboard kotak amal Anda. Di sini Anda dapat melihat riwayat dan total dana yang telah terkumpul.</p>
        
        <div class="highlight-card">
            <h3>Total Uang Terkumpul</h3>
            <p class="total-amount">Rp <?php echo number_format($total_uang_diambil); ?></p>
        </div>

        <h2>Riwayat Pengambilan</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Kwitansi</th>
                    <th>Jumlah Uang</th>
                    <th>Tanggal Ambil</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_history && $result_history->num_rows > 0) { ?>
                    <?php while ($row = $result_history->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['ID_Kwitansi_KA']; ?></td>
                            <td>Rp <?php echo number_format($row['JmlUang']); ?></td>
                            <td><?php echo $row['Tgl_Ambil']; ?></td>
                            <td><?php echo htmlspecialchars($row['Nama_User'] ?? 'Admin'); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4" class="no-data">Belum ada data pengambilan yang tercatat.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>