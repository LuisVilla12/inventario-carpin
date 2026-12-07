<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    //
    protected $table = "asignacions";
    protected $fillable = [ "colaborador_id","equipo_id","fecha_asignacion","fecha_devolucion","observaciones","estado"];

    public function colaborador()
    {
        return $this->belongsTo(Colaborador::class);
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
