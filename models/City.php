<?php
namespace App\Models;

use App\Models\CRUD;

class City extends CRUD{

    protected $table = 'cities';
    protected $primaryKey = 'id';

    // Identifiants des villes d'une province
    public function selectIdsByProvince(int $provinceId):array{
        $sql = "SELECT id FROM cities WHERE province_id = :province_id ORDER BY name";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':province_id', $provinceId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}
