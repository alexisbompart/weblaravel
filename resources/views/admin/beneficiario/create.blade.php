@extends('layouts.admin') {{-- Asumiendo que tienes un layout base --}}

@section('content')
<div class="container">
    <h2>Registro de Beneficiario</h2>

    <form method="POST" action="{{ route('admin.beneficiario.store') }}">
        @csrf

        {{-- 1. DATOS PERSONALES --}}
        <h3>1. Datos Personales</h3>
        <div class="form-group">
            <label>Nombre y Apellido</label>
            <input type="text" name="nombre_apellido" class="form-control" value="{{ old('nombre_apellido') }}" required>
        </div>

        <div class="form-group">
            <label>Cédula</label>
            <input type="text" name="cedula" class="form-control" value="{{ old('cedula') }}" required>
        </div>

        <div class="form-group">
            <label>Sexo</label><br>
            <label><input type="radio" name="sexo" value="M" {{ old('sexo')=='M'?'checked':'' }}> Masculino</label>
            <label><input type="radio" name="sexo" value="F" {{ old('sexo')=='F'?'checked':'' }}> Femenino</label>
            <label><input type="radio" name="sexo" value="Otro" {{ old('sexo')=='Otro'?'checked':'' }}> Otro</label>
        </div>

        <div class="form-group">
            <label>Fecha Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}" required min="0" max="120">
        </div>

        <div class="form-group">
            <label>Nivel de Instrucción</label>
            <select name="nivel_instruccion" class="form-control">
                <option value="">Seleccione</option>
                <option value="Primaria" {{ old('nivel_instruccion')=='Primaria'?'selected':'' }}>Primaria</option>
                <option value="Secundaria" {{ old('nivel_instruccion')=='Secundaria'?'selected':'' }}>Secundaria</option>
                <option value="Técnico" {{ old('nivel_instruccion')=='Técnico'?'selected':'' }}>Técnico</option>
                <option value="Universitario" {{ old('nivel_instruccion')=='Universitario'?'selected':'' }}>Universitario</option>
                <option value="Postgrado" {{ old('nivel_instruccion')=='Postgrado'?'selected':'' }}>Postgrado</option>
            </select>
        </div>

        {{-- 2. DATOS DE CONTACTO Y UBICACIÓN --}}
        <h3>2. Datos de Contacto y Ubicación</h3>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
        </div>

        <div class="form-group">
            <label>Teléfono Alternativo</label>
            <input type="text" name="telefono_alternativo" class="form-control" value="{{ old('telefono_alternativo') }}">
        </div>

        <div class="form-group">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option value="">Seleccione</option>
                <option value="miranda" {{ old('estado')=='miranda'?'selected':'' }}>Miranda</option>
            </select>
        </div>

        <div class="form-group">
            <label>Municipio</label>
            <select name="municipio" class="form-control">
                <option value="">Seleccione</option>
                <option value="sucre" {{ old('municipio')=='sucre'?'selected':'' }}>Sucre</option>
            </select>
        </div>

        {{-- Después del campo parroquia --}}
        <div class="form-group">
            <label>Parroquia</label>
            <select name="parroquia" id="parroquia" class="form-control" required>
                <option value="">Seleccione Parroquia</option>
                @foreach($parroquias ?? [] as $parroquia)
                    <option value="{{ $parroquia->id }}" {{ old('parroquia') == $parroquia->id ? 'selected' : '' }}>
                        {{ $parroquia->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Comuna --}}
        <div class="form-group">
            <label>Comuna</label>
            <select name="comuna_id" id="comuna" class="form-control">
                <option value="">Seleccione una comuna</option>
            </select>
        </div>

        <div class="form-group">
            <label>Comunidad</label>
            <input type="text" name="comunidad" class="form-control" value="{{ old('comunidad') }}">
        </div>

        {{-- Casa de Abuelos --}}
        <div class="form-group">
            <label>Casa de Abuelos</label>
            <select name="casa_de_abuelo_id" id="casa_abuelos" class="form-control">
                <option value="">Seleccione una casa de abuelos</option>
            </select>
        </div>

        <div class="form-group">
            <label>Calle o Avenida</label>
            <input type="text" name="calle_avenida" class="form-control" value="{{ old('calle_avenida') }}" required>
        </div>

        <div class="form-group">
            <label>Sector</label>
            <input type="text" name="sector" class="form-control" value="{{ old('sector') }}" required>
        </div>

        <div class="form-group">
            <label>Nro de Casa o Apartamento</label>
            <input type="text" name="nro_casa_apto" class="form-control" value="{{ old('nro_casa_apto') }}" required>
        </div>

        <div class="form-group">
            <label>Punto de Referencia</label>
            <textarea name="punto_referencia" class="form-control">{{ old('punto_referencia') }}</textarea>
        </div>

        {{-- 3. DATOS SOCIOECONÓMICOS --}}
        <h3>3. Datos Socioeconómicos</h3>

        <div class="form-group">
            <label>¿Con quién vive usted?</label>
            <select name="con_quien_vive" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="amigo/amiga" {{ old('con_quien_vive')=='amigo/amiga'?'selected':'' }}>Amigo/Amiga</option>
                <option value="cuidador/a" {{ old('con_quien_vive')=='cuidador/a'?'selected':'' }}>Cuidador/a</option>
                <option value="hermano/hermana" {{ old('con_quien_vive')=='hermano/hermana'?'selected':'' }}>Hermano/Hermana</option>
                <option value="hijo/hija" {{ old('con_quien_vive')=='hijo/hija'?'selected':'' }}>Hijo/Hija</option>
                <option value="inquilino" {{ old('con_quien_vive')=='inquilino'?'selected':'' }}>Inquilino</option>
                <option value="nieto/nieta" {{ old('con_quien_vive')=='nieto/nieta'?'selected':'' }}>Nieto/Nieta</option>
                <option value="pareja" {{ old('con_quien_vive')=='pareja'?'selected':'' }}>Pareja</option>
                <option value="solo/sola" {{ old('con_quien_vive')=='solo/sola'?'selected':'' }}>Solo/Sola</option>
                <option value="otro" {{ old('con_quien_vive')=='otro'?'selected':'' }}>Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label>¿Recibe ingresos económicos de manera permanente?</label><br>
            <label><input type="radio" name="recibe_ingresos" value="1" {{ old('recibe_ingresos')=='1'?'checked':'' }} required> Sí</label>
            <label><input type="radio" name="recibe_ingresos" value="0" {{ old('recibe_ingresos')=='0'?'checked':'' }} required> No</label>
        </div>

        <div class="form-group">
            <label>Seleccione por cuál de estos conceptos recibe ingresos económicos (puede marcar varios)</label><br>
            @php
                $conceptos = ['ayuda de la familia', 'becas', 'bonos de la patria', 'emprendimiento', 'jubilacion', 'misiones', 'pension amor mayor', 'pension ivss', 'remesa', 'renta', 'trabajo asalariado', 'ninguno'];
                $oldConceptos = old('conceptos_ingresos', []);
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
                $oldAlcances = old('ingreso_alcanza_para', []);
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
                <option value="alquilado/a" {{ old('vivienda')=='alquilado/a'?'selected':'' }}>Alquilado/a</option>
                <option value="arrimado/a" {{ old('vivienda')=='arrimado/a'?'selected':'' }}>Arrimado/a</option>
                <option value="lugar de acogida" {{ old('vivienda')=='lugar de acogida'?'selected':'' }}>Lugar de acogida</option>
                <option value="propia" {{ old('vivienda')=='propia'?'selected':'' }}>Propia</option>
                <option value="ninguna" {{ old('vivienda')=='ninguna'?'selected':'' }}>Ninguna</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tipo de Vivienda</label>
            <select name="tipo_vivienda" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="apartamento" {{ old('tipo_vivienda')=='apartamento'?'selected':'' }}>Apartamento</option>
                <option value="casa" {{ old('tipo_vivienda')=='casa'?'selected':'' }}>Casa</option>
                <option value="quinta" {{ old('tipo_vivienda')=='quinta'?'selected':'' }}>Quinta</option>
                <option value="rancho" {{ old('tipo_vivienda')=='rancho'?'selected':'' }}>Rancho</option>
                <option value="situacion de calle" {{ old('tipo_vivienda')=='situacion de calle'?'selected':'' }}>Situación de calle</option>
                <option value="otro" {{ old('tipo_vivienda')=='otro'?'selected':'' }}>Otro</option>
                <option value="ninguna" {{ old('tipo_vivienda')=='ninguna'?'selected':'' }}>Ninguna</option>
            </select>
        </div>

        <div class="form-group">
            <label>Que actividad deportiva o recreativa le gusta?</label>
            <textarea name="actividad_deportiva" class="form-control">{{ old('actividad_deportiva') }}</textarea>
        </div>

        <div class="form-group">
            <label>Le gusta sembrar?</label>
            <textarea name="sembrar" class="form-control">{{ old('sembrar') }}</textarea>
        </div>

        <div class="form-group">
            <label>Posee algun Emprendimiento?</label>
            <textarea name="emprendimiento" class="form-control">{{ old('emprendimiento') }}</textarea>
        </div>

        <div class="form-group">
            <label>Le gustaria participar en algún grupo de danza o de canto?</label>
            <textarea name="danza_canto" class="form-control">{{ old('danza_canto') }}</textarea>
        </div>

        <div class="form-group">
            <label>Toca algún instrumento?</label>
            <textarea name="instrumento" class="form-control">{{ old('instrumento') }}</textarea>
        </div>

        <div class="form-group">
            <label>Tiene algunas de las siguientes Discapacidades (puede marcar varios)? </label><br>
            @php
                $discapacidades = ['Física o Motora', 'Sensorial-Visual', 'Sensorial-Auditiva', 'Intelectual o Cognitiva', 'Psicosocial o Mental', 'Ninguna de las anteriores'];
                $oldDiscapacidades = old('discapacidad', []);
            @endphp
            @foreach($discapacidades as $discapacidad)
                <label>
                    <input type="checkbox" name="discapacidades[]" value="{{ $discapacidad }}"
                        {{ in_array($discapacidad, $oldDiscapacidades) ? 'checked' : '' }}>
                    {{ ucfirst($discapacidad) }}
                </label><br>
            @endforeach
        </div>

        <div class="form-group">
            <label>Tiene alguna enfermedad de base(diabetis, hipertension, cardiavascular entre otras) y tratamiento. ?</label>
            <textarea name="enfermedades" class="form-control">{{ old('enfermedades') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const parroquiaSelect = document.getElementById('parroquia');
    parroquiaSelect.addEventListener('change', function() {
    const parroquiaId = this.value;
    console.log('Parroquia seleccionada ID:', parroquiaId); // Verificar que se dispara el evento

    comunaSelect.innerHTML = '<option value="">Seleccione una comuna</option>';
    casaSelect.innerHTML = '<option value="">Seleccione una casa de abuelos</option>';
    comunaSelect.disabled = !parroquiaId;
    casaSelect.disabled = true;

    if (parroquiaId) {
        const url = routes.comunas.replace(':parroquia', parroquiaId);
        console.log('URL generada:', url); // Verificar que la URL sea correcta

        fetch(url)
            .then(response => {
                console.log('Respuesta status:', response.status);
                return response.json();
            })
            .then(comunas => {
                console.log('Datos recibidos:', comunas); // Ver qué devuelve el servidor
                comunas.forEach(comuna => {
                    const option = document.createElement('option');
                    option.value = comuna.id;
                    option.textContent = comuna.nombre;
                    comunaSelect.appendChild(option);
                });
                comunaSelect.disabled = false;
            })
            .catch(error => console.error('Error en fetch:', error));
    }
});

    // Definir las rutas como variables JavaScript
    const routes = {
        comunas: '{{ route("admin.comunas.por.parroquia", ":parroquia") }}',
        casas: '{{ route("admin.casas.por.comuna", ":comuna") }}'
    };

    document.addEventListener('DOMContentLoaded', function() {
        const parroquiaSelect = document.getElementById('parroquia');
        const comunaSelect = document.getElementById('comuna');
        const casaSelect = document.getElementById('casa_abuelos');

        parroquiaSelect.addEventListener('change', function() {
            const parroquiaId = this.value;
            comunaSelect.innerHTML = '<option value="">Seleccione una comuna</option>';
            casaSelect.innerHTML = '<option value="">Seleccione una casa de abuelos</option>';
            comunaSelect.disabled = !parroquiaId;
            casaSelect.disabled = true;

            if (parroquiaId) {
                // Reemplazar el marcador :parroquia con el ID real
                const url = routes.comunas.replace(':parroquia', parroquiaId);
                fetch(url)
                    .then(response => response.json())
                    .then(comunas => {
                        comunas.forEach(comuna => {
                            const option = document.createElement('option');
                            option.value = comuna.id;
                            option.textContent = comuna.nombre;
                            comunaSelect.appendChild(option);
                        });
                        comunaSelect.disabled = false;
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        comunaSelect.addEventListener('change', function() {
            const comunaId = this.value;
            casaSelect.innerHTML = '<option value="">Seleccione una casa de abuelos</option>';
            casaSelect.disabled = !comunaId;

            if (comunaId) {
                const url = routes.casas.replace(':comuna', comunaId);
                fetch(url)
                    .then(response => response.json())
                    .then(casas => {
                        casas.forEach(casa => {
                            const option = document.createElement('option');
                            option.value = casa.id;
                            option.textContent = casa.nombre;
                            casaSelect.appendChild(option);
                        });
                        casaSelect.disabled = false;
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        // Restaurar valores antiguos si existen (opcional, similar al original)
        @if(old('comuna_id'))
            setTimeout(() => {
                parroquiaSelect.value = "{{ old('parroquia') }}";
                parroquiaSelect.dispatchEvent(new Event('change'));
                setTimeout(() => {
                    comunaSelect.value = "{{ old('comuna_id') }}";
                    comunaSelect.dispatchEvent(new Event('change'));
                    setTimeout(() => {
                        casaSelect.value = "{{ old('casa_de_abuelo_id') }}";
                    }, 500);
                }, 500);
            }, 100);
        @endif
    });
</script>
@endsection
