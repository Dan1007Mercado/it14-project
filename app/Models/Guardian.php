<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_lrn',
        'guardian_type',
        'first_name',
        'last_name',
        'address',
        'contact_number',
        'emergency_contact',
        'is_legal_guardian',
    ];

    protected $casts = [
        'is_legal_guardian' => 'boolean',
    ];

    /**
     * Get the full name of the guardian
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the student that owns this guardian record
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_lrn', 'lrn');
    }
}