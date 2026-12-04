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
}
