
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FurEver Care - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1976d2">
    <link rel="apple-touch-icon" href="/images/logo1.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Capstone">
    <meta name="apple-mobile-web-app-title" content="Capstone">
    <meta name="description" content="A progressive web app for the Capstone Project.">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    
    <style>
        /* Preloader Styles */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out;
        }
        
        .preloader.fade-out {
            opacity: 0;
            pointer-events: none;
        }
        
        .preloader-logo {
            width: 120px;
            height: 120px;
            animation: pulse 1.5s ease-in-out infinite alternate;
        }
        
        @keyframes pulse {
            from {
                transform: scale(1);
                opacity: 1;
            }
            to {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }
        
        /* Hide main content during preloader */
        .main-content {
            opacity: 1; /* Show immediately if there are errors */
            transition: opacity 0.5s ease-in;
        }
        
        .main-content.show {
            opacity: 1;
        }
        
        /* Login Success Preloader */
        .login-preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            text-align: center;
        }
        
        .login-preloader p {
            color: #333;
            font-size: 1.2rem;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <img src="{{ asset('images/logo1.png') }}" alt="Loading..." class="preloader-logo">
    </div>

    <div class="login-container main-content" id="mainContent">
        <!-- Login Success Preloader -->
        <div class="login-preloader" id="loginPreloader" style="display: none;">
            <img src="{{ asset('images/logo1.png') }}" alt="Loading..." class="preloader-logo">
            <p class="mt-3">Logging you in...</p>
        </div>

        <!-- Forgot Password Modal -->
        <div class="modal fade" id="forgotPasswordModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Forgot Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Enter your email address and we'll send you a link to reset your password.</p>
                        <form id="forgotPasswordForm">
                            @csrf
                            <div class="mb-3">
                                <label for="resetEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="resetEmail" name="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Reset Link</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-card">
            <div class="login-form">
                <div class="logo-container">
                    <h2 class="text-center mb-4">Welcome Back!</h2>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <!-- Role Selection Dropdown -->
                    <div class="input-group mb-3">
                        <i class="fas fa-user-shield select-role-icon"></i>
                        <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                            <option value="" selected disabled>Select Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Input -->
                    <div class="input-group mb-3 email-field">
                        <i class="fas fa-envelope input-group-icon"></i>
                        <input type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Email Address"
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="input-group mb-3 password-field">
                        <i class="fas fa-lock input-group-icon"></i>
                        <input type="password"
                            class="form-control"
                            name="password"
                            id="password"
                            placeholder="Password"
                            required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>

                    <!-- Remember Me and Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox"
                                class="form-check-input"
                                id="remember"
                                name="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">
                            Forgot Password?
                        </a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </form>
            </div>
            <div class="curved-section">
                <div class="logo-container">
                    <img src="{{ asset('images/logo1.png') }}" alt="Animal Care Logo">
                </div>
                <div class="system-name">
                    FurEver Care
                </div>
                <p class="mt-3 text-center description-text">
                    An Animal Management System<br>providing the best care for our furry friends
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        // Preloader functionality - only show on first load, not on validation errors
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            const mainContent = document.getElementById('mainContent');
            
            // Check if there are validation errors (from Laravel)
            const hasErrors = document.querySelector('.alert-danger');
            
            if (hasErrors) {
                // If there are errors, hide preloader immediately and show content
                preloader.style.display = 'none';
                mainContent.classList.add('show');
                return;
            }
            
            // Only show preloader on clean page load (no errors)
            mainContent.classList.add('show');
            
            // Hide preloader after 3 seconds
            setTimeout(function() {
                preloader.classList.add('fade-out');
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 500);
            }, 3000);
        });

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('{{ route("password.email") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal')).hide();
                    this.reset();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting your request.');
            });
        });

      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          navigator.serviceWorker.register('/service-worker.js');
        });
      }

      // Handle login form submission with AJAX to detect success/failure
      document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form[action="{{ route('login.post') }}"]');
        const loginPreloader = document.getElementById('loginPreloader');
        
        if (form && loginPreloader) {
          form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            try {
              const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': csrf },
                redirect: 'manual'
              });
              
              // Check if login was successful (redirect response)
              if (response.status === 302 || response.status === 301) {
                // Login successful - show preloader and redirect
                loginPreloader.style.display = 'flex';
                const redirectUrl = response.headers.get('Location');
                if (redirectUrl) {
                  window.location.href = redirectUrl;
                } else {
                  // Fallback redirect based on role
                  const role = form.querySelector('select[name="role"]').value;
                  const target = role === 'admin' ? '/admin_dashboard' : '/user_dashboard';
                  window.location.href = target;
                }
              } else {
                // Login failed - submit form normally to show error messages
                form.submit();
              }
            } catch (error) {
              // Network error - submit form normally
              form.submit();
            }
          });
        }
      });
    </script>
</body>

</html>