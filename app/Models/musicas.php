<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class musicas extends Model
{
    use HasFactory;

    protected $table = 'musicas';
    protected $fillable = [
        'nombre',
        'duracion',
        'genero',
        'artista',
    ];
}
