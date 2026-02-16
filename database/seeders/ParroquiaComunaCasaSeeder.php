<?php

namespace Database\Seeders;

use App\Models\CasaDeAbuelo;
use App\Models\Comuna;
use App\Models\Estado;
use App\Models\Municipio;
use App\Models\Parroquia;
use Illuminate\Database\Seeder;

class ParroquiaComunaCasaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Crear estado
        $estado = Estado::firstOrCreate(['nombre' => 'Distrito Capital']);

        // Crear municipio asociado al estado
        $municipio = Municipio::firstOrCreate([
            'nombre' => 'Libertador',
            'estado_id' => $estado->id
        ]);
            // Parroquias (ejemplo)
        $laPastora = Parroquia::create(['nombre' => 'La Pastora', 'municipio_id' => 1]); // Asume municipio_id=1 para Caracas
        $elRecreo = Parroquia::create(['nombre' => 'El Recreo', 'municipio_id' => 1]);
        $coche = Parroquia::create(['nombre' => 'Coche', 'municipio_id' => 1]);

        // Comunas
        $comunaLidice = Comuna::create(['nombre' => 'Altos de Lídice', 'parroquia_id' => $laPastora->id]);
        $comunaAponwao = Comuna::create(['nombre' => 'Aponwao', 'parroquia_id' => $elRecreo->id]);
        $comunaAliPrimera = Comuna::create(['nombre' => 'Alí Primera Siglo XXI', 'parroquia_id' => $coche->id]);

        // Casas de abuelos - basado en información real [citation:1][citation:2][citation:3]
        CasaDeAbuelo::create([
            'nombre' => 'Casa de los Abuelos de Los Altos de Lídice',
            'direccion' => 'Sector Lídice, parroquia La Pastora',
            'comuna_id' => $comunaLidice->id
        ]);

        CasaDeAbuelo::create([
            'nombre' => 'Casa de los Abuelos Divina Pastora',
            'direccion' => 'Esquina de Torrero, parroquia La Pastora',
            'comuna_id' => $comunaLidice->id
        ]);

        CasaDeAbuelo::create([
            'nombre' => 'Casa de Abuelos Comuna Aponwao',
            'direccion' => 'Parroquia El Recreo (antiguo museo de la Opep)',
            'comuna_id' => $comunaAponwao->id
        ]);

        // Para la Comuna Alí Primera, hay 40 círculos de abuelos según la noticia [citation:6]
        CasaDeAbuelo::create([
            'nombre' => 'Casa de los Abuelos Alí Primera',
            'direccion' => 'Parroquia Coche',
            'comuna_id' => $comunaAliPrimera->id
        ]);
    }
}
