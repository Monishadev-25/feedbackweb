<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainVerification extends Model
{
    protected $fillable = [
        'user_id',
        'domain',
        'token',
        'verified',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
