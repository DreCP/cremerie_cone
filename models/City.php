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
    
    // Villes qui ont au moins une crèmerie active
    public function selectWithShops():array{
        $sql = "SELECT DISTINCT cities.id, cities.name
                FROM cities
                INNER JOIN shops ON shops.city_id = cities.id
                WHERE shops.is_active = 1
                ORDER BY cities.name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
