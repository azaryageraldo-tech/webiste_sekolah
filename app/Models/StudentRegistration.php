<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nisn',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'address',
        'father_name',
        'mother_name',
        'parent_phone',
        'previous_school',
        'path_photo',
        'path_birth_certificate',
        'path_family_card',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}