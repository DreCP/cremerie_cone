<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;
use App\Models\Province;
use App\Models\City;

class HomeController{

        public function index($data = []){

        // Critères par défaut
        $filters = [
            'search'      => '',
            'province_id' => '',
            'city_id'     => '',
            'sort'        => 'name'
        ];

        // On garde seulement les critères attendus, s'ils viennent de l'URL
        foreach($filters as $key => $default){
            if(isset($data[$key]) && is_string($data[$key])){
                $filters[$key] = trim($data[$key]);
            }
        }

        // Les résultats de la recherche
        $shop = new Shop;
        $shops = $shop->search($filters);

        // Pour remplir les listes déroulantes
        $province = new Province;
        $provinces = $province->select('name');

        $city = new City;
        $cities = $city->select('name');

        return View::render('home', [
            'shops'     => $shops,
            'provinces' => $provinces,
            'cities'    => $cities,
            'filters'   => $filters
        ]);
    }
}