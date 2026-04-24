<?php
class Kategori {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        return $this->db
            ->query("SELECT * FROM kategori")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}