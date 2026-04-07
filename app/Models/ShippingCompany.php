<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingCompany extends Model
{
        use SoftDeletes,HasFactory;

        public function shipments()
    {
        return $this->hasMany(Shipment::class, 'company_id');
    }
}
