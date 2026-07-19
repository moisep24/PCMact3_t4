<?php

namespace Database\Factories;

use App\Models\DataCenter;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServidorFactory extends Factory
{
    public function definition(): array
    {
        return [
            
            'data_center_id' => DataCenter::inRandomOrder()->first()?->id ?? DataCenter::factory(),
            'nombre_host' => $this->faker->unique()->domainWord() . '-srv',
            'direccion_ip' => $this->faker->unique()->ipv4(),
            'sistema_operativo' => $this->faker->randomElement(['Ubuntu Server 24.04', 'Debian 12', 'CentOS Stream 9', 'Windows Server 2025']),
            'estado' => $this->faker->randomElement(['Activo', 'Inactivo', 'Mantenimiento']),
        ];
    }
}
