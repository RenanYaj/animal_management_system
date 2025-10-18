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
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">Animal Profiles - {{ $barangay }}</h1>
            @php
                $route = request()->route()->getName();
                $backUrl = '#';
                if ($route === 'admin.petanimals.barangay') {
                    $backUrl = route('admin.petanimals');
                } elseif ($route === 'admin.livestock.barangay') {
                    $backUrl = route('admin.livestock');
                } elseif ($route === 'admin.poultry.barangay') {
                    $backUrl = route('admin.poultry');
                } elseif ($route === 'admin.others.barangay') {
                    $backUrl = route('admin.others');
                }
            @endphp
            <a href="{{ $backUrl }}" class="btn btn-primary text-white mb-4" style="font-weight: 500; background-color: var(--primary-color); border: none;">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="" class="row align-items-end g-2">
                        @php
                            $route = request()->route()->getName();
                            $isPet = $route === 'admin.petanimals.barangay';
                            $isLivestock = $route === 'admin.livestock.barangay';
                            $isPoultry = $route === 'admin.poultry.barangay';
                            $isOthers = $route === 'admin.others.barangay';
                        @endphp
                        @if(!$isOthers)
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Type:</label>
                                <select class="form-select" name="type" onchange="this.form.submit()">
                                    <option value="all" {{ $type == 'all' ? 'selected' : '' }}>All Types</option>
                                    @if($isPet)
                                        <option value="Dog" {{ $type == 'Dog' ? 'selected' : '' }}>Dog</option>
                                        <option value="Cat" {{ $type == 'Cat' ? 'selected' : '' }}>Cat</option>
                                    @elseif($isLivestock)
                                        <option value="Buffalo" {{ $type == 'Buffalo' ? 'selected' : '' }}>Buffalo</option>
                                        <option value="Cattle" {{ $type == 'Cattle' ? 'selected' : '' }}>Cattle</option>
                                        <option value="Goat" {{ $type == 'Goat' ? 'selected' : '' }}>Goat</option>
                                        <option value="Horse" {{ $type == 'Horse' ? 'selected' : '' }}>Horse</option>
                                        <option value="Sheep" {{ $type == 'Sheep' ? 'selected' : '' }}>Sheep</option>
                                        <option value="Swine" {{ $type == 'Swine' ? 'selected' : '' }}>Swine</option>
                                    @elseif($isPoultry)
                                        <option value="Chicken" {{ $type == 'Chicken' ? 'selected' : '' }}>Chicken</option>
                                        <option value="Duck" {{ $type == 'Duck' ? 'selected' : '' }}>Duck</option>
                                        <option value="Goose" {{ $type == 'Goose' ? 'selected' : '' }}>Goose</option>
                                        <option value="Turkey" {{ $type == 'Turkey' ? 'selected' : '' }}>Turkey</option>
                                        <option value="Quail" {{ $type == 'Quail' ? 'selected' : '' }}>Quail</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Gender:</label>
                                <select class="form-select" name="gender" onchange="this.form.submit()">
                                    <option value="all" {{ (isset($gender) && $gender == 'all') ? 'selected' : '' }}>All</option>
                                    <option value="Male" {{ (isset($gender) && $gender == 'Male') ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ (isset($gender) && $gender == 'Female') ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Sort By:</label>
                                <select class="form-select" id="sortSelect" name="sort" onchange="this.form.submit()">
                                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <div class="position-relative">
                                    <input type="text" class="form-control pe-5" id="searchInput" name="search" value="{{ $search }}" placeholder="Search animals...">
                                    <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                @php
                                    $queryParams = http_build_query([
                                        'type' => $type,
                                        'sort' => $sort,
                                        'search' => $search,
                                    ]);
                                    if ($route === 'admin.petanimals.barangay') {
                                        $downloadRoute = route('admin.petanimals.downloadcsv', ['barangay' => $barangay]) . '?' . $queryParams;
                                    } elseif ($route === 'admin.livestock.barangay') {
                                        $downloadRoute = route('admin.livestock.downloadcsv', ['barangay' => $barangay]) . '?' . $queryParams;
                                    } elseif ($route === 'admin.poultry.barangay') {
                                        $downloadRoute = route('admin.poultry.downloadcsv', ['barangay' => $barangay]) . '?' . $queryParams;
                                    } elseif ($route === 'admin.others.barangay') {
                                        $downloadRoute = route('admin.others.downloadcsv', ['barangay' => $barangay]) . '?' . $queryParams;
                                    }
                                @endphp
                                <a href="{{ $downloadRoute }}" class="btn btn-success w-100" style="border: none;">
                                    <i class="fas fa-download me-2"></i> Download
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-center">
                    <div class="bg-light text-dark rounded mb-2 d-inline-block" style="font-size:1.05rem; font-weight:500; border:1px solid #e0e0e0; padding: 0.5rem 1.5rem; min-width: 180px; text-align:center;">
                        <i class="fas fa-paw me-2"></i>
                        Total Animals: <span id="totalAnimalsCount">{{ $totalQuantity }}</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                @forelse($animals as $animal)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-2">{{ $animal->name }}</h5>
                            <p class="text-muted mb-3">
                                <i class="fas fa-paw me-2"></i>{{ $animal->type }} - {{ $animal->breed }}
                                @if(in_array($animal->type, ['Dog', 'Cat']) && !empty($animal->vaccination_status))
                                    <br>
                                    @if(strtolower($animal->vaccination_status) === 'vaccinated')
                                        <span class="badge bg-success">Vaccination: {{ $animal->vaccination_status }}</span>
                                        @if(!empty($animal->vaccination_date))
                                            <br><small class="text-muted">Vaccination Date: {{ \Carbon\Carbon::parse($animal->vaccination_date)->format('M d, Y') }}</small>
                                        @endif
                                    @elseif(strtolower($animal->vaccination_status) === 'unvaccinated')
                                        <span class="badge bg-danger">Vaccination: {{ $animal->vaccination_status }}</span>
                                    @else
                                        <span class="badge bg-secondary">Vaccination: {{ $animal->vaccination_status }}</span>
                                    @endif
                                @endif
                                @if(!empty($animal->gender))
                                    <br>
                                    <span class="
                                font-weight-bold
                                        {{ strtolower($animal->gender) == 'male' ? 'gender-male' : (strtolower($animal->gender) == 'female' ? 'gender-female' : 'gender-unknown') }}">

                                        Gender: {{ $animal->gender }}
                                    </span>
                                @endif
                            </p>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Age</small>
                                    <span class="fw-medium">{{ $animal->age }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Quantity</small>
                                    <span class="fw-medium">{{ $animal->quantity }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1">
                                    <i class="fas fa-user me-2 text-muted"></i>
                                    <span class="text-muted">Owner:</span> 
                                    {{ optional($animal->survey->ownerInfo)->firstname ?? '' }} 
                                    {{ optional($animal->survey->ownerInfo)->middlename ?? '' }} 
                                    {{ optional($animal->survey->ownerInfo)->lastname ?? '' }}@if(optional($animal->survey->ownerInfo)->suffix) {{ optional($animal->survey->ownerInfo)->suffix }}@endif
                                </p>
                                <p class="mb-1">
                                    <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                    <span class="text-muted">Purok:</span> {{ optional($animal->survey->householdInfo)->purok ?? 'N/A' }}
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-phone me-2 text-muted"></i>
                                    <span class="text-muted">Contact:</span> {{ optional($animal->survey->ownerInfo)->contact_number ?? 'N/A' }}
                                </p>
                                @if(optional($animal->survey->householdInfo)->survey_date)
                                <p class="mb-0">
                                    <i class="fas fa-calendar-alt me-2 text-muted"></i>
                                    <span class="text-muted">Survey Date:</span> {{ optional($animal->survey->householdInfo)->survey_date }}
                                </p>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top">
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-info btn-sm text-white" onclick="editAnimal('{{ $animal->id }}')">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        @php
                            $route = request()->route()->getName();
                        @endphp
                        @if($route === 'admin.petanimals.barangay')
                            No pet animals found for this barangay.
                        @elseif($route === 'admin.livestock.barangay')
                            No livestock animals found for this barangay.
                        @elseif($route === 'admin.poultry.barangay')
                            No poultry animals found for this barangay.
                        @else
                            No animals found for this barangay.
                        @endif
                    </div>
                </div>
                @endforelse
            </div>

            <nav class="mt-4 d-flex justify-content-center">
                {{ $animals->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>

    
    <!--Edit Animal Modal -->
    <div class="modal fade" id="editAnimalModal" tabindex="-1" aria-labelledby="editAnimalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAnimalModalLabel">Edit Animal Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editAnimalForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_animal_id" name="animal_id">
                        
                        <!-- Animal Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Animal Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Name <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="name" id="edit_name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Type</label>
                                    <select class="form-select" name="type" id="edit_type" required>
                                        <option value="">Select Type</option>
                                        <option value="Dog">Dog</option>
                                        <option value="Cat">Cat</option>
                                        <option value="Buffalo">Buffalo</option>
                                        <option value="Cattle">Cattle</option>
                                        <option value="Goat">Goat</option>
                                        <option value="Horse">Horse</option>
                                        <option value="Sheep">Sheep</option>
                                        <option value="Swine">Swine</option>
                                        <option value="Chicken">Chicken</option>
                                        <option value="Duck">Duck</option>
                                        <option value="Goose">Goose</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Quail">Quail</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <input type="text" class="form-control mt-2" name="other_type" id="edit_other_type" 
                                           placeholder="Specify other type" style="display: none;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Breed</label>
                                    <input type="text" class="form-control" name="breed" id="edit_breed" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Age</label>
                                    <input type="text" class="form-control" name="age" id="edit_age" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gender <span class="text-muted">(optional)</span></label>
                                    <select class="form-select" name="gender" id="edit_gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" class="form-control" name="quantity" id="edit_quantity" required min="1">
                                </div>
                                <div class="col-md-6 vaccination-status-group" style="display: none;">
                                    <label class="form-label">Vaccination Status</label>
                                    <select class="form-select" name="vaccination_status" id="edit_vaccination_status">
                                        <option value="">Select Status</option>
                                        <option value="Vaccinated">Vaccinated</option>
                                        <option value="Unvaccinated">Unvaccinated</option>
                                    </select>
                                </div>
                                <div class="col-md-6 vaccination-date-group" style="display: none;">
                                    <label class="form-label">Vaccination Date</label>
                                    <input type="date" class="form-control" name="vaccination_date" id="edit_vaccination_date">
                                </div>
                            </div>
                        </div>

                        <!-- Barangay Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Barangay Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Barangay Name</label>
                                    <input type="text" class="form-control" name="barangay_name" id="edit_barangay_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Zipcode</label>
                                    <input type="text" class="form-control" name="zipcode" id="edit_zipcode" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" id="edit_city" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Province</label>
                                    <input type="text" class="form-control" name="province" id="edit_province" required>
                                </div>
                            </div>
                        </div>

                        <!-- Owner Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Owner Information</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="firstname" id="edit_firstname" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Middle Initial <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="middlename" id="edit_middlename" maxlength="1">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="lastname" id="edit_lastname" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Suffix <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="suffix" id="edit_suffix" maxlength="10">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact Number</label>
                                    <input type="tel" class="form-control" name="contact_number" id="edit_contact_number" required pattern="[0-9]{11}" maxlength="11">
                                </div>
                            </div>
                        </div>

                        <!-- Household Information -->
                        <div class="mb-4">
                            <h6 class="mb-3">Household Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Household Number</label>
                                    <input type="text" class="form-control" name="household_number" id="edit_household_number" required>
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
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveAnimalChangesBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .gender-male {
    color: #1976d2;
}
.gender-female {
    color: #e75480;
}
.gender-unknown {
    color: #888;
}
.font-weight-bold {
    font-weight: 600;
}
    </style>

    <script src="{{ asset('asset/adminjs/totalanimals.js') }}"></script>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 