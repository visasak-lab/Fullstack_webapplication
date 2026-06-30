<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'avatar'];
    protected $hidden   = ['password', 'remember_token'];
    protected $appends  = ['avatar_url'];

    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!$this->avatar) return '';
        if (str_starts_with($this->avatar, 'http')) return $this->avatar;
        return asset('storage/' . $this->avatar);
    }

    public function orders()   { return $this->hasMany(Order::class); }
    public function cart()     { return $this->hasOne(Cart::class); }
    public function wishlist() { return $this->hasOne(Wishlist::class); }
    public function reviews()  { return $this->hasMany(Review::class); }
    public function socialAccounts() { return $this->hasMany(SocialAccount::class); }
}
