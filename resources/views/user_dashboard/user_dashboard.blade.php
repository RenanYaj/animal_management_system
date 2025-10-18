<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Survey Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- User Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_design.css') }}">
    <meta name="current-user-email" content="{{ auth()->user()->email ?? '' }}">
    <meta name="current-user-id" content="{{ auth()->id() }}">
    <script src="/idb-auth.js"></script>
</head>
<body>
    <div id="app">
        @include('user_partials.user_navbar')
        @include('user_partials.user_sidebar')

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h1 class="dashboard-title">User Dashboard</h1>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stat-info">
                            <h3>My Surveys</h3>
                            <p>{{ $my_surveys ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Pending Surveys</h3>
                            <p id="pendingSurveysCount">{{ $pending_surveys ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Recent Survey Activities</h5>
                    @foreach($recent_activities ?? [] as $activity)
                    <div class="activity-item">
                        <div class="activity-icon">
                            @if($activity['type'] == 'new_survey')
                                <i class="fas fa-clipboard-check"></i>
                            @elseif($activity['type'] == 'pending')
                                <i class="fas fa-clock"></i>
                            @elseif($activity['type'] == 'completed')
                                <i class="fas fa-check-circle"></i>
                            @elseif($activity['type'] == 'report')
                                <i class="fas fa-chart-bar"></i>
                            @else
                                <i class="fas fa-info-circle"></i>
                            @endif
                        </div>
                        <div>
                            <p class="mb-1">{{ $activity['message'] }}</p>
                            <small class="text-muted">{{ $activity['time'] }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Offline Storage -->
    <script src="{{ asset('asset/userjs/offline-storage.js') }}"></script>
    
    <script>
        // Initialize offline storage and load pending surveys count
        document.addEventListener('DOMContentLoaded', async function() {
            try {
                // Initialize offline storage
                if (typeof OfflineSurveyStorage !== 'undefined') {
                    const offlineStorage = new OfflineSurveyStorage();
                    
                    // Get pending surveys count for current user
                    const pendingSurveys = await offlineStorage.getPendingSurveys();
                    const currentUserId = document.querySelector('meta[name="current-user-id"]')?.content;
                    
                    // Filter surveys for current user
                    const userPendingSurveys = pendingSurveys.filter(survey => 
                        String(survey.user?.id || '') === String(currentUserId || '')
                    );
                    
                    // Update the pending surveys count
                    const pendingCountElement = document.getElementById('pendingSurveysCount');
                    if (pendingCountElement) {
                        pendingCountElement.textContent = userPendingSurveys.length;
                    }
                    
                    console.log('Pending surveys count loaded:', userPendingSurveys.length);
                }
            } catch (error) {
                console.error('Error loading pending surveys count:', error);
            }
        });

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