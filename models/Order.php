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
    public function createWithProducts(
        int $userId,
        int $shopId,
        array $quantities
    ): int {

        if (empty($quantities)) {
            throw new \InvalidArgumentException(
                "Vous devez sélectionner au moins un produit."
            );
        }

        $this->beginTransaction();

        try {

            $orderNumber = 'CMD-' . strtoupper(
                    bin2hex(random_bytes(8))
                );

            $orderId = $this->insert([
                'order_number' => $orderNumber,
                'status' => 'En attente',
                'user_id' => $userId,
                'shops_id' => $shopId
            ]);

            if (!$orderId) {
                throw new \Exception(
                    "Impossible de créer la commande."
                );
            }

            $sql = "INSERT INTO product_has_orders
                    (product_id, orders_id, quantite, prix)
                SELECT id, :orders_id, :quantite, prix
                FROM product
                WHERE id = :product_id
                AND shops_id = :shops_id";

            $stmt = $this->prepare($sql);

            foreach ($quantities as $productId => $quantity) {

                $result = $stmt->execute([
                    'product_id' => $productId,
                    'orders_id' => $orderId,
                    'quantite' => $quantity,
                    'shops_id' => $shopId
                ]);

                if (!$result || $stmt->rowCount() !== 1) {
                    throw new \Exception(
                        "Impossible d'ajouter le produit."
                    );
                }
            }

            $this->commit();

            return (int)$orderId;

        } catch (\Throwable $e) {

            if ($this->inTransaction()) {
                $this->rollBack();
            }

            throw $e;
        }
    }
    public function cancelByUser(int $id, int $userId): bool {

        $sql = "UPDATE orders
            SET status = 'Annulée'
            WHERE id = :id
            AND user_id = :user_id
            AND status = 'En attente'";

        $stmt = $this->prepare($sql);

        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() === 1;
    }
    public function deleteByUser(int $id, int $userId): bool {

        $this->beginTransaction();

        try {

            $sql = "SELECT id
                FROM orders
                WHERE id = :id
                AND user_id = :user_id
                AND status = 'Annulée'
                FOR UPDATE";

            $stmt = $this->prepare($sql);

            $stmt->execute([
                'id' => $id,
                'user_id' => $userId
            ]);

            if (!$stmt->fetchColumn()) {

                $this->rollBack();

                return false;
            }

            // Supprimer les produits associés à la commande

            $sql = "DELETE FROM product_has_orders
                WHERE orders_id = :id";

            $stmt = $this->prepare($sql);

            if (!$stmt->execute(['id' => $id])) {
                throw new \Exception(
                    "Impossible de supprimer les lignes de commande."
                );
            }

            // Supprimer la commande

            $sql = "DELETE FROM orders
                WHERE id = :id
                AND user_id = :user_id
                AND status = 'Annulée'";

            $stmt = $this->prepare($sql);

            $stmt->execute([
                'id' => $id,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new \Exception(
                    "Impossible de supprimer la commande."
                );
            }

            $this->commit();

            return true;

        } catch (\Throwable $e) {

            if ($this->inTransaction()) {
                $this->rollBack();
            }

            throw $e;
        }
    }
}
