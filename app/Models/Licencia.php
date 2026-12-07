<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licencia extends Model
{
    //
    protected $table = "licencias";
    protected $fillable = ["nombre", "version", "estatus", "observaciones", "equipo_id"];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
