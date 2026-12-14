<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Buku - Perpustakaan</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .header p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .tambah {
            display: inline-block;
            background-color: #333;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 10px;
        }

        .tambah:hover {
            background-color: #555;
        }

        .table-container {
            background-color: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background-color: #f0f0f0;
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        td {
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .judul {
            text-align: left;
            font-weight: 600;
        }

        .aksi {
            white-space: nowrap;
        }

        button {
            padding: 7px 11px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }

        .edit {
            background-color: #eee;
            color: #333;
        }

        .edit:hover {
            background-color: #ddd;
        }

        .hapus {
            background-color: #fce8e8;
            color: #c0392b;
        }

        .hapus:hover {
            background-color: #f5d5d5;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Data Buku Perpustakaan</h1>

            <p>
                Kelola koleksi buku perpustakaan di sini.
                Tambahkan buku baru, ubah informasi buku,
                atau hapus buku yang sudah tidak tersedia.
            </p>

            <a href="./auth/form.php" class="tambah">+ Tambah Buku</a>
        </div>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Edisi</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    require_once "model/Buku.php";

                    $buku = new Buku();
                    $datas = $buku->getAll();

                    $i = 1;

                    foreach ($datas as $data) {
                    ?>

                        <tr>
                            <td><?= $i++ ?></td>

                            <td class="judul">
                                <?= htmlspecialchars($data['judul']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['penulis']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['penerbit']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['edisi']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['stok']) ?>
                            </td>

                            <td class="aksi">

                                <a href="edit.php?id=<?= $data['id_buku'] ?>">
                                    <button type="button" class="edit">
                                        Edit
                                    </button>
                                </a>

                                <form
                                    action="hapus.php"
                                    method="post"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $data['id_buku'] ?>">

                                    <button type="submit" class="hapus">
                                        Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>

                    <?php
                    }
                    ?>

                </tbody>
            </table>

        </div>

    </div>

</body>

</html>
