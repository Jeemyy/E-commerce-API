<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'avatar', 'is_active'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = [
        'email_verified_at' => 'datetime',
        'password'  => 'hashed',
        'is_active' => 'boolean',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function addresses(): HasMany       { return $this->hasMany(Address::class); }
    public function cart(): \Illuminate\Database\Eloquent\Relations\HasOne { return $this->hasOne(Cart::class); }
    public function wishlist(): HasMany        { return $this->hasMany(Wishlist::class); }
    public function orders(): HasMany          { return $this->hasMany(Order::class); }
    public function products(): HasMany        { return $this->hasMany(Product::class, 'vendor_id'); }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    public function assignRole(string $role): void
    {
        $r = Role::firstOrCreate(['name' => $role], ['label' => ucfirst($role)]);
        $this->roles()->syncWithoutDetaching([$r->id]);
    }

    public function isAdmin(): bool    { return $this->hasRole('admin'); }
    public function isVendor(): bool   { return $this->hasRole('vendor'); }
    public function isCustomer(): bool { return $this->hasRole('customer'); }
}
