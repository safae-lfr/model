<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    // Indique quels champs peuvent être assignés en masse
    //tu peux remplir ces champs via Filiere::create([...])
    //Si tu oublies $fillable, Laravel bloquera l’insertion par sécurité (mass assignment).
    protected $fillable = ['nom', 'nbr_groupe'];
}