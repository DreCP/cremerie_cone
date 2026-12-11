<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Auth;

class CartController{

  public function add(array $data){

    Auth::session();

    // Vérification des privilèges

    if($_SESSION['user_privilege'] != 'client' &&
        $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    // Vérification du produit

    if(!isset($data['product_id']) ||
        !is_string($data['product_id']) ||
        !ctype_digit($data['product_id'])){

        return View::redirect('');
    }

    $product = new Product;
    $currentProduct = $product->selectId($data['product_id']);

    if(!$currentProduct || $currentProduct['is_active'] == 0){
        return View::redirect('');
    }

    // Vérification de la crèmerie

    $shop = new Shop;
    $currentShop = $shop->selectId($currentProduct['shop_id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    // Empêcher un propriétaire d'acheter ses propres produits

    if($currentShop['owner_id'] == $_SESSION['user_id']){
        return View::redirect('');
    }

    // Ajout du produit au panier

    $userId = $_SESSION['user_id'];
    $id = $currentProduct['id'];

    if(!isset($_SESSION['cart'][$userId][$id])){

      $_SESSION['cart'][$userId][$id] = 1;

    }else{

      $_SESSION['cart'][$userId][$id]++;
    }

    return View::redirect('cart');
  }

  public function index(){

    Auth::session();

    if($_SESSION['user_privilege'] != 'client' &&
       $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    $userId = $_SESSION['user_id'];
    $cart = $_SESSION['cart'][$userId] ?? [];

    $product = new Product;
    $shop = new Shop;

    $groups = [];
    $total = 0;

    foreach($cart as $id => $quantity){

      $currentProduct = $product->selectId($id);

      // Vérification du produit

      if(!$currentProduct || $currentProduct['is_active'] == 0){

        unset($_SESSION['cart'][$userId][$id]);
        continue;
      }

      // Vérification de la crèmerie

      $currentShop = $shop->selectId($currentProduct['shop_id']);

      if(!$currentShop || $currentShop['is_active'] == 0 ||
          $currentShop['owner_id'] == $userId){

          unset($_SESSION['cart'][$userId][$id]);
          continue;
      }

      $shopId = $currentShop['id'];

      // Regroupement des produits par crèmerie

      if(!isset($groups[$shopId])){

        $groups[$shopId] = [
            'shop' => $currentShop,
            'items' => [],
            'subtotal' => 0
        ];
      }

      // Calcul du sous-total du produit

      $currentProduct['quantity'] = $quantity;
      $currentProduct['subtotal'] = $currentProduct['price'] * $quantity;

      $groups[$shopId]['items'][] = $currentProduct;

      $groups[$shopId]['subtotal'] += $currentProduct['subtotal'];

      $total += $currentProduct['subtotal'];
    }

    return View::render('cart/index', [
        'groups' => $groups,
        'total' => $total
    ]);
  }

  public function update(array $data){

    Auth::session();

    if($_SESSION['user_privilege'] != 'client' &&
       $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    $userId = $_SESSION['user_id'];

    if(!isset($data['product_id'], $data['quantity']) ||
       !is_string($data['product_id']) ||
       !is_string($data['quantity']) ||
       !ctype_digit($data['product_id']) ||
       !ctype_digit($data['quantity'])){

        return View::redirect('cart');
    }

    $id = $data['product_id'];
    $quantity = (int)$data['quantity'];

    if(isset($_SESSION['cart'][$userId][$id]) &&
       $quantity >= 1 && $quantity <= 99){

        $_SESSION['cart'][$userId][$id] = $quantity;
    }

    return View::redirect('cart');
  }

  public function delete(array $data){

    Auth::session();

    if($_SESSION['user_privilege'] != 'client' &&
       $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    $userId = $_SESSION['user_id'];

    if(isset($data['product_id']) &&
       is_string($data['product_id']) &&
       ctype_digit($data['product_id'])){

        $id = $data['product_id'];

        unset($_SESSION['cart'][$userId][$id]);
    }

    return View::redirect('cart');
}
}