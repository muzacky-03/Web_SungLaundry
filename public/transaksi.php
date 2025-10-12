<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/auth.php';
require_login();

$paketList = $pdo->query('SELECT * FROM tb_paket')->fetchAll();
$members   = $pdo->query('SELECT * FROM tb_member')->fetchAll();
$outlets   = $pdo->query('SELECT * FROM tb_outlet')->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_outlet      = intval($_POST['id_outlet']);
    $id_member      = !empty($_POST['id_member']) ? intval($_POST['id_member']) : null;
    $batas_waktu    = !empty($_POST['batas_waktu']) ? $_POST['batas_waktu'] : null;
    $biaya_tambahan = intval($_POST['biaya_tambahan'] ?? 0);
    $diskon         = floatval($_POST['diskon'] ?? 0);
    $pajak          = intval($_POST['pajak'] ?? 0);
    $status         = $_POST['status'] ?? 'baru';
    $dibayar        = $_POST['dibayar'] ?? 'belum_dibayar';
    $id_user        = $_SESSION['user']['id'];

    $item_paket = $_POST['paket_id'] ?? [];
    $item_qty   = $_POST['qty'] ?? [];
    $item_ket   = $_POST['keterangan'] ?? [];

    if (count($item_paket) === 0) {
        $errors[] = "Tambahkan minimal 1 paket.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $kode = 'INV' . date('YmdHis') . rand(100, 999);

            $stmt = $pdo->prepare('INSERT INTO tb_transaksi 
                (id_outlet, kode_invoice, id_member, tgl, batas_waktu, biaya_tambahan, diskon, pajak, status, dibayar, id_user) 
                VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?)');
            
            $stmt->execute([
                $id_outlet,
                $kode,
                $id_member,
                $batas_waktu,
                $biaya_tambahan,
                $diskon,
                $pajak,
                $status,
                $dibayar,
                $id_user
            ]);

            $id_transaksi = $pdo->lastInsertId();

            $stmtItem = $pdo->prepare('INSERT INTO tb_detail_transaksi 
                (id_transaksi, id_paket, qty, keterangan) VALUES (?, ?, ?, ?)');
            foreach ($item_paket as $i => $pid) {
                $qty = floatval($item_qty[$i] ?? 1);
                $ket = $item_ket[$i] ?? '';
                $stmtItem->execute([$id_transaksi, intval($pid), $qty, $ket]);
            }

            $pdo->commit();
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Gagal menyimpan transaksi: " . $e->getMessage();
        }
    }
}

