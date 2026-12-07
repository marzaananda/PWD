<?php
class Connection
{
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $password = '';
    private $dbName = 'pertemuan9';
    private $port = 3306;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->dbName,
            $this->port
        );

        if ($this->conn->connect_error) {
            die('Koneksi database gagal: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function getConection()
    {
        return $this->conn;
    }
}
