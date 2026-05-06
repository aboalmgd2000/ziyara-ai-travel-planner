<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
  protected $fillable = [
    'name',
    'email',
    'password',
    'avatar',
    'nationality',
    'phone',
    'role',
    'address',      // ضيف ده
    'language',     // ضيف ده
    'birth_date',   // ضيف ده

];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Get the user's wishlists.
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
    public function guide() {
    return $this->hasOne(Guide::class);
}
public function hotel() {
    return $this->hasOne(Hotel::class);
}
}


// App\Models\User.php

class User extends Authenticatable
{
    /**
     * Relationship: One-to-Many with Wishlist
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relationship: One-to-One with Guide Profile
     */
    public function guide() {
        return $this->hasOne(Guide::class);
    }

    /**
     * Relationship: One-to-One with Hotel Profile
     */
    public function hotel() {
        return $this->hasOne(Hotel::class);
    }
}