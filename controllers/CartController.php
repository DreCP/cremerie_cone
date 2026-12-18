<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\Shop;
use App\Providers\View;
use App\Providers\Auth;
use App\Models\Order;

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

        // Réponse JSON pour l'ajout asynchrone

        if(isset($data['ajax']) && $data['ajax'] === '1'){

        header('Content-Type: application/json');

        echo json_encode([
            'success' => true,
            'cartCount' => array_sum($_SESSION['cart'][$userId])
        ]);

        return;
        }

        return View::redirect('cart');
    }

    public function index(){

        Auth::session();

        if($_SESSION['user_privilege'] != 'client' &&
        $_SESSION['user_privilege'] != 'proprietaire'){

            return View::redirect('');
        }

        $groups = $this->getCartGroups($_SESSION['user_id']);
        $total = 0;

        foreach($groups as $group){
            $total += $group['subtotal'];
        }

        $message = $_SESSION['cart_message'] ?? '';
        unset($_SESSION['cart_message']);

        return View::render('cart/index', [
            'groups' => $groups,
            'total' => $total,
            'message' => $message
        ]);
    }

    private function getCartGroups($userId){

        $cart = $_SESSION['cart'][$userId] ?? [];

        $product = new Product;
        $shop = new Shop;

        $groups = [];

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

            $currentProduct['quantity'] = $quantity;
            $currentProduct['subtotal'] = $currentProduct['price'] * $quantity;

            $groups[$shopId]['items'][] = $currentProduct;

            $groups[$shopId]['subtotal'] += $currentProduct['subtotal'];
        }

        return $groups;
    }

    public function confirm(array $data){

        Auth::session();

        if($_SESSION['user_privilege'] != 'client' &&
            $_SESSION['user_privilege'] != 'proprietaire'){

            return View::redirect('');
        }

        $userId = $_SESSION['user_id'];
        $cart = $_SESSION['cart'][$userId] ?? [];

        $groups = $this->getCartGroups($userId);

        // Vérification du panier

        if(empty($groups)){
            return View::redirect('cart');
        }

        if($cart != $_SESSION['cart'][$userId]){

            $_SESSION['cart_message'] =
                "Certains produits ne sont plus disponibles. Vérifiez votre panier.";

            return View::redirect('cart');
        }

        // Enregistrement des commandes

        $order = new Order;

        $orderNumbers = $order->registerOrders($userId, $groups);

        if($orderNumbers){

            $_SESSION['order_confirmation'][$userId] = $orderNumbers;

            unset($_SESSION['cart'][$userId]);

            return View::redirect('cart/confirmation');
        }

        $_SESSION['cart_message'] =
            "Impossible de confirmer vos commandes.";

        return View::redirect('cart');
    }

    /*
    * Affiche la confirmation des commandes.
    */
    public function confirmation(){

        Auth::session();

        $userId = $_SESSION['user_id'];

        if(empty($_SESSION['order_confirmation'][$userId])){
        return View::redirect('account/orders');
        }

        $orders = $_SESSION['order_confirmation'][$userId];

        unset($_SESSION['order_confirmation'][$userId]);

        return View::render('cart/confirmation', [
        'orders' => $orders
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