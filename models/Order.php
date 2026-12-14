<?php

namespace App\Models;

use App\Models\CRUD;

class Order extends CRUD {

    protected $table = 'orders';
    protected $primaryKey = 'id';

    protected $fillable = [
        'order_number',
        'status',
        'user_id',
        'shops_id'
    ];

    public function selectByUser(int $user_id): array {

        $sql = "SELECT orders.*, shops.name AS shop_name,
            COALESCE(SUM(product_has_orders.quantite * product_has_orders.prix), 0) AS total
            FROM orders
            INNER JOIN shops ON orders.shops_id = shops.id
            LEFT JOIN product_has_orders ON orders.id = product_has_orders.orders_id
            WHERE orders.user_id = :user_id
            GROUP BY orders.id, shops.name
            ORDER BY orders.created_at DESC";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function selectByIdAndUser(int $id, int $user_id): array|false {

        $sql = "SELECT orders.*, shops.name AS shop_name,
            COALESCE(SUM(product_has_orders.quantite * product_has_orders.prix), 0) AS total
            FROM orders
            INNER JOIN shops ON orders.shops_id = shops.id
            LEFT JOIN product_has_orders ON orders.id = product_has_orders.orders_id
            WHERE orders.id = :id AND orders.user_id = :user_id
            GROUP BY orders.id, shops.name";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    public function selectProductsByOrder(int $id, int $user_id): array {

        $sql = "SELECT product.nom,
            product_has_orders.quantite,
            product_has_orders.prix,
            product_has_orders.quantite * product_has_orders.prix AS subtotal
            FROM product_has_orders
            INNER JOIN product ON product_has_orders.product_id = product.id
            INNER JOIN orders ON product_has_orders.orders_id = orders.id
            WHERE orders.id = :id AND orders.user_id = :user_id
            ORDER BY product.nom ASC";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
