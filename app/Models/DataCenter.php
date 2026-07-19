<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataCenter extends Model
{
    protected $fillable = ['nombre', 'ubicacion'];

    
    public function servidores(): HasMany
    {
        return $this->hasMany(Servidor::class);
    }
}