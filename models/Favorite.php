<?php

namespace App\Models;

use App\Models\CRUD;

class Favorite extends CRUD {

    protected $table = 'favorites';

    protected $fillable = [
        'user_id',
        'shop_id'
    ];

    public function addFavorite(int $userId, int $shopId): bool{

        $sql = "INSERT INTO favorites (user_id, shop_id)
            VALUES (:user_id, :shop_id)
            ON DUPLICATE KEY UPDATE shop_id = shop_id";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':shop_id', $shopId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function removeFavorite(int $userId, int $shopId): bool{

        $sql = "DELETE FROM favorites
            WHERE user_id = :user_id
            AND shop_id = :shop_id";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':shop_id', $shopId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function isFavorite(int $userId, int $shopId): bool{

        $sql = "SELECT COUNT(*) FROM favorites
            WHERE user_id = :user_id
            AND shop_id = :shop_id";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':shop_id', $shopId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    public function selectByUser(int $userId): array{

        $sql = "SELECT * FROM favorites
            WHERE user_id = :user_id
            ORDER BY created_at DESC";

        $stmt = $this->prepare($sql);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
