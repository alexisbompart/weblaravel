@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Detalles del Beneficiario</h2>

    <div class="card">
        <div class="card-header">
            {{ $beneficiario->nombre_apellido }}
        </div>
        <div class="card-body">
            <p><strong>Cédula:</strong> {{ $beneficiario->cedula }}</p>
            <p><strong>Sexo:</strong> {{ $beneficiario->sexo }}</p>
            <p><strong>Edad:</strong> {{ $beneficiario->edad }}</p>
            <p><strong>Nivel de Instrucción:</strong> {{ $beneficiario->nivel_instruccion }}</p>

            <h4>Contacto y Ubicación</h4>
            <p><strong>Teléfono:</strong> {{ $beneficiario->telefono }}</p>
            <p><strong>Teléfono Alternativo:</strong> {{ $beneficiario->telefono_alternativo }}</p>
            <p><strong>Estado:</strong> {{ $beneficiario->estado }}</p>
            <p><strong>Municipio:</strong> {{ $beneficiario->municipio }}</p>
            <p><strong>Parroquia:</strong> {{ $beneficiario->parroquia }}</p>
            <p><strong>Calle/Avenida:</strong> {{ $beneficiario->calle_avenida }}</p>
            <p><strong>Sector:</strong> {{ $beneficiario->sector }}</p>
            <p><strong>Nro Casa/Apto:</strong> {{ $beneficiario->nro_casa_apto }}</p>
            <p><strong>Punto de Referencia:</strong> {{ $beneficiario->punto_referencia }}</p>

            <h4>Datos Socioeconómicos</h4>
            <p><strong>¿Con quién vive?</strong> {{ $beneficiario->con_quien_vive }}</p>
            <p><strong>Recibe ingresos:</strong> {{ $beneficiario->recibe_ingresos ? 'Sí' : 'No' }}</p>
            <p><strong>Conceptos de ingresos:</strong>
                @if($beneficiario->conceptos_ingresos)
                    {{ implode(', ', $beneficiario->conceptos_ingresos) }}
                @else
                    Ninguno
                @endif
            </p>
            <p><strong>Ingreso alcanza para:</strong>
                @if($beneficiario->ingreso_alcanza_para)
                    {{ implode(', ', $beneficiario->ingreso_alcanza_para) }}
                @else
                    Ninguno
                @endif
            </p>
            <p><strong>Vivienda:</strong> {{ $beneficiario->vivienda }}</p>
            <p><strong>Tipo de Vivienda:</strong> {{ $beneficiario->tipo_vivienda }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.beneficiario.edit', $beneficiario) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('admin.beneficiario.index') }}" class="btn btn-secondary">Volver al listado</a>
        </div>
    </div>
</div>
@endsection
