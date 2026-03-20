<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    // AJOUTE CETTE LISTE pour autoriser l'enregistrement
    protected $fillable = [
        'name',
        'domain',
        'access_token',
        'currency',
        'is_active',
    ];
}
