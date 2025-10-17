<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - {{ $student->full_name }}</title>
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

        .student-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
        }

        .status-badge {
            font-size: 0.9em;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .status-not-enrolled {
            background-color: #fef3cd;
            color: #856404;
        }

        .status-enrolled {
            background-color: #d1edff;
            color: #0c4a6e;
        }

        .enrollment-card {
            border: 2px dashed var(--border-color);
            background: var(--primary-bg);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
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

        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .guardian-card {
            background: var(--primary-bg);
            border-left: 4px solid #28a745;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            position: relative;
        }

        .delete-guardian-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.8rem;
        }

        .delete-guardian-btn:hover {
            background: #c82333;
            transform: scale(1.1);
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

        .edit-btn {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .edit-btn:hover {
            background: #5a6268;
        }

        .save-btn {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .save-btn:hover {
            background: #218838;
        }

        .cancel-btn {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cancel-btn:hover {
            background: #5a6268;
        }

        /* Form Styling for Dark Mode */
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

        textarea.form-control {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: var(--input-border);
        }

        textarea.form-control:focus {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        /* Alert Styling */
        .alert {
            border: 1px solid var(--border-color);
        }

        /* Text colors */
        .text-muted {
            color: var(--text-secondary) !important;
        }

        .form-label {
            color: var(--text-primary);
        }

        .guardian-edit-btn {
            position: absolute;
            top: 10px;
            right: 50px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.8rem;
        }

        .guardian-edit-btn:hover {
            background: #5a6268;
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Simplified Sidebar -->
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
                        <a class="nav-link active" href="{{ route('student.dashboard') }}">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                        
                        @if($student->canEnrollOnline())
                            <a class="nav-link" href="{{ route('student.enrollment') }}">
                                <i class="fas fa-edit me-2"></i>Online Enrollment
                            </a>
                        @endif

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
                            <h4 class="mb-1">Welcome back, {{ $student->first_name }}!</h4>
                            <p class="text-muted mb-0">{{ now()->format('l, F j, Y') }}</p>
                        </div>
                        <div class="text-end">
                            <span class="status-badge status-{{ str_replace('_', '-', $student->enrollment_status) }}">
                                <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i>
                                {{ ucfirst(str_replace('_', ' ', $student->enrollment_status)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Alerts -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Student Information Card -->
                        <div class="col-lg-8">
                            <div class="student-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user me-2 text-primary"></i>Student Information
                                    </h5>
                                    <button class="edit-btn" onclick="toggleEditStudentInfo()">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                </div>
                                
                                <form id="studentInfoForm" action="{{ route('student.update-info') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-item">
                                                <strong>Full Name:</strong><br>
                                                <span class="text-muted">{{ $student->full_name }}</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>LRN:</strong><br>
                                                <span class="text-muted">{{ $student->lrn }}</span>
                                            </div>
                                            <div class="info-item">
                                                <strong>Grade Level:</strong><br>
                                                <span class="text-muted">
                                                    Grade {{ $student->grade_level }}
                                                    @if($student->track)
                                                        - {{ $student->track }}
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            
                                            <div class="info-item">
                                                <strong>Contact Number:</strong><br>
                                                <span id="phoneDisplay" class="text-muted">{{ $student->phone ?? 'Not set' }}</span>
                                                <input type="tel" id="phoneInput" name="phone" class="form-control mt-1 d-none" value="{{ $student->phone }}" placeholder="09XXXXXXXXX">
                                            </div>
                                            <div class="info-item">
                                                <strong>Current Address:</strong><br>
                                                <span id="addressDisplay" class="text-muted">{{ $student->current_address ?? 'Not set' }}</span>
                                                <textarea id="addressInput" name="current_address" class="form-control mt-1 d-none" rows="2" placeholder="Enter your current address">{{ $student->current_address }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Edit Buttons (Hidden by default) -->
                                    <div id="editButtons" class="d-none mt-3">
                                        <button type="submit" class="save-btn me-2">
                                            <i class="fas fa-save me-1"></i>Save Changes
                                        </button>
                                        <button type="button" class="cancel-btn" onclick="cancelEditStudentInfo()">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Guardian Information Card -->
                            @if($student->guardians && $student->guardians->count() > 0)
                                <div class="student-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">
                                            <i class="fas fa-users me-2 text-success"></i>Guardian Information
                                        </h5>
                                    </div>
                                    
                                    @foreach($student->guardians as $guardian)
                                        <div class="guardian-card" id="guardian-{{ $guardian->id }}">
                                            <!-- Edit Button for ALL guardians -->
                                            <button class="guardian-edit-btn" onclick="toggleEditGuardianInfo({{ $guardian->id }})" title="Edit guardian information">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- Delete Button only for non-parent, non-legal guardians -->
                                            @if(!$guardian->is_legal_guardian && $guardian->guardian_type !== 'father' && $guardian->guardian_type !== 'mother')
                                                <button class="delete-guardian-btn" 
                                                        onclick="deleteGuardian({{ $guardian->id }})"
                                                        title="Delete guardian">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                            
                                            <!-- Guardian Display Information -->
                                            <div class="guardian-display" id="guardian-display-{{ $guardian->id }}">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-2">
                                                            <strong>
                                                                <i class="fas fa-user-shield me-1"></i>
                                                                {{ ucfirst($guardian->guardian_type) }}
                                                            </strong>
                                                            @if($guardian->is_legal_guardian)
                                                                <span class="badge bg-success ms-2">Legal Guardian</span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-1">
                                                            <small class="text-muted">Name:</small><br>
                                                            <span>{{ $guardian->full_name }}</span>
                                                        </div>
                                                        <div class="mb-1">
                                                            <small class="text-muted">Address:</small><br>
                                                            <span><i class="fas fa-map-marker-alt me-1"></i>{{ $guardian->address ?? 'Not specified' }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-1">
                                                            <small class="text-muted">Contact Number:</small><br>
                                                            <span><i class="fas fa-phone me-1"></i>{{ $guardian->contact_number ?? 'Not specified' }}</span>
                                                        </div>
                                                        @if($guardian->emergency_contact)
                                                            <div class="mb-1">
                                                                <small class="text-muted">Emergency Contact:</small><br>
                                                                <span><i class="fas fa-phone-alt me-1"></i>{{ $guardian->emergency_contact }}</span>
                                                            </div>
                                                        @endif
                                                        @if($guardian->email)
                                                            <div class="mb-1">
                                                                <small class="text-muted">Email:</small><br>
                                                                <span><i class="fas fa-envelope me-1"></i>{{ $guardian->email }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Guardian Edit Form -->
                                            <form class="guardian-edit-form d-none" id="guardian-edit-{{ $guardian->id }}" action="{{ route('student.update-guardian', $guardian->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-2">
                                                            <small class="text-muted">Name:</small><br>
                                                            <strong>{{ $guardian->full_name }}</strong>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="form-label">Address:</label>
                                                            <textarea name="address" class="form-control" rows="2" placeholder="Enter guardian's address">{{ $guardian->address }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-2">
                                                            <label class="form-label">Contact Number:</label>
                                                            <input type="tel" name="contact_number" class="form-control" value="{{ $guardian->contact_number }}" placeholder="09XXXXXXXXX">
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="form-label">Emergency Contact:</label>
                                                            <input type="tel" name="emergency_contact" class="form-control" value="{{ $guardian->emergency_contact }}" placeholder="09XXXXXXXXX">
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 mt-3">
                                                    <button type="submit" class="save-btn">
                                                        <i class="fas fa-save me-1"></i>Save Changes
                                                    </button>
                                                    <button type="button" class="cancel-btn" onclick="cancelEditGuardianInfo({{ $guardian->id }})">
                                                        <i class="fas fa-times me-1"></i>Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-lg-4">
                            <div class="student-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                                </h5>
                                
                                @if($student->canEnrollOnline())
                                    <div class="d-grid gap-2 mb-3">
                                        <a href="{{ route('student.enrollment') }}" class="btn btn-primary">
                                            <i class="fas fa-edit me-2"></i>Start Online Enrollment
                                        </a>
                                    </div>
                                @endif

                                <div class="d-grid gap-2">
                                    <a href="{{ route('student.application-status') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-tasks me-2"></i>Check Application Status
                                    </a>
                                </div>
                                
                                @if($student->enrollment_status === 'enrolled')
                                    <div class="alert alert-success mt-3">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <small>Successfully enrolled for {{ date('Y') }}-{{ date('Y') + 1 }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Online Enrollment Section -->
                    @if($student->canEnrollOnline())
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="enrollment-card">
                                    <div class="mb-3">
                                        <i class="fas fa-graduation-cap text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h4 class="mb-3">Ready to Enroll?</h4>
                                    <p class="text-muted mb-4">
                                        Complete your online enrollment for the upcoming academic year.
                                    </p>
                                    <a href="{{ route('student.enrollment') }}" class="btn btn-primary btn-lg px-4">
                                        <i class="fas fa-edit me-2"></i>Start Enrollment
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Guardian Confirmation Modal -->
    <div class="modal fade" id="deleteGuardianModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this guardian? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteGuardianForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Guardian</button>
                    </form>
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

        // Student Info Edit Functions
        function toggleEditStudentInfo() {
            const displayElements = ['emailDisplay', 'phoneDisplay', 'addressDisplay'];
            const inputElements = ['emailInput', 'phoneInput', 'addressInput'];
            const editButtons = document.getElementById('editButtons');
            
            displayElements.forEach(id => {
                document.getElementById(id).classList.add('d-none');
            });
            
            inputElements.forEach(id => {
                document.getElementById(id).classList.remove('d-none');
            });
            
            editButtons.classList.remove('d-none');
        }

        function cancelEditStudentInfo() {
            const displayElements = ['emailDisplay', 'phoneDisplay', 'addressDisplay'];
            const inputElements = ['emailInput', 'phoneInput', 'addressInput'];
            const editButtons = document.getElementById('editButtons');
            
            displayElements.forEach(id => {
                document.getElementById(id).classList.remove('d-none');
            });
            
            inputElements.forEach(id => {
                document.getElementById(id).classList.add('d-none');
            });
            
            editButtons.classList.add('d-none');
            
            // Reset form values
            document.getElementById('studentInfoForm').reset();
        }

        // Guardian Edit Functions
        function toggleEditGuardianInfo(guardianId) {
            const displayElement = document.getElementById(`guardian-display-${guardianId}`);
            const editForm = document.getElementById(`guardian-edit-${guardianId}`);
            
            displayElement.classList.add('d-none');
            editForm.classList.remove('d-none');
        }

        function cancelEditGuardianInfo(guardianId) {
            const displayElement = document.getElementById(`guardian-display-${guardianId}`);
            const editForm = document.getElementById(`guardian-edit-${guardianId}`);
            
            displayElement.classList.remove('d-none');
            editForm.classList.add('d-none');
            
            // Reset form values (optional - you might want to keep changes until saved)
            editForm.reset();
        }

        // Guardian Delete Function
        function deleteGuardian(guardianId) {
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteGuardianModal'));
            const deleteForm = document.getElementById('deleteGuardianForm');
            
            deleteForm.action = `/student/guardians/${guardianId}`;
            deleteModal.show();
        }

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