<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    // Add all columns that you will assign via mass assignment
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address', // add if you have this column
        // add any other required columns from your table
    ];
}
