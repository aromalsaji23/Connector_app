<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory; // Include this if you plan to use factories for testing/seeding

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'shopify_product_id',
        'title',
        'price',
        'metafields',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'metafields' => 'array',
        'price' => 'decimal:2',
    ];
}
