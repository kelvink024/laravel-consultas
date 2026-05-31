<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'status',
        'country'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}