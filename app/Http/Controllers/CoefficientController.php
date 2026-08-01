<?php

namespace App\Http\Controllers;

use App\Models\Coefficient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CoefficientRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class CoefficientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $coefficients = Coefficient::paginate();

        return view('coefficient.index', compact('coefficients'))
            ->with('i', ($request->input('page', 1) - 1) * $coefficients->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $coefficient = new Coefficient();

        return view('coefficient.create', compact('coefficient'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CoefficientRequest $request): RedirectResponse
    {
        Coefficient::create($request->validated());

        return Redirect::route('coefficients.index')
            ->with('success', 'Coefficient creer avec succees.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $coefficient = Coefficient::find($id);

        return view('coefficient.show', compact('coefficient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $coefficient = Coefficient::find($id);

        return view('coefficient.edit', compact('coefficient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CoefficientRequest $request, Coefficient $coefficient): RedirectResponse
    {
        $coefficient->update($request->validated());

        return Redirect::route('coefficients.index')
            ->with('success', 'Coefficient modifier avec succees');
    }

    public function destroy($id): RedirectResponse
    {
        Coefficient::find($id)->delete();

        return Redirect::route('coefficients.index')
            ->with('success', 'Coefficient supprimer avec succees');
    }
}
