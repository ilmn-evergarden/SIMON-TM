<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }
}
