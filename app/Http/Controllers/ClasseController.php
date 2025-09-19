<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClasseRequest;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classe= Classe::all();
        return response()->json($classe,200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClasseRequest $request)
    {
        $classe = Classe::create($request->validated());
        return response()->json($classe,200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $classe= Classe::findOrFail($id);
        return response()->json($classe,200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classe $classe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $classe = Classe::findOrFail($id);

    // Validation directement dans le contrôleur
    $validated = $request->validate([
        'nom' => 'nullable|string|max:255',
        'niveau' => 'nullable|string|max:255',
        'capacite' => 'nullable|integer|min:1|max:999',
    ]);

    // Mettre à jour uniquement les champs envoyés
    $classe->update($validated);

    return response()->json($classe, 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $classe= Classe::find($id);
        $classe->delete();
        return response()->json(['massage'=>"c'est classe est supprime"],202);
    }
}
