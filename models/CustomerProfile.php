<?php
namespace App\Models;

use App\Models\CRUD;

class CustomerProfile extends CRUD{

    protected $table = 'customer_profiles';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'date_of_birth',
        'city_id',
        'postal_code'
    ];
}