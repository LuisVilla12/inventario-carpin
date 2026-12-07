<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colaborador extends Model
{
    //
    protected $table = "colaboradors";
    protected $fillable = ["nombre","puesto","telefono","tipo","usuario","usuario_contrasena","correo_electronico","correo_contrasena","usuarioEK","usuarioEK_contrasena","direccion","area","validado"];

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class);
    }

}
