<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = ['destination_id', 'name', 'avatar', 'rating', 'reviews_count', 'title', 'bio', 'daily_price', 'languages','user_id'];

    protected $casts = [
        'languages' => 'array', // عشان يتعامل معاه كمصفوفة
    ];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }
    public function user() {
    return $this->belongsTo(User::class);
}
}