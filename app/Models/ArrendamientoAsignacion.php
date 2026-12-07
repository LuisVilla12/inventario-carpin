<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArrendamientoAsignacion extends Model
{
    protected $table = "arrendamiento_asignacions";
    protected $fillable = ["arrendamiento_id","equipo_id","observaciones"];

    public function arrendamiento()
    {
        return $this->belongsTo(Arrendamiento::class);
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
