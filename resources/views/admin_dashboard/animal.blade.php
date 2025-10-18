<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Animal Profiles Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
</head>
<body style="background-color: var(--background-color);">
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content" style="background-color: var(--background-color);">
            <h1 class="dashboard-title mb-4">Animal Profiles</h1>

            <!-- Animal Info Table -->
            <div class="card">
                <div class="card-body">
                    <h2 class="h4 mb-3">All Animal Records</h2>
                    <div class="d-flex justify-content-end align-items-end mb-3 flex-wrap">
                        <form method="GET" action="" class="d-flex align-items-end flex-wrap gap-2 ms-auto" style="margin-bottom:0;">
                            <div class="d-flex flex-column gap-1">
                                <label for="vaccinationFilter" class="form-label mb-0 fw-bold" style="font-size: 0.875rem;">Vaccination Status:</label>
                                <select name="vaccination_status" id="vaccinationFilter" class="form-select vaccination-filter" style="width: auto; min-width: 150px;">
                                    <option value="all" {{ ($vaccination_status ?? 'all') == 'all' ? 'selected' : '' }}>All</option>
                                    <option value="vaccinated" {{ ($vaccination_status ?? '') == 'vaccinated' ? 'selected' : '' }}>Vaccinated</option>
                                    <option value="unvaccinated" {{ ($vaccination_status ?? '') == 'unvaccinated' ? 'selected' : '' }}>Unvaccinated</option>
                                </select>
                            </div>
                            <div class="search-container d-flex" style="width: clamp(200px, 60vw, 350px);">
                                <div style="position:relative; width:100%;">
                                    <input type="text" id="searchInput" name="search" class="form-control search-input" placeholder="Search here..." value="{{ $search ?? '' }}">
                                    <i class="fas fa-search search-icon" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); color:#666;"></i>
                                </div>
                            </div>
                            <a href="{{ route('admin.animals.downloadcsv') }}" id="downloadBtn" class="btn btn-success ms-2 text-nowrap"><i class="fas fa-download"></i> Download</a>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Barangay Info</th>
                                    <th>Owner Info</th>
                                    <th>Household Info</th>
                                    <th>Animals</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="surveysTableBody">
                                @forelse($surveys as $survey)
                                    <tr>
                                        <td>
                                            @if($survey->barangayInfo)
                                                <div><strong>Barangay:</strong> {{ $survey->barangayInfo->barangay_name }}</div>
                                                <div><strong>Zipcode:</strong> {{ $survey->barangayInfo->zipcode }}</div>
                                                <div><strong>City:</strong> {{ $survey->barangayInfo->city }}</div>
                                                <div><strong>Province:</strong> {{ $survey->barangayInfo->province }}</div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($survey->ownerInfo)
                                                <div><strong>Name:</strong> {{ $survey->ownerInfo->firstname }} {{ $survey->ownerInfo->middlename }} {{ $survey->ownerInfo->lastname }} {{ $survey->ownerInfo->suffix }}</div>
                                                <div><strong>Contact:</strong> {{ $survey->ownerInfo->contact_number }}</div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($survey->householdInfo)
                                                <div><strong>Number:</strong> {{ $survey->householdInfo->household_number }}</div>
                                                <div><strong>Type:</strong> {{ $survey->householdInfo->household_type }}</div>
                                                <div><strong>Purok:</strong> {{ $survey->householdInfo->purok }}</div>
                                                <div><strong>Survey Date:</strong> {{ $survey->householdInfo->survey_date }}</div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @foreach($survey->animalInfo as $animal)
                                                <div class="animal-entry {{ !$loop->first ? 'mt-3 pt-3 border-top' : '' }}">
                                                    @if($animal->name)
                                                        <div><strong>Name:</strong> {{ $animal->name }}</div>
                                                    @endif
                                            <div><strong>Type:</strong> {{ $animal->type }}</div>
                                            <div><strong>Breed:</strong> {{ $animal->breed }}</div>
                                            <div><strong>Age:</strong> {{ $animal->age }}</div>
                                            <div><strong>Gender:</strong> {{ $animal->gender }}</div>
                                            <div><strong>Quantity:</strong> {{ $animal->quantity }}</div>
                                            @if(!empty($animal->vaccination_status))
                                                <div><strong>Vaccination Status:</strong> {{ $animal->vaccination_status }}</div>
                                                        @if($animal->vaccination_date)
                                                            <div><strong>Vaccination Date:</strong> {{ $animal->vaccination_date }}</div>
                                                        @endif
                                            @endif
                                                </div>
                                            @endforeach
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary me-1" onclick="viewSurvey('{{ $survey->id }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-info me-1" onclick="editSurvey('{{ $survey->id }}')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteSurvey('{{ $survey->id }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No survey records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </form>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <nav aria-label="Survey table pagination">
                            {{ $surveys->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Animal Category Cards -->
            <div class="mt-5">
                <h2 class="h2 mb-4 fw-bold">Categorized Animals</h2>
                <div class="row justify-content-center g-4">
                    <div class="col-12 col-md-4">
                        <a href="{{ url('admin/petanimals') }}" class="text-decoration-none">
                            <div class="card h-100 shadow-lg border-0 position-relative animal-card" style="min-height: 220px;">
                                <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(128,56,29,0.7); border-radius: 1rem;"></div>
                                <div class="card-body d-flex flex-column justify-content-center align-items-center position-relative" style="z-index:2; min-height: 220px;">
                                    <img src="/images/pet_animals.png" alt="Pet Animals" style="width: 110px; height: 110px; margin-bottom: 1rem;">
                                    <h3 class="text-white fw-bold">Pet Animals</h3>
                    </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ url('admin/livestock') }}" class="text-decoration-none">
                            <div class="card h-100 shadow-lg border-0 position-relative animal-card" style="min-height: 220px;">
                                <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(128,56,29,0.7); border-radius: 1rem;"></div>
                                <div class="card-body d-flex flex-column justify-content-center align-items-center position-relative" style="z-index:2; min-height: 220px;">
                                    <img src="/images/livestock.png" alt="Livestock" style="width: 110px; height: 110px; margin-bottom: 1rem;">
                                    <h3 class="text-white fw-bold">Livestock</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ url('admin/poultry') }}" class="text-decoration-none">
                            <div class="card h-100 shadow-lg border-0 position-relative animal-card" style="min-height: 220px;">
                                <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(128,56,29,0.7); border-radius: 1rem;"></div>
                                <div class="card-body d-flex flex-column justify-content-center align-items-center position-relative" style="z-index:2; min-height: 220px;">
                                    <img src="/images/poultry.png" alt="Poultry" style="width: 110px; height: 110px; margin-bottom: 1rem;">
                                    <h3 class="text-white fw-bold">Poultry</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ url('admin/others') }}" class="text-decoration-none">
                            <div class="card h-100 shadow-lg border-0 position-relative animal-card" style="min-height: 220px;">
                                <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(128,56,29,0.7); border-radius: 1rem;"></div>
                                <div class="card-body d-flex flex-column justify-content-center align-items-center position-relative" style="z-index:2; min-height: 220px;">
                                    <img src="/images/others.png" alt="Others" style="width: 110px; height: 110px; margin-bottom: 1rem;">
                                    <h3 class="text-white fw-bold">Others</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <style>
                .animal-card {
                    border-radius: 1rem;
                    transition: transform 0.2s, box-shadow 0.2s;
                }
                .animal-card:hover {
                    transform: translateY(-8px) scale(1.03);
                    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
                }
                .animal-card .overlay {
                    pointer-events: none;
                }
                .search-container {
                    position: relative;
                    width: 100%;
                }
                .search-input, .sort-select, .vaccination-filter {
                    padding-right: 35px;
                    padding-left: 35px;
                    border-radius: 20px;
                    border: 1px solid #333;
                    height: 40px;
                    background-color: #fff;
                    box-shadow: none;
                }
                .vaccination-filter {
                    padding-right: 15px;
                    padding-left: 15px;
                }
                .search-icon {
                    position: absolute;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #666;
                    pointer-events: none;
                    font-size: 1rem;
                    right: 12px;
                }
                .sort-select {
                    padding-left: 35px; /* Adjust padding for the select arrow */
                }
                .search-input:focus, .sort-select:focus, .vaccination-filter:focus {
                    box-shadow: none;
                    border-color: var(--primary-color);
                }
                .d-flex.flex-row.align-items-stretch.justify-content-start.gap-1.flex-wrap > div {
                    margin-right: 0 !important;
                }
                @media (max-width: 767.98px) {
                    .d-flex.flex-row.flex-wrap > div,
                    .d-flex.flex-row.align-items-stretch.justify-content-start.gap-1.flex-wrap > div {
                        min-width: 100% !important;
                        max-width: 100% !important;
                    }
                }
                /* View modal uses same default Bootstrap styling as edit modal */
            </style>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
                                    <input type="text" class="form-control" name="middlename" id="edit_middlename" maxlength="1" pattern="[A-Za-z]">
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
                                    <input type="tel" class="form-control" name="contact_number" id="edit_contact_number" pattern="[0-9]{11}" maxlength="11" placeholder="09XXXXXXXXX">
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
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveSurveyChangesBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Survey Modal -->
    <div class="modal fade" id="animalViewModal" tabindex="-1" aria-labelledby="animalViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="animalViewModalLabel">Survey Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="animalViewContent">
                        <div class="text-center">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this animal? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('asset/adminjs/animal.js') }}"></script>
</body>
</html> 