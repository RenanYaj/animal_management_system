<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>New Survey - FurEver Care</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_design.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Meta tags for JavaScript functionality -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="survey-store-route" content="{{ route('survey.store') }}">
    <meta name="current-step" content="{{ session('step', 1) }}">
    <meta name="current-user-id" content="{{ auth()->id() }}">
    <meta name="current-user-email" content="{{ auth()->user()->email }}">
    <script src="/idb-auth.js"></script>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    <style>
        body, .main-content {
            background: #FFC396 !important;
        }
        .survey-stepper-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            padding: 0;
            margin-bottom: 2rem;
            border: none;
        }
        .survey-stepper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
            border-radius: 16px;
            background: #fff;
            min-height: 90px;
            position: relative;
        }
        /* Add a continuous line behind the steps */
        .survey-stepper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 2rem;
            right: 2rem;
            height: 4px;
            background: #eee;
            z-index: 0;
            transform: translateY(-50%);
        }
        .survey-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .survey-step-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #d2691e;
            color: #d2691e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin: 0 auto;
            z-index: 2;
            transition: background 0.2s, color 0.2s;
            position: relative;
        }
        .survey-step.active .survey-step-circle {
            background: #cc5121;
            color: #fff;
            border-color: #cc5121;
        }
        .survey-step-label {
            margin-top: 0.5rem;
            font-size: 1rem;
            color: #333;
            font-weight: 500;
        }
        /* Remove the old connecting lines */
        .survey-step:not(:last-child)::after {
            display: none;
        }
        .survey-section-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            border: none;
            margin-bottom: 2rem;
        }
        .survey-section-header {
            background: #cc5121;
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            padding: 1rem 1.5rem;
            border-radius: 16px 16px 0 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .survey-section-body {
            background: #fafafa;
            padding: 1.5rem;
            min-height: 350px;
        }
        .survey-section-footer {
            background: #fff;
            border-top: 1px solid #eee;
            padding: 1rem 1.5rem;
            border-radius: 0 0 16px 16px;
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
        }
        .survey-section-body,
        .survey-section-card,
        #step1 {
            overflow: visible !important;
        }
    </style>
    <style>
    @media (max-width: 600px) {
        .survey-stepper-card {
            border-radius: 8px;
            box-shadow: none;
            margin-bottom: 1rem;
            width: 100%;
            min-width: unset;
            left: unset;
            right: unset;
            transform: none;
            padding: 0;
            max-width: 100% !important;
        }
        .survey-stepper {
            flex-direction: row;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 0 1rem;
            min-width: unset;
            max-width: 100%;
            width: 100%;
        }
        .survey-step {
            min-width: 80px;
            flex: 0 0 auto;
            max-width: 25%;
        }
        .survey-step-circle {
            width: 28px;
            height: 28px;
            font-size: 0.95rem;
        }
        .survey-step-label {
            display: none;
        }
        .survey-section-card {
            max-width: 100% !important;
            width: 100%;
            margin: 0;
            border-radius: 8px;
        }
        .survey-section-body {
            padding: 1rem;
            min-height: auto;
        }
        .survey-section-footer {
            padding: 1rem;
        }
        .container-fluid {
            padding: 0 0.5rem;
        }
        .row {
            margin: 0;
        }
        .col-md-6 {
            padding: 0 0.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            font-size: 0.9rem;
        }
        .form-select, .form-control {
            font-size: 0.9rem;
        }
        .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .alert {
            font-size: 0.9rem;
            padding: 0.75rem;
        }
        .dashboard-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        /* Ensure no horizontal overflow */
        body, .main-content, .container-fluid {
            overflow-x: hidden;
            max-width: 100vw;
        }
        /* Fix stepper line positioning */
        .survey-stepper::before {
            left: 1rem;
            right: 1rem;
        }
    }
    
    /* Additional mobile optimizations for very small screens */
    @media (max-width: 480px) {
        .survey-stepper {
            padding: 0 0.5rem;
        }
        .survey-stepper::before {
            left: 0.5rem;
            right: 0.5rem;
        }
        .survey-step {
            min-width: 60px;
        }
        .survey-step-circle {
            width: 24px;
            height: 24px;
            font-size: 0.8rem;
        }
        .survey-section-body {
            padding: 0.75rem;
        }
        .survey-section-footer {
            padding: 0.75rem;
        }
        .container-fluid {
            padding: 0 0.25rem;
        }
        .col-md-6 {
            padding: 0 0.25rem;
        }
    }
    </style>
</head>
<body>
    <!-- Navbar should be first -->
    @include('user_partials.user_navbar')
    
    <div class="container-fluid p-0">
        <!-- Sidebar -->
        @include('user_partials.user_sidebar')

        <!-- Main Content -->
        <div class="main-content">
            <h1 class="dashboard-title">New Survey</h1>
            
            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Survey Content -->
            <div class="container-fluid px-0">
                <!-- Progress Steps -->
                <div class="d-flex justify-content-center">
                    <div class="survey-stepper-card w-100" style="max-width: 1100px;">
                        <div class="survey-stepper">
                            <div class="survey-step active" data-step="1">
                                <div class="survey-step-circle">1</div>
                                <div class="survey-step-label">Barangay Information</div>
                            </div>
                            <div class="survey-step" data-step="2">
                                <div class="survey-step-circle">2</div>
                                <div class="survey-step-label">Owner Information</div>
                            </div>
                            <div class="survey-step" data-step="3">
                                <div class="survey-step-circle">3</div>
                                <div class="survey-step-label">Household Information</div>
                            </div>
                            <div class="survey-step" data-step="4">
                                <div class="survey-step-circle">4</div>
                                <div class="survey-step-label">Animal Information</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step Forms -->
                    @include('user_dashboard.barangay')
                    @include('user_dashboard.owner')
                    @include('user_dashboard.household')
                    @include('user_dashboard.addanimal')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (required for select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Add all JavaScript here, just before </body> -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <div class="modal fade" id="confirmSubmitModal" tabindex="-1" aria-labelledby="confirmSubmitModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmSubmitModalLabel">Confirm Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to submit this survey? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSubmitBtn">Yes, Submit Survey</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Offline Storage -->
    <script src="{{ asset('asset/userjs/offline-storage.js') }}"></script>
    
    <!-- Custom JavaScript -->
    <script src="{{ asset('asset/userjs/newsurvey.js') }}"></script>
    
    <!-- Store auth profile for offline login -->
    <script>
        // Persist a minimal offline auth profile after successful load
        (function(){
            try {
                const emailMeta = document.querySelector('meta[name="current-user-email"]');
                const email = emailMeta ? (emailMeta.getAttribute('content') || '') : '';
                const role = 'user';
                if (window.FurEverIDBAuth && email) {
                    window.FurEverIDBAuth.saveAuthProfile({
                        email,
                        role,
                        name: '',
                        userId: null
                    });
                }
            } catch(_) {}
        })();
    </script>
</body>
</html> 