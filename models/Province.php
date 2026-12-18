<?php
namespace App\Models;

use App\Models\CRUD;

class Province extends CRUD{

    protected $table = 'provinces';
    protected $primaryKey = 'id';

    // Provinces qui ont au moins une crèmerie active
    public function selectWithShops():array{
        $sql = "SELECT DISTINCT provinces.id, provinces.name
                FROM provinces
                INNER JOIN cities ON cities.province_id = provinces.id
                INNER JOIN shops ON shops.city_id = cities.id
                WHERE shops.is_active = 1
                ORDER BY provinces.name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}