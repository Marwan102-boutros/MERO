<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

class products extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'title',
        'desc',
        'image',
        'catagory',
        'quan',
        'price',
        'discount',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }

    public function reviewCount()
    {
        return $this->reviews()->count();
    }

    public function variantImages()
    {
        return $this->hasMany(
            VariantImage::class,
            'product_id'
        );
    }
}