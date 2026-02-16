<?php

namespace App\Models;

use App\Models\Comuna;
use App\Models\Municipio;
use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    protected $fillable = ['nombre', 'municipio_id'];

    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }

    public function comunas()
    {
        return $this->hasMany(Comuna::class);
    }
}
