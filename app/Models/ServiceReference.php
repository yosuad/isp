<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceReference extends Model
{
    protected $fillable = ['user_service_id', 'name', 'phone'];

    public function userService()
    {
        return $this->belongsTo(UserService::class);
    }
}