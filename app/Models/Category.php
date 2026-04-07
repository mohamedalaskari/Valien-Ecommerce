<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
        use SoftDeletes,HasFactory;
     protected $guarded = [];
    // Subcategories
    public function subcategories()
    {
        return $this->hasMany(Subcategory::class);
    }

    // Products

      public function brands()
    {
        return $this->hasMany(Brand::class);
    }

}
