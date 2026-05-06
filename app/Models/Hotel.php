<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['destination_id', 'name', 'image', 'stars', 'tier_name', 'description', 'upgrade_price', 'features', 'user_id'];

    protected $casts = [
        'features' => 'array', // عشان نتعامل مع المميزات براحتنا في التصميم
    ];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }

    public function wishlists()
{
    return $this->morphMany(Wishlist::class, 'wishlistable');
}
public function user() {
    return $this->belongsTo(User::class);
}
}