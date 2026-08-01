<?php

namespace App\Http\Controllers;

use App\Models\Classee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ClasseeRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ClasseeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $classees = Classee::orderBy('id', 'desc')->paginate(7);

        return view('classee.index', compact('classees'))
            ->with('i', ($request->input('page', 1) - 1) * $classees->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $classee = new Classee();

        return view('classee.create', compact('classee'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClasseeRequest $request): RedirectResponse
    {
        Classee::create($request->validated());

        return Redirect::route('classees.index')
            ->with('success', 'Classee creer avec succees.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $classee = Classee::find($id);

        return view('classee.show', compact('classee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $classee = Classee::find($id);

        return view('classee.edit', compact('classee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClasseeRequest $request, Classee $classee): RedirectResponse
    {
        $classee->update($request->validated());

        return Redirect::route('classees.index')
            ->with('success', 'Classee modifier avec succees');
    }

    public function destroy($id): RedirectResponse
    {
        Classee::find($id)->delete();

        return Redirect::route('classees.index')
            ->with('success', 'Classee supprimer avec succees');
    }
}
