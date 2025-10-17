<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Students table - main student records
        Schema::create('students', function (Blueprint $table) {
            $table->string('lrn', 12)->primary(); // LRN as primary key (12 digits)
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('extension_name')->nullable(); // Jr, Sr, III, etc.
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->integer('age')->nullable();
            $table->decimal('height');
            $table->decimal('weight');
            $table->string('current_address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('zip_code')->nullable();
            $table->enum('grade_level', ['7', '8', '9', '10', '11', '12']);
            $table->enum('track', ['ABM', 'TVL-CSS', 'TVL-Cooking', 'TVL-Agriculture', 'TVL-Electrical', 'HUMMS'])->nullable(); // For Grade 11-12
            $table->string('previous_school')->nullable();
            $table->enum('enrollment_status', ['enrolled', 'not_enrolled', 'pending'])->default('not_enrolled');
            $table->boolean('promotion_check')->default(false);
            $table->string('password'); // Will store hashed password
            $table->timestamps();
            
            $table->index(['lrn', 'enrollment_status']);
        });

        // Guardian/Parent information table
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->string('student_lrn', 12);
            $table->enum('guardian_type', ['father', 'mother', 'guardian']);
            $table->string('full_name');
            $table->string('address');
            $table->string('contact_number');
            $table->string('emergency_contact')->nullable();
            $table->boolean('is_legal_guardian')->default(false);
            $table->timestamps();
            
            $table->foreign('student_lrn')->references('lrn')->on('students')->onDelete('cascade');
            $table->index('student_lrn');
        });

        // Enrollment applications table - for online enrollment submissions
        Schema::create('enrollment_applications', function (Blueprint $table) {
            $table->id();
            $table->string('student_lrn', 12);
            $table->string('current_address');
            $table->integer('age');
            $table->string('guardian_full_name');
            $table->string('guardian_address');
            $table->string('guardian_contact');
            $table->enum('application_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('submitted_at');
            $table->timestamps();
            
            $table->foreign('student_lrn')->references('lrn')->on('students')->onDelete('cascade');
            $table->index(['student_lrn', 'application_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_applications');
        Schema::dropIfExists('guardians');
        Schema::dropIfExists('students');
    }
};