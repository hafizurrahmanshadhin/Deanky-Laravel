<?php

namespace App\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class SocialMediaInformation extends Model {
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'id'          => 'integer',
            'customer_id' => 'integer',
            'platform'    => 'string',
            'username'    => 'string',
            'password'    => 'hashed',
            'status'      => 'string',
        ];
    }

    //* Mutator to encrypt the username before saving to the database
    public function setUsernameAttribute($value) {
        $this->attributes['username'] = Crypt::encryptString($value);
    }

    /// Accessor to decrypt the username when retrieving from the database
    public function getUsernameAttribute($value) {
        return Crypt::decryptString($value);
    }

    //! Mutator to encrypt the password before saving to the database
    public function setPasswordAttribute($value) {
        $this->attributes['password'] = Crypt::encryptString($value);
    }

    //# Accessor to decrypt the password when retrieving from the database
    public function getPasswordAttribute($value) {
        return Crypt::decryptString($value);
    }

    public function customer(): BelongsTo {
        return $this->belongsTo(Customer::class);
    }
}
