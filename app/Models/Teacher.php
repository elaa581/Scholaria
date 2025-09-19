<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory; // utiliser directement HasFactory

    protected $fillable = ['nom','prenom','email','address','phone','cin'];

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'classe_teacher');
    }
}

