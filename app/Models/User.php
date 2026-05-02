<?php

namespace App\Models;

<<<<<<< HEAD
// use Illuminate\Contracts\Auth\MustVerifyEmail;
=======
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
<<<<<<< HEAD
     *
     * @var list<string>
=======
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
     */
    protected $fillable = [
        'name',
        'email',
        'password',
<<<<<<< HEAD
=======
        'role', 
        'grade_level',
        'monthly_budget',
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
    ];

    /**
     * The attributes that should be hidden for serialization.
<<<<<<< HEAD
     *
     * @var list<string>
=======
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
<<<<<<< HEAD
     *
     * @return array<string, string>
=======
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
}
=======

    // --- HELPER METHODS ---

    public function isAdmin(): bool
    {
        return strtolower($this->role) === 'admin';
    }

    public function isSeller(): bool
    {
        return strtolower($this->role) === 'seller';
    }

    public function isBuyer(): bool
    {
        return strtolower($this->role) === 'buyer';
    }

    /**
     * Custom helper for University of Mindanao student logic
     */
    public function isStudent(): bool
    {
        return in_array($this->grade_level, ['High School', 'SHS', 'College']);
    }

    // --- RELATIONSHIPS ---

    /**
     * Seller Side: A seller has many products.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Buyer Side: A buyer has many orders.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
