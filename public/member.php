<?php
require_once __DIR__.'/../app/init.php';
require_once __DIR__.'/../app/auth.php';
require_login();

// Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='add') {
    $stmt = $pdo->prepare('INSERT INTO tb_member (nama, alamat, jenis_kelamin, tlp) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_POST['nama'], $_POST['alamat'], $_POST['jenis_kelamin'], $_POST['tlp']]);
    header('Location: member.php');
    exit;
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='edit') {
    $stmt = $pdo->prepare('UPDATE tb_member SET nama=?, alamat=?, jenis_kelamin=?, tlp=? WHERE id=?');
    $stmt->execute([$_POST['nama'], $_POST['alamat'], $_POST['jenis_kelamin'], $_POST['tlp'], $_POST['id']]);
    header('Location: member.php');
    exit;
}

// Hapus
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM tb_member WHERE id=?');
    $stmt->execute([$_GET['delete']]);
    header('Location: member.php');
    exit;
}

$members = $pdo->query('SELECT * FROM tb_member ORDER BY id DESC')->fetchAll();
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
    <title>Member - Laundry App</title>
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
        
        /* Background dengan animasi looping seperti transaksi */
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
        
        .gender-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .gender-male {
            background-color: rgba(0, 123, 255, 0.15);
            color: #0062cc;
        }
        
        .gender-female {
            background-color: rgba(255, 193, 7, 0.15);
            color: #856404;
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
        
        .action-buttons .btn {
            margin-right: 5px;
        }
        
        .action-buttons .btn:last-child {
            margin-right: 0;
        }
        
        .modal-content {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            background: linear-gradient(to right, #6A11CB, #2575FC);
            color: white;
        }
        
        .modal-footer {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <!-- Background animasi seperti transaksi -->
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
                        <a class="nav-link" href="transaksi.php"><i class="fas fa-exchange-alt me-1"></i> Transaksi</a>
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
        <h2 class="page-title"><i class="fas fa-users me-2"></i>Manajemen Member</h2>
        
        <div class="card card-custom mb-5">
            <div class="card-header card-header-custom">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Tambah Member Baru</h5>
            </div>
            <div class="card-body">
                <form method="post" action="member.php">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Member</label>
                            <input type="text" name="nama" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Telepon</label>
                            <input type="text" name="tlp" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control form-control-custom">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control form-control-custom" rows="3"></textarea>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Simpan Member
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <h5 class="page-title"><i class="fas fa-list me-2"></i>Daftar Member</h5>
        <div class="card card-custom">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($members as $m): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $m['id'] ?></td>
                                    <td><?= htmlspecialchars($m['nama']) ?></td>
                                    <td><?= htmlspecialchars($m['tlp']) ?></td>
                                    <td>
                                        <span class="gender-badge <?= $m['jenis_kelamin'] == 'L' ? 'gender-male' : 'gender-female' ?>">
                                            <?= $m['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($m['alamat']) ?></td>
                                    <td class="action-buttons">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $m['id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="member.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <?php foreach($members as $m): ?>
    <div class="modal fade" id="editModal<?= $m['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="member.php">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Member</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Member</label>
                            <input type="text" name="nama" value="<?= htmlspecialchars($m['nama']) ?>" class="form-control form-control-custom" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Telepon</label>
                            <input type="text" name="tlp" value="<?= htmlspecialchars($m['tlp']) ?>" class="form-control form-control-custom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control form-control-custom">
                                <option value="L" <?= $m['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
                                <option value="P" <?= $m['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control form-control-custom" rows="3"><?= htmlspecialchars($m['alamat']) ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>