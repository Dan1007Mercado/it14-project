<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Enrollment - {{ $student->full_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-bg: #f8f9fa;
            --card-bg: #ffffff;
            --text-primary: #212529;
            --text-secondary: #6c757d;
            --sidebar-bg: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            --border-color: #dee2e6;
            --input-bg: #ffffff;
            --input-text: #212529;
            --input-border: #ced4da;
            --input-readonly-bg: #e9ecef;
        }

        [data-theme="dark"] {
            --primary-bg: #121212;
            --card-bg: #1e1e1e;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --sidebar-bg: linear-gradient(135deg, #0d1b2a 0%, #1b263b 100%);
            --border-color: #333333;
            --input-bg: #2d2d2d;
            --input-text: #ffffff;
            --input-border: #444444;
            --input-readonly-bg: #3a3a3a;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }

        .sidebar {
            background: var(--sidebar-bg);
            min-height: 100vh;
            color: white;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            transition: all 0.3s;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.05);
            border-left-color: #6c757d;
            transform: translateX(5px);
        }

        .enrollment-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
        }

        .theme-toggle {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-stats {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
        }

        .nav-stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            font-size: 0.9rem;
        }

        .nav-stat-value {
            font-weight: bold;
            color: #4fc3f7;
        }

        .form-control {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: var(--input-border);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control:read-only {
            background-color: var(--input-readonly-bg);
            color: var(--text-secondary);
        }

        .form-select {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: var(--input-border);
        }

        .form-select:focus {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 500;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .section-title {
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: var(--text-primary);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3">
                    <!-- Profile Section -->
                    <div class="text-center mb-4">
                        <div class="profile-avatar mx-auto mb-3">
                            {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                        </div>
                        <h6 class="mb-1">{{ $student->full_name }}</h6>
                        <small class="text-light opacity-75">Grade {{ $student->grade_level }}</small>
                    </div>

                    <!-- Quick Stats -->
                    <div class="nav-stats">
                        <div class="nav-stat-item">
                            <span>Status:</span>
                            <span class="nav-stat-value text-capitalize">{{ $student->enrollment_status }}</span>
                        </div>
                        <div class="nav-stat-item">
                            <span>Year:</span>
                            <span class="nav-stat-value">{{ date('Y') }}-{{ date('Y') + 1 }}</span>
                        </div>
                    </div>

                    <!-- Main Navigation -->
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('student.dashboard') }}">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                        
                        <a class="nav-link active" href="{{ route('student.enrollment') }}">
                            <i class="fas fa-edit me-2"></i>Online Enrollment
                        </a>

                        <a class="nav-link" href="{{ route('student.application-status') }}">
                            <i class="fas fa-tasks me-2"></i>Application Status
                        </a>

                        <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">

                        <!-- Theme Toggle -->
                        <div class="theme-toggle text-center mb-3" onclick="toggleTheme()">
                            <i class="fas fa-moon me-2"></i>Dark Mode
                        </div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('student.logout') }}">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent text-start w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-1">Online Enrollment</h4>
                            <p class="text-muted mb-0">Complete your enrollment for the {{ date('Y') }}-{{ date('Y') + 1 }} academic year</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>In Progress
                            </span>
                        </div>
                    </div>

                    <!-- Alerts -->
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please correct the errors below to continue with your enrollment.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="enrollment-card">
                                <form action="{{ route('student.enrollment.submit') }}" method="POST" id="enrollmentForm">
                                    @csrf

                                    <!-- Student Information Section -->
                                    <div class="mb-5">
                                        <h5 class="section-title">
                                            <i class="fas fa-user-graduate me-2 text-primary"></i>Student Information
                                        </h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">LRN</label>
                                                    <input type="text" class="form-control" name="lrn" value="{{ $student->lrn }}" required readonly>
                                                    <small class="text-muted">Your Learner Reference Number</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Full Name</label>
                                                    <input type="text" class="form-control" value="{{ $student->full_name }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Current Address</label>
                                                    <textarea class="form-control" name="current_address" rows="3" required placeholder="Enter your complete current address">{{ old('current_address', $student->current_address) }}</textarea>
                                                    @error('current_address')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Age</label>
                                                    <input type="number" class="form-control" name="age" value="{{ old('age', $student->age) }}" required min="10" max="25">
                                                    @error('age')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                @if($tracks->count() > 0)
                                                    <div class="mb-3">
                                                        <label class="form-label required-field">Track/Strand</label>
                                                        <select class="form-select" name="track" required>
                                                            <option value="">Select Track/Strand</option>
                                                            @foreach($tracks as $track)
                                                                <option value="{{ $track }}" {{ old('track') == $track ? 'selected' : '' }}>
                                                                    {{ $track }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('track')
                                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                                        @enderror
                                                        <small class="text-muted">Select your preferred Senior High School track</small>
                                                    </div>
                                                @else
                                                    <input type="hidden" name="track" value="{{ $student->track }}">
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Guardian Information Section -->
                                    <div class="mb-5">
                                        <h5 class="section-title">
                                            <i class="fas fa-users me-2 text-success"></i>Guardian Information
                                        </h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Guardian Type</label>
                                                    <select class="form-select" name="guardian_type" required>
                                                        <option value="">Select Guardian Type</option>
                                                        <option value="father" {{ old('guardian_type') == 'father' ? 'selected' : '' }}>Father</option>
                                                        <option value="mother" {{ old('guardian_type') == 'mother' ? 'selected' : '' }}>Mother</option>
                                                        <option value="guardian" {{ old('guardian_type') == 'guardian' ? 'selected' : '' }}>Guardian</option>
                                                    </select>
                                                    @error('guardian_type')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check mt-4">
                                                    <input class="form-check-input" type="checkbox" name="is_legal_guardian" value="1" id="isLegalGuardian" {{ old('is_legal_guardian') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="isLegalGuardian">
                                                        This person is my legal guardian
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">First Name</label>
                                                    <input type="text" class="form-control" name="guardian_first_name" value="{{ old('guardian_first_name') }}" required>
                                                    @error('guardian_first_name')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Last Name</label>
                                                    <input type="text" class="form-control" name="guardian_last_name" value="{{ old('guardian_last_name') }}" required>
                                                    @error('guardian_last_name')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Guardian's Address</label>
                                                    <textarea class="form-control" name="guardian_address" rows="3" required>{{ old('guardian_address') }}</textarea>
                                                    @error('guardian_address')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label required-field">Contact Number</label>
                                                    <input type="tel" class="form-control" name="guardian_contact" value="{{ old('guardian_contact') }}" required placeholder="09XXXXXXXXX">
                                                    @error('guardian_contact')
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Terms and Conditions -->
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                            <label class="form-check-label" for="terms">
                                                I hereby certify that the information provided is true and correct to the best of my knowledge. 
                                                I understand that any misrepresentation may result in the cancellation of my enrollment.
                                            </label>
                                        </div>
                                        @error('terms')
                                            <div class="text-danger small mt-1">You must accept the terms and conditions</div>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary me-md-2">
                                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-paper-plane me-2"></i>Submit Enrollment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme Toggle Function
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Update button text
            const themeButton = document.querySelector('.theme-toggle');
            themeButton.innerHTML = newTheme === 'dark' 
                ? '<i class="fas fa-sun me-2"></i>Light Mode'
                : '<i class="fas fa-moon me-2"></i>Dark Mode';
        }

        // Form submission handler
        document.getElementById('enrollmentForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
        });

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            
            // Set correct button text
            const themeButton = document.querySelector('.theme-toggle');
            themeButton.innerHTML = savedTheme === 'dark' 
                ? '<i class="fas fa-sun me-2"></i>Light Mode'
                : '<i class="fas fa-moon me-2"></i>Dark Mode';
        });
    </script>
</body>
</html>