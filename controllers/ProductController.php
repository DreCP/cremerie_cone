<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ProductController{

  public function create($data = []){

    Auth::session();

    if(!isset($data['id']) || !is_scalar($data['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($data['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    if($_SESSION['user_privilege'] != 'proprietaire' ||
        $currentShop['owner_id'] != $_SESSION['user_id']){

        return View::redirect('');
    }

    return View::render('product/create', [
        'shop' => $currentShop
    ]);
  }

  public function store(array $data, $get = []){

    Auth::session();

    if(!isset($get['id']) || !is_scalar($get['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($get['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    if($_SESSION['user_privilege'] != 'proprietaire' ||
        $currentShop['owner_id'] != $_SESSION['user_id']){

        return View::redirect('');
    }

    // Récupération des données

    $name = '';
    $price = '';

    if(isset($data['name']) && is_string($data['name'])){
        $name = trim($data['name']);
    }

    if(isset($data['price']) && is_string($data['price'])){
        $price = trim($data['price']);
    }

    $price = str_replace(',', '.', $price);

    $data = [
        'name' => $name,
        'price' => $price
    ];

    // Validation

    $val = new Validator;

    $val->field('name', $data['name'], 'Nom')
        ->required()->min(2)->max(150);

    $errors = $val->getErrors() ?? [];

    if(!preg_match('/^[0-9]{1,6}(\.[0-9]{1,2})?$/', $data['price'])){

        $errors['price'] = 'Veuillez saisir un prix valide.';
    }

    // Enregistrement du produit

    if(empty($errors)){

      $data['shop_id'] = $currentShop['id'];
      $data['is_active'] = 1;

      $product = new Product;

      if($product->insert($data)){
          return View::redirect('shops/show?id='.$currentShop['id']);
      }else{
          $errors['message'] = 'Impossible d’ajouter le produit.';
      }
    }

    return View::render('product/create', [
        'shop' => $currentShop,
        'product' => $data,
        'errors' => $errors
    ]);
  }

  public function delete(array $data, $get = []){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire'){
        return View::redirect('');
    }

    if(!isset($get['id']) || !is_scalar($get['id'])){
        return View::redirect('');
    }

    $product = new Product;
    $currentProduct = $product->selectId($get['id']);

    if(!$currentProduct || $currentProduct['is_active'] == 0){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($currentProduct['shop_id']);

    // Vérification du propriétaire

    if(!$currentShop ||
       $currentShop['is_active'] == 0 ||
       $currentShop['owner_id'] != $_SESSION['user_id']){

        return View::redirect('');
    }

    // Désactivation du produit

    if($product->update(['is_active' => 0], $currentProduct['id'])){

        return View::redirect('shops/show?id='.$currentShop['id']);
    }

    $shopController = new ShopController;

    return $shopController->show(
        ['id' => $currentShop['id']],
        'Impossible de supprimer le produit.'
    );
  }
}