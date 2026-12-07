
<?php
require_once __DIR__ . '/model/Buku.php';

$buku = new Buku();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $edisi = trim($_POST['edisi'] ?? '');
    $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

    if (
        $judul === '' ||
        $penulis === '' ||
        $penerbit === '' ||
        $edisi === '' ||
        $stok === false ||
        $stok === null ||
        $stok < 0
    ) {
        $error = 'Semua kolom wajib diisi dan stok harus berupa angka 0 atau lebih.';
    } else {

        if ($buku->tambah($judul, $penulis, $penerbit, $edisi, $stok)) {
            header('Location: index.php?pesan=tambah');
            exit;
        }

        $error = 'Buku gagal ditambahkan.';
    }
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Buku - Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #888;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .kembali {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .simpan {
            background-color: #333;
            color: white;
        }

        .simpan:hover {
            background-color: #555;
        }

        .kembali {
            background-color: #eee;
            color: #333;
        }

        .kembali:hover {
            background-color: #ddd;
        }

        .error {
            background-color: #fce8e8;
            color: #c0392b;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 18px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Tambah Buku</h1>

        <p class="subtitle">
            Masukkan informasi buku baru untuk menambahkan buku
            ke koleksi perpustakaan.
        </p>

        <?php if ($error): ?>
            <div class="error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">

            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    placeholder="Masukkan judul buku"
                    value="<?= e($_POST['judul'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input
                    type="text"
                    id="penulis"
                    name="penulis"
                    placeholder="Masukkan nama penulis"
                    value="<?= e($_POST['penulis'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input
                    type="text"
                    id="penerbit"
                    name="penerbit"
                    placeholder="Masukkan nama penerbit"
                    value="<?= e($_POST['penerbit'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="edisi">Edisi Buku</label>
                <input
                    type="text"
                    id="edisi"
                    name="edisi"
                    placeholder="Contoh: Edisi 1"
                    value="<?= e($_POST['edisi'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    placeholder="Masukkan jumlah stok buku"
                    min="0"
                    value="<?= e($_POST['stok'] ?? '0') ?>"
                    required>
            </div>

            <div class="button-group">

                <button type="submit" class="simpan">
                    Simpan Buku
                </button>

                <a href="index.php" class="kembali">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</body>
</html>
