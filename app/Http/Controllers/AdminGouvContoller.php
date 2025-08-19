<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemandeAudience;
use App\Models\PlageHoraire;
use App\Models\Audience;

class AdminGouvContoller extends Controller
{
     public function view_dmdacceptee()
    {
       // $demandes = DemandeAudience::where('statut', 'Acceptée')->orderBy ('created_at','desc')->paginate(10);
       // return view('Admin.GouvAdmin.Audience_Acceptee',compact('demandes')) ;

        $demandes = DemandeAudience::where('statut', 'Acceptée')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

         $plages = PlageHoraire::all(); // pour le combobox

         return view('Admin.GouvAdmin.Audience_Acceptee', compact('demandes', 'plages'));
    }

    //Enregistrement Audience
    public function store(Request $request)
{
    $request->validate([
        'id_demande' => 'required|exists:demande_audiences,id_demande',
        'dateAudience' => 'required|date',
        'heure' => 'required',
        'lieu' => 'required|string',
        'idPlage' => 'required|exists:plage_horaires,idPlage'
    ]);

    // Enregistrer l'audience
    Audience::create([
        'id_demande' => $request->id_demande,
        'dateAudience' => $request->dateAudience,
        'heure' => $request->heure,
        'lieu' => $request->lieu,
        'idPlage' => $request->idPlage
    ]);

    // Mettre à jour le statut de la demande
    DemandeAudience::where('id_demande', $request->id_demande)
        ->update(['statut' => 'Terminée']);

    return redirect()->back()->with('success', 'Audience planifiée et statut mis à jour.');
    // return redirect()->route('view_dmdacceptee')->with('success', 'Audience planifiée et statut mis à jour.');
     // return view('Admin.GouvAdmin.Audience_Acceptee')->with('success', 'Audience planifiée et statut mis à jour.');
}

}
