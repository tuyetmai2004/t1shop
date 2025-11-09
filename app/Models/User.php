<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Các thuộc tính cho phép gán hàng loạt.
     * GỘP một lần duy nhất để tránh bị đè.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'google_id',
        'google_avatar',
        'email_verified_at',
    ];

    /**
     * Ẩn khi serialize.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Ép kiểu.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin'          => 'boolean',
        // Nếu là Laravel 10+ bạn có thể bật hash tự động:
        // 'password' => 'hashed',
    ];

    /**
     * Kiểm tra quyền admin.
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Quan hệ: user có nhiều orders.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
