<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pending Surveys - FurEver Care</title>
    <!-- Font Awesome (same version as admin dashboard) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- User Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_design.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user-id" content="{{ auth()->id() }}">
    <meta name="current-user-email" content="{{ auth()->user()->email }}">
    <script src="/idb-auth.js"></script>

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">

    <style>
        @media (min-width: 768px) {
            .search-filter-group {
                max-width: 350px;
            }
        }
        .survey-card {
            transition: all 0.3s ease;
        }
        .survey-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .sync-spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Modal styling - exactly like admin dashboard */
        .modal-xl {
            max-width: 1200px;
        }
        
        /* Animal entry styling */
        .animal-entry-edit {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }
        
        .animal-entry-edit .card-body {
            padding: 1rem;
        }
        
        .remove-edit-animal {
            font-size: 0.8rem;
        }
        
        /* Red asterisk for required fields */
        .required-asterisk {
            color: #dc3545;
        }

        /* Keep 'All Status' and 'Sync All' same height and on one line */
        .header-controls { white-space: nowrap; }
        .header-controls .form-select,
        .header-controls .btn { height: 38px; }
        .header-controls .form-select { width: auto; min-width: 140px; }
        @media (max-width: 576px) {
            .header-controls .form-select { min-width: 120px; }
        }

        /* Pagination Styles - Same as My Surveys */
        .pagination {
            margin-bottom: 0;
        }
        .pagination .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
            color: #cc5121;
            background-color: #fff;
            border: 1px solid #dee2e6;
        }
        .pagination .page-item.active .page-link {
            background-color: #cc5121;
            border-color: #cc5121;
            color: #fff;
        }
        .pagination .page-link:hover {
            color: #cc5121;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        /* Mobile: make action buttons one line, equal size */
        @media (max-width: 576px) {
            .action-buttons { display: flex; gap: .375rem; }
            .action-buttons .btn {
                flex: 1 1 0;
                min-width: 0;
                white-space: nowrap; /* keep label on one line */
                padding: .45rem .4rem; /* compact padding to avoid wrapping */
                font-size: .8rem; /* smaller to fit labels */
            }
            .action-buttons .btn i { margin-right: .2rem; font-size: .9em; }
            /* Slightly smaller text for Sync Now to ensure it fits on all narrow devices */
            .action-buttons .btn.sync-btn { font-size: .78rem; }
        }



    </style>
</head>
<body>
    <div id="app">
        @include('user_partials.user_navbar')
        @include('user_partials.user_sidebar')

        <main class="main-content">
            <h1 class="dashboard-title">Pending Surveys</h1>

            <!-- Header Actions -->
            <div class="row mb-4 align-items-center">
                <!-- Controls group (Sync All + All Status) should be at the right on mobile and desktop -->
                <div class="col-12 col-md-6 order-1 order-md-1 mb-2 mb-md-0">
                    <div class="d-flex gap-2 justify-content-end justify-content-md-start flex-nowrap header-controls">
                        <!-- Mobile-only All Status next to Sync All -->
                        <select class="form-select w-auto d-inline d-md-none" id="statusFilterMobile">
                            <option value="">All Status</option>
                            <option value="offline">Offline</option>
                            <option value="syncing">Syncing</option>
                            <option value="failed">Failed</option>
                        </select>
                        <button class="btn btn-primary w-auto" id="syncAllBtn" disabled>
                            <i class="fas fa-sync me-2"></i>Sync All
                        </button>
                    </div>
                </div>
                <!-- Search + Desktop All Status group -->
                <div class="col-12 col-md-6 order-2 order-md-2">
                    <div class="d-flex gap-2 justify-content-end justify-content-md-end">
                        <select class="form-select w-auto d-none d-md-inline" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="offline">Offline</option>
                            <option value="syncing">Syncing</option>
                            <option value="failed">Failed</option>
                        </select>
                        <div class="position-relative search-filter-group" style="width: 100%; max-width: 350px;">
                            <input type="text" class="form-control pe-5" id="searchInput" placeholder="Search surveys...">
                            <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loadingState" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading pending surveys...</p>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="empty-state" style="display: none;">
                <i class="fas fa-inbox"></i>
                <h4>No Pending Surveys</h4>
                <p>All your surveys have been synced successfully!</p>
                <a href="/user/new-survey" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create New Survey
                </a>
            </div>

            <!-- Pending Surveys List -->
            <div id="surveysContainer" class="mb-4" style="display: none;">
                <!-- Surveys will be loaded here dynamically -->
            </div>

        </main>
            </div>

            <!-- Sync Progress Modal -->
            <div class="modal fade" id="syncProgressModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Syncing Surveys</h5>
                        </div>
                        <div class="modal-body">
                            <div class="text-center">
                                <div class="spinner-border text-primary mb-3" role="status">
                                    <span class="visually-hidden">Syncing...</span>
                                </div>
                                <p id="syncProgressText">Syncing surveys to server...</p>
                                <div class="progress">
                                    <div class="progress-bar" id="syncProgressBar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Survey Modal -->
    <div class="modal fade" id="editSurveyModal" tabindex="-1" aria-labelledby="editSurveyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editSurveyModalLabel">Edit Survey</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="editSurveyForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="survey_id" id="edit_survey_id">
                        
                        <!-- Barangay Info -->
                        <div class="mb-4">
                            <h6 class="mb-3">Barangay Information</h6>
                            <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Barangay Name <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_barangay_name" required readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Zipcode <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_zipcode" required readonly>
                                        </div>
                                            <div class="col-md-6">
                                                <label class="form-label">City <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_city" required readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Province <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" id="edit_province" required readonly>
                                        </div>
                                    </div>
                                </div>

                        <!-- Owner Info -->
                        <div class="mb-4">
                            <h6 class="mb-3">Owner Information</h6>
                            <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label">First Name <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" name="firstname" id="edit_firstname" required>
                                            </div>
                                            <div class="col-md-3">
                                    <label class="form-label">Middle Initial</label>
                                    <input type="text" class="form-control" name="middlename" id="edit_middlename" maxlength="1">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Last Name <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" name="lastname" id="edit_lastname" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Suffix</label>
                                    <input type="text" class="form-control" name="suffix" id="edit_suffix" maxlength="10" placeholder="e.g. Jr, Sr, III">
                                        </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Contact Number</label>
                                    <input type="tel" class="form-control" name="contact_number" id="edit_contact_number">
                                    <small class="form-text text-muted">Enter 11-digit mobile number (e.g., 09XXXXXXXXX)</small>
                                        </div>
                                    </div>
                                </div>

                        <!-- Household Info -->
                        <div class="mb-4">
                            <h6 class="mb-3">Household Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                                <label class="form-label">Household Number</label>
                                    <input type="text" class="form-control" name="household_number" id="edit_household_number">
                                            </div>
                                <div class="col-md-6">
                                                <label class="form-label">Household Type <span class="required-asterisk">*</span></label>
                                    <select class="form-select" name="household_type" id="edit_household_type" required>
                                                    <option value="">Select Type</option>
                                                    <option value="Owned">Owned</option>
                                                    <option value="Rented">Rented</option>
                                                    <option value="Shared">Shared</option>
                                                </select>
                                            </div>
                                <div class="col-md-6">
                                                <label class="form-label">Purok <span class="required-asterisk">*</span></label>
                                    <input type="text" class="form-control" name="purok" id="edit_purok" required>
                                        </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Survey Date <span class="required-asterisk">*</span></label>
                                    <input type="date" class="form-control" name="survey_date" id="edit_survey_date" required>
                                        </div>
                                    </div>
                                </div>

                        <!-- Animals Info -->
                        <div class="mb-4">
                            <h6 class="mb-3">Animals Information</h6>
                                        <div id="edit_animals_container">
                                            <!-- Animal entries will be added here dynamically -->
                                        </div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add_edit_animal">
                                <i class="fas fa-plus"></i> Add Animal
                                        </button>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveChangesBtn">Save Changes</button>
                        </div>
                    </div>
                </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Offline Storage -->
    <script src="{{ asset('asset/userjs/offline-storage.js') }}"></script>
    
    <!-- Pending Surveys JavaScript -->
    <script src="{{ asset('asset/userjs/pending-surveys.js') }}"></script>
    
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
