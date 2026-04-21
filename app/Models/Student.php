<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    public $timestamps = false; // table référentielle

    protected $fillable = [
        'matricule',
        'first_name',
        'last_name',
        'email',
        'filiere',
        'school',
        'lpi',
    ];

    /**
     * Relation inverse (optionnelle)
     */
    public function user()
    {
        return $this->hasOne(User::class, 'matricule', 'matricule');
    }

    /**
     * Nom complet
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
