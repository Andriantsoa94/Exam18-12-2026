<?php
namespace app\models;

use PDO;

class HomeModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $st = $this->db->prepare('SELECT * FROM exemple ORDER BY id DESC');
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
