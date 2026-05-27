<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    // Asegúrate de que esta línea esté presente y sea correcta.
    protected $fillable = [
        'name',
        'description',
        'stock',
    ];
}