<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'user_service_id',
        'type',
        'serial',
        'assigned_at',
        'returned_at',
    ];

    public function userService()
    {
        return $this->belongsTo(UserService::class);
    }
}