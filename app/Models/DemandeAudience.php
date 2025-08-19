<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeAudience extends Model
{
    //use HasFactory;
     protected $primaryKey = 'id_demande';
    public $incrementing = true;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone',
        'type_audience', 'date_dmd', 'objet',
        'piece_jointe', 'code_suivi', 'statut',
    ];
}
