<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classe;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Pour Blade (actuel)

    // Pour Vue SPA (API JSON)
public function apiDashboard()
{
    // Nombre d'élèves par classe
    $classes = \App\Models\Classe::withCount('students')->get();
    $classesLabels = $classes->pluck('niveau');        // noms des classes
    $studentsData = $classes->pluck('students_count'); // nombre d'élèves par classe

    // Nombre de classes par professeur
    $teachers = \App\Models\Teacher::withCount('classes')->get();
    $teachersLabels = $teachers->pluck('nom');         // noms des profs
    $classesPerTeacher = $teachers->pluck('classes_count'); // nombre de classes

    // Total
    $studentsCount = \App\Models\Student::count();
    $teachersCount = \App\Models\Teacher::count();
    $classesCount = \App\Models\Classe::count();
    $absencesCount = 0; // tu peux calculer selon ton modèle

    return response()->json([
        'studentsCount' => $studentsCount,
        'teachersCount' => $teachersCount,
        'classesCount' => $classesCount,
        'absencesCount' => $absencesCount,
        'classesLabels' => $classesLabels,
        'studentsData' => $studentsData,
        'teachersLabels' => $teachersLabels,
        'classesPerTeacher' => $classesPerTeacher,
    ]);
}
}
