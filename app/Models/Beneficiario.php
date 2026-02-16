<?php

namespace App\Models;

use App\Models\CasaDeAbuelo;
use App\Models\Comuna;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_apellido',
        'cedula',
        'sexo',
        'edad',
        'nivel_instruccion',
        'telefono',
        'telefono_alternativo',
        'estado',
        'municipio',
        'parroquia',
        'calle_avenida',
        'sector',
        'nro_casa_apto',
        'punto_referencia',
        'con_quien_vive',
        'recibe_ingresos',
        'conceptos_ingresos',
        'ingreso_alcanza_para',
        'vivienda',
        'tipo_vivienda',
        'comuna_id',
        'casa_de_abuelo_id',
    ];

    protected $casts = [
        'recibe_ingresos' => 'boolean',
        'conceptos_ingresos' => 'array',
        'ingreso_alcanza_para' => 'array',
    ];

    public function comuna()
    {
        return $this->belongsTo(Comuna::class);
    }

    public function casaDeAbuelo()
    {
        return $this->belongsTo(CasaDeAbuelo::class);
    }
}
