<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentAuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.dashboard');
        }
        
        return view('auth.student-login');
    }

    /**
     * Handle student login
     */
    public function login(Request $request)
    {
        $request->validate([
            'lrn' => 'required|string|size:12',
            'password' => 'required|string',
        ], [
            'lrn.required' => 'LRN is required.',
            'lrn.size' => 'LRN must be exactly 12 digits.',
            'password.required' => 'Password is required.',
        ]);

        $lrn = $request->lrn;
        $password = $request->password;

        // Find student by LRN
        $student = Student::where('lrn', $lrn)->first();

        if (!$student) {
            throw ValidationException::withMessages([
                'lrn' => ['No student record found with this LRN. Please contact the school admin.'],
            ]);
        }

        // Generate expected password based on LRN and surname
        $expectedPassword = Student::generatePassword($student->lrn, $student->last_name);

        // Check if provided password matches the expected pattern
        if ($password !== $expectedPassword) {
            throw ValidationException::withMessages([
                'password' => ['Invalid credentials. Password should be the last 6 digits of your LRN + first 3 letters of your surname.'],
            ]);
        }

        // Additional check against hashed password in database
        if (!Hash::check($password, $student->password)) {
            throw ValidationException::withMessages([
                'password' => ['Authentication failed. Please try again.'],
            ]);
        }

        // Log the student in
        Auth::guard('student')->login($student, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('student.dashboard'))
                        ->with('success', 'Welcome back, ' . $student->first_name . '!');
    }

    /**
     * Handle student logout
     */
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')
                        ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Get student dashboard
     */
    public function dashboard()
    {
        $student = Auth::guard('student')->user();
        
        if (!$student) {
            return redirect()->route('student.login');
        }

        return view('student.dashboard', compact('student'));
    }
}