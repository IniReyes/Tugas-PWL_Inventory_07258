<?php
// index.php - Menampilkan semua kartu Pokemon
require_once 'config.php';

// Query dengan PDO prepared statement
$stmt = $pdo->query("SELECT * FROM kartu_pokemon ORDER BY tanggal_dapat DESC");
$kartu = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokemon Card Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-black: #000000;
            --secondary-black: #1a1a1a;
            --dark-gray: #333333;
            --medium-gray: #666666;
            --light-gray: #999999;
            --lighter-gray: #cccccc;
            --off-white: #f5f5f5;
            --pure-white: #ffffff;
            --shadow: rgba(0, 0, 0, 0.1);
        }
        
        body {
            background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-black), var(--dark-gray));
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--pure-white) !important;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            color: var(--light-gray);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            background: var(--pure-white);
            border: 1px solid var(--lighter-gray);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.3);
        }
        
        .card-img-top {
            height: 250px;
            object-fit: contain;
            background: linear-gradient(135deg, var(--off-white), var(--pure-white));
            padding: 15px;
            border-bottom: 1px solid var(--lighter-gray);
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-title {
            color: var(--primary-black);
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .badge-type {
            background: var(--dark-gray);
            color: var(--pure-white);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .badge-rarity {
            background: var(--medium-gray);
            color: var(--pure-white);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .stat-badge {
            background: var(--off-white);
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 0.8rem;
            margin-right: 5px;
            display: inline-block;
            color: var(--dark-gray);
            border: 1px solid var(--lighter-gray);
        }
        
        .stat-badge i {
            color: var(--medium-gray);
            margin-right: 3px;
        }
        
        .price {
            color: var(--primary-black);
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .btn-primary {
            background: var(--primary-black);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: var(--pure-white);
        }
        
        .btn-primary:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-danger {
            background: var(--medium-gray);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: var(--pure-white);
        }
        
        .btn-danger:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .container {
            padding: 2rem 1rem;
        }
        
        .header-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            border: 1px solid var(--lighter-gray);
        }
        
        .header-section h1 {
            color: var(--primary-black);
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .header-section p {
            color: var(--medium-gray);
            font-size: 1.1rem;
        }
        
        .btn-add {
            background: var(--primary-black);
            color: var(--pure-white);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            border: 1px solid var(--pure-white);
        }
        
        .btn-add:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
            color: var(--pure-white);
        }
        
        .alert-info {
            background: var(--off-white);
            border: 1px solid var(--medium-gray);
            color: var(--dark-gray);
            border-radius: 10px;
        }
        
        .text-muted {
            color: var(--medium-gray) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-dragon"></i>
                POKEMON CARD INVENTORY
            </a>
            <div class="navbar-nav ms-auto">
                <a class="btn-add" href="create.php">
                    <i class="fas fa-plus-circle"></i> TAMBAH KARTU
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1 class="text-center"><i class="fas fa-pokeball"></i> MY COLLECTION</h1>
            <p class="text-center">Kelola koleksi kartu Pokemon impianmu </p>
        </div>

        <?php if (empty($kartu)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Belum ada kartu Pokemon dalam koleksi. Yuk tambah sekarang!
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($kartu as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <?php if ($item['foto']): ?>
                                <img src="uploads/<?= htmlspecialchars($item['foto']) ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($item['nama_pokemon']) ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x250/cccccc/666666?text=NO+IMAGE" 
                                     class="card-img-top" 
                                     alt="No image">
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title"><?= htmlspecialchars($item['nama_pokemon']) ?></h5>
                                    <span class="badge-rarity">
                                        <i class="fas fa-star"></i> <?= htmlspecialchars($item['kelangkaan']) ?>
                                    </span>
                                </div>
                                
                                <p class="text-muted mb-2">
                                    <i class="fas fa-qrcode"></i> Kode: <?= htmlspecialchars($item['kode_kartu']) ?>
                                </p>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="badge-type">
                                        <i class="fas fa-bolt"></i> <?= htmlspecialchars($item['tipe']) ?>
                                    </span>
                                    <span class="price">
                                        <i class="fas fa-tag"></i> Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                    </span>
                                </div>
                                
                                <div class="mb-3">
                                    <span class="stat-badge">
                                        <i class="fas fa-heart"></i> HP: <?= htmlspecialchars($item['hp']) ?>
                                    </span>
                                    <span class="stat-badge">
                                        <i class="fas fa-fist-raised"></i> ATK: <?= htmlspecialchars($item['attack']) ?>
                                    </span>
                                    <span class="stat-badge">
                                        <i class="fas fa-calendar"></i> <?= htmlspecialchars(date('d/m/Y', strtotime($item['tanggal_dapat']))) ?>
                                    </span>
                                </div>
                                
                                <?php if ($item['keterangan']): ?>
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-align-left"></i> <?= htmlspecialchars(substr($item['keterangan'], 0, 50)) ?>...
                                    </p>
                                <?php endif; ?>
                                
                                <div class="d-flex justify-content-between mt-auto">
                                    <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> EDIT
                                    </a>
                                    <a href="delete.php?id=<?= $item['id'] ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Hapus kartu <?= htmlspecialchars($item['nama_pokemon']) ?>?')">
                                        <i class="fas fa-trash"></i> HAPUS
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>