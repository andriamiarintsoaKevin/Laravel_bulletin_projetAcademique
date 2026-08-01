<?php

namespace App\Http\Controllers;

use App\Models\Annee;
use App\Models\Bulletin;
use App\Models\Etudiant;
use App\Models\Semmestre;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\BulletinRequest;
use Illuminate\Support\Facades\Redirect;

class BulletinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $bulletins = Bulletin::with('etudiant')->get();
        $bulletins = Bulletin::with('annee')->get();
        $bulletins = Bulletin::with('semmestre')->get();
        $bulletins = Bulletin::orderBy('id', 'desc')->paginate(8);

        return view('bulletin.index', compact('bulletins'))
            ->with('i', ($request->input('page', 1) - 1) * $bulletins->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $etudiants = Etudiant::all();
        $annees = Annee::all();
        $semmestres = Semmestre::all();
        $bulletin = new Bulletin();
        return view('bulletin.create', [
            'etudiants' => $etudiants,
            'annees' => $annees,
            'semmestres' => $semmestres,
            'bulletin' => $bulletin
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BulletinRequest $request): RedirectResponse
    {
        $existingBulletin = Bulletin::where('etudiants_id', $request->etudiants_id)
            ->where('semmestres_id', $request->semmestres_id)
            ->where('annees_id', $request->annees_id)
            ->first();

        if ($existingBulletin) {
            return redirect()->route('bulletins.index')->withErrors(['error' => 'Un bulletin existe déjà pour cet étudiant, ce semestre et cette année.']);
        }
        Bulletin::create($request->validated());


        return Redirect::route('contenirs.create');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $bulletin = Bulletin::with(['etudiant', 'semmestre', 'annee', 'contenirs.matiere.coefficients'])->findOrFail($id);

        $data = [
            'id' => $bulletin->id,
            'nomE' => $bulletin->etudiant->nom,
            'prenomE' => $bulletin->etudiant->prenom,
            'classeE' => $bulletin->etudiant->classees->classe,
            'semm' => $bulletin->semmestre->semmestre,
            'annee' => $bulletin->annee->annees_Scolaire,
            'contenirs' => $bulletin->contenirs,
        ];

        // Générer le PDF
        $pdf = Pdf::loadView('pdf', $data);

        return $pdf->stream('bulletin.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $etudiants = Etudiant::all();
        $annees = Annee::all();
        $semmestres = Semmestre::all();
        $bulletin = Bulletin::find($id);

        return view('bulletin.edit',  [
            'etudiants' => $etudiants,
            'annees' => $annees,
            'semmestres' => $semmestres,
            'bulletin' => $bulletin
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BulletinRequest $request, Bulletin $bulletin): RedirectResponse
    {
        $bulletin->update($request->validated());

        return Redirect::route('bulletins.index')
            ->with('success', 'Bulletin updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Bulletin::find($id)->delete();

        return Redirect::route('bulletins.index')
            ->with('success', 'Bulletin supprimer avec succees');
    }
}
