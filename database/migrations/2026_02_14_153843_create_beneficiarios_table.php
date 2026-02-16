<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beneficiarios', function (Blueprint $table) {
            $table->id();
            // 1. DATOS PERSONALES
            $table->string('nombre_apellido');
            $table->string('cedula')->unique();
            $table->enum('sexo', ['M', 'F', 'Otro'])->nullable();
            $table->unsignedTinyInteger('edad');
            $table->string('nivel_instruccion')->nullable(); // ej: Primaria, Secundaria, Técnico, Universitario

            // 2. DATOS DE CONTACTO Y UBICACIÓN
            $table->string('telefono');
            $table->string('telefono_alternativo')->nullable();
            $table->string('estado');
            $table->string('municipio');
            $table->string('parroquia');
            $table->string('calle_avenida');
            $table->string('sector');
            $table->string('nro_casa_apto');
            $table->text('punto_referencia')->nullable();

            // 3. DATOS SOCIOECONÓMICOS
            $table->string('con_quien_vive'); // opción única: amigo/amiga, cuidador/a, etc.
            $table->boolean('recibe_ingresos'); // true = Sí, false = No
            $table->json('conceptos_ingresos')->nullable(); // múltiple: ayuda familia, becas, etc.
            $table->json('ingreso_alcanza_para')->nullable(); // múltiple: alimentación, medicina, etc.
            $table->string('vivienda'); // opción única: alquilado, propia, etc.
            $table->string('tipo_vivienda'); // opción única: casa, apartamento, etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiarios');
    }
};
