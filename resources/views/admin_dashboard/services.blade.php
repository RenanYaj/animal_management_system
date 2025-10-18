<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Services Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    <style>
      /* Modal Styles (Restored Custom Styles) */
      .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1050; /* Adjust z-index if needed, Bootstrap default is often 1050 */
      }

      .modal.show {
        display: block;
      }

      .modal-dialog {
        position: relative;
        width: auto;
        margin: 1.75rem auto;
        max-width: 800px;
        pointer-events: auto; /* Ensure clicks are allowed */
        z-index: 1051; /* Ensure dialog is above backdrop */
      }

      .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto; /* Ensure clicks are allowed */
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.2);
        border-radius: 0.3rem;
        outline: 0;
        z-index: 1052; /* Ensure content is above dialog */
      }

      .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1040; /* Ensure backdrop is below modal */
        width: 100vw;
        height: 100vh;
        background-color: #000;
      }

      .modal-backdrop.show {
        opacity: 0.5;
      }

      .modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 1rem;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
      }

      .modal-body {
        position: relative;
        flex: 1 1 auto;
        padding: 1rem;
      }

      .modal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
      }

      @media (min-width: 576px) {
        .modal-dialog {
          max-width: 500px;
          margin: 1.75rem auto;
        }
      }

      @media (min-width: 992px) {
        .modal-dialog {
          max-width: 800px;
        }
      }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">Services</h1>

            <form method="GET" id="filterForm">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <div class="mb-3">
                                    <label class="form-label">Sort By:</label>
                                    <select class="form-select" id="sortSelect" name="sort" onchange="document.getElementById('filterForm').submit()">
                                        <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Status:</label>
                                    <select class="form-select" id="statusSelect" name="status" onchange="document.getElementById('filterForm').submit()">
                                        <option value="">All Status</option>
                                        <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                        <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <div class="position-relative">
                                        <input type="text" class="form-control pe-5" placeholder="Search services..." name="search" value="{{ request('search') }}">
                                    <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                    <button class="btn btn-primary" style="background-color: var(--primary-color); border: none; white-space: nowrap;" type="button" onclick="openAddServiceModal()">
                                    <i class="fas fa-plus me-2"></i> Add Service
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>

            <!-- Service Stats -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon me-3">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="text-muted mb-1">Upcoming</h3>
                                    <p class="mb-0 fw-bold fs-4">{{ $upcomingCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon me-3">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="text-muted mb-1">Completed</h3>
                                    <p class="mb-0 fw-bold fs-4">{{ $completedCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon me-3">
                                    <i class="fas fa-spinner"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="text-muted mb-1">Ongoing</h3>
                                    <p class="mb-0 fw-bold fs-4">{{ $ongoingCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Service Name</th>
                                    <th>Date</th>
                                    <th>Barangay</th>
                                    <th>Provider</th>
                                    <th>Animals</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                <tr>
                                    <td>{{ $service->service_name }}</td>
                                    <td>{{ $service->date_provided->format('M d, Y') }}</td>
                                    <td>{{ $service->barangay }}</td>
                                    <td>{{ $service->service_provider }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $service->total_animals }}</span>
                                        <small class="text-muted">{{ $service->animal_type ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($service->status) {
                                                'upcoming' => 'bg-warning text-dark',
                                                'ongoing' => 'bg-primary',
                                                'completed' => 'bg-success',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }} text-capitalize">{{ $service->status }}</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="viewService('{{ $service->id }}')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-primary" onclick="editService('{{ $service->id }}')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteService('{{ $service->id }}')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $services->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Service Modal -->
    <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalLabel">Add New Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="serviceForm">
                    @csrf
                    <input type="hidden" id="serviceId" name="id">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Service Name</label>
                                <input type="text" class="form-control" id="serviceName" name="service_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" id="serviceDate" name="date_provided" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Barangay</label>
                                <select class="form-select" id="barangay" name="barangay" required>
                                    <option value="">Select Barangay</option>
                                    @foreach($barangayList as $barangay)
                                        <option value="{{ $barangay }}">{{ $barangay }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Animal Type</label>
                                <select class="form-select" id="animal_type" name="animal_type" required>
                                    <option value="">Select Animal Type</option>
                                    @foreach($animalTypeList as $animalType)
                                        <option value="{{ $animalType }}">{{ $animalType }}</option>
                                    @endforeach
                                </select>
                                <input type="text" class="form-control mt-2" id="animal_type_other" name="animal_type_other" style="display: none;" placeholder="Specify animal type">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Total Animals <span class='text-muted'>(optional)</span></label>
                                <input type="number" class="form-control" id="total_animals" name="total_animals" min="1">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Service Provider</label>
                                <input type="text" class="form-control" id="serviceProvider" name="service_provider" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="serviceStatus" name="status" required>
                                    <option value="upcoming">Upcoming</option>
                                    <option value="ongoing">Ongoing</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Supplies Used</label>
                            <div class="row">
                                @foreach($supplies as $supply)
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input supply-checkbox" 
                                               type="checkbox" 
                                               value="{{ $supply->id }}" 
                                               id="supply_{{ $supply->id }}"
                                               data-quantity="{{ $supply->quantity }}" 
                                               data-unit="{{ $supply->unit }}"
                                               data-name="{{ $supply->name }}">
                                        <label class="form-check-label" for="supply_{{ $supply->id }}">
                                            {{ $supply->name }} <small class="text-muted">(Available: {{ $supply->quantity }} {{ $supply->unit }})</small>
                                        </label>
                                    </div>
                                    <div class="supply-quantity-input mt-1" style="display: none;">
                                        <div class="input-group input-group-sm">
                                            <input type="number" 
                                                   class="form-control supply-quantity" 
                                                   name="supply_quantities[{{ $supply->id }}]" 
                                                   min="1" 
                                                   max="{{ $supply->quantity }}"
                                                   placeholder="Qty">
                                            <span class="input-group-text">{{ $supply->unit }}</span>
                                        </div>
                                        <small class="text-muted supply-help" id="supplyHelp_{{ $supply->id }}"></small>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <small class="text-danger" id="suppliesError" style="display: none;">Please select at least one supply and specify quantities.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description <span class='text-muted'>(optional)</span></label>
                            <textarea class="form-control" id="serviceDescription" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="background-color: var(--primary-color); border: none;">Save Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Service Modal -->
    <div class="modal fade" id="viewServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Service Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Service Name:</strong> <span id="viewServiceName"></span></p>
                            <p><strong>Date:</strong> <span id="viewServiceDate"></span></p>
                            <p><strong>Barangay:</strong> <span id="viewBarangay"></span></p>
                            <p><strong>Provider:</strong> <span id="viewProvider"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total Animals:</strong> <span id="viewTotalAnimals"></span></p>
                            <p><strong>Animal Types:</strong> <span id="viewAnimalTypes"></span></p>
                            <p><strong>Status:</strong> <span id="viewStatus"></span></p>
                            <p><strong>Description:</strong> <span id="viewDescription"></span></p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h6>Supplies Used:</h6>
                        <div id="viewSuppliesList">
                            <!-- Supplies will be populated here -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Success</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="successModalBody">
                    Operation completed successfully.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Confirmation Modals (Bootstrap defaults) --}}
    <div class="modal fade" id="addConfirmationModal" tabindex="-1" aria-labelledby="addConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addConfirmationModalLabel">Confirm Add</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to add this service?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmAddServiceBtn">Add Service</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateConfirmationModal" tabindex="-1" aria-labelledby="updateConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateConfirmationModalLabel">Confirm Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to update this service?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmUpdateBtn">Update</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this service?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('asset/adminjs/services.js') }}"></script>
</body>
</html> 