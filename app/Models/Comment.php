<?php

namespace App\Models;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'task_id',
        'user_id',
        'comment',
    ];

    protected function casts(): array {
        return [
            'id'      => 'integer',
            'task_id' => 'integer',
            'user_id' => 'integer',
            'comment' => 'string',
        ];
    }

    public function task(): BelongsTo {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
