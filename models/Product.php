<?php
namespace App\Models;

use App\Models\CRUD;

class Product extends CRUD{

  protected $table = 'products';
  protected $primaryKey = 'id';

  protected $fillable = [
      'shop_id',
      'name',
      'price',
      'is_active'
  ];

  public function selectByShop($shopId){

    $sql = "SELECT * FROM products
            WHERE shop_id = :shop_id
            AND is_active = 1
            ORDER BY name ASC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':shop_id', $shopId);
    $stmt->execute();

    return $stmt->fetchAll();
  }
}