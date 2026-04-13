<?php
class Database {
    private $host='localhost', $db_name='ferreteria_db', $username='root', $password='', $conn;
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) { die(json_encode(['error'=>'Conexión fallida: '.$e->getMessage()])); }
        return $this->conn;
    }
}
