<?php

namespace App\Models;

use App\Models\CasaDeAbuelo;
use App\Models\Parroquia;
use Illuminate\Database\Eloquent\Model;

class Comuna extends Model
{
        protected $fillable = ['nombre', 'parroquia_id'];

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class);
    }

    public function casasDeAbuelos()
    {
        return $this->hasMany(CasaDeAbuelo::class);
    }
}
