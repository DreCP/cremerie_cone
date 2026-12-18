<?php

namespace App\Controllers;

use App\Models\Review;
use App\Models\Shop;
use App\Providers\Auth;
use App\Providers\View;

class ReviewController{

  /**
   * Valide et enregistre l'avis de l'utilisateur connecté.
   */
  public function store(array $data){

    Auth::session();

    if($_SESSION['user_privilege'] != 'client' &&
        $_SESSION['user_privilege'] != 'proprietaire'){

        return View::redirect('');
    }

    if(!isset($data['shop_id']) ||
        !is_string($data['shop_id']) ||
        !ctype_digit($data['shop_id'])){

        return View::redirect('');
    }

    $shopId = $data['shop_id'];
    $userId = $_SESSION['user_id'];

    $shop = new Shop;
    $currentShop = $shop->selectId($shopId);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    $rating = $data['rating'] ?? '';
    $comment = $data['comment'] ?? '';

    $review = new Review;
    $error = '';

    if($currentShop['owner_id'] == $userId){

      $error = "Vous ne pouvez pas évaluer votre propre crèmerie.";

    }elseif($review->hasReviewed($userId, $shopId)){

      $error = "Vous avez déjà publié un avis.";

    }elseif(!is_string($rating) ||
            !ctype_digit($rating) ||
            $rating < 1 || $rating > 5){

      $error = "La note doit être comprise entre 1 et 5.";

    }elseif(!is_string($comment) ||
            trim($comment) == '' ||
            mb_strlen($comment) > 500){

      $error = "Le commentaire doit contenir entre 1 et 500 caractères.";

    }else{

      try{

        if(!$review->add($userId, $shopId, $rating, trim($comment))){
          $error = "Impossible de publier votre avis.";
        }

      }catch(\PDOException $e){

        $error = "Impossible de publier votre avis.";
      }
    }

    if($error){
        $_SESSION['review_error'] = $error;
    }

    return View::redirect('shops/show?id='.$shopId);
  }

  /**
   * Supprime l'avis de l'utilisateur connecté.
   */
  public function delete(array $data){

    Auth::session();

    if(!isset($data['shop_id']) ||
      !is_string($data['shop_id']) ||
      !ctype_digit($data['shop_id'])){

        return View::redirect('');
    }

    $shopId = $data['shop_id'];
    $userId = $_SESSION['user_id'];

    $review = new Review;

    try{

      if(!$review->remove($userId, $shopId)){
          $_SESSION['review_error'] = "Impossible de supprimer votre avis.";
      }

    }catch(\PDOException $e){

      $_SESSION['review_error'] = "Impossible de supprimer votre avis.";
    }

    return View::redirect('shops/show?id='.$shopId);
  }
}