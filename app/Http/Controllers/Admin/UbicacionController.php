<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CasaDeAbuelo;
use App\Models\Comuna;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    public function getComunas($parroquia_id)
    {
        $comunas = Comuna::where('parroquia_id', $parroquia_id)
                         ->orderBy('nombre')
                         ->get(['id', 'nombre']);
        return response()->json($comunas);
    }

    public function getCasasAbuelos($comuna_id)
    {
        $casas = CasaDeAbuelo::where('comuna_id', $comuna_id)
                             ->orderBy('nombre')
                             ->get(['id', 'nombre']);
        return response()->json($casas);
    }
}
