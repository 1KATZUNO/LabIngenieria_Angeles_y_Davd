<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $table = 'animales';

    protected $fillable = [
        'numero_arete',
        'nombre',
        'raza_id',
        'rancho_id',
        'peso_inicial_kg',
        'fecha_nacimiento',
        'ruta_pdf_registro',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'peso_inicial_kg'  => 'float',
    ];

    public function registrosPeso(): HasMany
    {
        return $this->hasMany(RegistroPeso::class);
    }
}
