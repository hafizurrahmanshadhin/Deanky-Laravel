<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PermissionRole extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'role_id',
        'permission_id',
    ];

    protected function casts(): array {
        return [
            'id'            => 'integer',
            'role_id'       => 'integer',
            'permission_id' => 'integer',
        ];
    }

    public function role(): BelongsTo {
        return $this->belongsTo(Role::class);
    }

    public function permission(): BelongsTo {
        return $this->belongsTo(Permission::class);
    }
}
