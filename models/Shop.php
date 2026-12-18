<?php
namespace App\Models;

use App\Models\CRUD;

class Shop extends CRUD{

  protected $table = 'shops';
  protected $primaryKey = 'id';

  protected $fillable = [
      'owner_id',
      'city_id',
      'name',
      'description',
      'address',
      'postal_code',
      'latitude',
      'longitude',
      'is_active'
  ];

  public function registerShop(array $data){

    try{

      $this->beginTransaction();

      $shopId = $this->insert($data);

      if(!$shopId){
        $this->rollBack();
        return false;
      }

      for($i = 1; $i <= 3; $i++){

        $image = $data['image'.$i.'_url'];

        if(!empty($image)){

          $sql = "INSERT INTO shop_images
                  (shop_id, image_url, position)
                  VALUES (:shop_id, :image_url, :position)";

          $stmt = $this->prepare($sql);

          $stmt->bindValue(':shop_id', $shopId);
          $stmt->bindValue(':image_url', $image);
          $stmt->bindValue(':position', $i);

          if(!$stmt->execute()){
            $this->rollBack();
            return false;
          }
        }
      }

      $this->commit();
      return $shopId;

    }catch(\PDOException $e){

      if($this->inTransaction()){
        $this->rollBack();
      }

      return false;
    }
  }

  public function selectOwned($ownerId){

    $sql = "SELECT shops.*, cities.name AS city_name,
                   shop_images.image_url
            FROM shops
            INNER JOIN cities ON shops.city_id = cities.id
            LEFT JOIN shop_images ON shops.id = shop_images.shop_id
              AND shop_images.position = 1
            WHERE shops.owner_id = :owner_id
              AND shops.is_active = 1
            ORDER BY shops.name ASC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':owner_id', $ownerId);
    $stmt->execute();

    return $stmt->fetchAll();
  }

  public function selectImages($shopId){

    $sql = "SELECT * FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position ASC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->execute();

    return $stmt->fetchAll();
  }

  public function updateShop(array $data, $id){

    try{

      $this->beginTransaction();

      if(!$this->update($data, $id)){
          $this->rollBack();
          return false;
      }

      for($i = 1; $i <= 3; $i++){

      $image = $data['image'.$i.'_url'];

      $delete = $i > 1 && !empty($data['delete_image'.$i]);

      if(!empty($image) || $delete){

          // Suppression de l'ancienne référence

          $sql = "DELETE FROM shop_images
                  WHERE shop_id = :shop_id
                  AND position = :position";

          $stmt = $this->prepare($sql);
          $stmt->bindValue(':shop_id', $id);
          $stmt->bindValue(':position', $i);
          $stmt->execute();
          }

          if(!empty($image)){

          // Enregistrement de la nouvelle image

          $sql = "INSERT INTO shop_images
                  (shop_id, image_url, position)
                  VALUES (:shop_id, :image_url, :position)";

          $stmt = $this->prepare($sql);
          $stmt->bindValue(':shop_id', $id);
          $stmt->bindValue(':image_url', $image);
          $stmt->bindValue(':position', $i);

          if(!$stmt->execute()){
              $this->rollBack();
              return false;
          }
        }
      }

      $this->commit();
      return true;

    }catch(\PDOException $e){

      if($this->inTransaction()){
        $this->rollBack();
      }

      return false;
    }
  }

  public function deactivateShop($id){

    try{

      $this->beginTransaction();

      // Désactivation de la crèmerie

      if(!$this->update(['is_active' => 0], $id)){
          $this->rollBack();
          return false;
      }

      // Désactivation des produits

      $sql = "UPDATE products SET is_active = 0
              WHERE shop_id = :shop_id";

      $stmt = $this->prepare($sql);
      $stmt->bindValue(':shop_id', $id);

      if(!$stmt->execute()){
          $this->rollBack();
          return false;
      }

      $this->commit();
      return true;

    }catch(\PDOException $e){

      if($this->inTransaction()){
        $this->rollBack();
      }

      return false;
    }
  }

  public function selectActive(){

    $sql = "SELECT shops.*, cities.name AS city_name,
                   provinces.name AS province_name,
                   shop_images.image_url
            FROM shops
            INNER JOIN cities ON shops.city_id = cities.id
            INNER JOIN provinces ON cities.province_id = provinces.id
            LEFT JOIN shop_images ON shops.id = shop_images.shop_id
                AND shop_images.position = 1
            WHERE shops.is_active = 1
            ORDER BY shops.name ASC";

    $stmt = $this->query($sql);

    return $stmt->fetchAll();
  }

  public function search(array $filters):array{

    $sql = "SELECT shops.id, shops.name, shops.address, shops.description,
                   cities.name AS city_name,
                   provinces.name AS province_name,
                   shop_images.image_url
            FROM shops
            INNER JOIN cities ON shops.city_id = cities.id
            INNER JOIN provinces ON cities.province_id = provinces.id
            LEFT JOIN shop_images ON shops.id = shop_images.shop_id
              AND shop_images.position = 1
            WHERE shops.is_active = 1";

    $params = [];

    // b) filtres

    // Recherche par nom
    if(!empty($filters['search'])){
      $sql .= " AND shops.name LIKE :search";
      $params[':search'] = '%' . $filters['search'] . '%';
    }

    // Filtre par province
    if(!empty($filters['province_id'])){
      $sql .= " AND provinces.id = :province_id";
      $params[':province_id'] = $filters['province_id'];
    }

    // Filtre par ville
    if(!empty($filters['city_id'])){
      $sql .= " AND cities.id = :city_id";
      $params[':city_id'] = $filters['city_id'];
    }

    // Tri : seulement les choix autorisés
    $sorts = [
      'name' => 'shops.name ASC',
      'date' => 'shops.created_at DESC'
    ];

    $sort = $filters['sort'] ?? 'name';
    $sql .= " ORDER BY " . ($sorts[$sort] ?? $sorts['name']);

    // c) exécution
    $stmt = $this->prepare($sql);
    $stmt->execute($params);
       return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }
}