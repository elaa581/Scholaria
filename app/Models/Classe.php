<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;
 protected $fillable =[
        'nom',
        'niveau',
        'capacite',];
 public function students(){
    return $this->hasMany(Student::class);
 }
 public function teacher(){
    return $this->belongsToMany(Teacher::class, 'classe_teacher');
 }
}
