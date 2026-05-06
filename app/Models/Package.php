<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    // أضفنا الحقول الجديدة هنا عشان تقدر تخزنها
    protected $fillable = [
        'title', 
        'main_destination', // جديد
        'start_location',   // جديد
        'end_location',     // جديد
        'category', 
        'duration', 
        'price', 
        'description', 
        'category',
        'image',            // أضفنا الصورة
        'highlights',
        'itinerary',        // جديد (البرنامج اليومي)
        'is_featured'       // جديد
    ];

    // إخبار لارافل أن الحقول دي JSON وبنتعامل معاها كـ Array
    protected $casts = [
        'highlights' => 'array',
        'itinerary' => 'array', // مهم جداً عشان تفك وتجمع الأيام بسهولة
        'is_featured' => 'boolean',
    ];

    public function wishlists()
    {
        return $this->morphMany(Wishlist::class, 'wishlistable');
    }
    public function destinations()
{
    return $this->belongsToMany(Destination::class, 'package_destination')
                ->withPivot('day_number', 'description')
                ->orderBy('day_number');
}
}