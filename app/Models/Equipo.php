<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    // protected $table = "equipos";
    protected $fillable = ["nombre","numero_serie","marca","modelo","tipo","procesador","ram","tipo_ram","almacenamiento","almacenamiento_tipo","observaciones","fecha_compra","fecha_baja","proveedor","factura","validado","so","so_version"];

    public function licencias()
    {
        return $this->hasMany(Licencia::class);
    }
    public function asignado(){
        return $this->hasOne(Asignacion::class);
    }
}
