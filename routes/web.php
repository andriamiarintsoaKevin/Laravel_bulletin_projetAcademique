<?php

use App\Models\Matiere;
use App\Models\Bulletin;
use App\Models\Etudiant;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnneeController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\ClasseeController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\ContenirController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\SemmestreController;
use App\Http\Middleware\PreventBackAfterLogin;
use App\Http\Controllers\CoefficientController;
use App\Http\Middleware\PreventBackAfterLogout;

// Route::get('/', function () {
//     return view('recherche');
// });
// Route pour afficher les deux graphiques
Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/dashboard', [GraphController::class, 'showMap'])->name('dashboard')->middleware('auth');;
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');;
Route::resource('matieres', MatiereController::class)->middleware('auth')->middleware('auth');
Route::resource('semmestres', SemmestreController::class)->middleware('auth');
Route::resource('coefficients', CoefficientController::class)->middleware('auth');
Route::resource('annees', AnneeController::class)->middleware('auth');
Route::resource('bulletins', BulletinController::class)->middleware('auth');
Route::resource('classees', ClasseeController::class)->middleware('auth');
Route::resource('etudiants', EtudiantController::class)->middleware('auth');
Route::get('/recherche-etudiant', function (Request $request) {
    $search = $request->input('search');
    $etudiants = Etudiant::search($search)->get();
    return view('etudiant.show', [
        'etudiants' => $etudiants
    ]);
});
Route::get('/recherche-matiere', function (Request $request) {
    $search = $request->input('search');
    $matieres = Matiere::search($search)->get();
    return view('matiere.show', [
        'matieres' => $matieres
    ]);
});
Route::get('/recherche-bulletin', function (Request $request) {
    $search = $request->input('search'); // Première date
    $search2 = $request->input('search2'); // Deuxième date

    if ($search && $search2) {
        $filteredBulletins = Bulletin::whereBetween('date_bulletin', [$search, $search2])->get();
    } else {
        $filteredBulletins = Bulletin::all();
    }

    return view('bulletin.show', [
        'bulletins' => $filteredBulletins
    ]);
});

Route::resource('contenirs', ContenirController::class)->middleware('auth');


// APRES LOGIN
Route::middleware([PreventBackAfterLogin::class])->group(function () {
    Auth::routes(); // Routes d'authentification
});

// APRES LOGOUT
Route::middleware(['auth', PreventBackAfterLogout::class])->group(function () {
    Route::get('/dashboard', [GraphController::class, 'showMap'])->name('dashboard');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::resource('matieres', MatiereController::class);
    Route::resource('semmestres', SemmestreController::class);
    Route::resource('coefficients', CoefficientController::class);
    Route::resource('annees', AnneeController::class);
    Route::resource('bulletins', BulletinController::class);
    Route::resource('classees', ClasseeController::class);
    Route::resource('etudiants', EtudiantController::class);
    Route::resource('contenir', ContenirController::class);
});
