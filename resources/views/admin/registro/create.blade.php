@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div></div>
                <div class="card-header d-flex justify-content-between">
                                <b>Crear Nuevo Registro</b>
                                <div>
                                <a href="{{ route('admin.category.index') }}" class="btn btn-sm btn-danger float-right">X</a>
                                </div>
                            </div>
                @include('partials.error')
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="phone-card">
                        <!-- Barra superior: 10:29 + Otro / Ninguno -->
                        <div class="status-bar">
                        <span class="status-left">10:29</span>
                        <span class="status-right">
                            <span>Otro</span>
                            <span>Ninguno</span>
                        </span>
                        </div>

                        <!-- === DATOS PERSONALES (cabecera) === -->
                        <div class="user-header">
                        <div class="user-name">JESUS LEON CASTILLO</div>
                        <div class="user-details">
                            <span>V-3239123</span>
                            <span>Masculino</span>
                            <span>77 años</span>
                        </div>
                        </div>

                        <!-- === SECCIÓN: CONTACTO / UBICACIÓN (tal como imagen 33) === -->
                        <div class="section-title">Datos de contacto y ubicación</div>

                        <div class="contact-grid">
                        <!-- Universitaria (como campo fijo / nivel de instrucción) -->
                        <div class="field-row">
                            <span class="field-label">Nivel instrucción</span>
                            <div class="field-value static-text">Universitaria</div>
                        </div>

                        <!-- Operadora * (con valor 0414) -->
                        <div class="field-row">
                            <span class="field-label required-star">Operadora</span>
                            <div class="field-value">
                            <input type="text" value="0414" readonly placeholder="0414">
                            </div>
                        </div>

                        <!-- Teléfono * (con valor 9187945) -->
                        <div class="field-row">
                            <span class="field-label required-star">Teléfono</span>
                            <div class="field-value">
                            <input type="text" value="9187945" readonly placeholder="Teléfono">
                            </div>
                        </div>

                        <!-- Teléfono alternativo (vacío) -->
                        <div class="field-row">
                            <span class="field-label">Teléfono alternativo</span>
                            <div class="field-value">
                            <input type="text" placeholder="Opcional" value="">
                            </div>
                        </div>

                        <!-- Estado * Miranda -->
                        <div class="field-row">
                            <span class="field-label required-star">Estado</span>
                            <div class="field-value">
                            <input type="text" value="Miranda" readonly>
                            </div>
                        </div>

                        <!-- Municipio * Sucre -->
                        <div class="field-row">
                            <span class="field-label required-star">Municipio</span>
                            <div class="field-value">
                            <input type="text" value="Sucre" readonly>
                            </div>
                        </div>

                        <!-- Parroquia (Petare) -->
                        <div class="field-row">
                            <span class="field-label">Parroquia</span>
                            <div class="field-value">
                            <input type="text" value="Petare" readonly>
                            </div>
                        </div>

                        <!-- Calle o Avenida * (Principal de palo verde) -->
                        <div class="field-row">
                            <span class="field-label required-star">Calle o Avenida</span>
                            <div class="field-value">
                            <input type="text" value="Principal de palo verde" readonly>
                            </div>
                        </div>

                        <!-- Sector (palo verde) -->
                        <div class="field-row">
                            <span class="field-label">Sector</span>
                            <div class="field-value">
                            <input type="text" value="palo verde" readonly>
                            </div>
                        </div>

                        <!-- Número de casa o Apto. (10 D) -->
                        <div class="field-row">
                            <span class="field-label">Número de casa o Apto.</span>
                            <div class="field-value">
                            <input type="text" value="10 D" readonly>
                            </div>
                        </div>

                        <!-- Punto de referencia (frente a panadería el sol) -->
                        <div class="field-row">
                            <span class="field-label">Punto de referencia</span>
                            <div class="field-value">
                            <input type="text" value="frente a panadería el sol" readonly>
                            </div>
                        </div>
                        </div>

                        <!-- === SECCIÓN: DATOS SOCIOECONÓMICOS === -->
                        <div class="section-title">Datos socioeconómicos</div>

                        <!-- 1. ¿Con quién vive usted? * (Hijo/Hija marcado) -->
                        <div class="question">
                        <div class="question-title required">1. ¿Con quién vive usted?</div>
                        <div class="option-group">
                            <label class="option"><input type="checkbox"> Amigo/Amiga</label>
                            <label class="option"><input type="checkbox"> Cuidador/a</label>
                            <label class="option"><input type="checkbox"> Hermano/Hermana</label>
                            <label class="option"><input type="checkbox" checked> Hijo/Hija</label>
                            <label class="option"><input type="checkbox"> Inquilino</label>
                            <label class="option"><input type="checkbox"> Nieto/Nieta</label>
                            <label class="option"><input type="checkbox"> Pareja</label>
                            <label class="option"><input type="checkbox"> Solo/Sola</label>
                            <label class="option"><input type="checkbox"> Otro</label>
                        </div>
                        </div>

                        <!-- 2. ¿Recibe ingresos económicos de manera permanente? * (radio, sin preselección) -->
                        <div class="question">
                        <div class="question-title required">2. ¿Recibe ingresos económicos de manera permanente?</div>
                        <div class="option-group">
                            <label class="option"><input type="radio" name="permanente"> Sí</label>
                            <label class="option"><input type="radio" name="permanente"> No</label>
                        </div>
                        </div>

                        <!-- 3. Seleccione por cuál de estos conceptos recibe usted ingresos económicos: * (lista completa) -->
                        <div class="question">
                        <div class="question-title required">3. Seleccione por cuál de estos conceptos recibe usted ingresos económicos:</div>
                        <div class="option-group">
                            <label class="option"><input type="checkbox"> Ayuda de la familia</label>
                            <label class="option"><input type="checkbox"> Becas</label>
                            <label class="option"><input type="checkbox"> Bonos de la Patria</label>
                            <label class="option"><input type="checkbox"> Emprendimiento</label>
                            <label class="option"><input type="checkbox"> Jubilación</label>
                            <label class="option"><input type="checkbox"> Misiones</label>
                            <label class="option"><input type="checkbox"> Pensión Amor Mayor</label>
                            <label class="option"><input type="checkbox"> Pensión IVSS</label>
                            <label class="option"><input type="checkbox"> Remesa</label>
                            <label class="option"><input type="checkbox"> Renta</label>
                            <label class="option"><input type="checkbox"> Trabajo asalariado</label>
                            <label class="option"><input type="checkbox"> Ninguna</label>
                        </div>
                        </div>

                        <!-- 4. El ingreso que percibe le alcanza para: * (Alimentación y Medicina marcados) -->
                        <div class="question">
                        <div class="question-title required">4. El ingreso que percibe le alcanza para:</div>
                        <div class="option-group">
                            <label class="option"><input type="checkbox" checked> Alimentación</label>
                            <label class="option"><input type="checkbox"> Entretenimiento</label>
                            <label class="option"><input type="checkbox" checked> Medicina</label>
                            <label class="option"><input type="checkbox"> Otro</label>
                            <label class="option"><input type="checkbox"> Ninguno</label>
                        </div>
                        </div>

                        <!-- 5. Vivienda: * (Propia marcada) -->
                        <div class="question">
                        <div class="question-title required">5. Vivienda:</div>
                        <div class="option-group">
                            <label class="option"><input type="checkbox"> Alquilado/a</label>
                            <label class="option"><input type="checkbox"> Arrimado/a</label>
                            <label class="option"><input type="checkbox"> Lugar de acogida</label>
                            <label class="option"><input type="checkbox" checked> Propia</label>
                            <label class="option"><input type="checkbox"> Ninguna</label>
                        </div>
                        </div>

                        <!-- 6. Tipo de vivienda: * (Apartamento marcado) -->
                        <div class="question">
                        <div class="question-title required">6. Tipo de vivienda:</div>
                        <div class="option-group">
                            <label class="option"><input type="checkbox" checked> Apartamento</label>
                            <label class="option"><input type="checkbox"> Casa</label>
                            <label class="option"><input type="checkbox"> Quinta</label>
                            <label class="option"><input type="checkbox"> Rancho</label>
                            <label class="option"><input type="checkbox"> Situación de calle</label>
                            <label class="option"><input type="checkbox"> Otro</label>
                            <label class="option"><input type="checkbox"> Ninguna</label>
                        </div>
                        </div>

                        <!-- Botones de navegación (Volver atrás, Volver al principio, Siguiente) -->
                        <div class="nav-buttons">
                        <div class="left-group">
                            <span class="nav-btn">Volver atrás</span>
                            <span class="nav-btn">Volver al principio</span>
                        </div>
                        <span class="nav-btn">Siguiente</span>
                        </div>

                    </div>
                    <button type="submit" class="btn btn-primary">Crear Categoría</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
