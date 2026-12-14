<?php
require_once __DIR__ . '/../config/Connection.php';

class Buku extends Connection
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM buku ORDER BY id_buku DESC";
        return $this->conn->query($sql);
    }

    public function tambah($judul, $penulis, $penerbit, $edisi, $stok)
    {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, edisi, stok)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $judul, $penulis, $penerbit, $edisi, $stok);
        return $stmt->execute();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM buku WHERE id_buku = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $judul, $penulis, $penerbit, $edisi, $stok)
    {
        $sql = "UPDATE buku
                SET judul = ?, penulis = ?, penerbit = ?, edisi = ?, stok = ?
                WHERE id_buku = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssii", $judul, $penulis, $penerbit, $edisi, $stok, $id);
        return $stmt->execute();
    }

    public function hapus($id)
    {
        $sql = "DELETE FROM buku WHERE id_buku = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
