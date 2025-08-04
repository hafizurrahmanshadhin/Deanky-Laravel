<?php

namespace App\Models;

use App\Models\BulkMedia;
use App\Models\DraftPost;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DraftPostBulkMedia extends Model {
    use HasFactory, SoftDeletes;

    protected $table = 'draft_post_bulk_media';

    protected $guarded = [];

    public $timestamps = true;

    public function draftPost() {
        return $this->belongsTo(DraftPost::class, 'draft_post_id');
    }

    public function bulkMedia() {
        return $this->belongsTo(BulkMedia::class, 'bulk_media_id');
    }
}
