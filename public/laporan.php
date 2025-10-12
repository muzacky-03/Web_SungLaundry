<?php
require_once __DIR__.'/../app/init.php';
require_once __DIR__.'/../app/auth.php';
require_login();

// Ambil filter dari GET
$tgl_awal  = $_GET['tgl_awal']  ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';
$outlet    = $_GET['outlet']    ?? '';
$status    = $_GET['status']    ?? '';

// Query dasar - menghapus dibayar dari SELECT
$query = "SELECT t.id, t.kode_invoice, m.nama AS nama_member, o.nama AS nama_outlet, 
                 p.nama_paket, p.jenis, dt.qty, p.harga, (dt.qty * p.harga) AS subtotal_item, 
                 t.tgl, t.batas_waktu, t.status, t.biaya_tambahan, t.diskon, t.pajak
          FROM tb_transaksi t
          JOIN tb_member m ON t.id_member = m.id
          JOIN tb_outlet o ON t.id_outlet = o.id
          JOIN tb_detail_transaksi dt ON t.id = dt.id_transaksi
          JOIN tb_paket p ON dt.id_paket = p.id
          WHERE 1=1";

// Parameter untuk bind
$params = [];

// Filter tanggal
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $query .= " AND DATE(t.tgl) BETWEEN ? AND ?";
    $params[] = $tgl_awal;
    $params[] = $tgl_akhir;
}

// Filter outlet
if (!empty($outlet)) {
    $query .= " AND o.id = ?";
    $params[] = $outlet;
}

// Filter status
if (!empty($status)) {
    $query .= " AND t.status = ?";
    $params[] = $status;
}

$query .= " ORDER BY t.tgl DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$raw_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Kelompokkan data per transaksi
$grouped_data = [];
foreach ($raw_data as $row) {
    $transaksi_id = $row['id'];
    if (!isset($grouped_data[$transaksi_id])) {
        $grouped_data[$transaksi_id] = [
            'transaksi' => [
                'id' => $row['id'],
                'kode_invoice' => $row['kode_invoice'],
                'nama_member' => $row['nama_member'],
                'nama_outlet' => $row['nama_outlet'],
                'tgl' => $row['tgl'],
                'batas_waktu' => $row['batas_waktu'],
                'status' => $row['status'],
                'biaya_tambahan' => (float)($row['biaya_tambahan'] ?? 0),
                'diskon' => (float)($row['diskon'] ?? 0),
                'pajak' => (float)($row['pajak'] ?? 0),
                'total_subtotal' => 0,
                'items' => []
            ]
        ];
    }
    // Tambahkan item ke transaksi
    $grouped_data[$transaksi_id]['transaksi']['items'][] = [
        'nama_paket' => $row['nama_paket'],
        'jenis' => $row['jenis'],
        'qty' => $row['qty'],
        'harga' => $row['harga'],
        'subtotal_item' => $row['subtotal_item']
    ];
    // Akumulasi subtotal
    $grouped_data[$transaksi_id]['transaksi']['total_subtotal'] += (float)$row['subtotal_item'];
}

// Hitung total pemasukan dan statistik
$total_pemasukan = 0;
$total_transaksi = count($grouped_data);
$transaksi_per_status = [
    'baru' => 0,
    'proses' => 0,
    'selesai' => 0,
    'diambil' => 0
];

foreach ($grouped_data as $transaksi) {
    $t = $transaksi['transaksi'];
    $subtotal = $t['total_subtotal'];
    $biaya_tambahan = $t['biaya_tambahan'];
    $diskon = $t['diskon'];
    $pajak = $t['pajak'];

    // Hitung total bayar: (subtotal - diskon) + biaya tambahan + pajak
    $diskon_nominal = $subtotal * ($diskon / 100);
    $total_bayar = $subtotal - $diskon_nominal + $biaya_tambahan + $pajak;

    $total_pemasukan += $total_bayar;

    // Hitung per status
    if (isset($transaksi_per_status[$t['status']])) {
        $transaksi_per_status[$t['status']]++;
    }
}

// Siapkan data untuk ditampilkan di tabel (flatten kembali)
$data = [];
foreach ($grouped_data as $transaksi) {
    $t = $transaksi['transaksi'];
    foreach ($t['items'] as $item) {
        $data[] = [
            'id' => $t['id'],
            'kode_invoice' => $t['kode_invoice'],
            'nama_member' => $t['nama_member'],
            'nama_outlet' => $t['nama_outlet'],
            'tgl' => $t['tgl'],
            'status' => $t['status'],
            'biaya_tambahan' => $t['biaya_tambahan'],
            'diskon' => $t['diskon'],
            'pajak' => $t['pajak'],
            'nama_paket' => $item['nama_paket'],
            'jenis' => $item['jenis'],
            'qty' => $item['qty'],
            'harga' => $item['harga'],
            'subtotal' => $item['subtotal_item'] // Tetap tampilkan per item
        ];
    }
}

