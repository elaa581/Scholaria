<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherRequest;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Retourner la liste de tous les professeurs.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return response()->json($teachers, 200);
    }

    /**
     * Ajouter un nouveau professeur.
     */
    public function store(StoreTeacherRequest $request)
    {
        $teacher = Teacher::create($request->validated());
        return response()->json([
            'message' => 'Prof ajouté avec succès ✅',
            'teacher' => $teacher
        ], 201);
    }

    /**
     * Retourner les infos d’un professeur.
     */
    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return response()->json($teacher, 200);
    }

    /**
     * Mettre à jour un professeur.
     */
    public function update(Request $request, $id)
{
    $teacher = Teacher::findOrFail($id);

    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:teachers,email,' . $teacher->id,
        'cin' => 'required|string|unique:teachers,cin,' . $teacher->id,
    ]);

    $teacher->update($request->all());

    return response()->json($teacher);
}


    /**
     * Supprimer un professeur.
     */
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return response()->json([
            'message' => 'Ce prof est supprimé ❌'
        ], 200);
    }
}

