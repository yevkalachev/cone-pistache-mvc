<?php

namespace App\Models;

use App\Models\CRUD;

class City extends CRUD{

    protected $table = 'cities';
    protected $primaryKey = 'id';

    public function belongsToProvince(int $cityId, int $provinceId): bool{

        $sql = "SELECT id
                FROM cities
                WHERE id = :city_id
                AND province_id = :province_id";

        $stmt = $this->prepare($sql);

        $stmt->bindValue(':city_id', $cityId, \PDO::PARAM_INT);
        $stmt->bindValue(':province_id', $provinceId, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }
}
