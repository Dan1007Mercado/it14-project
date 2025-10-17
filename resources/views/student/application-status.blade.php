<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - {{ $student->full_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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
            background: rgba(255,255,255,0.1);
        }
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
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
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffecb5;
        }
        .status-approved {
            background-color: #d1edff;
            color: #0c4a6e;
            border: 1px solid #b3d9ff;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f1aeb5;
        }
        .application-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: box-shadow 0.3s;
        }
        .application-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3">
                    <div class="text-center mb-4">
                        <div class="profile-avatar mx-auto mb-3">
                            {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                        </div>
                        <h6 class="mb-1">{{ $student->full_name }}</h6>
                        <small class="text-light opacity-75">Student Portal</small>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('student.dashboard') }}">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                        
                        @if($student->canEnrollOnline())
                            <a class="nav-link" href="{{ route('student.enrollment') }}">
                                <i class="fas fa-edit me-2"></i>Online Enrollment
                            </a>
                        @endif
                        
                        <a class="nav-link active" href="{{ route('student.application-status') }}">
                            <i class="fas fa-list-alt me-2"></i>Enrollment Applications 
                        </a>
                        
                        <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
                        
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
                            <h4 class="mb-1">Application Status</h4>
                            <p class="text-muted mb-0">Track your enrollment applications</p>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('student.dashboard') }}" class="text-decoration-none">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Application Status</li>
                            </ol>
                        </nav>
                    </div>

                    <!-- Content Card -->
                    <div class="content-card">
                        @if($applications->count() > 0)
                            <!-- Applications List -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">
                                    <i class="fas fa-file-alt me-2 text-primary"></i>Your Applications
                                </h5>
                                <small class="text-muted">{{ $applications->total() }} total application(s)</small>
                            </div>

                            @foreach($applications as $application)
                                <div class="application-card">
                                    <div class="row align-items-center">
                                        <div class="col-lg-3">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <i class="fas fa-file-text fa-2x text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">Application #{{ $application->id }}</h6>
                                                    <small class="text-muted">{{ $application->submitted_at->format('M d, Y') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <div class="row text-sm">
                                                <div class="col-sm-6">
                                                    <small class="text-muted">Guardian:</small><br>
                                                    <span>{{ $application->guardian_full_name }}</span>
                                                </div>
                                                <div class="col-sm-6">
                                                    <small class="text-muted">Contact:</small><br>
                                                    <span>{{ $application->guardian_contact }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <small class="text-muted">Address:</small><br>
                                                <small>{{ Str::limit($application->current_address, 60) }}</small>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-3 text-end">
                                            <div class="mb-2">
                                                <span class="badge px-3 py-2 status-{{ $application->application_status }}">
                                                    @if($application->application_status === 'pending')
                                                        <i class="fas fa-clock me-1"></i>Pending Review
                                                    @elseif($application->application_status === 'approved')
                                                        <i class="fas fa-check-circle me-1"></i>Approved
                                                    @else
                                                        <i class="fas fa-times-circle me-1"></i>Rejected
                                                    @endif
                                                </span>
                                            </div>
                                            <small class="text-muted">
                                                Submitted: {{ $application->submitted_at->format('g:i A') }}
                                            </small>
                                        </div>
                                    </div>
                                    
                                    @if($application->application_status === 'pending')
                                        <hr class="my-3">
                                        <div class="alert alert-info mb-0" style="font-size: 0.9em;">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Your application is currently being reviewed by the school administration. 
                                            You will be notified once a decision has been made.
                                        </div>
                                    @elseif($application->application_status === 'approved')
                                        <hr class="my-3">
                                        <div class="alert alert-success mb-0" style="font-size: 0.9em;">
                                            <i class="fas fa-check-circle me-2"></i>
                                            Congratulations! Your enrollment application has been approved. 
                                            Please wait for further instructions from the school.
                                        </div>
                                    @elseif($application->application_status === 'rejected')
                                        <hr class="my-3">
                                        <div class="alert alert-danger mb-0" style="font-size: 0.9em;">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Your application was not approved. Please contact the school administration 
                                            for more information or to discuss reapplication.
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            <!-- Pagination -->
                            @if($applications->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $applications->links() }}
                                </div>
                            @endif

                        @else
                            <!-- Empty State -->
                            <div class="empty-state">
                                <i class="fas fa-file-alt"></i>
                                <h5 class="mb-3">No Applications Yet</h5>
                                <p class="text-muted mb-4">
                                    You haven't submitted any enrollment applications yet.
                                </p>
                                
                                @if($student->canEnrollOnline())
                                    <a href="{{ route('student.enrollment') }}" class="btn btn-primary">
                                        <i class="fas fa-edit me-2"></i>Start Online Enrollment
                                    </a>
                                @else
                                    <div class="alert alert-info d-inline-block">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Online enrollment is not available at this time.
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Additional Info Card -->
                    <div class="content-card mt-4">
                        <h5 class="mb-3">
                            <i class="fas fa-question-circle me-2 text-info"></i>Application Status Guide
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="badge status-pending me-3">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <strong>Pending Review</strong><br>
                                        <small class="text-muted">Application is being reviewed by the administration</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="badge status-approved me-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div>
                                        <strong>Approved</strong><br>
                                        <small class="text-muted">Application has been accepted</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="badge status-rejected me-3">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <div>
                                        <strong>Rejected</strong><br>
                                        <small class="text-muted">Application was not approved</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <div class="text-center">
                            <p class="text-muted mb-2">
                                <i class="fas fa-phone me-2"></i>Need help? Contact the school administration
                            </p>
                            <small class="text-muted">
                                For questions about your application status, please visit the school office 
                                or call during regular business hours.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>