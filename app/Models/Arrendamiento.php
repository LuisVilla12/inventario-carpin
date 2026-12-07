<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arrendamiento extends Model
{
    protected $table = "arrendamientos";
    protected $fillable = ["nombre","fecha_arrendamiento","fecha_devolucion","observaciones"];

    public function asignaciones()
    {
        return $this->hasMany(ArrendamientoAsignacion::class);
    }
}
