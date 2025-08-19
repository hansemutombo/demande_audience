<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class audience extends Model
{
    protected $table ='audiences';
    protected $primaryKey ='idAudience';
    protected $fillable =['dateAudience','heure','lieu','id_demande','idPlage'];

    public function demandeAudience()
    {
        return $this->belongsTo(DemandeAudience::class,'id_demande');
    }

    public function plageHoraire()
    {
        return $this->belongsTo(PlageHoraire::class,'idPlage');
    }
}
