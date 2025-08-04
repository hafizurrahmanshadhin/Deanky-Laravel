<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftPostVideoType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'video_type',
        'comment',
        'status',
    ];

    protected function casts(): array {
        return [
            'id'                => 'integer',
            'video_type'        => 'string',
            'comment'           => 'string',
            'status'            => 'string',
        ];
    }
}