$transactions = $pdo->query('SELECT t.*, m.nama as member_name, u.nama as user_name 
    FROM tb_transaksi t 
    LEFT JOIN tb_member m ON m.id=t.id_member 
    LEFT JOIN tb_user u ON u.id=t.id_user 
    ORDER BY t.id DESC LIMIT 200')->fetchAll();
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
    <title>Transaksi - Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }
        
        /* Background dengan animasi looping seperti index */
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
        
        .bubble:nth-child(6) {
            width: 45px;
            height: 45px;
            left: 65%;
            animation-duration: 17s;
            animation-delay: 5s;
        }
        
        .bubble:nth-child(7) {
            width: 90px;
            height: 90px;
            left: 70%;
            animation-duration: 20s;
            animation-delay: 2s;
        }
        
        .bubble:nth-child(8) {
            width: 25px;
            height: 25px;
            left: 80%;
            animation-duration: 15s;
            animation-delay: 4s;
        }
        
        .bubble:nth-child(9) {
            width: 15px;
            height: 15px;
            left: 70%;
            animation-duration: 19s;
            animation-delay: 3s;
        }
        
        .bubble:nth-child(10) {
            width: 90px;
            height: 90px;
            left: 25%;
            animation-duration: 22s;
            animation-delay: 6s;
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
        
        .shape-square {
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.15);
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
            animation-duration: 25s;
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
        
        .alert-custom {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            background-color: rgba(255, 255, 255, 0.95);
        }
        
        .alert-success {
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .item-row {
            background-color: rgba(106, 17, 203, 0.03);
            border-radius: 8px;
            margin-bottom: 10px;
            padding: 15px;
            border-left: 4px solid #6A11CB;
        }
        
        .remove-btn {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .remove-btn:hover {
            background: #c82333;
            transform: scale(1.1);
        }
        
        .add-item-btn {
            background: transparent;
            border: 2px dashed #6A11CB;
            color: #6A11CB;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .add-item-btn:hover {
            background: rgba(106, 17, 203, 0.1);
            transform: translateY(-2px);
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
    </style>
</head>
<body>
    <!-- Background animasi seperti index -->
    <div class="animated-background">
        <div class="bubbles">
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
        
        <div class="floating-shapes">
            <div class="shape shape-circle"></div>
            <div class="shape shape-triangle"></div>
            <div class="shape shape-square"></div>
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
                        <a class="nav-link active" href="transaksi.php"><i class="fas fa-exchange-alt me-1"></i> Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="member.php"><i class="fas fa-users me-1"></i> Member</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="outlet.php"><i class="fas fa-store me-1"></i> Outlet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user.php"><i class="fas fa-user-cog me-1"></i> User</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link active" href="paket.php"><i class="fas fa-box me-1"></i> Paket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container container-main content-auto">
        <h2 class="page-title"><i class="fas fa-exchange-alt me-2"></i>Manajemen Transaksi</h2>
        
        <?php if($errors): ?>
            <div class="alert alert-danger alert-custom mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php foreach($errors as $e) echo htmlspecialchars($e).'<br>'; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success alert-custom mb-4">
                <i class="fas fa-check-circle me-2"></i>Transaksi berhasil disimpan.
            </div>
        <?php endif; ?>

        <div class="card card-custom mb-5">
            <div class="card-header card-header-custom">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Buat Transaksi Baru</h5>
            </div>
            <div class="card-body">
                <form method="post" id="txForm">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Outlet</label>
                            <select name="id_outlet" class="form-control form-control-custom" required>
                                <?php foreach($outlets as $o): ?>
                                    <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Member</label>
                            <select name="id_member" class="form-control form-control-custom">
                                <option value="">- Pilih Member -</option>
                                <?php foreach($members as $m): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3 fw-semibold">Items Transaksi</h5>
                    <div id="itemsArea">
                        <div id="itemsBody" class="mb-3"></div>
                        <button type="button" id="addItemBtn" class="add-item-btn">
                            <i class="fas fa-plus me-2"></i>Tambah Item
                        </button>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <h5 class="page-title"><i class="fas fa-history me-2"></i>Transaksi Terbaru</h5>
        <div class="card card-custom">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Invoice</th>
                                <th>Member</th>
                                <th>Kasir</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transactions as $t): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $t['id'] ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?= htmlspecialchars($t['kode_invoice']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($t['member_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($t['user_name']) ?></td>
                                    <td><?= date('d M Y', strtotime($t['tgl'])) ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'status-new';
                                        if ($t['status'] === 'proses') $statusClass = 'status-process';
                                        if ($t['status'] === 'selesai') $statusClass = 'status-done';
                                        if ($t['status'] === 'diambil') $statusClass = 'status-taken';
                                        ?>
                                        <span class="status-badge <?= $statusClass ?>">
                                            <?= htmlspecialchars($t['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    const paketList = <?php echo json_encode($paketList); ?>;
    
    function addRow() {
        const itemsBody = document.getElementById('itemsBody');
        const div = document.createElement('div');
        div.className = 'item-row';
        
        const options = paketList.map(p => 
            `<option value="${p.id}">${p.nama_paket} (${p.jenis}) - Rp ${parseInt(p.harga).toLocaleString('id-ID')}</option>`).join('');
        
        div.innerHTML = `
            <div class="row align-items-center">
                <div class="col-md-5 mb-2">
                    <label class="form-label">Paket Laundry</label>
                    <select name="paket_id[]" class="form-control form-control-custom" required>
                        <option value="">- Pilih Paket -</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">Qty</label>
                    <input type="number" name="qty[]" class="form-control form-control-custom" value="1" step="0.1" min="0.1" required>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Keterangan</label>
                    <input name="keterangan[]" class="form-control form-control-custom" placeholder="Opsional">
                </div>
                <div class="col-md-1 mb-2 text-center">
                    <label class="form-label d-block" style="opacity: 0;">Hapus</label>
                    <button type="button" class="remove-btn">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        itemsBody.appendChild(div);
        div.querySelector('.remove-btn').addEventListener('click', () => {
            div.remove();
        });
    }
    
    document.getElementById('addItemBtn').addEventListener('click', addRow);
    
    // Add initial row
    addRow();
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>