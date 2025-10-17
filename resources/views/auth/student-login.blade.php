<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - TNHS Enrollment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('http://localhost/enrollment-system/resources/images/school.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .login-container {
    background: linear-gradient(135deg, 
    #4ecdc4, #45b7d1, #667eea, #764ba2, #a8c0ff, #96ceb4, #ffeaa7);
    background-size: 400% 400%;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    overflow: hidden;
    max-width: 900px;
    width: 100%;
    position: relative;
    padding: 3px;
    animation: containerGradient 8s ease infinite;
}

@keyframes containerGradient {
    0% {
        background-position: 0% 50%;
        filter: hue-rotate(0deg);
    }
    50% {
        background-position: 100% 50%;
        filter: hue-rotate(180deg);
    }
    100% {
        background-position: 0% 50%;
        filter: hue-rotate(360deg);
    }
}
        
        /* Inner container to maintain white background */
        .login-container-inner {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .brand-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }
        
        .login-section {
            padding: 2.5rem;
        }
        
        .school-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #1e3c72;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .school-logo:hover {
            transform: scale(1.05);
        }
        
        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .brand-subtitle {
            font-size: 1.2rem;
            text-align: center;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .feature-list {
            margin-top: 2rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            transition: transform 0.2s ease;
        }
        
        .feature-item:hover {
            transform: translateX(5px);
        }
        
        .feature-icon {
            background: rgba(255, 255, 255, 0.2);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover .feature-icon {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }
        
        .login-title {
            color: #1e3c72;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-align: center;
            font-size: 2rem;
        }
        
        .login-subtitle {
            color: #6c757d;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Enhanced Sign In Button with Moving Gradient */
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
            background-size: 200% 200%;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #667eea 50%, #764ba2 75%, #667eea 100%);
            background-size: 400% 400%;
            animation: movingGradient 1.5s ease infinite;
        }
        
        @keyframes movingGradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        
        /* Enhanced form inputs */
        .form-control {
            transition: all 0.3s ease;
        }
        
        .form-control:hover {
            border-color: #a8b1ff;
            box-shadow: 0 0 0 0.1rem rgba(168, 177, 255, 0.25);
        }
        
        /* Checkbox styling */
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        
        .form-check-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        @media (max-width: 768px) {
            .brand-section {
                padding: 2rem 1.5rem;
            }
            .login-section {
                padding: 2rem 1.5rem;
            }
            .brand-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-container-inner">
            <div class="row g-0">
                <!-- Brand Section (Left) -->
                <div class="col-md-6">
                    <div class="brand-section">
                        <div class="school-logo">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h1 class="brand-title">Tacunan National High School</h1>
                        <p class="brand-subtitle">Online Enrollment for Old Students</p>
                        
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>Easy enrollment process</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div>Secure Enrollment portal</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>24/7 access to Enrollment</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Login Form Section (Right) -->
                <div class="col-md-6">
                    <div class="login-section">
                        <h2 class="login-title">Sign in</h2>
                        <p class="login-subtitle">Sign in with your Student LRN</p>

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

                        <form method="POST" action="{{ route('student.login') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="lrn" class="form-label">
                                    <i class="fas fa-id-card me-2"></i>LRN (Learner Reference Number)
                                </label>
                                <input type="text" 
                                       class="form-control @error('lrn') is-invalid @enderror" 
                                       id="lrn" 
                                       name="lrn" 
                                       placeholder="Enter your 12-digit LRN"
                                       value="{{ old('lrn') }}"
                                       maxlength="12"
                                       required>
                                @error('lrn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Your 12-digit Learner Reference Number</div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Enter your password"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Last 6 digits of LRN + First 3 letters of surname (uppercase)
                                    <br><small class="text-muted">Example: If LRN is 123456789012 and surname is Santos, password is: 789012SAN</small>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    Remember me on this device
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-login">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign in
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                Need help? Contact the school administration.
                            </p>
                            <small class="text-muted">
                                Only registered students can access this portal.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-format LRN input to numbers only
        document.getElementById('lrn').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('lrn').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // === Background Image Rotator ===
    const images = [
        "http://localhost/enrollment-system/resources/images/school.jpg",
        "http://localhost/enrollment-system/resources/images/school1.jpg",
        "http://localhost/enrollment-system/resources/images/school2.png",
        "http://localhost/enrollment-system/resources/images/school3.png"
    ];

    let current = 0;
    const body = document.body;

    function changeBackground() {
        current = (current + 1) % images.length;
        body.style.transition = "background 1.5s ease-in-out";
        body.style.background = `url('${images[current]}') no-repeat center center fixed`;
        body.style.backgroundSize = "cover";
    }

    // Change every 10 seconds (5,000 ms)
    setInterval(changeBackground, 5000);
    </script>
</body>
</html>