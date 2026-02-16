<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiario;
use App\Models\Parroquia;
use Illuminate\Http\Request;

class BeneficiarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beneficiarios = Beneficiario::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.beneficiario.index', compact('beneficiarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $parroquias = Parroquia::orderBy('nombre')->get();
        return view('admin.beneficiario.create', compact('parroquias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_apellido' => 'required|string|max:255',
            'cedula'          => 'required|string|unique:beneficiarios,cedula',
            'sexo'            => 'nullable|in:M,F,Otro',
            'edad'            => 'required|integer|min:0|max:120',
            'nivel_instruccion' => 'nullable|string|max:100',
            'telefono'        => 'required|string|max:20',
            'telefono_alternativo' => 'nullable|string|max:20',
            'estado'          => 'required|string|max:100',
            'municipio'       => 'required|string|max:100',
            'parroquia'       => 'required|string|max:100',
            'calle_avenida'   => 'required|string|max:255',
            'sector'          => 'required|string|max:255',
            'nro_casa_apto'   => 'required|string|max:50',
            'punto_referencia' => 'nullable|string',
            'con_quien_vive'  => 'required|string|max:100',
            'recibe_ingresos' => 'required|boolean',
            'conceptos_ingresos' => 'nullable|array',
            'ingreso_alcanza_para' => 'nullable|array',
            'vivienda'        => 'required|string|max:100',
            'tipo_vivienda'   => 'required|string|max:100',
            'comuna_id' => 'nullable|exists:comunas,id',
            'casa_de_abuelo_id' => 'nullable|exists:casas_de_abuelos,id',
        ]);

        Beneficiario::create($validated);

        return redirect()->route('admin.beneficiario.index')
                         ->with('success', 'Beneficiario registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Beneficiario $beneficiario)
    {
        // Si deseas una vista de detalle, puedes crearla. Por ahora redirigimos a edit.
        return view('admin.beneficiario.show', compact('beneficiario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beneficiario $beneficiario)
    {
        $parroquias = Parroquia::orderBy('nombre')->get();
        return view('admin.beneficiario.edit', compact('beneficiario', 'parroquias'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beneficiario $beneficiario)
    {
        $validated = $request->validate([
            'nombre_apellido' => 'required|string|max:255',
            'cedula'          => 'required|string|unique:beneficiarios,cedula,' . $beneficiario->id,
            'sexo'            => 'nullable|in:M,F,Otro',
            'edad'            => 'required|integer|min:0|max:120',
            'nivel_instruccion' => 'nullable|string|max:100',
            'telefono'        => 'required|string|max:20',
            'telefono_alternativo' => 'nullable|string|max:20',
            'estado'          => 'required|string|max:100',
            'municipio'       => 'required|string|max:100',
            'parroquia'       => 'required|string|max:100',
            'calle_avenida'   => 'required|string|max:255',
            'sector'          => 'required|string|max:255',
            'nro_casa_apto'   => 'required|string|max:50',
            'punto_referencia' => 'nullable|string',
            'con_quien_vive'  => 'required|string|max:100',
            'recibe_ingresos' => 'required|boolean',
            'conceptos_ingresos' => 'nullable|array',
            'ingreso_alcanza_para' => 'nullable|array',
            'vivienda'        => 'required|string|max:100',
            'tipo_vivienda'   => 'required|string|max:100',
            'comuna_id' => 'nullable|exists:comunas,id',
            'casa_de_abuelo_id' => 'nullable|exists:casas_de_abuelos,id',
        ]);

        $beneficiario->update($validated);

        return redirect()->route('admin.beneficiario.index')
                         ->with('success', 'Beneficiario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beneficiario $beneficiario)
    {
        $beneficiario->delete();

        return redirect()->route('admin.beneficiario.index')
                         ->with('success', 'Beneficiario eliminado.');
    }
}
