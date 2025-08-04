<?php

namespace App\Models;

use App\Models\Customer;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignTask extends Model {
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'task_id',
        'customer_id',
    ];

    protected function casts(): array {
        return [
            'id'          => 'integer',
            'task_id'     => 'integer',
            'customer_id' => 'integer',
        ];
    }

    public function customer(): BelongsTo {
        return $this->belongsTo(Customer::class);
    }

    public function task(): BelongsTo {
        return $this->belongsTo(Task::class);
    }
}
