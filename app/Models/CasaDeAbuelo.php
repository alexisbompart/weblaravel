<?php

namespace App\Models;

use App\Models\Comuna;
use Illuminate\Database\Eloquent\Model;

class CasaDeAbuelo extends Model
{
    protected $table = 'casas_de_abuelos';

    protected $fillable = ['nombre', 'direccion', 'comuna_id'];

    public function comuna()
    {
        return $this->belongsTo(Comuna::class);
    }
}
