<?php
namespace App\Controllers;

use App\Models\Shop;
use App\Providers\View;

class HomeController{

    public function index(){

        $shop = new Shop;
        $shops = $shop->selectActive();

        return View::render('home', [
            'shops' => $shops
        ]);
    }
}