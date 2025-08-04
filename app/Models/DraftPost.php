<?php

namespace App\Models;

use App\Models\Task;
use App\Models\DraftPostBulkMedia;
use App\Models\DraftPostVideoType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftPost extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'platform',
        'scheduling_date',
        'title',
        'place',
        'link_to_chain_store',
        'post_type',
    ];

    protected function casts(): array {
        return [
            'platform' => 'array',
        ];
    }

    public function bulkMedia() {
        return $this->belongsToMany(BulkMedia::class, 'draft_post_bulk_media');
    }

    public function tasks(): HasMany {
        return $this->hasMany(Task::class);
    }

    public function draftPostBulkMedia(): HasMany {
        return $this->hasMany(DraftPostBulkMedia::class);
    }

    public function draftPostVideoTypes() {
        return $this->belongsToMany(DraftPostVideoType::class, 'draft_post_video_type_pivot');
    }
}
