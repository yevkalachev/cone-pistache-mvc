<?php

namespace App\Models;

use App\Models\CRUD;

class ShopImage extends CRUD {

    protected $table = 'shop_images';
    protected $primaryKey = 'id';

    protected $fillable = [
        'image_url',
        'position',
        'shop_id'
    ];

    public function deleteByShop(int $shopId): bool{

        $sql = "DELETE FROM shop_images
            WHERE shop_id = :shop_id";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':shop_id', $shopId, \PDO::PARAM_INT);

        return $stmt->execute();
    }
}
