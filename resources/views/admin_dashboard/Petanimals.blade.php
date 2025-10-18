<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pet Animals - Barangays</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')
        <div class="main-content">
            <h1 class="dashboard-title mb-4">Pet Animals - Barangays</h1>
            <a href="{{ route('admin.animals') }}" class="btn btn-primary text-white mb-4" style="font-weight: 500; background-color: var(--primary-color); border: none;">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
            <div class="row g-4">
                @foreach([
                    'Aplaya','Balabag','Binaton','Cogon','Colorado','Dawis','Dulangan','Goma','Igpit','Kiagot','Lungag','Mahayahay','Matti','Kapatagan (Rizal)','Ruparan','San Agustin','San Jose (Balutakay)','San Miguel (Odaca)','San Roque','Sinawilan','Soong','Tiguman','Tres de Mayo','Zone 1 (Poblacion)','Zone 2 (Poblacion)','Zone 3 (Poblacion)'
                ] as $barangay)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('admin.petanimals.barangay', ['barangay' => $barangay]) }}" class="text-decoration-none">
                        <div class="card shadow-sm barangay-card text-center py-4" style="border-radius: 1rem; background: var(--primary-color, #cc5121); color: #fff; transition: transform 0.2s;">
                            <h5 class="mb-0">{{ $barangay }}</h5>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            <style>
                .barangay-card:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 8px 32px rgba(0,0,0,0.18); background: var(--secondary-color, #80381D); }
            </style>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 