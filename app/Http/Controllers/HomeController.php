<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\DemandeAudience;


class HomeController extends Controller
{
  public function index()
  {
    return view('home.userpage');
  }

    public function redirect()
    {
        $usertype = Auth::user()->usertype;
        if($usertype == '1')
          {
            return view('Admin.GouvAdmin.Gouv');
          }
          else if($usertype == '2')
          {
            return view('Admin.AdminAdm.Admin');
          }
          else
          {
            return view('Admin.AgentAdm.agent');
          }
    }
    public function demande()
    {
      return view('home.demande');
    }
    //
     public function store(Request $request)
    {
       $request->validate([
        'nom' => 'required|string|max:100',
        'prenom' => 'required|string|max:100',
        'email' => 'required|email',
        'telephone' => 'required|string|max:20',
        'type_audience' => 'required|string|max:100',
        'objet' => 'required|string',
        'piece_jointe' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $fileName = null;

    // Vérifie s'il y a un fichier
    if ($request->hasFile('piece_jointe')) {
        $file = $request->file('piece_jointe');

        // Génère un nom unique
        $fileName = time() . '.' . $file->getClientOriginalExtension();

        // Sauvegarde dans public/pieces_jointes
        $file->move(public_path('pieces_jointes'), $fileName);
    }

    // Génération du code de suivi
    $codeSuivi = 'AUD-' . strtoupper(Str::random(8));

    // Enregistrement
    DemandeAudience::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'type_audience' => $request->type_audience,
        'date_dmd' => now()->toDateString(),
        'objet' => $request->objet,
        'piece_jointe' => $fileName, // On garde juste le nom du fichier
        'code_suivi' => $codeSuivi,
        'statut' => 'En attente',
    ]);

    return redirect()->back()->with('success', "Demande enregistrée. Code de suivi : $codeSuivi");
    }

    //recherche
    public function rechercher()
    {
       $dmd = collect(); // collection vide
       return view('Home.rechercher', compact('dmd'));
    }
    //code pour la recherche d'une commande 
     public function searchdata(Request $request) 
     { 
       $searchText=$request->search; 
        $dmd =demandeaudience::where('code_suivi','LIKE',"%$searchText%")
        ->orwhere('nom','LIKE',"%$searchText%") 
         ->orwhere('email','LIKE',"%$searchText%") 
         ->orwhere('telephone','LIKE',"%$searchText%")->get();
        return view('Home.rechercher',compact('dmd')); 
        
     }
}
/*
        $searchText=$request->search; 
        $dmde =DemandeAudience::where('code_suivi','LIKE',"%$searchText%") 
         ->orwhere('nom','LIKE',"%$searchText%") 
         ->orwhere('email','LIKE',"%$searchText%") 
         ->orwhere('telephone','LIKE',"%$searchText%")->get(); 
        
        return view('Home.rechercher',compact('dmde')); **/