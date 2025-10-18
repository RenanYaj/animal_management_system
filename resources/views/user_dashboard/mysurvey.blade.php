<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user-email" content="{{ auth()->user()->email ?? '' }}">
    <title>My Surveys - FurEver Care</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user_dashboard/user_design.css') }}">

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    <style>
        body, .main-content {
            background: #FFC396 !important;
        }
        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .table {
            margin-bottom: 0;
            border: none;
        }
        .table thead th {
            background: #cc5121;
            color: #fff;
            border: none;
            padding: 1rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-align: center;
            vertical-align: middle;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border: none;
            font-size: 0.9rem;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .survey-info {
            font-size: 0.85rem;
            line-height: 1.4;
            padding: 0.5rem;
            border-radius: 4px;
            background-color: #fff;
            border: none;
        }
        .animal-entry {
            font-size: 0.85rem;
            line-height: 1.4;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
            border: none;
            border-radius: 4px;
            background-color: #fff;
        }
        .animal-entry:last-child {
            margin-bottom: 0;
        }
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.85rem;
            margin: 0 0.25rem;
        }
        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: #fff;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
        .btn-info:hover, .btn-danger:hover {
            opacity: 0.9;
            color: #fff;
        }
        .form-select, .form-control {
            font-size: 0.9rem;
            border-radius: 5px;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #666;
        }
        .input-group .btn-outline-secondary {
            border-color: #ced4da;
            color: #6c757d;
        }
        .input-group .btn-outline-secondary:hover {
            background-color: #f8f9fa;
            color: #6c757d;
        }
        /* Pagination Styles */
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
    </style>
    <style>
        /* Mobile: widen content area a bit and reduce side paddings */
        @media (max-width: 600px) {
            .main-content { margin-left: 0 !important; padding: 0.75rem !important; }
            .container-fluid { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
            .card { width: 100%; }
            .table-responsive { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    @include('user_partials.user_navbar')
    
    <div class="container-fluid p-0">
        <!-- Sidebar -->
        @include('user_partials.user_sidebar')

        <!-- Main Content -->
        <div class="main-content">
            <h1 class="dashboard-title">My Surveys</h1>
            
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

            <!-- Surveys Table -->
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-3 mb-4">
                            <form id="searchForm" method="GET" action="" autocomplete="off" class="d-flex gap-3 w-100 justify-content-end">
                            <div style="width: 200px;">
                                <label class="form-label">Sort By</label>
                                    <select class="form-select" id="sortSelect" name="sort" onchange="this.form.submit()">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                </select>
                            </div>
                            <div style="width: 300px;">
                                <label class="form-label">Search</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="searchInput" name="search" placeholder="Search surveys..." value="{{ request('search') }}">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                            </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Barangay Info</th>
                                        <th>Owner Info</th>
                                        <th>Household Info</th>
                                        <th>Animals</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="surveysTableBody">
                                    @foreach($surveys as $survey)
                                        <tr>
                                            <td>{{ $survey->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="survey-info">
                                                    <strong>Barangay:</strong> {{ $survey->barangayInfo->barangay_name }}<br>
                                                    <strong>Zipcode:</strong> {{ $survey->barangayInfo->zipcode }}<br>
                                                    <strong>City:</strong> {{ $survey->barangayInfo->city }}<br>
                                                    <strong>Province:</strong> {{ $survey->barangayInfo->province }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="survey-info">
                                                    <strong>Name:</strong> {{ $survey->ownerInfo->firstname }} {{ $survey->ownerInfo->middlename }} {{ $survey->ownerInfo->lastname }}@if($survey->ownerInfo->suffix) {{ $survey->ownerInfo->suffix }}@endif<br>
                                                    <strong>Contact:</strong> {{ $survey->ownerInfo->contact_number ?? '' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="survey-info">
                                                    <strong>Household #:</strong> {{ $survey->householdInfo->household_number }}<br>
                                                    <strong>Type:</strong> {{ $survey->householdInfo->household_type }}<br>
                                                    <strong>Purok:</strong> {{ $survey->householdInfo->purok }}<br>
                                                    <strong>Survey Date:</strong> {{ $survey->householdInfo->survey_date }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="survey-info">
                                                    @foreach($survey->animalInfo as $animal)
                                                        <div class="animal-entry {{ !$loop->first ? 'mt-3 pt-3 border-top' : '' }}">
                                                            <strong>Name:</strong> {{ $animal->name ?? '' }}<br>
                                                            <strong>Type:</strong> {{ $animal->type }}<br>
                                                            <strong>Breed:</strong> {{ $animal->breed ?? '' }}<br>
                                                            <strong>Age:</strong> {{ $animal->age ?? 'N/A' }}<br>
                                                            <strong>Gender:</strong> {{ $animal->gender ?? '' }}<br>
                                                            <strong>Quantity:</strong> {{ $animal->quantity }}
                                                            @if(in_array(strtolower($animal->type), ['dog', 'cat']) && $animal->vaccination_status)
                                                                <br><strong>Vaccination Status:</strong> {{ $animal->vaccination_status }}
                                                                @if(strtolower($animal->vaccination_status) == 'vaccinated' && $animal->vaccination_date)
                                                                    <br><strong>Vaccination Date:</strong> {{ $animal->vaccination_date }}
                                                                @endif
                                                            @endif
                                                            @if($animal->birthdate)
                                                                <br><strong>Birthdate:</strong> {{ $animal->birthdate }}
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-info btn-sm me-1 edit-survey-btn" data-survey-id="{{ $survey->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $survey->id }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4" id="paginationContainer">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm">
                                        @if($surveys->hasPages())
                                            {{-- Previous Page Link --}}
                                            @if($surveys->onFirstPage())
                                                <li class="page-item disabled">
                                                    <span class="page-link">&laquo;</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $surveys->previousPageUrl() }}" rel="prev">&laquo;</a>
                                                </li>
                                            @endif

                                            {{-- Pagination Elements --}}
                                            @foreach($surveys->getUrlRange(1, $surveys->lastPage()) as $page => $url)
                                                @if($page == $surveys->currentPage())
                                                    <li class="page-item active">
                                                        <span class="page-link">{{ $page }}</span>
                                                    </li>
                                                @else
                                                    <li class="page-item">
                                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                    </li>
                                                @endif
                                            @endforeach

                                            {{-- Next Page Link --}}
                                            @if($surveys->hasMorePages())
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $surveys->nextPageUrl() }}" rel="next">&raquo;</a>
                                                </li>
                                            @else
                                                <li class="page-item disabled">
                                                    <span class="page-link">&raquo;</span>
                                                </li>
                                            @endif
                                        @endif
                                    </ul>
                                </nav>
                            </div>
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
                                    <label class="form-label">Barangay Name</label>
                                    <select class="form-select" name="barangay_name" id="edit_barangay_name" required>
                                        <option value="">Select Barangay</option>
                                        <!-- The option will be set dynamically via JS to only the barangay being edited -->
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Zipcode</label>
                                    <select class="form-select" name="zipcode" id="edit_zipcode" required>
                                        <option value="8002">8002</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <select class="form-select" name="city" id="edit_city" required>
                                        <option value="Digos City">Digos City</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Province</label>
                                    <select class="form-select" name="province" id="edit_province" required>
                                        <option value="Davao del Sur">Davao del Sur</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Owner Info -->
                        <div class="mb-4">
                            <h6 class="mb-3">Owner Information</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="firstname" id="edit_firstname" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Middle Initial <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="middlename" id="edit_middlename">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="lastname" id="edit_lastname" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Suffix <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="suffix" id="edit_suffix" maxlength="10" placeholder="e.g. Jr, Sr, III">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact Number <span class="text-muted">(optional)</span></label>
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
                                    <label class="form-label">Household Number <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="household_number" id="edit_household_number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Household Type</label>
                                    <select class="form-select" name="household_type" id="edit_household_type" required>
                                        <option value="">Select Type</option>
                                        <option value="Owned">Owned</option>
                                        <option value="Rented">Rented</option>
                                        <option value="Shared">Shared</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Purok</label>
                                    <input type="text" class="form-control" name="purok" id="edit_purok" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Survey Date</label>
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
                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add_animal_btn">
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

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmUpdateModal" tabindex="-1" aria-labelledby="confirmUpdateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmUpdateModalLabel">Confirm Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to update this survey?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmUpdateBtn">Update</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="{{ asset('asset/userjs/mysurvey.js') }}"></script>
    
    <!-- Offline auth storage -->
    <script src="/idb-auth.js"></script>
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