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
}