<?php

namespace App\Http\Controllers\Api;

use App\Models\Matiere;
use Illuminate\Http\Request;
use App\Http\Requests\MatiereRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\MatiereResource;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $matieres = Matiere::paginate();

        return MatiereResource::collection($matieres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MatiereRequest $request): JsonResponse
    {
        $matiere = Matiere::create($request->validated());

        return response()->json(new MatiereResource($matiere));
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere): JsonResponse
    {
        return response()->json(new MatiereResource($matiere));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MatiereRequest $request, Matiere $matiere): JsonResponse
    {
        $matiere->update($request->validated());

        return response()->json(new MatiereResource($matiere));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Matiere $matiere): Response
    {
        $matiere->delete();

        return response()->noContent();
    }
}
