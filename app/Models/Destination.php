<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'name', 
        'name_ar', 
        'slug', 
        'description', 
        'location', 
        'icon', 
        'image', 
        'image_360', 
        'price',     
        'category', 
        'color_theme', 
        'rating', 
        'review_count', 
        'badge', 
        'is_featured', 
        'is_active',
        'gallery',
        'category_id' // 👈 السطر ده هو السر اللي كان ناقص!
    ];

    public function wishlists()
    {
        return $this->morphMany(Wishlist::class, 'wishlistable');
    }

    protected $casts = [
        'gallery' => 'array',
        'features' => 'array',
    ];
}