<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequestTechnician extends Model
{
    protected $fillable = ['service_request_id', 'technician_id'];

    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}