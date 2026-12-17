<?php

namespace App\Models;

use App\Models\CRUD;

class Product extends CRUD {

    protected $table = 'product';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'shops_id'
    ];

    public function selectByShop(int $shopId): array {

        $sql = "SELECT *
                FROM product
                WHERE shops_id = :shop_id
                ORDER BY nom ASC";

        $stmt = $this->prepare($sql);

        $stmt->bindValue(
            ':shop_id',
            $shopId,
            \PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
