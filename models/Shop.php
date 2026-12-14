<?php
namespace App\Models;
use App\Models\CRUD;

class Shop extends CRUD{
    protected $table = 'shops';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'address',
        'postal_code',
        'owner_id',
        'city_id',
        'updated_at'
    ];

    public function selectAll($search = '', $city_id = '', $sort = 'name', $categories = []): array{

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

            WHERE 1 = 1";

        if ($search != '') {
            $sql .= " AND LOCATE(:search, shops.name) > 0";
        }

        if ($city_id != '') {

            if (!ctype_digit((string) $city_id)) {
                return [];
            }

            $sql .= " AND shops.city_id = :city_id";
        }

        if (!empty($categories)) {

            $categories = array_values($categories);

            $placeholders = [];

            foreach ($categories as $index => $category) {
                $placeholders[] = ':category' . $index;
            }

            $sql .= " AND EXISTS (
        SELECT 1
        FROM product
        WHERE product.shops_id = shops.id
        AND product.nom IN (" . implode(', ', $placeholders) . ")
    )";
        }

        switch ($sort) {

            case 'rating':
                $sql .= " ORDER BY average_rating DESC";
                break;

            case 'newest':
                $sql .= " ORDER BY shops.created_at DESC";
                break;

            default:
                $sql .= " ORDER BY shops.name ASC";
                break;
        }

        $stmt = $this->prepare($sql);

        if ($search != '') {
            $stmt->bindValue(':search', $search);
        }

        if ($city_id != '') {
            $stmt->bindValue(':city_id', $city_id, \PDO::PARAM_INT);
        }

        foreach ($categories as $index => $category) {
            $stmt->bindValue(':category' . $index, $category);
        }

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function selectCategories(): array{

        $sql = "SELECT DISTINCT nom
            FROM product
            ORDER BY nom ASC";

        $stmt = $this->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function selectCategoriesByShop(int $id): array{

        $sql = "SELECT DISTINCT nom
        FROM product
        WHERE shops_id = :id
        ORDER BY nom ASC";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }


    public function selectDetail(int $id){

        $sql = "SELECT shops.*,
               cities.name AS city,
               provinces.name AS province,
               (SELECT AVG(reviews.rating)
                FROM reviews
                WHERE reviews.shop_id = shops.id)
               AS average_rating

        FROM shops

        INNER JOIN cities
            ON shops.city_id = cities.id

        INNER JOIN provinces
            ON cities.province_id = provinces.id

        WHERE shops.id = :id";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }



    public function selectImages(int $id): array{

        $sql = "SELECT *
            FROM shop_images
            WHERE shop_id = :id
            ORDER BY position";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function selectReviews(int $id): array{

        $sql = "SELECT reviews.*,
                   users.first_name,
                   users.last_name

            FROM reviews

            INNER JOIN users
                ON reviews.user_id = users.id

            WHERE reviews.shop_id = :id

            ORDER BY reviews.created_at DESC";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function selectByOwner(int $ownerId): array{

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

        WHERE shops.owner_id = :owner_id

        ORDER BY shops.name";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':owner_id', $ownerId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
