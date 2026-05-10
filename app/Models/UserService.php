<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserService extends Model
{
    use HasFactory;

    protected $table = 'user_services';

    protected $fillable = [
        'user_id',
        'service_id',
        'service_price_id',
        'address',
        'neighborhood',
        'stratum',
        'visit_schedule',
        'installation_date',
        'service_status',
        'pre_registered_at',
        'activated_at',
        'retired_at',
        'discount',
        'discount_months',
        'service_file',
        'portal_enabled',
    ];

    protected $casts = [
        'pre_registered_at' => 'datetime',
        'activated_at'      => 'datetime',
        'retired_at'        => 'datetime',
        'installation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function servicePrice()
    {
        return $this->belongsTo(ServicePrice::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function serviceReference()
    {
        return $this->hasOne(ServiceReference::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }
}