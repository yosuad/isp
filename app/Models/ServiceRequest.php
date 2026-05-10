<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{

    protected $fillable = [
        'user_service_id',
        'type',
        'request_status',
        'visit_date',
        'visit_time_start',
        'resolved_at',
        'note',
    ];

    public function userService()
    {
        return $this->belongsTo(UserService::class);
    }

    public function technicians()
    {
        return $this->belongsToMany(User::class, 'service_request_technicians', 'service_request_id', 'technician_id');
    }
}
