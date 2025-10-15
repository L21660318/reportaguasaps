<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        News::create([
            'title' => 'SAPSAM moderniza su sistema de distribución',
            'description' => 'Se implementaron nuevas tecnologías para mejorar la eficiencia del suministro de agua en Matehuala.',
            'image' => '/img/noticia1.jpg',
        ]);

        News::create([
            'title' => 'Campaña de concientización sobre ahorro de agua',
            'description' => 'La ciudadanía es invitada a participar en la campaña para el uso responsable del recurso.',
            'image' => '/img/noticia2.jpg',
        ]);

        News::create([
            'title' => 'Trabajos de mantenimiento en el sistema de drenaje',
            'description' => 'Se realizarán trabajos preventivos en colonias del norte de la ciudad durante esta semana.',
            'image' => '/img/noticia3.jpg',
        ]);
    }
}
