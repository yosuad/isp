<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'speed'];

    public function userServices()
    {
        return $this->hasMany(UserService::class);
    }

    public function prices()
    {
        return $this->hasMany(ServicePrice::class);
    }
}