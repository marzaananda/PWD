<?php
require_once __DIR__ . '/model/Buku.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $buku = new Buku();
    if ($buku->hapus($id)) {
        header('Location: index.php?pesan=hapus');
        exit;
    }
}

header('Location: index.php');
exit;
