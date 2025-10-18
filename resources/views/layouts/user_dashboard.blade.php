<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title') - FurEver Care</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_sidebar.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- PWA Manifest & Meta -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1976d2">
    <link rel="apple-touch-icon" href="/images/logo1.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Capstone">
    <meta name="apple-mobile-web-app-title" content="Capstone">
    <meta name="description" content="A progressive web app for the Capstone Project.">
    <!-- End PWA -->

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    @include('user_partials.user_sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @stack('scripts')
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          // Unregister old service worker first
          navigator.serviceWorker.getRegistrations().then(function(registrations) {
            for(let registration of registrations) {
              registration.unregister();
            }
          });
          
          // Register new service worker
          navigator.serviceWorker.register('/service-worker.js');
        });
      }
    </script>
</body>
</html> 