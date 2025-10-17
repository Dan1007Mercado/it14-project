<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_lrn',
        'current_address',
        'age',
        'guardian_full_name',
        'guardian_address',
        'guardian_contact',
        'application_status',
        'submitted_at',
        'track',
        'height',
        'weight',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    /**
     * Get the student that owns this enrollment application
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_lrn', 'lrn');
    }

    /**
     * Boot method to set submitted_at automatically and auto-approve
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($application) {
            if (!$application->submitted_at) {
                $application->submitted_at = now();
            }

            // Auto-approve the application
            if (!$application->application_status) {
                $application->application_status = 'approved';
            }
        });

        // Auto-enroll student when application is created and approved
        static::created(function ($application) {
            if ($application->application_status === 'approved' && $application->student) {
                $application->student->update([
                    'enrollment_status' => 'enrolled',
                    'is_enrolled' => true,
                ]);
            }
        });
    }
}