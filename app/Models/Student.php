<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'lrn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lrn',
        'first_name',
        'middle_name',
        'last_name',
        'extension_name',
        'email',
        'phone',
        'date_of_birth',
        'age',
        'current_address',
        'city',
        'province',
        'zip_code',
        'grade_level',
        'track',
        'previous_school',
        'enrollment_status',
        'promotion_check',// Add this
        'height',
        'weight',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the full name of the student
     */
    public function getFullNameAttribute()
    {
        $name = $this->first_name;
        if ($this->middle_name) $name .= ' ' . $this->middle_name;
        $name .= ' ' . $this->last_name;
        if ($this->extension_name) $name .= ' ' . $this->extension_name;
        return $name;
    }

    /**
     * Generate password from LRN (last 6 digits + first 3 letters of surname)
     */
    public static function generatePassword($lrn, $lastName)
    {
        $lastSixDigits = substr($lrn, -6);
        $firstThreeLetters = strtoupper(substr($lastName, 0, 3));
        return $lastSixDigits . $firstThreeLetters;
    }

    /**
     * Set the password using the LRN and last name
     */
    public function setPasswordFromLrnAndSurname()
    {
        $generatedPassword = self::generatePassword($this->lrn, $this->last_name);
        $this->password = Hash::make($generatedPassword);
        return $generatedPassword; // for logging/testing
    }

    /**
     * Check if student can enroll online
     * Now allows resubmission for rejected students
     */
    public function canEnrollOnline(): bool
    {
        return in_array($this->enrollment_status, ['not_enrolled', 'rejected']);
    }

    /**
     * Get guardians relationship
     */
    public function guardians()
    {
        return $this->hasMany(Guardian::class, 'student_lrn', 'lrn');
    }

    /**
     * Get enrollment applications relationship
     */
    public function enrollmentApplications()
    {
        return $this->hasMany(EnrollmentApplication::class, 'student_lrn', 'lrn');
    }

    /**
     * Get the latest enrollment application
     */
    public function latestEnrollmentApplication()
    {
        return $this->hasOne(EnrollmentApplication::class, 'student_lrn', 'lrn')->latest();
    }

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate password when student is created
        static::creating(function ($student) {
            if (!$student->password) {
                $student->setPasswordFromLrnAndSurname();
            }
        });

        // Regenerate password when last name is updated
        static::updating(function ($student) {
            if ($student->isDirty('last_name')) {
                $student->setPasswordFromLrnAndSurname();
            }
        });
    }
}
