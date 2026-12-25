<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;

class Store extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'owner',
        'city',
        'address',
        'whatsapp',
        'open_time',
        'close_time',
        'description',
        'logo',
        'banner',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | REVIEW & RATING
    |--------------------------------------------------------------------------
    */

    public function averageRating()
    {
        return round(
            $this->products()
                ->join(
                    'reviews',
                    'products.id',
                    '=',
                    'reviews.product_id'
                )
                ->avg('reviews.rating') ?? 0,
            1
        );
    }

    public function totalReviews()
    {
        return $this->products()
            ->join(
                'reviews',
                'products.id',
                '=',
                'reviews.product_id'
            )
            ->count();
    }
}