<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servidor extends Model
{
    use HasFactory;

    
    protected $table = 'servidores';

    protected $fillable = [
        'data_center_id', 
        'nombre_host', 
        'direccion_ip', 
        'sistema_operativo', 
        'estado'
    ];

  
    public function dataCenter(): BelongsTo
    {
        return $this->belongsTo(DataCenter::class);
    }

   
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'servicio_servidor');
    }
}