<?php

namespace App\Http\Controllers;

use App\Models\Classee;
use App\Models\Bulletin;
use App\Models\Contenir;
use App\Models\Etudiant;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ContenirRequest;
use App\Models\Matiere;
use Illuminate\Support\Facades\Redirect;
use PhpParser\Node\NullableType;

class ContenirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $maxIdB = Bulletin::max('Id');
        $contenirs = Contenir::where('bulletins_id', '=', $maxIdB)->paginate();
        $semE = Bulletin::with('semmestre')->find($maxIdB);
        $annE = Bulletin::with('annee')->find($maxIdB);
        $IdEtud = Bulletin::with('etudiant')->find($maxIdB);

        $nomE = $IdEtud?->etudiant?->nom ?? ' non disponible';
        $prenomE = $IdEtud?->etudiant?->prenom ?? ' non disponible';
        $classeE = $IdEtud?->etudiant?->classees->classe ?? ' non disponible';
        $semm = $semE?->semmestre?->semmestre ?? 'non disponible';
        $annee = $annE?->annee?->annees_Scolaire ?? 'non disponible';

        $contenir = Contenir::with('matiere')->get();


        return view('contenir.index', [
            'contenirs' => $contenirs,
            'maxIdB' => $maxIdB,
            'nomE' => $nomE,
            'prenomE' => $prenomE,
            'classeE' => $classeE,
            'semm' => $semm,
            'annee' => $annee,
            'contenir' => $contenir

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $matieres = Matiere::all();
        $contenir = new Contenir();
        $maxIdB = Bulletin::max('Id');

        return view('contenir.create', [
            'matieres' => $matieres,
            'contenir' => $contenir,
            'maxIdB' => $maxIdB
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContenirRequest $request): RedirectResponse
    {
        Contenir::create($request->validated());

        return Redirect::route('contenirs.index')
            ->with('success', 'Note ajouter avec succeer.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $contenir = Contenir::find($id);

        return view('contenir.show', compact('contenir'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $contenir = Contenir::find($id);

        return view('contenir.edit', compact('contenir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContenirRequest $request, Contenir $contenir): RedirectResponse
    {
        $contenir->update($request->validated());

        return Redirect::route('contenirs.index')
            ->with('success', 'Contenir updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Contenir::find($id)->delete();

        return Redirect::route('contenirs.index')
            ->with('success', 'Contenir deleted successfully');
    }
}
