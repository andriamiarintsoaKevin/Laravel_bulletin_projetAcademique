<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Classee;
use App\Models\Coefficient;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Contracts\View\View;
use PhpParser\Builder\Class_;

class GraphController extends Controller
{
    public function showMap(): View
    {
        // DASHBOARD
        $utilisateur = User::count();
        $etudiant = Etudiant::count();
        $nbrclasse = Classee::count();
        $nbrMat = Matiere::count();

        // $bulletins = Bulletin::all()->orderBy('id', 'desc')->take(1);
        $bulletins = Bulletin::orderBy('id', 'desc')->take(3)->get();

        $classes = Classee::withCount('etudiants')->get();

        // Extraire les noms des classes pour les labels
        $labels = $classes->pluck('classe');
        // Extraire le nombre d'étudiants pour chaque classe
        $prices = $classes->pluck('etudiants_count');


        $coefficients = Coefficient::withCount('matieres')->get();

        // Extraire les noms des classes pour les labels
        $coefLabels = $coefficients->pluck('coefficient');
        // $coefLabels = [$labels, $coefLabel];
        // Extraire le nombre d'étudiants pour chaque classe
        $coefCounts = $coefficients->pluck('matieres_count');

        // Passer les données à la vue
        return view('dashboard.showMap', [
            'labels' => $labels,
            'prices' => $prices,
            'coefLabels' => $coefLabels,
            'coefCounts' => $coefCounts,
            'utilisateur' => $utilisateur,
            'etudiant' => $etudiant,
            'nbrclasse' => $nbrclasse,
            'nbrMat' => $nbrMat,
            'bulletins' => $bulletins
        ]);
    }
}
