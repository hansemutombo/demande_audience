<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlageHoraire extends Model
{
    //use HasFactory;
    protected $table ='plage_horaires';
    protected $primaryKey ='idPlage';
    protected $fillable =['jour','heureDebut','heureFin'];
    public function audiences()
    {
        return $this->hasMany(Audience::class,'idPlage');
    }
}
