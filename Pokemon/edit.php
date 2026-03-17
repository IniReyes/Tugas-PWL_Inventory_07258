<?php
// edit.php - Mengedit data kartu Pokemon
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM kartu_pokemon WHERE id = :id");
$stmt->execute([':id' => $id]);
$kartu = $stmt->fetch();

if (!$kartu) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Validasi input
    if (empty($_POST['nama_pokemon'])) {
        $errors[] = "Nama Pokemon tidak boleh kosong.";
    } elseif (preg_match('/[0-9]/', $_POST['nama_pokemon'])) {
        $errors[] = "Nama Pokemon tidak boleh mengandung angka.";
    }

    if (empty($_POST['kode_kartu'])) {
        $errors[] = "Kode kartu tidak boleh kosong.";
    } else {
        // Cek apakah kode kartu sudah ada (kecuali untuk kartu yang sedang diedit)
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM kartu_pokemon WHERE kode_kartu = :kode_kartu AND id != :id");
        $stmt_check->execute([':kode_kartu' => $_POST['kode_kartu'], ':id' => $id]);
        if ($stmt_check->fetchColumn() > 0) {
            $errors[] = "Kode kartu sudah terdaftar.";
        }
    }

    if (empty($_POST['tipe'])) {
        $errors[] = "Tipe Pokemon harus dipilih.";
    }

    if (empty($_POST['kelangkaan'])) {
        $errors[] = "Kelangkaan harus dipilih.";
    }

    if (empty($_POST['hp']) || !is_numeric($_POST['hp'])) {
        $errors[] = "HP harus berupa angka.";
    }

    if (empty($_POST['attack']) || !is_numeric($_POST['attack'])) {
        $errors[] = "Attack harus berupa angka.";
    }

    if (empty($_POST['harga']) || !is_numeric($_POST['harga'])) {
        $errors[] = "Harga harus berupa angka.";
    }

    if (empty($_POST['tanggal_dapat'])) {
        $errors[] = "Tanggal dapat tidak boleh kosong.";
    }

    if (empty($errors)) {
        $sql = "UPDATE kartu_pokemon SET 
                kode_kartu = :kode_kartu,
                nama_pokemon = :nama_pokemon,
                tipe = :tipe,
                kelangkaan = :kelangkaan,
                hp = :hp,
                attack = :attack,
                harga = :harga,
                tanggal_dapat = :tanggal_dapat,
                keterangan = :keterangan
                WHERE id = :id";
        
        $params = [
            ':kode_kartu' => $_POST['kode_kartu'],
            ':nama_pokemon' => $_POST['nama_pokemon'],
            ':tipe' => $_POST['tipe'],
            ':kelangkaan' => $_POST['kelangkaan'],
            ':hp' => $_POST['hp'],
            ':attack' => $_POST['attack'],
            ':harga' => $_POST['harga'],
            ':tanggal_dapat' => $_POST['tanggal_dapat'],
            ':keterangan' => $_POST['keterangan'],
            ':id' => $id
        ];
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $foto_name = uploadFoto($_FILES['foto']);
            if ($foto_name) {
                $sql = "UPDATE kartu_pokemon SET 
                        kode_kartu = :kode_kartu,
                        nama_pokemon = :nama_pokemon,
                        tipe = :tipe,
                        kelangkaan = :kelangkaan,
                        hp = :hp,
                        attack = :attack,
                        harga = :harga,
                        tanggal_dapat = :tanggal_dapat,
                        keterangan = :keterangan,
                        foto = :foto
                        WHERE id = :id";
                $params[':foto'] = $foto_name;
                
                if ($kartu['foto'] && file_exists("uploads/" . $kartu['foto'])) {
                    unlink("uploads/" . $kartu['foto']);
                }
            }
        }
        
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            header("Location: index.php");
            exit();
        } else {
            $errors[] = "Gagal mengupdate data.";
        }
    }
    $error = implode("<br>", $errors);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kartu Pokemon</title>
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
        
        .form-container {
            background: var(--pure-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin: 2rem auto;
            border: 1px solid var(--lighter-gray);
        }
        
        .form-title {
            color: var(--primary-black);
            font-weight: bold;
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: 1px;
        }
        
        .form-label {
            color: var(--dark-gray);
            font-weight: 500;
        }
        
        .form-control, .form-select {
            border: 2px solid var(--lighter-gray);
            border-radius: 10px;
            padding: 0.75rem;
            transition: all 0.3s ease;
            color: var(--dark-gray);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-black);
            box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1);
            outline: none;
        }
        
        .btn-submit {
            background: var(--primary-black);
            color: var(--pure-white);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            letter-spacing: 1px;
        }
        
        .btn-submit:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-back {
            background: var(--medium-gray);
            color: var(--pure-white);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            letter-spacing: 1px;
        }
        
        .btn-back:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            color: var(--pure-white);
        }
        
        .current-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            margin: 10px 0;
            border: 2px solid var(--lighter-gray);
            padding: 5px;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 10px;
            display: none;
            border: 2px solid var(--lighter-gray);
            padding: 5px;
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 1rem;
            background: var(--off-white);
            border: 1px solid var(--medium-gray);
            color: var(--dark-gray);
        }
        
        hr {
            border-color: var(--lighter-gray);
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
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <h2 class="form-title">
                        <i class="fas fa-edit"></i>
                        EDIT KARTU
                    </h2>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-qrcode"></i> KODE KARTU *
                                </label>
                                <input type="text" class="form-control" name="kode_kartu" required 
                                       value="<?= htmlspecialchars($kartu['kode_kartu']) ?>" maxlength="50">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-paw"></i> NAMA POKEMON *
                                </label>
                                <input type="text" class="form-control" name="nama_pokemon" required 
                                       value="<?= htmlspecialchars($kartu['nama_pokemon']) ?>" maxlength="100"
                                       pattern="^[^0-9]*$" title="Nama Pokemon tidak boleh mengandung angka.">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-bolt"></i> TIPE *
                                </label>
                                <select class="form-select" name="tipe" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="Electric" <?= $kartu['tipe'] == 'Electric' ? 'selected' : '' ?>>⚡ Electric</option>
                                    <option value="Fire" <?= $kartu['tipe'] == 'Fire' ? 'selected' : '' ?>>🔥 Fire</option>
                                    <option value="Water" <?= $kartu['tipe'] == 'Water' ? 'selected' : '' ?>>💧 Water</option>
                                    <option value="Grass" <?= $kartu['tipe'] == 'Grass' ? 'selected' : '' ?>>🌿 Grass</option>
                                    <option value="Psychic" <?= $kartu['tipe'] == 'Psychic' ? 'selected' : '' ?>>🔮 Psychic</option>
                                    <option value="Fighting" <?= $kartu['tipe'] == 'Fighting' ? 'selected' : '' ?>>👊 Fighting</option>
                                    <option value="Dark" <?= $kartu['tipe'] == 'Dark' ? 'selected' : '' ?>>🌑 Dark</option>
                                    <option value="Dragon" <?= $kartu['tipe'] == 'Dragon' ? 'selected' : '' ?>>🐉 Dragon</option>
                                    <option value="Normal" <?= $kartu['tipe'] == 'Normal' ? 'selected' : '' ?>>⬜ Normal</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-star"></i> KELANGKAAN *
                                </label>
                                <select class="form-select" name="kelangkaan" required>
                                    <option value="">Pilih Kelangkaan</option>
                                    <option value="Common" <?= $kartu['kelangkaan'] == 'Common' ? 'selected' : '' ?>>Common ⭐</option>
                                    <option value="Uncommon" <?= $kartu['kelangkaan'] == 'Uncommon' ? 'selected' : '' ?>>Uncommon ⭐⭐</option>
                                    <option value="Rare" <?= $kartu['kelangkaan'] == 'Rare' ? 'selected' : '' ?>>Rare ⭐⭐⭐</option>
                                    <option value="Ultra Rare" <?= $kartu['kelangkaan'] == 'Ultra Rare' ? 'selected' : '' ?>>Ultra Rare ⭐⭐⭐⭐</option>
                                    <option value="Legendary" <?= $kartu['kelangkaan'] == 'Legendary' ? 'selected' : '' ?>>Legendary ⭐⭐⭐⭐⭐</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-heart"></i> HP *
                                </label>
                                <input type="number" class="form-control" name="hp" required 
                                       min="1" max="999" value="<?= $kartu['hp'] ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-fist-raised"></i> ATTACK *
                                </label>
                                <input type="number" class="form-control" name="attack" required 
                                       min="1" max="999" value="<?= $kartu['attack'] ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-tag"></i> HARGA *
                                </label>
                                <input type="number" class="form-control" name="harga" required 
                                       min="0" step="0.01" value="<?= $kartu['harga'] ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i> TANGGAL DAPAT *
                                </label>
                                <input type="date" class="form-control" name="tanggal_dapat" required 
                                       value="<?= $kartu['tanggal_dapat'] ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> KETERANGAN
                            </label>
                            <textarea class="form-control" name="keterangan" rows="3"><?= htmlspecialchars($kartu['keterangan']) ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-camera"></i> FOTO SAAT INI
                            </label>
                            <?php if ($kartu['foto']): ?>
                                <div>
                                    <img src="uploads/<?= htmlspecialchars($kartu['foto']) ?>" 
                                         class="current-image" alt="Current photo">
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Belum ada foto</p>
                            <?php endif; ?>
                            
                            <label class="form-label mt-2">
                                <i class="fas fa-camera"></i> GANTI FOTO (Kosongkan jika tidak ingin mengganti)
                            </label>
                            <input type="file" class="form-control" name="foto" id="foto" accept="image/*" 
                                   onchange="previewImage(this)">
                            <img id="preview" class="preview-image" alt="Preview">
                        </div>
                        
                        <hr>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 mb-2">
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-save"></i> UPDATE
                                </button>
                            </div>
                            <div class="col-md-6 mb-2">
                                <a href="index.php" class="btn-back">
                                    <i class="fas fa-arrow-left"></i> KEMBALI
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>