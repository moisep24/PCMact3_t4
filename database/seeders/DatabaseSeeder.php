<?php

namespace Database\Seeders;

use App\Models\DataCenter;
use App\Models\Servicio;
use App\Models\Servidor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $datacenters = collect([
            DataCenter::create(['nombre' => 'DC-Norte', 'ubicacion' => 'Monterrey']),
            DataCenter::create(['nombre' => 'DC-Sur', 'ubicacion' => 'Oaxaca']),
            DataCenter::create(['nombre' => 'DC-Cloud-AWS', 'ubicacion' => 'Virginia (us-east-1)']),
        ]);

        
        $servicios = collect([
            Servicio::create(['nombre' => 'SSH', 'puerto' => 22]),
            Servicio::create(['nombre' => 'HTTP (Nginx)', 'puerto' => 80]),
            Servicio::create(['nombre' => 'HTTPS (Apache)', 'puerto' => 443]),
            Servicio::create(['nombre' => 'MySQL', 'puerto' => 3306]),
            Servicio::create(['nombre' => 'PostgreSQL', 'puerto' => 5432]),
        ]);

        
        $servidores = Servidor::factory(10)->create();

        
        $servidores->each(function ($servidor) use ($servicios) {
            $servidor->servicios()->attach(
                $servicios->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}