@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Editar Beneficiario</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.beneficiario.update', $beneficiario) }}">
        @csrf
        @method('PUT')

        {{-- 1. DATOS PERSONALES --}}
        <h3>1. Datos Personales</h3>
        <div class="form-group">
            <label>Nombre y Apellido</label>
            <input type="text" name="nombre_apellido" class="form-control" value="{{ old('nombre_apellido', $beneficiario->nombre_apellido) }}" required>
        </div>

        <div class="form-group">
            <label>Cédula</label>
            <input type="text" name="cedula" class="form-control" value="{{ old('cedula', $beneficiario->cedula) }}" required>
        </div>

        <div class="form-group">
            <label>Sexo</label><br>
            <label><input type="radio" name="sexo" value="M" {{ (old('sexo', $beneficiario->sexo)=='M')?'checked':'' }}> Masculino</label>
            <label><input type="radio" name="sexo" value="F" {{ (old('sexo', $beneficiario->sexo)=='F')?'checked':'' }}> Femenino</label>
            <label><input type="radio" name="sexo" value="Otro" {{ (old('sexo', $beneficiario->sexo)=='Otro')?'checked':'' }}> Otro</label>
        </div>

        <div class="form-group">
            <label>Edad</label>
            <input type="number" name="edad" class="form-control" value="{{ old('edad', $beneficiario->edad) }}" required min="0" max="120">
        </div>

        <div class="form-group">
            <label>Nivel de Instrucción</label>
            <select name="nivel_instruccion" class="form-control">
                <option value="">Seleccione</option>
                <option value="Primaria" {{ old('nivel_instruccion', $beneficiario->nivel_instruccion)=='Primaria'?'selected':'' }}>Primaria</option>
                <option value="Secundaria" {{ old('nivel_instruccion', $beneficiario->nivel_instruccion)=='Secundaria'?'selected':'' }}>Secundaria</option>
                <option value="Técnico" {{ old('nivel_instruccion', $beneficiario->nivel_instruccion)=='Técnico'?'selected':'' }}>Técnico</option>
                <option value="Universitario" {{ old('nivel_instruccion', $beneficiario->nivel_instruccion)=='Universitario'?'selected':'' }}>Universitario</option>
                <option value="Postgrado" {{ old('nivel_instruccion', $beneficiario->nivel_instruccion)=='Postgrado'?'selected':'' }}>Postgrado</option>
            </select>
        </div>

        {{-- 2. DATOS DE CONTACTO Y UBICACIÓN --}}
        <h3>2. Datos de Contacto y Ubicación</h3>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $beneficiario->telefono) }}" required>
        </div>

        <div class="form-group">
            <label>Teléfono Alternativo</label>
            <input type="text" name="telefono_alternativo" class="form-control" value="{{ old('telefono_alternativo', $beneficiario->telefono_alternativo) }}">
        </div>

        <div class="form-group">
            <label>Estado</label>
            <input type="text" name="estado" class="form-control" value="{{ old('estado', $beneficiario->estado) }}" required>
        </div>

        <div class="form-group">
            <label>Municipio</label>
            <input type="text" name="municipio" class="form-control" value="{{ old('municipio', $beneficiario->municipio) }}" required>
        </div>

        <div class="form-group">
            <label>Parroquia</label>
            <input type="text" name="parroquia" class="form-control" value="{{ old('parroquia', $beneficiario->parroquia) }}" required>
        </div>

        <div class="form-group">
            <label>Calle o Avenida</label>
            <input type="text" name="calle_avenida" class="form-control" value="{{ old('calle_avenida', $beneficiario->calle_avenida) }}" required>
        </div>

        <div class="form-group">
            <label>Sector</label>
            <input type="text" name="sector" class="form-control" value="{{ old('sector', $beneficiario->sector) }}" required>
        </div>

        <div class="form-group">
            <label>Nro de Casa o Apartamento</label>
            <input type="text" name="nro_casa_apto" class="form-control" value="{{ old('nro_casa_apto', $beneficiario->nro_casa_apto) }}" required>
        </div>

        <div class="form-group">
            <label>Punto de Referencia</label>
            <textarea name="punto_referencia" class="form-control">{{ old('punto_referencia', $beneficiario->punto_referencia) }}</textarea>
        </div>

        {{-- 3. DATOS SOCIOECONÓMICOS --}}
        <h3>3. Datos Socioeconómicos</h3>

        <div class="form-group">
            <label>¿Con quién vive usted?</label>
            <select name="con_quien_vive" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="amigo/amiga" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='amigo/amiga'?'selected':'' }}>Amigo/Amiga</option>
                <option value="cuidador/a" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='cuidador/a'?'selected':'' }}>Cuidador/a</option>
                <option value="hermano/hermana" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='hermano/hermana'?'selected':'' }}>Hermano/Hermana</option>
                <option value="hijo/hija" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='hijo/hija'?'selected':'' }}>Hijo/Hija</option>
                <option value="inquilino" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='inquilino'?'selected':'' }}>Inquilino</option>
                <option value="nieto/nieta" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='nieto/nieta'?'selected':'' }}>Nieto/Nieta</option>
                <option value="pareja" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='pareja'?'selected':'' }}>Pareja</option>
                <option value="solo/sola" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='solo/sola'?'selected':'' }}>Solo/Sola</option>
                <option value="otro" {{ old('con_quien_vive', $beneficiario->con_quien_vive)=='otro'?'selected':'' }}>Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label>¿Recibe ingresos económicos de manera permanente?</label><br>
            <label><input type="radio" name="recibe_ingresos" value="1" {{ old('recibe_ingresos', $beneficiario->recibe_ingresos) ? 'checked' : '' }} required> Sí</label>
            <label><input type="radio" name="recibe_ingresos" value="0" {{ old('recibe_ingresos', $beneficiario->recibe_ingresos) ? '' : 'checked' }} required> No</label>
        </div>

        <div class="form-group">
            <label>Seleccione por cuál de estos conceptos recibe ingresos económicos (puede marcar varios)</label><br>
            @php
                $conceptos = ['ayuda de la familia', 'becas', 'bonos de la patria', 'emprendimiento', 'jubilacion', 'misiones', 'pension amor mayor', 'pension ivss', 'remesa', 'renta', 'trabajo asalariado', 'ninguno'];
                $oldConceptos = old('conceptos_ingresos', $beneficiario->conceptos_ingresos ?? []);
            @endphp
            @foreach($conceptos as $concepto)
                <label>
                    <input type="checkbox" name="conceptos_ingresos[]" value="{{ $concepto }}"
                        {{ in_array($concepto, $oldConceptos) ? 'checked' : '' }}>
                    {{ ucfirst($concepto) }}
                </label><br>
            @endforeach
        </div>

        <div class="form-group">
            <label>El ingreso que percibe le alcanza para (puede marcar varios)</label><br>
            @php
                $alcances = ['alimentacion', 'entretenimiento', 'medicina', 'otro', 'ninguno'];
                $oldAlcances = old('ingreso_alcanza_para', $beneficiario->ingreso_alcanza_para ?? []);
            @endphp
            @foreach($alcances as $alcance)
                <label>
                    <input type="checkbox" name="ingreso_alcanza_para[]" value="{{ $alcance }}"
                        {{ in_array($alcance, $oldAlcances) ? 'checked' : '' }}>
                    {{ ucfirst($alcance) }}
                </label><br>
            @endforeach
        </div>

        <div class="form-group">
            <label>Vivienda</label>
            <select name="vivienda" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="alquilado/a" {{ old('vivienda', $beneficiario->vivienda)=='alquilado/a'?'selected':'' }}>Alquilado/a</option>
                <option value="arrimado/a" {{ old('vivienda', $beneficiario->vivienda)=='arrimado/a'?'selected':'' }}>Arrimado/a</option>
                <option value="lugar de acogida" {{ old('vivienda', $beneficiario->vivienda)=='lugar de acogida'?'selected':'' }}>Lugar de acogida</option>
                <option value="propia" {{ old('vivienda', $beneficiario->vivienda)=='propia'?'selected':'' }}>Propia</option>
                <option value="ninguna" {{ old('vivienda', $beneficiario->vivienda)=='ninguna'?'selected':'' }}>Ninguna</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tipo de Vivienda</label>
            <select name="tipo_vivienda" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="apartamento" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='apartamento'?'selected':'' }}>Apartamento</option>
                <option value="casa" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='casa'?'selected':'' }}>Casa</option>
                <option value="quinta" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='quinta'?'selected':'' }}>Quinta</option>
                <option value="rancho" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='rancho'?'selected':'' }}>Rancho</option>
                <option value="situacion de calle" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='situacion de calle'?'selected':'' }}>Situación de calle</option>
                <option value="otro" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='otro'?'selected':'' }}>Otro</option>
                <option value="ninguna" {{ old('tipo_vivienda', $beneficiario->tipo_vivienda)=='ninguna'?'selected':'' }}>Ninguna</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.beneficiario.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
