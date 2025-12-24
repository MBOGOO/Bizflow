<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Add all columns you will assign via mass assignment
    protected $fillable = [
        'business_id',   // <- add this
        'name',
        'description',
        'price',
        'quantity',
    ];

    // Optional: if you want to hide fields from JSON
    // protected $hidden = [];
    // app/Models/Product.php

public function category()
{
    return $this->belongsTo(\App\Models\Category::class);
}

}
