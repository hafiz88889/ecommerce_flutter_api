<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product';

    public $timestamps = false; // phpMyAdmin এ created_at নাই তাই

    protected $fillable = [
        'productName',
        'productDescription',
        'productPrice'
    ];
}
