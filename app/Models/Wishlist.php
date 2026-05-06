<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    // السطر السحري اللي هيحل الإيرور ويسمح بالحفظ
    protected $fillable = [
        'user_id',
        'wishlistable_id',
        'wishlistable_type',
    ];

    // علاقة المفضلة بالعميل
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة المفضلة بالوجهات (Polymorphic)
    public function wishlistable()
    {
        return $this->morphTo();
    }
}