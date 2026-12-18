<?php
namespace App\Models;

use App\Models\CRUD;

class Favorite extends CRUD{

    protected $table = 'favorites';
    protected $primaryKey = 'user_id';

    // Vérifie si la crèmerie est dans les favoris de l'utilisateur
    public function isFavorite($userId, $shopId):bool{
        $sql = "SELECT 1 FROM favorites
                WHERE user_id = :user_id AND shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':shop_id', $shopId);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    // Ajoute un favori (INSERT IGNORE : aucune erreur s'il existe déjà)
    public function add($userId, $shopId):bool{
        $sql = "INSERT IGNORE INTO favorites (user_id, shop_id)
                VALUES (:user_id, :shop_id)";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':shop_id', $shopId);
        return $stmt->execute();
    }

    // Retire un favori
    public function remove($userId, $shopId):bool{
        $sql = "DELETE FROM favorites
                WHERE user_id = :user_id AND shop_id = :shop_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':shop_id', $shopId);
        return $stmt->execute();
    }

    // Liste des crèmeries actives mises en favori par l'utilisateur
    public function selectByUser($userId):array{
        $sql = "SELECT shops.*, cities.name AS city_name,
                       shop_images.image_url
                FROM favorites
                INNER JOIN shops ON favorites.shop_id = shops.id
                INNER JOIN cities ON shops.city_id = cities.id
                LEFT JOIN shop_images ON shops.id = shop_images.shop_id
                  AND shop_images.position = 1
                WHERE favorites.user_id = :user_id
                  AND shops.is_active = 1
                ORDER BY shops.name ASC";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Identifiants des crèmeries mises en favori par l'utilisateur
    public function selectShopIdsByUser($userId):array{
        $sql = "SELECT shop_id FROM favorites WHERE user_id = :user_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }
}
