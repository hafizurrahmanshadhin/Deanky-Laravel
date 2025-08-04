<?php

namespace App\Models;

use App\Models\BulkMedia;
use App\Models\Comment;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject {
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'id'                => 'integer',
            'name'              => 'string',
            'email'             => 'string',
            'email_verified_at' => 'datetime',
            'otp_verified_at'   => 'datetime',
            'password'          => 'hashed',
            'avatar'            => 'string',
            'role'              => 'string',
            'status'            => 'string',
            'permissions'       => 'array',
            'created_at'        => 'datetime',
            'updated_at'        => 'datetime',
            'deleted_at'        => 'datetime',
        ];
    }

    const ROLES = ['admin', 'moderator', 'editor', 'user'];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isModerator()
    {
        return $this->role === 'moderator';
    }

    public function isEditor()
    {
        return $this->role === 'editor';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function hasPermission(string $permission)
    {
        return in_array($permission, $this->permissions ?? []);
    }

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array {
        return [];
    }

    public function customers(): HasMany {
        return $this->hasMany(Customer::class);
    }

    public function bulkMedia(): HasMany {
        return $this->hasMany(BulkMedia::class);
    }

    public function comments(): HasMany {
        return $this->hasMany(Comment::class);
    }
}