// Ambil data outlet untuk dropdown
$outlets = $pdo->query("SELECT * FROM tb_outlet")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Transaksi - Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css  " rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css  ">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
            padding-top: 70px;
            background-color: #f8f9fa;
        }
        
        /* Background dengan animasi looping seperti transaksi.php */
        .animated-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
            background: linear-gradient(135deg, #6A11CB 0%, #2575FC 100%);
        }
        
        /* Bubbles animation */
        .bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            top: 0;
            left: 0;
        }
        
        .bubble {
            position: absolute;
            bottom: -100px;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            opacity: 0.5;
            animation: rise 15s infinite ease-in;
        }
        
        .bubble:nth-child(1) {
            width: 40px;
            height: 40px;
            left: 10%;
            animation-duration: 15s;
            animation-delay: 1s;
        }
        
        .bubble:nth-child(2) {
            width: 20px;
            height: 20px;
            left: 20%;
            animation-duration: 12s;
            animation-delay: 2s;
        }
        
        .bubble:nth-child(3) {
            width: 50px;
            height: 50px;
            left: 35%;
            animation-duration: 18s;
            animation-delay: 3s;
        }
        
        .bubble:nth-child(4) {
            width: 80px;
            height: 80px;
            left: 50%;
            animation-duration: 16s;
            animation-delay: 0s;
        }
        
        .bubble:nth-child(5) {
            width: 35px;
            height: 35px;
            left: 55%;
            animation-duration: 14s;
            animation-delay: 1s;
        }
        
        @keyframes rise {
            0% {
                bottom: -100px;
                transform: translateX(0) rotate(0deg);
                opacity: 0;
            }
            50% {
                transform: translateX(100px) rotate(180deg);
                opacity: 0.6;
            }
            100% {
                bottom: 1080px;
                transform: translateX(-200px) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Floating shapes */
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        
        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 25s infinite linear;
        }
        
        .shape-circle {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            top: 15%;
            left: 5%;
            animation-delay: 0s;
            animation-duration: 30s;
        }
        
        .shape-triangle {
            width: 0;
            height: 0;
            border-left: 100px solid transparent;
            border-right: 100px solid transparent;
            border-bottom: 173px solid rgba(255, 255, 255, 0.2);
            top: 60%;
            right: 10%;
            animation-delay: 5s;
            animation-duration: 35s;
        }
        
        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(50px, 50px) rotate(90deg);
            }
            50% {
                transform: translate(100px, 0) rotate(180deg);
            }
            75% {
                transform: translate(50px, -50px) rotate(270deg);
            }
            100% {
                transform: translate(0, 0) rotate(360deg);
            }
        }
        
        .navbar-custom {
            background: rgba(33, 37, 41, 0.95);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 600;
        }
        
        .container-main {
            margin-top: 20px;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }
        
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .card-header-custom {
            background: linear-gradient(to right, #6A11CB, #2575FC);
            color: white;
            padding: 15px 20px;
            border-bottom: none;
        }
        
        .btn-primary-custom {
            background: linear-gradient(to right, #6A11CB, #2575FC);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: linear-gradient(to right, #2575FC, #6A11CB);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
            color: white;
        }
        
        .btn-print {
            background: linear-gradient(to right, #28a745, #20c997);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-print:hover {
            background: linear-gradient(to right, #20c997, #28a745);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .form-control-custom {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: #6A11CB;
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }
        
        .table-custom {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            background-color: rgba(255, 255, 255, 0.9);
        }
        
        .table-custom thead th {
            background: linear-gradient(to right, #6A11CB, #2575FC);
            color: white;
            border: none;
            padding: 12px 15px;
        }
        
        .table-custom tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .table-custom tbody tr:hover {
            background-color: rgba(106, 17, 203, 0.05);
        }
        
        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #6A11CB;
        }
        
        .stats-value {
            font-size: 2rem;
            font-weight: 700;
            color: #6A11CB;
            margin-bottom: 0;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 0;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-new {
            background-color: rgba(0, 123, 255, 0.15);
            color: #0062cc;
        }
        
        .status-process {
            background-color: rgba(255, 193, 7, 0.15);
            color: #856404;
        }
        
        .status-done {
            background-color: rgba(40, 167, 69, 0.15);
            color: #155724;
        }
        
        .status-taken {
            background-color: rgba(108, 117, 125, 0.15);
            color: #383d41;
        }
        
        .page-title {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: white;
            border-radius: 2px;
        }
        
        .summary-card {
            background: linear-gradient(to right, #6A11CB, #2575FC);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 10px 20px rgba(106, 17, 203, 0.2);
        }
        
        .filter-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <!-- Background animasi seperti transaksi.php -->
    <div class="animated-background">
        <div class="bubbles">
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
        
        <div class="floating-shapes">
            <div class="shape shape-circle"></div>
            <div class="shape shape-triangle"></div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">LaundryApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="transaksi.php"><i class="fas fa-exchange-alt me-1"></i> Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="member.php"><i class="fas fa-users me-1"></i> Member</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="outlet.php"><i class="fas fa-store me-1"></i> Outlet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user.php"><i class="fas fa-user-cog me-1"></i> User</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="paket.php"><i class="fas fa-box me-1"></i> Paket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="laporan.php"><i class="fas fa-chart-bar me-1"></i> Laporan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container container-main content-auto">
        <h2 class="page-title"><i class="fas fa-chart-bar me-2"></i>Laporan Transaksi</h2>
        
        <!-- Statistik Ringkas - menghapus statistik pembayaran -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <p class="stats-value"><?= $total_transaksi ?></p>
                    <p class="stats-label">Total Transaksi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <p class="stats-value">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></p>
                    <p class="stats-label">Total Pemasukan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <p class="stats-value"><?= $transaksi_per_status['baru'] + $transaksi_per_status['proses'] ?></p>
                    <p class="stats-label">Dalam Proses</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <p class="stats-value"><?= $transaksi_per_status['selesai'] + $transaksi_per_status['diambil'] ?></p>
                    <p class="stats-label">Selesai</p>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="card-custom mb-4">
            <div class="card-header card-header-custom">
                <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Laporan</h5>
            </div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal) ?>" class="form-control form-control-custom">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir) ?>" class="form-control form-control-custom">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Outlet</label>
                        <select name="outlet" class="form-control form-control-custom">
                            <option value="">Semua Outlet</option>
                            <?php foreach ($outlets as $o): ?>
                                <option value="<?= $o['id'] ?>" <?= $outlet == $o['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($o['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-control form-control-custom">
                            <option value="">Semua Status</option>
                            <option value="baru" <?= $status == 'baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="proses" <?= $status == 'proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="selesai" <?= $status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="diambil" <?= $status == 'diambil' ? 'selected' : '' ?>>Diambil</option>
                        </select>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary-custom me-2">
                            <i class="fas fa-search me-2"></i>Terapkan Filter
                        </button>
                        <a href="laporan.php" class="btn btn-outline-secondary">
                            <i class="fas fa-sync me-2"></i>Reset
                        </a>
                        <button type="button" class="btn btn-print float-end" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Cetak Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Laporan - menghapus kolom pembayaran -->
        <div class="card-custom">
            <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Data Transaksi</h5>
                <span class="badge bg-light text-dark"><?= count($data) ?> Data Ditemukan</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Outlet</th>
                                <th>Paket</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($data): ?>
                                <?php 
                                $counter = 1;
                                foreach ($data as $row): 
                                    // Tentukan class badge berdasarkan status
                                    $statusClass = 'status-new';
                                    if ($row['status'] === 'proses') $statusClass = 'status-process';
                                    if ($row['status'] === 'selesai') $statusClass = 'status-done';
                                    if ($row['status'] === 'diambil') $statusClass = 'status-taken';
                                ?>
                                    <tr>
                                        <td class="fw-semibold"><?= $counter++ ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark"><?= htmlspecialchars($row['kode_invoice']) ?></span>
                                        </td>
                                        <td><?= date('d M Y', strtotime($row['tgl'])) ?></td>
                                        <td><?= htmlspecialchars($row['nama_member']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_outlet']) ?></td>
                                        <td>
                                            <div><?= htmlspecialchars($row['nama_paket']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['jenis']) ?></small>
                                        </td>
                                        <td><?= $row['qty'] ?></td>
                                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                        <td class="fw-semibold">Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tidak ada data transaksi</p>
                                        <a href="transaksi.php" class="btn btn-primary-custom mt-2">
                                            <i class="fas fa-plus me-2"></i>Buat Transaksi Baru
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="summary-card mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Total Pemasukan</h5>
                    <p class="mb-0">Periode: 
                        <?= $tgl_awal && $tgl_akhir ? 
                            date('d M Y', strtotime($tgl_awal)) . ' - ' . date('d M Y', strtotime($tgl_akhir)) : 
                            'Semua Periode' ?>
                    </p>
                </div>
                <h3 class="mb-0">Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js  "></script>
    <script>
        // Animasi untuk elemen saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-custom');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>