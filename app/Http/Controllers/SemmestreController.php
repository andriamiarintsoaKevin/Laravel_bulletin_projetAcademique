<?php

namespace App\Http\Controllers;

use App\Models\Semmestre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\SemmestreRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SemmestreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $semmestres = Semmestre::paginate();

        return view('semmestre.index', compact('semmestres'))
            ->with('i', ($request->input('page', 1) - 1) * $semmestres->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $semmestre = new Semmestre();

        return view('semmestre.create', compact('semmestre'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SemmestreRequest $request): RedirectResponse
    {
        Semmestre::create($request->validated());

        return Redirect::route('semmestres.index')
            ->with('success', 'Semestre creer avec succees.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $semmestre = Semmestre::find($id);

        return view('semmestre.show', compact('semmestre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $semmestre = Semmestre::find($id);

        return view('semmestre.edit', compact('semmestre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SemmestreRequest $request, Semmestre $semmestre): RedirectResponse
    {
        $semmestre->update($request->validated());

        return Redirect::route('semmestres.index')
            ->with('success', 'Semestre modifier avec succees');
    }

    public function destroy($id): RedirectResponse
    {
        Semmestre::find($id)->delete();

        return Redirect::route('semmestres.index')
            ->with('success', 'Semestre supprimer avec succees');
    }
}
