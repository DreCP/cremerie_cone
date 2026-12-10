<?php
namespace App\Controllers;

use App\Models\City;

class CityController {

    // POST /api/cities  { "province_id": 3 }  →  { "city_ids": [1, 4, 9] }
    public function index(){

        header('Content-Type: application/json');

        // Le JS envoie du JSON : $_POST est vide, on lit le corps brut
        $data = json_decode(file_get_contents('php://input'), true);

        if(!isset($data['province_id']) || !ctype_digit((string)$data['province_id'])){
            http_response_code(400);
            echo json_encode(['error' => 'Province invalide.']);
            return;
        }

        $city = new City;
        $ids = $city->selectIdsByProvince((int)$data['province_id']);

        echo json_encode(['city_ids' => array_map('intval', $ids)]);
    }
}
