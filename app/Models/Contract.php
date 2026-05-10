<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'user_service_id',
        'contract_number',
        'signature',
        'signed_at',
    ];

    public function userService()
    {
        return $this->belongsTo(UserService::class);
    }
}