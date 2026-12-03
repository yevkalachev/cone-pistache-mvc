<?php
namespace App\Models;
use App\Models\CRUD;

class Shop extends CRUD{
    protected $table = 'shops';
    protected $primaryKey = 'id';

    public function selectAll(): array{

        $sql = "SELECT shops.*,
                       cities.name AS city,
                       provinces.name AS province,
                       shop_images.image_url,
                       (SELECT AVG(reviews.rating)
                        FROM reviews
                        WHERE reviews.shop_id = shops.id)
                       AS average_rating

                FROM shops

                INNER JOIN cities
                    ON shops.city_id = cities.id

                INNER JOIN provinces
                    ON cities.province_id = provinces.id

                LEFT JOIN shop_images
                    ON shops.id = shop_images.shop_id
                    AND shop_images.position = 1

                ORDER BY shops.id";

        $stmt = $this->query($sql);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
