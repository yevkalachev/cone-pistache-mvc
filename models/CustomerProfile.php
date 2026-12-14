<?php

namespace App\Models;

class CustomerProfile extends CRUD {

    protected $table = 'customer_profiles';
    protected $primaryKey = 'id';

    protected $fillable = [
        'phone',
        'address',
        'postal_code',
        'birth_date',
        'user_id',
        'city_id'
    ];

    public function selectByUser(int $userId):bool|array{
        $sql = "SELECT * FROM $this->table WHERE user_id = :user_id";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(":user_id", $userId);
        $stmt->execute();
        $count = $stmt->rowCount();
        if($count == 1){
            return $stmt->fetch();
        }else{
            return false;
        }
    }
}
