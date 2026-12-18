<?php

namespace App\Models;

use App\Models\CRUD;

class Review extends CRUD{

  protected $table = 'reviews';
  protected $primaryKey = 'user_id';

  /**
   * Récupère les avis d'une crèmerie et leurs auteurs.
   */
  public function selectByShop($shopId){

    $sql = "SELECT reviews.*, users.first_name, users.last_name
            FROM reviews
            JOIN users ON reviews.user_id = users.id
            WHERE reviews.shop_id = :shop_id
            ORDER BY reviews.created_at DESC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->execute();

    return $stmt->fetchAll();
  }

  /**
   * Calcule la note moyenne d'une crèmerie.
   */
  public function selectAverage($shopId){

    $sql = "SELECT AVG(rating)
            FROM reviews
            WHERE shop_id = :shop_id";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->execute();

    return (float) $stmt->fetchColumn();
  }

  /**
   * Vérifie si l'utilisateur a déjà publié un avis.
   */
  public function hasReviewed($userId, $shopId){

    $sql = "SELECT 1 FROM reviews
            WHERE user_id = :user_id
            AND shop_id = :shop_id";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':user_id', $userId);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->execute();

    return $stmt->fetch() !== false;
  }

  /**
   * Enregistre un nouvel avis.
   */
  public function add($userId, $shopId, $rating, $comment){

    $sql = "INSERT INTO reviews
            (user_id, shop_id, rating, comment)
            VALUES
            (:user_id, :shop_id, :rating, :comment)";

    $stmt = $this->prepare($sql);

    $stmt->bindValue(':user_id', $userId);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->bindValue(':rating', $rating);
    $stmt->bindValue(':comment', $comment);

    return $stmt->execute();
  }

  /**
   * Supprime l'avis d'un utilisateur pour une crèmerie.
   */
  public function remove($userId, $shopId){

    $sql = "DELETE FROM reviews
            WHERE user_id = :user_id
            AND shop_id = :shop_id";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':user_id', $userId);
    $stmt->bindValue(':shop_id', $shopId);

    return $stmt->execute();
  }
}