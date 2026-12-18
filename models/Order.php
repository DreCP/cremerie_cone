<?php
namespace App\Models;

use App\Models\CRUD;

class Order extends CRUD{

  protected $table = 'orders';
  protected $primaryKey = 'id';

  protected $fillable = [
      'user_id',
      'order_number',
      'status'
  ];

  public function registerOrders($userId, array $groups){

    if(empty($groups)){
        return false;
    }

    try{

      $this->beginTransaction();
      $orderNumbers = [];

      foreach($groups as $group){

        // Création d'une commande par crèmerie

        $orderNumber = 'CONE-' . bin2hex(random_bytes(5));

        $orderId = $this->insert([
            'user_id' => $userId,
            'order_number' => $orderNumber,
            'status' => 'payee'
        ]);

        $orderNumbers[] = $orderNumber;

        if(!$orderId){
            $this->rollBack();
            return false;
        }

        // Enregistrement des produits commandés

        if(!$this->registerItems($orderId, $group['items'])){
            $this->rollBack();
            return false;
        }
      }

      $this->commit();
      return $orderNumbers;

    }catch(\PDOException $e){

      if($this->inTransaction()){
          $this->rollBack();
      }

      return false;
    }
  }

  private function registerItems($orderId, array $items){

    $sql = "INSERT INTO order_items
            (order_id, product_id, quantity, unit_price)
            VALUES
            (:order_id, :product_id, :quantity, :unit_price)";

    $stmt = $this->prepare($sql);

    foreach($items as $item){

      $stmt->bindValue(':order_id', $orderId);
      $stmt->bindValue(':product_id', $item['id']);
      $stmt->bindValue(':quantity', $item['quantity']);
      $stmt->bindValue(':unit_price', $item['price']);

      if(!$stmt->execute()){
          return false;
      }
    }

    return true;
  }

  /*
  * Récupère les commandes d'un utilisateur avec le nom
  * de la crèmerie et le montant total de chaque commande.
  * Le total est calculé à partir des quantités et des prix unitaires.
  */
  public function selectByUser($userId){

    $sql = "SELECT orders.id,
                  orders.order_number,
                  orders.status,
                  orders.created_at,
                  shops.name AS shop_name,
                  SUM(order_items.quantity * order_items.unit_price) AS total
            FROM orders
            JOIN order_items ON orders.id = order_items.order_id
            JOIN products ON order_items.product_id = products.id
            JOIN shops ON products.shop_id = shops.id
            WHERE orders.user_id = :user_id
            GROUP BY orders.id, orders.order_number,
                    orders.status, orders.created_at, shops.name
            ORDER BY orders.created_at DESC";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':user_id', $userId);
    $stmt->execute();

    return $stmt->fetchAll();
  }

    /**
   * Récupère les produits et les prix enregistrés
   * lors d'une commande.
   */
  public function selectItems($orderId){

    $sql = "SELECT products.name AS product_name,
                  shops.name AS shop_name,
                  order_items.quantity,
                  order_items.unit_price,
                  order_items.quantity * order_items.unit_price AS subtotal
            FROM order_items
            JOIN products ON order_items.product_id = products.id
            JOIN shops ON products.shop_id = shops.id
            WHERE order_items.order_id = :order_id";

    $stmt = $this->prepare($sql);
    $stmt->bindValue(':order_id', $orderId);
    $stmt->execute();

    return $stmt->fetchAll();
  }

}