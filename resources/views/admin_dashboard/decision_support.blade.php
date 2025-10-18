<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Decision Support - Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    <style>
        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333333;
            margin-bottom: 1.5rem;
        }
        .card-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        .text-muted.small {
            font-size: 1rem;
            color: #34495e !important;
            font-weight: 500;
        }
        .fw-bold.fs-4 {
            font-size: 1.8rem !important;
            color: #2c3e50;
        }
        .priority-badge {
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5em 1em;
        }
        .progress {
            height: 10px;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            opacity: 0.9;
        }
        .card:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }
        .resource-card {
            border-left: 4px solid var(--primary-color);
        }
        .resource-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(204, 81, 33, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .resource-icon i {
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        .dropdown-toggle.btn-outline-secondary {
            color: #0d6efd;
            border-color: #0d6efd;
        }
        .dropdown-toggle.btn-outline-secondary:hover {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .dropdown-toggle.btn-outline-secondary:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .table-responsive {
            max-height: 250px;
            overflow-y: auto;
        }
        .table-responsive::-webkit-scrollbar {
            width: 8px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">Decision Support</h1>

            <!-- Owners with Highest Number of Animals -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="card-title mb-0">Owners with Highest Number of Animals</h2>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="ownersFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                All
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="ownersFilterDropdown">
                                <li><a class="dropdown-item" href="#" data-filter="all">All</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" data-filter="3">Top 3</a></li>
                                <li><a class="dropdown-item" href="#" data-filter="5">Top 5</a></li>
                                <li><a class="dropdown-item" href="#" data-filter="10">Top 10</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="ownersTable">
                            <thead>
                                <tr>
                                    <th>Owner Name</th>
                                    <th>Barangay</th>
                                    <th>Total Animals</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($decisionData['topOwners'] as $index => $owner)
                                    <tr class="owner-row" data-index="{{ $index }}">
                                        <td>{{ $owner->owner_name }}</td>
                                        <td>{{ $owner->barangay_name }}</td>
                                        <td>{{ $owner->total_animals }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary view-owner-btn" data-owner-id="{{ $owner->owner_id }}">
                                                <i class="fas fa-eye me-1"></i>View
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-success">No owners found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Priority Barangays Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Priority Barangays for Services</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>Priority Level</th>
                                    <th>Reason</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($decisionData['priorityBarangays'] as $barangay)
                                <tr>
                                    <td>{{ $barangay['name'] }}</td>
                                    <td>
                                        <span class="badge priority-badge bg-{{ $barangay['priority'] == 'High' ? 'danger' : ($barangay['priority'] == 'Medium' ? 'warning' : 'success') }}">
                                            {{ $barangay['priority'] }}
                                        </span>
                                    </td>
                                    <td>{{ $barangay['reason'] }}</td>
                                    <td>
                                        <a href="{{ url('/admin/services') }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-calendar-plus me-1"></i> Schedule a service
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Supplies Need to Restock -->
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Supplies Need to Restock</h2>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Supply Name</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Unit</th>
                                    <th>Stock Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($decisionData['restockSupplies'] as $supply)
                                    <tr>
                                        <td>{{ $supply->name }}</td>
                                        <td>{{ $supply->category->category_name ?? 'N/A' }}</td>
                                        <td>{{ $supply->quantity }}</td>
                                        <td>{{ $supply->unit }}</td>
                                        <td>
                                            @if($supply->stock_level == 'Low')
                                                <span class="badge bg-danger">Low</span>
                                            @elseif($supply->stock_level == 'Medium')
                                                <span class="badge bg-warning text-dark">Medium</span>
                                            @else
                                                <span class="badge bg-success">Excellent</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-success">No supplies need to restock.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Owner Details Modal -->
    <div class="modal fade" id="ownerDetailsModal" tabindex="-1" aria-labelledby="ownerDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ownerDetailsModalLabel">Owner Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="ownerDetailsContent">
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

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Decision Support JavaScript -->
    <script src="{{ asset('asset/adminjs/decisionsupport.js') }}"></script>
</body>
</html> 