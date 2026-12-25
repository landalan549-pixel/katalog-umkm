<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'customer_name',
        'rating',
        'comment',
        'vendor_reply',
        'vendor_replied_at',
    ];

    protected $casts = [
        'vendor_replied_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION PRODUCT
    |--------------------------------------------------------------------------
    */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION USER / CUSTOMER
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RATING STAR HELPER
    |--------------------------------------------------------------------------
    */
    public function getStarsAttribute()
    {
        return str_repeat('⭐', $this->rating);
    }
}