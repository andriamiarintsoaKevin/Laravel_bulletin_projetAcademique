<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\View\View;
use App\Models\Coefficient;
use Illuminate\Http\Request;
use App\Http\Requests\MatiereRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $matieres = Matiere::with('coefficients')->get();
        $matieres = Matiere::orderBy('id', 'desc')->paginate(7);

        return view('matiere.index', compact('matieres'))
            ->with('i', ($request->input('page', 1) - 1) * $matieres->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $coefficients = Coefficient::all();
        $matiere = new Matiere();

        return view('matiere.create',  compact('coefficients'), compact('matiere'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MatiereRequest $request): RedirectResponse
    {
        Matiere::create([
            'matiere' => $request->matiere,
            'niveaux' => $request->niveaux,
            'coefficients_id' => $request->coefficients_id
        ]);

        return Redirect::route('matieres.index')
            ->with('success', 'Matiere creer avec succees.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $matiere = Matiere::find($id);

        return view('matiere.show', compact('matiere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $coefficients = Coefficient::all();
        $matiere = Matiere::find($id);

        return view('matiere.edit', compact('matiere'), compact('coefficients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MatiereRequest $request, Matiere $matiere): RedirectResponse
    {
        $matiere->update($request->validated());

        return Redirect::route('matieres.index')
            ->with('success', 'Matiere modifier avec succees');
    }

    public function destroy($id): RedirectResponse
    {
        Matiere::find($id)->delete();

        return Redirect::route('matieres.index')
            ->with('success', 'Matiere supprimer avec succees');
    }
}
