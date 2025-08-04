<?php

namespace App\Models;

use App\Models\AssignTask;
use App\Models\BusinessInformation;
use App\Models\SocialMediaInformation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'id'            => 'integer',
            'user_id'       => 'integer',
            'first_name'    => 'string',
            'last_name'     => 'string',
            'email'         => 'string',
            'phone'         => 'string',
            'join_date'     => 'datetime',
            'business_type' => 'string',
            'address'       => 'string',
            'status'        => 'string',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function socialMediaInformation(): HasMany {
        return $this->hasMany(SocialMediaInformation::class);
    }

    public function businessInformation(): HasMany {
        return $this->hasMany(BusinessInformation::class);
    }

    public function assignTasks(): HasMany {
        return $this->hasMany(AssignTask::class);
    }
}
