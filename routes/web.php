<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAgentController;
use App\Http\Controllers\AdminGouvContoller; 
                         

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

route::get('/',[HomeController::class,'index']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

route::get('/redirect',[HomeController::class,'redirect']);

//--------Route demande d'audience partie Home
route::get('/demande',[HomeController::class,'demande']);
route::Post('/demande/store',[HomeController::class, 'store'])->name('demande.store');

               //Recherche
route::get('/recherche',[HomeController::class,'rechercher']);
Route::get('/search',[HomeController::class,'searchdata']); 

//Fin Home

//--------Partie Admin Agent-------
route::get('/view_dmdaudience',[AdminAgentController::class,'view_dmdaudience'])->name('view_dmdaudience.index');
Route::post('/demandes/{id}/statut', [AdminAgentController::class, 'updateStatut'])->name('demandes.updateStatut');

                     //Plage Horaire
route::get('/view_plagehoraire',[AdminAgentController::class,'view_plagehoraire'])->name('view_plagehoraire.index');
Route::post('/plage-horaires', [AdminAgentController::class, 'store'])->name('plageHoraires.store');
Route::delete('/plage-horaires/{id}', [AdminAgentController::class, 'destroy'])->name('plageHoraires.destroy');

//notification
//route::get('/view_notification',[AdminAgentController::class,'view_notification'])->name('view_notification.index');
Route::get('/view_notification', [AdminAgentController::class, 'view_notification'])->name('audiences.liste');
Route::post('/audiences/envoyer-message/{id}', [AdminAgentController::class, 'envoyerMessage'])->name('audiences.envoyerMessage');



//******FIN Admin Agent**********

//Route Gouverneur

route::get('/view_dmdacceptee',[AdminGouvContoller::class,'view_dmdacceptee'])->name('view_dmdacceptee.index');;
Route::post('/audiences', [AdminGouvContoller::class, 'store'])->name('audiences.store');



