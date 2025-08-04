<?php

namespace App\Models;

use App\Models\AssignTask;
use App\Models\Comment;
use App\Models\DraftPost;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'draft_post_id',
        'task_name',
        'task_status',
        'start_date',
        'end_date',
        'priority',
        'status',
    ];

    protected function casts(): array {
        return [
            'id'            => 'integer',
            'draft_post_id' => 'integer',
            'task_name'     => 'string',
            'task_status'   => 'string',
            'start_date'    => 'datetime',
            'end_date'      => 'datetime',
            'priority'      => 'string',
            'status'        => 'string',
        ];
    }

    public function draftPost(): BelongsTo {
        return $this->belongsTo(DraftPost::class, 'draft_post_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(DraftPost::class);
    }

    public function comments(): HasMany {
        return $this->hasMany(Comment::class);
    }

    public function assignTasks(): HasMany {
        return $this->hasMany(AssignTask::class);
    }
}
