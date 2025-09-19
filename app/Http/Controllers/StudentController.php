<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Classe;
use App\Models\Student;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
  return response()->json(Student::all());
}


    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $classes = Classe::all();
    return response()->json($classes,200);
}

   public function store(StoreStudentRequest $request)
{
    $student = Student::create($request->validated());
    return response()->json($student, 201);
}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student=Student::findOrFail($id);
        return response()->json($student,200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
{
    $classes = Classe::all();
    return response()->json([
        'student' => $student,
        'classes' => $classes
    ], 200);
}

public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);
    $student->update($request->all());

    return response()->json([
        'message' => 'Élève mis à jour avec succès',
        'student' => $student
    ], 200);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student=Student::findOrFail($id);
        $student->delete();
        return response()->json(['message' => 'Élève supprimé avec succès']);

    }
}
