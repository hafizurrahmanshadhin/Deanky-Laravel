<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'role',
    ];

    protected function casts(): array {
        return [
            'id'          => 'integer',
            'role'        => 'string',
        ];
    }
}
