<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemandeAudience;
use App\Models\PlageHoraire;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

use App\Models\Audience;


class AdminAgentController extends Controller
{
    public function view_dmdaudience()
    {
         $demandes = DemandeAudience::orderBy('created_at', 'desc')->paginate(5);
        return view('Admin.AgentAdm.demandeaudience', compact('demandes'));
    }

    public function updateStatut(Request $request, $id)
{
    $request->validate([
        'statut' => 'required|in:Acceptée,Refusée',
    ]);

    $demande = DemandeAudience::findOrFail($id);
    $demande->statut = $request->statut;
    $demande->save();

    return redirect()->route('view_dmdaudience.index')->with('success', 'Statut mis à jour.');
}


//Plage Horaire
   public function view_plagehoraire()
    {
        $plages = PlageHoraire::orderBy('jour')->orderBy('heureDebut')->get();
         return view('Admin.AgentAdm.PlageHoraire', compact('plages'));
    }

    public function store(Request $request)
    {
        // Validation simple
        $validated = $request->validate([
            'jour' => 'required|string|max:255',
            'heureDebut' => 'required|date_format:H:i',
            'heureFin' => 'required|date_format:H:i|after:heureDebut',
        ]);

        PlageHoraire::create($validated);

        return redirect()->route('view_plagehoraire.index')->with('success', 'Plage horaire enregistrée avec succès !');
    }

    public function destroy($id)
    {
        $plage = PlageHoraire::findOrFail($id);
        $plage->delete();

        return redirect()->route('view_plagehoraire.index')->with('success', 'Plage horaire supprimée avec succès !');
    }

//Notification
public function view_notification()
    {
        $audiences = Audience::select(
            'audiences.*',
            'demande_audiences.nom',
            'demande_audiences.prenom',
            'demande_audiences.email',
            'demande_audiences.telephone',
            'demande_audiences.statut',
            'plage_horaires.jour',
            'plage_horaires.HeureDebut',
            'plage_horaires.HeureFin'
        )
        ->join('demande_audiences', 'audiences.id_demande', '=', 'demande_audiences.id_demande')
        ->join('plage_horaires', 'audiences.idPlage', '=', 'plage_horaires.idPlage')
        ->where('demande_audiences.statut', 'Terminée')
        ->orderBy('audiences.created_at', 'desc')
        ->get();

         return view('Admin.AgentAdm.Notification', compact('audiences'));
    }
//envoi msg
public function envoyerMessage($idAudience)
{
    $audience = Audience::with('demandeAudience')->findOrFail($idAudience);
    $demande = $audience->demandeAudience;

    $message = "Bonjour Mr {$demande->nom}, votre demande d'audience a été accordée. 
    Vous passerez le {$audience->dateAudience} à {$audience->heure}, au {$audience->lieu}.";

    try {
        Mail::raw($message, function ($m) use ($demande) {
            $m->to($demande->email)
              ->subject('Confirmation de votre audience');
        });

        $demande->statut = 'Tenue';
        $demande->save();

        return redirect()->back()->with('success', 'Message envoyé avec succès et statut mis à jour.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erreur lors de l\'envoi du message : ' . $e->getMessage());
    }  
}

}


/*
$audience = Audience::join('demande_audiences', 'audiences.id_demande', '=', 'demande_audiences.id_demande')
        ->join('plage_horaires', 'audiences.idPlage', '=', 'plage_horaires.idPlage')
        ->select(
            'audiences.*',
            'demande_audiences.nom',
            'demande_audiences.prenom',
            'demande_audiences.email',
            'plage_horaires.jour',
            'audiences.heure',
            'audiences.lieu'
        )
        ->where('audiences.idAudience', $id)
        ->firstOrFail();

    // Vérifier connexion internet
    try {
        $response = Http::timeout(5)->get('https://www.google.com');
        if ($response->failed()) {
            return back()->with('error', 'Connexion Internet non disponible.');
        }
    } catch (\Exception $e) {
        return back()->with('error', 'Connexion Internet non disponible.');
    }

    // Message
    $message = "Bonjour Mr {$audience->nom}, votre demande d'audience a été accordée. 
    Vous passerez le {$audience->jour} à {$audience->heure} au {$audience->lieu}.";

    // Envoi email
    Mail::raw($message, function ($mail) use ($audience) {
        $mail->to($audience->email)
            ->subject('Confirmation de votre audience');
    });

    // Mettre à jour statut en "Tenue"
    DB::table('demande_audiences')
        ->where('id_demande', $audience->id_demande)
        ->update(['statut' => 'Tenue']);

    return back()->with('success', 'Message envoyé avec succès.');*/ 
