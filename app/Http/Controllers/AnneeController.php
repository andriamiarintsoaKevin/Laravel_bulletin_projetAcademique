<?php

namespace App\Http\Controllers;

use App\Models\Annee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\AnneeRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AnneeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $annees = Annee::paginate();

        return view('annee.index', compact('annees'))
            ->with('i', ($request->input('page', 1) - 1) * $annees->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $annee = new Annee();

        return view('annee.create', compact('annee'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnneeRequest $request): RedirectResponse
    {
        Annee::create($request->validated());

        return Redirect::route('annees.index')
            ->with('success', 'Annee creer avec succees.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $annee = Annee::find($id);

        return view('annee.show', compact('annee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $annee = Annee::find($id);

        return view('annee.edit', compact('annee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnneeRequest $request, Annee $annee): RedirectResponse
    {
        $annee->update($request->validated());

        return Redirect::route('annees.index')
            ->with('success', 'Annee modifier avec succees');
    }

    public function destroy($id): RedirectResponse
    {
        Annee::find($id)->delete();

        return Redirect::route('annees.index')
            ->with('success', 'Annee supprimer avec succees');
    }
}
