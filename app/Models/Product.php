<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\Store;
use App\Models\Category;
use App\Models\OrderItem;

class Product extends Model
{
    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'price',
        'description',
        'image',
        'stock',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RATING - DIPANGGIL SEBAGAI METHOD
    |--------------------------------------------------------------------------
    */

    public function averageRating()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function totalReview()
    {
        return $this->reviews()->count();
    }

    public function ratingStars()
    {
        $rating = round($this->averageRating());

        return str_repeat('⭐', $rating) . str_repeat('☆', 5 - $rating);
    }

    /*
    |--------------------------------------------------------------------------
    | RATING - DIPANGGIL SEBAGAI ATTRIBUTE
    |--------------------------------------------------------------------------
    */

    public function getAverageRatingAttribute()
    {
        return $this->averageRating();
    }

    public function getTotalReviewAttribute()
    {
        return $this->totalReview();
    }

    public function getRatingStarsAttribute()
    {
        return $this->ratingStars();
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    public function isActive()
    {
        return $this->status === 'aktif';
    }

    public function isDraft()
    {
        return $this->status === 'draft';
    }

    public function isOutOfStock()
    {
        return $this->status === 'habis' || $this->stock <= 0;
    }
}