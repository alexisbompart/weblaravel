<?php

namespace App\Models;

use App\Models\Municipio;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
     protected $fillable = ['nombre', 'iso_3166'];

    public function municipios()
    {
        return $this->hasMany(Municipio::class);
    }
}
