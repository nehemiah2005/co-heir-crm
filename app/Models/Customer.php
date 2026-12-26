<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'contact_number',
        'address',
        'aircon_brand',
        'aircon_model',
        'aircon_type',
    ];

    public function serviceRecords()
    {
        return $this->hasMany(ServiceRecord::class);
    }
}
