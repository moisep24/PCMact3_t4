<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    protected $fillable = ['nombre', 'puerto'];

    
    public function servidores(): BelongsToMany
    {
        return $this->belongsToMany(Servidor::class, 'servicio_servidor');
    }
}