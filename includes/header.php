<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi ZIS dan Kotak Amal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        :root {
            --primary-color: #2c7744; /* Hijau Utama yang lebih gelap */
            --secondary-color: #5cb85c; /* Hijau Sekunder */
            --tertiary-color: #e6f7e6; /* Hijau yang sangat muda */
            --text-dark: #333;
            --text-light: #fff;
            --bg-light: #f7f9fc;
            --border-color: #e0e0e0;
            --form-bg: #fff;
        }

        body {
            font-family: 'Roboto', sans-serif; /* Menggunakan font Roboto sebagai default */
            margin: 0;
            display: flex;
            background-color: var(--bg-light);
            background-image: url('../assets/img/bg.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Menambahkan ini agar gambar tidak ikut bergerak saat di-scroll */
            color: var(--text-dark);
            min-height: 100vh;
        }
        .content {
            flex: 1;
            padding: 40px;
            background-color: transparent; /* Ubah ini menjadi transparan */
            backdrop-filter: none; /* Hapus ini */
            border-radius: 8px;
            margin: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .sidebar {
            width: 280px;
            background: var(--primary-color);
            padding: 30px 20px;
            color: var(--text-light);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .sidebar h3 {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        .sidebar a {
            display: block;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--text-light);
            border-radius: 8px;
            transition: background-color 0.3s, transform 0.2s;
            font-weight: 500;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        .sidebar a.active {
            background: var(--secondary-color);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            font-weight: 600;
        }
        h1, h2 {
            font-weight: 600;
            color: var(--primary-color);
            border-bottom: 2px solid var(--tertiary-color);
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
            display: inline-block;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-primary { background: var(--primary-color); color: var(--text-light); }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-cancel { background: #6c757d; color: white; }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: var(--form-bg);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        th, td {
            border: 1px solid var(--border-color);
            padding: 15px;
            text-align: left;
        }
        th {
            background-color: var(--tertiary-color);
            color: var(--primary-color);
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary-card {
            background-color: var(--tertiary-color);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            flex: 1;
            margin: 0 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .summary-card h3 {
            color: var(--primary-color);
            margin-top: 0;
            font-size: 1.1em;
        }
        .summary-card h1 {
            color: var(--primary-color);
            font-size: 3em;
            margin: 10px 0 0 0;
        }
        .stats-container {
            display: flex;
            justify-content: space-around;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-container {
            background-color: var(--form-bg);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }
        .form-section {
            background-color: var(--tertiary-color);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid var(--secondary-color);
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group input[type="password"],
        .form-group input[type="email"],
        .form-group input[type="file"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-group input[type="text"]:focus,
        .form-group input[type="password"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="file"]:focus,
        .form-group input[type="number"]:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 119, 68, 0.2);
            outline: none;
        }
        .form-group select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%232c7744" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 18px;
            padding-right: 40px;
            cursor: pointer;
        }
        .form-description {
            font-style: italic;
            color: #777;
            margin-top: -10px;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .form-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .highlight-card {
            background-color: var(--primary-color);
            color: var(--text-light);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        .highlight-card h3, .highlight-card h1 {
            color: var(--text-light);
        }
        /* Style baru untuk font pada dashboard */
        .dashboard-title {
            font-family: 'Montserrat', sans-serif; /* Menggunakan font Montserrat */
            font-size: 2.5em; /* Ukuran yang lebih besar */
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .welcome-text {
            font-family: 'Roboto', sans-serif;
            font-size: 1.5em;
            font-weight: 500;
            color: #444;
            margin-top: 0;
        }
    </style>
    <?php
        $base_url = "http://" . $_SERVER['HTTP_HOST'] . "/lksa_nh/";
    ?>
</head>
<body>