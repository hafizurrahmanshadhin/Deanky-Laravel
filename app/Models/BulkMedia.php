<?php

namespace App\Models;

use App\Models\DraftPostBulkMedia;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BulkMedia extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'media_url',
        'status',
    ];

    protected function casts(): array {
        return [
            'id'        => 'integer',
            'user_id'   => 'integer',
            'media_url' => 'string',
            'status'    => 'string',
        ];
    }

    public function getMediaUrlAttribute($value): string | null {

        // Check if the request is an API request
        if (request()->is('api/*') && !empty($value)) {
            // Return the full URL for API requests
            return url($value);
        }

        // Return only the path for web requests
        return $value;
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function draftPosts() {
        return $this->belongsToMany(DraftPost::class, 'draft_post_bulk_media');
    }

    public function draftPostBulkMedia(): HasMany {
        return $this->hasMany(DraftPostBulkMedia::class);
    }
}
