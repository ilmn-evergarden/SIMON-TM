<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    public function user()
    {


        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
    protected $fillable = [
        'user_id',
        'service_id',
        'queue_number',
        'vehicle_name',
        'vehicle_color',
        'plate_number',
        'complaint',
        'status'
    ];
}
