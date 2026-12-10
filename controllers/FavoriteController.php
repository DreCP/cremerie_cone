<?php
namespace App\Controllers;

use App\Models\Favorite;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Auth;

class FavoriteController {

    // Ajouter un favori
    public function store(array $data){

        Auth::session();

        $shopId = $this->validShopId($data);

        if($shopId){
            $favorite = new Favorite;
            $favorite->add($_SESSION['user_id'], $shopId);
            return View::redirect('shops/show?id='.$shopId);
        }

        return View::redirect('');
    }

    // Retirer un favori
    public function delete(array $data){

        Auth::session();

        $shopId = $this->validShopId($data);

        if($shopId){
            $favorite = new Favorite;
            $favorite->remove($_SESSION['user_id'], $shopId);

            // Retour à « Mes favoris » si la demande vient de cette page
            if(isset($data['from']) && $data['from'] == 'favorites'){
                return View::redirect('shops/favorites');
            }

            return View::redirect('shops/show?id='.$shopId);
        }

        return View::redirect('');
    }

    // Page « Mes favoris »
    public function index(){

        Auth::session();

        $favorite = new Favorite;
        $shops = $favorite->selectByUser($_SESSION['user_id']);

        return View::render('shop/favorites', [
            'shops' => $shops
        ]);
    }

    // Vérifie que shop_id est un entier et que la crèmerie existe et est active
    private function validShopId(array $data){

        if(!isset($data['shop_id']) || !ctype_digit((string)$data['shop_id'])){
            return false;
        }

        $shop = new Shop;
        $currentShop = $shop->selectId($data['shop_id']);

        if(!$currentShop || $currentShop['is_active'] == 0){
            return false;
        }

        return (int)$data['shop_id'];
    }
}
