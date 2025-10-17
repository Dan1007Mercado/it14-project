<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Guardian;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample students for testing
        $students = [
            [
                'lrn' => '223456789012',
                'first_name' => 'Juan',
                'middle_name' => 'Cruz',
                'last_name' => 'Santos',
                'extension_name' => null,
                'email' => 'juan.santos@email.com',
                'phone' => '09123456789',
                'date_of_birth' => '2008-05-15',
                'age' => 16,
                'height' => 165.5,
                'weight' => 60.2,
                'current_address' => '123 Main Street, Barangay Central, Davao City',
                'city' => 'Davao City',
                'province' => 'Davao del Sur',
                'zip_code' => '8000',
                'grade_level' => '10',
                'track' => null,
                'previous_school' => 'Central Elementary School',
                'enrollment_status' => 'not_enrolled',
                'promotion_check' => true, // Eligible for promotion
                'password' => Hash::make('789012SAN'),
            ],
            [
                'lrn' => '234567890123',
                'first_name' => 'Maria',
                'middle_name' => 'Luna',
                'last_name' => 'Reyes',
                'extension_name' => null,
                'email' => 'maria.reyes@email.com',
                'phone' => '09234567890',
                'date_of_birth' => '2006-08-22',
                'age' => 18,
                'height' => 158.3,
                'weight' => 55.0,
                'current_address' => '456 Oak Avenue, Barangay Poblacion, Davao City',
                'city' => 'Davao City',
                'province' => 'Davao del Sur',
                'zip_code' => '8000',
                'grade_level' => '12',
                'track' => 'ABM',
                'previous_school' => 'ABC High School',
                'enrollment_status' => 'not_enrolled',
                'promotion_check' => false,
                'password' => Hash::make('890123REY'),
            ],
            [
                'lrn' => '345678901234',
                'first_name' => 'Jose',
                'middle_name' => 'Dela',
                'last_name' => 'Cruz',
                'extension_name' => 'Jr.',
                'email' => 'jose.cruz@email.com',
                'phone' => '09345678901',
                'date_of_birth' => '2007-12-03',
                'age' => 17,
                'height' => 170.0,
                'weight' => 65.5,
                'current_address' => '789 Pine Street, Barangay Matina, Davao City',
                'city' => 'Davao City',
                'province' => 'Davao del Sur',
                'zip_code' => '8000',
                'grade_level' => '11',
                'track' => 'HUMMS',
                'previous_school' => 'St. Mary High School',
                'enrollment_status' => 'enrolled',
                'promotion_check' => false,
                'password' => Hash::make('901234CRU'),
            ],
            [
                'lrn' => '456789012345',
                'first_name' => 'Ana',
                'middle_name' => 'Mae',
                'last_name' => 'Garcia',
                'extension_name' => null,
                'email' => 'ana.garcia@email.com',
                'phone' => '09456789012',
                'date_of_birth' => '2009-03-10',
                'age' => 15,
                'height' => 160.0,
                'weight' => 50.0,
                'current_address' => '321 Maple Drive, Barangay Buhangin, Davao City',
                'city' => 'Davao City',
                'province' => 'Davao del Sur',
                'zip_code' => '8000',
                'grade_level' => '9',
                'track' => null,
                'previous_school' => 'Sunshine Elementary School',
                'enrollment_status' => 'pending',
                'promotion_check' => true,
                'password' => Hash::make('012345GAR'),
            ],
        ];

        foreach ($students as $studentData) {
            $student = Student::create($studentData);
            
            // Create sample guardian data for each student
            Guardian::create([
                'student_lrn' => $student->lrn,
                'guardian_type' => 'father',
                'full_name' => 'Father of ' . $student->first_name,
                'address' => $student->current_address,
                'contact_number' => '09' . rand(100000000, 999999999),
                'emergency_contact' => '09' . rand(100000000, 999999999),
                'is_legal_guardian' => true,
            ]);

            Guardian::create([
                'student_lrn' => $student->lrn,
                'guardian_type' => 'mother',
                'full_name' => 'Mother of ' . $student->first_name,
                'address' => $student->current_address,
                'contact_number' => '09' . rand(100000000, 999999999),
                'emergency_contact' => '09' . rand(100000000, 999999999),
                'is_legal_guardian' => false,
            ]);
        }

        echo "Sample students created successfully!\n\n";
        echo "Login Credentials for Testing:\n";
        echo "=============================\n";
        
        foreach ($students as $studentData) {
            echo "LRN: {$studentData['lrn']}\n";
            echo "Name: {$studentData['first_name']} {$studentData['last_name']}\n";
            echo "Password: [set manually or use Hash::make]\n";
            echo "Status: {$studentData['enrollment_status']}\n";
            echo "Promotion Check: " . ($studentData['promotion_check'] ? 'Yes' : 'No') . "\n";
            echo "------------------------\n";
        }
    }
}
