<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\EnrollmentApplication;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    /**
     * Show enrollment form
     */
    public function showEnrollmentForm()
    {
        $student = Auth::guard('student')->user();

        if (!$student->canEnrollOnline()) {
            return redirect()->route('student.dashboard')
                             ->with('error', 'You are not eligible for online enrollment at this time.');
        }

        // Fetch tracks from database enum only if student should see track selection
        $tracks = collect();
        if ($this->shouldShowTrackSelection($student)) {
            $column = DB::select("SHOW COLUMNS FROM students WHERE Field = 'track'")[0];
            preg_match('/^enum\((.*)\)$/', $column->Type, $matches);
            $tracks = collect(str_getcsv($matches[1], ',', "'"));
        }

        return view('student.enrollment', compact('student', 'tracks'));
    }

    /**
     * Handle enrollment form submission (auto-approve and auto-enroll)
     */
    public function submitEnrollment(Request $request)
    {
        $student = Auth::guard('student')->user();

        // Validate eligibility
        if (!$student->canEnrollOnline()) {
            return redirect()->route('student.dashboard')
                             ->with('error', 'You are not eligible for online enrollment.');
        }

        // Define validation rules
        $validationRules = [
            'lrn' => 'required|string|size:12|in:' . $student->lrn,
            'current_address' => 'required|string|max:255',
            'age' => 'required|integer|min:10|max:25',
            'guardian_type' => 'required|string|in:father,mother,guardian',
            'guardian_first_name' => 'required|string|max:255',
            'guardian_last_name' => 'required|string|max:255',
            'guardian_address' => 'required|string|max:255',
            'guardian_contact' => 'required|string|max:20',
            'is_legal_guardian' => 'nullable|boolean',
        ];

        // Only require track if student should see track selection
        if ($this->shouldShowTrackSelection($student)) {
            $validationRules['track'] = 'required|string|max:100';
        } else {
            $validationRules['track'] = 'nullable|string|max:100';
        }

        // Validate the request
        $validated = $request->validate($validationRules);

        // Check for duplicate guardians
        $duplicateError = $this->checkDuplicateGuardian($student, $validated);
        if ($duplicateError) {
            return back()->withInput()->with('error', $duplicateError);
        }

        DB::beginTransaction();
        try {
            // Calculate new grade level and promotion status FIRST
            $newGradeLevel = $student->grade_level;
            $wasPromoted = false;
            
            // Check if student is eligible for promotion
            if ($student->promotion_check == 1) {
                // Convert current grade level to integer, increment, then convert back to string
                $currentGrade = (int)$student->grade_level;
                $nextGrade = $currentGrade + 1;
                
                // Cap at grade 12 and convert back to string for ENUM
                if ($nextGrade > 12) {
                    $newGradeLevel = '12';
                } else {
                    $newGradeLevel = (string)$nextGrade;
                }
                $wasPromoted = true;
            }

            // Create enrollment application with auto-approved status
            $application = EnrollmentApplication::create([
                'student_lrn' => $student->lrn,
                'current_address' => $validated['current_address'],
                'age' => $validated['age'],
                'guardian_full_name' => $validated['guardian_first_name'] . ' ' . $validated['guardian_last_name'],
                'guardian_address' => $validated['guardian_address'],
                'guardian_contact' => $validated['guardian_contact'],
                'track' => $validated['track'] ?? null,
                'application_status' => 'approved', // Auto-approve
            ]);

            // Update student information
            $studentUpdateData = [
                'current_address' => $validated['current_address'],
                'age' => $validated['age'],
                'grade_level' => $newGradeLevel, // Set the new grade level as string
                'enrollment_status' => 'enrolled', // Directly enroll the student
                'is_enrolled' => true,
            ];

            // Only update track if student should see track selection
            if ($this->shouldShowTrackSelection($student)) {
                $studentUpdateData['track'] = $validated['track'];
            } else {
                // Keep the existing track if not eligible for track selection
                $studentUpdateData['track'] = $student->track;
            }

            // RESET promotion_check to 0 AFTER using it for promotion
            if ($wasPromoted) {
                $studentUpdateData['promotion_check'] = 0;
            }

            $student->update($studentUpdateData);

            // Create guardian record with legal guardian status
            Guardian::create([
                'student_lrn' => $student->lrn,
                'guardian_type' => $validated['guardian_type'],
                'first_name' => $validated['guardian_first_name'],
                'last_name' => $validated['guardian_last_name'],
                'address' => $validated['guardian_address'],
                'contact_number' => $validated['guardian_contact'],
                'emergency_contact' => $validated['guardian_contact'],
                'is_legal_guardian' => $validated['is_legal_guardian'] ?? false, // Use checkbox value, default to false
            ]);

            DB::commit();

            $successMessage = 'Enrollment completed successfully! You are now officially enrolled.';
            
            // Add promotion message if student was promoted
            if ($wasPromoted) {
                $successMessage .= ' You have been promoted to Grade ' . $newGradeLevel . '.';
            }

            return redirect()->route('student.dashboard')
                             ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                         ->with('error', 'An error occurred during enrollment: ' . $e->getMessage());
        }
    }

    /**
     * Show application status
     */
    public function showApplicationStatus()
    {
        $student = Auth::guard('student')->user();
        
        $latestApplication = $student->enrollmentApplications()
            ->latest()
            ->first();

        return view('student.application-status', compact('student', 'latestApplication'));
    }

    /**
     * Update student information
     */
    public function updateInfo(Request $request)
    {
        $student = Auth::guard('student')->user();
        
        $validated = $request->validate([
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'current_address' => 'nullable|string|max:255',
        ]);
        
        $student->update($validated);
        
        return redirect()->route('student.dashboard')
                         ->with('success', 'Student information updated successfully!');
    }

    /**
     * Update guardian information
     */
    public function updateGuardian(Request $request, Guardian $guardian)
    {
        // Check if student owns this guardian
        if ($guardian->student_lrn !== Auth::guard('student')->user()->lrn) {
            abort(403);
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'guardian_type' => 'required|string|in:father,mother,grandparent,sibling,other',
            'contact_number' => 'required|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',
        ]);

        // Split full name into first and last name
        $nameParts = explode(' ', $validated['full_name'], 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';

        // Check for duplicates (excluding current guardian)
        $duplicateError = $this->checkDuplicateGuardianForUpdate(
            $guardian->student_lrn, 
            $guardian->id,
            $validated['guardian_type'],
            $firstName,
            $lastName,
            $validated['contact_number']
        );

        if ($duplicateError) {
            return redirect()->route('student.dashboard')
                             ->with('error', $duplicateError);
        }

        // Update guardian
        $guardian->update([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'guardian_type' => $validated['guardian_type'],
            'contact_number' => $validated['contact_number'],
            'emergency_contact' => $validated['emergency_contact'],
        ]);

        return redirect()->route('student.dashboard')
                         ->with('success', 'Guardian information updated successfully!');
    }

    /**
     * Delete guardian
     */
    public function deleteGuardian(Guardian $guardian)
    {
        // Check if student owns this guardian
        if ($guardian->student_lrn !== Auth::guard('student')->user()->lrn) {
            abort(403);
        }
        
        // Prevent deletion of parents or legal guardians
        if (in_array($guardian->guardian_type, ['father', 'mother']) || $guardian->is_legal_guardian) {
            return redirect()->route('student.dashboard')
                             ->with('error', 'Cannot delete parents or legal guardians.');
        }
        
        $guardian->delete();
        
        return redirect()->route('student.dashboard')
                         ->with('success', 'Guardian deleted successfully!');
    }

    /**
     * Check if student should see track selection
     * Only show track if:
     * - Eligible for promotion (promotion_check == 1)
     * - Current grade level is 10 or 11 (about to enter SHS)
     */
    private function shouldShowTrackSelection($student): bool
    {
        // Convert to string comparison since grade_level is ENUM with string values
        return $student->promotion_check == 1 && ($student->grade_level == '10' || $student->grade_level == '11');
    }

    /**
     * Check for duplicate guardians
     * - Student can only have one father
     * - Student can only have one mother  
     * - Student can have multiple guardians
     * - Check for duplicate names and contact numbers
     */
    private function checkDuplicateGuardian($student, $validated): ?string
    {
        $guardianType = $validated['guardian_type'];
        $firstName = $validated['guardian_first_name'];
        $lastName = $validated['guardian_last_name'];
        $contactNumber = $validated['guardian_contact'];

        // Check if student already has a father/mother of the same type
        if (in_array($guardianType, ['father', 'mother'])) {
            $existingParent = Guardian::where('student_lrn', $student->lrn)
                ->where('guardian_type', $guardianType)
                ->first();

            if ($existingParent) {
                return "You already have a {$guardianType} registered. You cannot add another {$guardianType}.";
            }
        }

        // Check for duplicate name (same first name + last name + student)
        $existingByName = Guardian::where('student_lrn', $student->lrn)
            ->where('first_name', $firstName)
            ->where('last_name', $lastName)
            ->first();

        if ($existingByName) {
            return "A guardian with the name '{$firstName} {$lastName}' is already registered for this student.";
        }

        // Check for duplicate contact number (same contact + student)
        $existingByContact = Guardian::where('student_lrn', $student->lrn)
            ->where('contact_number', $contactNumber)
            ->first();

        if ($existingByContact) {
            return "The contact number '{$contactNumber}' is already registered for another guardian of this student.";
        }

        // Check for duplicate emergency contact (same emergency contact + student)
        $existingByEmergencyContact = Guardian::where('student_lrn', $student->lrn)
            ->where('emergency_contact', $contactNumber)
            ->first();

        if ($existingByEmergencyContact) {
            return "The emergency contact number '{$contactNumber}' is already registered for another guardian of this student.";
        }

        return null; // No duplicates found
    }

    /**
     * Check for duplicate guardians when updating
     */
    private function checkDuplicateGuardianForUpdate($studentLrn, $guardianId, $guardianType, $firstName, $lastName, $contactNumber): ?string
    {
        // Check if student already has a father/mother of the same type (excluding current guardian)
        if (in_array($guardianType, ['father', 'mother'])) {
            $existingParent = Guardian::where('student_lrn', $studentLrn)
                ->where('guardian_type', $guardianType)
                ->where('id', '!=', $guardianId)
                ->first();

            if ($existingParent) {
                return "You already have a {$guardianType} registered. You cannot have multiple {$guardianType}s.";
            }
        }

        // Check for duplicate name (same first name + last name + student, excluding current guardian)
        $existingByName = Guardian::where('student_lrn', $studentLrn)
            ->where('first_name', $firstName)
            ->where('last_name', $lastName)
            ->where('id', '!=', $guardianId)
            ->first();

        if ($existingByName) {
            return "A guardian with the name '{$firstName} {$lastName}' is already registered for this student.";
        }

        // Check for duplicate contact number (same contact + student, excluding current guardian)
        $existingByContact = Guardian::where('student_lrn', $studentLrn)
            ->where('contact_number', $contactNumber)
            ->where('id', '!=', $guardianId)
            ->first();

        if ($existingByContact) {
            return "The contact number '{$contactNumber}' is already registered for another guardian of this student.";
        }

        return null; // No duplicates found
    }
}