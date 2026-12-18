<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;
use App\Models\Province;
use App\Models\City;
use App\Models\Favorite;

class HomeController{

    // GET /  →  page d'accueil avec la liste des crèmeries
    public function index($data = []){
        $filters = $this->readFilters($data);

        $shop = new Shop;
        $shops = $shop->search($filters);

        $province = new Province;
        $provinces = $province->selectWithShops();

        $city = new City;
        $cities = $city->selectWithShops();

        $favoriteIds = $this->favoriteIds();

        return View::render('home', [
            'shops'       => $shops,
            'provinces'   => $provinces,
            'cities'      => $cities,
            'filters'     => $filters,
            'favoriteIds' => $favoriteIds
        ]);
    }

    // GET /api/shops?search=...  →  { "shops": [...], "can_favorite": true }
    public function search($data = []){
        header('Content-Type: application/json');

        $filters = $this->readFilters($data);

        $shop = new Shop;
        $shops = $shop->search($filters);

        $favoriteIds = $this->favoriteIds();

        foreach($shops as &$currentShop){
            $currentShop['is_favorite'] = in_array((int)$currentShop['id'], $favoriteIds);
        }
        unset($currentShop);

        echo json_encode([
            'shops'        => $shops,
            'can_favorite' => $this->currentUserId() !== null
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Garde seulement les critères attendus, avec leur valeur par défaut
    private function readFilters(array $data):array{
        $filters = [
            'search'      => '',
            'province_id' => '',
            'city_id'     => '',
            'sort'        => 'name'
        ];

        foreach($filters as $key => $default){
            if(isset($data[$key]) && is_string($data[$key])){
                $filters[$key] = trim($data[$key]);
            }
        }

        return $filters;
    }

    // Identifiant de l'utilisateur connecté, ou null pour un visiteur
    private function currentUserId(){
        $fingerPrint = md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);

        if(isset($_SESSION['user_id'], $_SESSION['fingerPrint'])
            && $_SESSION['fingerPrint'] == $fingerPrint){
            return (int)$_SESSION['user_id'];
        }

        return null;
    }

    // Identifiants des crèmeries favorites de l'utilisateur connecté
    private function favoriteIds():array{
        $userId = $this->currentUserId();

        if($userId === null){
            return [];
        }

        $favorite = new Favorite;
        return $favorite->selectShopIdsByUser($userId);
    }
}