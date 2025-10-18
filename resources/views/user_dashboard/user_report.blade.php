<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user-email" content="{{ auth()->user()->email ?? '' }}">
    <title>Animal Reports - FurEver Care</title>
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
        /* Keep your report-specific styles here if needed */
        .report-card { transition: transform 0.2s; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .report-card:hover { transform: translateY(-5px); }
        .report-icon { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background-color: var(--primary-color); color: white; }
        .btn-generate { background-color: #cc5121 !important; border: none; color: white !important; padding: 8px 20px; border-radius: 20px; opacity: 1 !important; }
        .btn-generate:hover { background-color: #cc5121; opacity: 0.9; color: white; }
        .search-container { position: relative; width: 300px; }
        .search-input { padding-right: 35px; border-radius: 20px; border: 1px solid #333; }
        .search-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #666; }
        .search-input:focus { box-shadow: none; border-color: var(--primary-color); }
        .dashboard-title { font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 1.5rem; }
        .card-title { font-size: 1.2rem; font-weight: 600; color: #333; margin-bottom: 0.5rem; }
        .stat-label { font-size: 0.95rem; color: #555; font-weight: 500; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: #333; margin: 0.25rem 0; }
        .stat-subtext { font-size: 0.85rem; font-weight: 500; }
        .report-name { font-size: 1.1rem; font-weight: 600; color: #333; margin-bottom: 0.25rem; }
        .report-description { font-size: 0.9rem; color: #666; line-height: 1.4; margin-bottom: 0.75rem; }
        .table th { font-weight: 600; color: #333; font-size: 0.95rem; }
        .table td { font-size: 0.9rem; color: #444; vertical-align: middle; }
        .badge { font-weight: 500; padding: 0.4em 0.8em; }
        .mobile-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 998; }
        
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
        
        @media (max-width: 768px) {
            .main-content .d-flex.justify-content-between.align-items-center.mb-4 { flex-direction: column; align-items: center !important; }
            .main-content .dashboard-title { margin-bottom: 1rem !important; }
            .main-content .d-flex.flex-row.gap-2.align-items-center.justify-content-end.mb-4 { 
                width: 100%; 
                flex-direction: column; 
                align-items: flex-end !important; 
                gap: 0.5rem !important; 
            }
            .main-content .d-flex.flex-row.gap-2.align-items-center.justify-content-end.mb-4 .btn-generate { 
                width: auto; 
                text-align: center;
                white-space: nowrap;
                font-size: 0.9rem;
                padding: 8px 16px;
            }
        }
    </style>
</head>
<body>
    @include('user_partials.user_navbar')
    <div class="container-fluid p-0">
        @include('user_partials.user_sidebar')
        <div class="main-content">
            <!-- BEGIN: Unique Reports Content -->
                <h1 class="dashboard-title">Summary Reports</h1>

                <div class="d-flex flex-row gap-2 align-items-center justify-content-end mb-4">
                    <button class="btn btn-generate d-flex align-items-center" id="generateReportBtn">
                    <i class="fas fa-file-alt me-2"></i> Generate Report
                </button>
                 </div>

                <!-- Summary Statistics - Optional, based on admin reports -->
                 {{-- You can add a summary section here if needed, similar to admin reports --}}

                <!-- Report Sections based on Objectives -->

                 <!-- 2.3.3 List of animals by type -->
                 <div class="card mb-4">
                     <div class="card-body">
                         <h2 class="h5 mb-3">List of Animals by Type</h2>
                         <div class="row g-4">
                             <div class="col-12 col-md-6 col-lg-3">
                                 <div class="card h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#petAnimalsModal">
                                     <div class="card-body d-flex align-items-center gap-3">
                                         <div class="report-icon">
                                             <i class="fas fa-dog fs-4"></i>
                                         </div>
                                         <div>
                                             <div class="stat-label">Pet Animals</div>
                                             <div class="stat-value" id="petAnimalsCount">{{ $animalStats['pet_animals'] ?? 0 }}</div>
                                             <div class="stat-subtext text-primary">Click to view list</div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="col-12 col-md-6 col-lg-3">
                                 <div class="card h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#livestockModal">
                                     <div class="card-body d-flex align-items-center gap-3">
                                         <div class="report-icon">
                                             <i class="fas fa-cow fs-4"></i>
                                         </div>
                                         <div>
                                             <div class="stat-label">Livestock</div>
                                             <div class="stat-value" id="livestockCount">{{ $animalStats['livestock'] ?? 0 }}</div>
                                             <div class="stat-subtext text-primary">Click to view list</div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="col-12 col-md-6 col-lg-3">
                                 <div class="card h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#poultryModal">
                                     <div class="card-body d-flex align-items-center gap-3">
                                         <div class="report-icon">
                                             <i class="fas fa-dove fs-4"></i>
                                         </div>
                                         <div>
                                             <div class="stat-label">Poultry</div>
                                             <div class="stat-value" id="poultryCount">{{ $animalStats['poultry'] ?? 0 }}</div>
                                             <div class="stat-subtext text-primary">Click to view list</div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="col-12 col-md-6 col-lg-3">
                                 <div class="card h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#othersModal">
                                     <div class="card-body d-flex align-items-center gap-3">
                                         <div class="report-icon">
                                             <i class="fas fa-ellipsis-h fs-4"></i>
                                         </div>
                                         <div>
                                             <div class="stat-label">Others</div>
                                             <div class="stat-value" id="othersCount">{{ $animalStats['others'] ?? 0 }}</div>
                                             <div class="stat-subtext text-primary">Click to view list</div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                        </div>
                    </div>
                </div>

                 <!-- 2.3.1 Animal-related reports -->
                 <div class="card mb-4">
                     <div class="card-body">
                         <h2 class="h5 mb-3">Animal-Related Reports</h2>
                         <div class="row g-4">
                             
                             <div class="col-12">
                                 <div class="card bg-light h-100 report-card">
                                     <div class="card-body d-flex gap-3 align-items-center">
                                         <div class="report-icon bg-success">
                                             <i class="fas fa-chart-bar fs-3"></i>
                                         </div>
                                         <div>
                                             <div class="report-name">Highest Animal Count</div>
                                             <div class="report-description">Purok with the highest number of registered animals.</div>
                                             <div class="mt-2">
                                                  <div class="stat-label">Purok: <span class="stat-value" style="font-size: 1.1rem;" id="highestPurokName">{{ $highestPurokData['purok_name'] ?? 'No data' }}</span></div>
                                                  <div class="stat-label">Count: <span class="stat-value" style="font-size: 1.1rem;" id="highestPurokCount">{{ $highestPurokData['count'] ?? 0 }}</span></div>
                                             </div>
                            </div>
                        </div>
                    </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2.3.2 List of registered animals -->
                 <div class="card mb-4">
                    <div class="card-body">
                         <h2 class="h5 mb-3">List of Registered Animals</h2>
                        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                          <th>Name</th>
                                          <th>Type</th>
                                          <th>Breed</th>
                                          <th>Quantity</th>
                                          <th>Purok</th>
                                          <th>Owner</th>
                                          <th>Registration Date</th>
                                    </tr>
                                </thead>
                                <tbody id="animalListTableBody">
                                    @forelse($animalList as $animal)
                                        <tr>
                                            <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                            <td>{{ $animal['type'] }}</td>
                                            <td>{{ $animal['breed'] ?? 'N/A' }}</td>
                                            <td>{{ $animal['quantity'] ?? '' }}</td>
                                            <td>{{ $animal['purok'] ?? '' }}</td>
                                            <td>{{ $animal['owner_name'] }}</td>
                                            <td>{{ $animal['registration_date'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No animals found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                         </div>
                     </div>
                 </div>

                 <!-- 2.3.4 List of animals by gender -->
                 <div class="card mb-4">
                     <div class="card-body">
                         <h2 class="h5 mb-3">List of Animals by Gender</h2>
                          <div class="row g-4">
                              <div class="col-12 col-md-6">
                                  <div class="card bg-light h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#maleAnimalsModal">
                                       <div class="card-body d-flex align-items-center gap-3">
                                           <div class="report-icon bg-primary">
                                               <i class="fas fa-mars fs-4"></i>
                                           </div>
                                           <div>
                                               <div class="stat-label">Male</div>
                                               <div class="stat-value" id="maleCount">{{ $animalStats['male'] ?? 0 }}</div>
                                               <div class="stat-subtext text-primary">Click to view list</div>
                                           </div>
                                       </div>
                                  </div>
                              </div>
                              <div class="col-12 col-md-6">
                                  <div class="card bg-light h-100 report-card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#femaleAnimalsModal">
                                       <div class="card-body d-flex align-items-center gap-3">
                                           <div class="report-icon bg-danger">
                                               <i class="fas fa-venus fs-4"></i>
                                           </div>
                                           <div>
                                               <div class="stat-label">Female</div>
                                               <div class="stat-value" id="femaleCount">{{ $animalStats['female'] ?? 0 }}</div>
                                               <div class="stat-subtext text-primary">Click to view list</div>
                                           </div>
                                       </div>
                                  </div>
                              </div>
                        </div>
                    </div>
                </div>
            <!-- END: Unique Reports Content -->
        </div>
    </div>

    <!-- Pet Animals Modal -->
    <div class="modal fade" id="petAnimalsModal" tabindex="-1" aria-labelledby="petAnimalsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="petAnimalsModalLabel">
                        <i class="fas fa-dog me-2"></i>Pet Animals List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($petAnimalsList as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No pet animals found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($petAnimalsPagination) && $petAnimalsPagination['last_page'] > 1)
                            <nav aria-label="Pet Animals pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($petAnimalsPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $petAnimalsPagination['current_page'] - 1 }}" data-modal="petAnimalsModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $petAnimalsPagination['last_page']; $page++)
                                        @if($page == $petAnimalsPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="petAnimalsModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($petAnimalsPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $petAnimalsPagination['current_page'] + 1 }}" data-modal="petAnimalsModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Livestock Modal -->
    <div class="modal fade" id="livestockModal" tabindex="-1" aria-labelledby="livestockModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="livestockModalLabel">
                        <i class="fas fa-cow me-2"></i>Livestock List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($livestockList as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No livestock found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($livestockPagination) && $livestockPagination['last_page'] > 1)
                            <nav aria-label="Livestock pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($livestockPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $livestockPagination['current_page'] - 1 }}" data-modal="livestockModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $livestockPagination['last_page']; $page++)
                                        @if($page == $livestockPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="livestockModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($livestockPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $livestockPagination['current_page'] + 1 }}" data-modal="livestockModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Poultry Modal -->
    <div class="modal fade" id="poultryModal" tabindex="-1" aria-labelledby="poultryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="poultryModalLabel">
                        <i class="fas fa-dove me-2"></i>Poultry List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($poultryList as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No poultry found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($poultryPagination) && $poultryPagination['last_page'] > 1)
                            <nav aria-label="Poultry pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($poultryPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $poultryPagination['current_page'] - 1 }}" data-modal="poultryModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $poultryPagination['last_page']; $page++)
                                        @if($page == $poultryPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="poultryModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($poultryPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $poultryPagination['current_page'] + 1 }}" data-modal="poultryModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Others Modal -->
    <div class="modal fade" id="othersModal" tabindex="-1" aria-labelledby="othersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="othersModalLabel">
                        <i class="fas fa-ellipsis-h me-2"></i>Other Animals List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($othersList as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No other animals found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($othersPagination) && $othersPagination['last_page'] > 1)
                            <nav aria-label="Others pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($othersPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $othersPagination['current_page'] - 1 }}" data-modal="othersModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $othersPagination['last_page']; $page++)
                                        @if($page == $othersPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="othersModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($othersPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $othersPagination['current_page'] + 1 }}" data-modal="othersModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Animals Modal -->
    <div class="modal fade" id="totalAnimalsModal" tabindex="-1" aria-labelledby="totalAnimalsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="totalAnimalsModalLabel">Total Animal Records - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="card h-100 report-card">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="report-icon">
                                        <i class="fas fa-dog fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label">Pet Animals</div>
                                        <div class="stat-value">{{ $animalStats['pet_animals'] ?? 0 }}</div>
                                        <div class="stat-subtext text-primary">Total count</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card h-100 report-card">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="report-icon">
                                        <i class="fas fa-cow fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label">Livestock</div>
                                        <div class="stat-value">{{ $animalStats['livestock'] ?? 0 }}</div>
                                        <div class="stat-subtext text-primary">Total count</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card h-100 report-card">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="report-icon">
                                        <i class="fas fa-dove fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label">Poultry</div>
                                        <div class="stat-value">{{ $animalStats['poultry'] ?? 0 }}</div>
                                        <div class="stat-subtext text-primary">Total count</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card h-100 report-card">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="report-icon">
                                        <i class="fas fa-ellipsis-h fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="stat-label">Others</div>
                                        <div class="stat-value">{{ $animalStats['others'] ?? 0 }}</div>
                                        <div class="stat-subtext text-primary">Total count</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <h4 class="mb-3">Total Animals: <span class="text-primary">{{ $animalStats['total'] ?? 0 }}</span></h4>
                        <p class="text-muted">All animals registered in {{ $assignedBarangay ?? 'your assigned barangay' }}</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



    <!-- Male Animals Modal -->
    <div class="modal fade" id="maleAnimalsModal" tabindex="-1" aria-labelledby="maleAnimalsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="maleAnimalsModalLabel">
                        <i class="fas fa-mars me-2"></i>Male Animals List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($maleAnimalsList ?? [] as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No male animals found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($maleAnimalsPagination) && $maleAnimalsPagination['last_page'] > 1)
                            <nav aria-label="Male Animals pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($maleAnimalsPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $maleAnimalsPagination['current_page'] - 1 }}" data-modal="maleAnimalsModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $maleAnimalsPagination['last_page']; $page++)
                                        @if($page == $maleAnimalsPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="maleAnimalsModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($maleAnimalsPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $maleAnimalsPagination['current_page'] + 1 }}" data-modal="maleAnimalsModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Female Animals Modal -->
    <div class="modal fade" id="femaleAnimalsModal" tabindex="-1" aria-labelledby="femaleAnimalsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="femaleAnimalsModalLabel">
                        <i class="fas fa-venus me-2"></i>Female Animals List - {{ $assignedBarangay ?? 'Your Assigned Barangay' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Animal Name</th>
                                    <th>Animal Type</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Quantity</th>
                                    <th>Purok</th>
                                    <th>Owner Name</th>
                                    <th>Survey Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($femaleAnimalsList ?? [] as $animal)
                                    <tr>
                                        <td>{{ $animal['name'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['type'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['gender'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['age'] ?? 'N/A' }}</td>
                                        <td>{{ $animal['quantity'] ?? '' }}</td>
                                        <td>{{ $animal['purok'] ?? '' }}</td>
                                        <td>{{ $animal['owner_name'] }}</td>
                                        <td>{{ $animal['survey_date'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No female animals found in {{ $assignedBarangay ?? 'your assigned barangay' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4 pagination-container">
                        @if(isset($femaleAnimalsPagination) && $femaleAnimalsPagination['last_page'] > 1)
                            <nav aria-label="Female Animals pagination">
                                <ul class="pagination pagination-sm">
                                    {{-- Previous Page Link --}}
                                    @if($femaleAnimalsPagination['on_first_page'])
                                        <li class="page-item disabled">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $femaleAnimalsPagination['current_page'] - 1 }}" data-modal="femaleAnimalsModal">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @for($page = 1; $page <= $femaleAnimalsPagination['last_page']; $page++)
                                        @if($page == $femaleAnimalsPagination['current_page'])
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="?page={{ $page }}" data-modal="femaleAnimalsModal">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if($femaleAnimalsPagination['has_more_pages'])
                                        <li class="page-item">
                                            <a class="page-link" href="?page={{ $femaleAnimalsPagination['current_page'] + 1 }}" data-modal="femaleAnimalsModal">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        function fixSidebarState() {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;
            if (window.innerWidth <= 768) {
                // On mobile, remove collapsed
                sidebar.classList.remove('collapsed');
            }
        }
        fixSidebarState();
        window.addEventListener('resize', fixSidebarState);
        
        // Handle Generate Report button click
        const generateReportBtn = document.getElementById('generateReportBtn');
        if (generateReportBtn) {
            generateReportBtn.addEventListener('click', function() {
                // Show loading state
                const originalText = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Generating...';
                
                // Fetch report data
                const url = new URL(window.location.href);
                url.searchParams.set('generate_report', '1');
                
                fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update all the statistics
                        updateReportData(data.data);
                        
                        // Show success message
                        showSuccessMessage('Report generated successfully!');
                    } else {
                        showErrorMessage('Error generating report');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showErrorMessage('Error generating report');
                })
                .finally(() => {
                    // Reset button state
                    this.disabled = false;
                    this.innerHTML = originalText;
                });
            });
        }
        
        // Function to update report data
        function updateReportData(data) {
            // Update animal counts
            document.getElementById('petAnimalsCount').textContent = data.animalStats.pet_animals || 0;
            document.getElementById('livestockCount').textContent = data.animalStats.livestock || 0;
            document.getElementById('poultryCount').textContent = data.animalStats.poultry || 0;
            document.getElementById('othersCount').textContent = data.animalStats.others || 0;
            document.getElementById('maleCount').textContent = data.animalStats.male || 0;
            document.getElementById('femaleCount').textContent = data.animalStats.female || 0;
            
            // Update highest purok data
            document.getElementById('highestPurokName').textContent = data.highestPurokData.purok_name || 'No data';
            document.getElementById('highestPurokCount').textContent = data.highestPurokData.count || 0;
            
            // Update animal list table
            updateAnimalListTable(data.animalList);
            
            // Update modal data (store for later use)
            window.reportData = data;
            
            // Debug: Check pagination data
            console.log('Pet Animals Pagination:', data.petAnimalsPagination);
            console.log('Pet Animals Count:', data.petAnimalsList.length);
        }
        
        // Function to update animal list table
        function updateAnimalListTable(animalList) {
            const tbody = document.getElementById('animalListTableBody');
            if (!tbody) return;
            
            if (animalList && animalList.length > 0) {
                let html = '';
                animalList.forEach(animal => {
                    html += `
                        <tr>
                            <td>${animal.name || 'N/A'}</td>
                            <td>${animal.type || ''}</td>
                            <td>${animal.breed || 'N/A'}</td>
                            <td>${animal.quantity ?? ''}</td>
                            <td>${animal.purok ?? ''}</td>
                            <td>${animal.owner_name || ''}</td>
                            <td>${animal.registration_date || ''}</td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            } else {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">No animals found in your assigned barangay</td></tr>';
            }
        }
        
        // Function to show success message
        function showSuccessMessage(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const container = document.querySelector('.main-content');
            container.insertBefore(alertDiv, container.firstChild);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }
        
        // Function to show error message
        function showErrorMessage(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible fade show';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const container = document.querySelector('.main-content');
            container.insertBefore(alertDiv, container.firstChild);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }
        
        // Handle modal opens to populate with fresh data
        document.addEventListener('click', function(e) {
            if (e.target.closest('[data-bs-toggle="modal"]')) {
                const modalId = e.target.closest('[data-bs-toggle="modal"]').getAttribute('data-bs-target');
                if (modalId && window.reportData) {
                    // Populate modal with fresh data when opened
                    populateModalWithData(modalId);
                }
            }
        });
        
        // Handle pagination clicks within modals
        document.addEventListener('click', function(e) {
            if (e.target.matches('.pagination .page-link') && e.target.hasAttribute('data-modal')) {
                e.preventDefault();
                const modalId = '#' + e.target.getAttribute('data-modal');
                const href = e.target.getAttribute('href');
                const page = href.split('page=')[1];
                
                console.log('Pagination clicked:', { modalId, page, href });
                
                // Load data via AJAX
                loadModalData(modalId, page);
            }
        });
        
        // Function to populate modal with fresh data
        function populateModalWithData(modalId) {
            if (!window.reportData) return;
            
            let data = null;
            let pagination = null;
            
            switch (modalId) {
                case '#petAnimalsModal':
                    data = window.reportData.petAnimalsList;
                    pagination = window.reportData.petAnimalsPagination;
                    break;
                case '#livestockModal':
                    data = window.reportData.livestockList;
                    pagination = window.reportData.livestockPagination;
                    break;
                case '#poultryModal':
                    data = window.reportData.poultryList;
                    pagination = window.reportData.poultryPagination;
                    break;
                case '#othersModal':
                    data = window.reportData.othersList;
                    pagination = window.reportData.othersPagination;
                    break;
                case '#maleAnimalsModal':
                    data = window.reportData.maleAnimalsList;
                    pagination = window.reportData.maleAnimalsPagination;
                    break;
                case '#femaleAnimalsModal':
                    data = window.reportData.femaleAnimalsList;
                    pagination = window.reportData.femaleAnimalsPagination;
                    break;
            }
            
            if (data) {
                const modal = document.querySelector(modalId);
                const tbody = modal.querySelector('tbody');
                const paginationContainer = modal.querySelector('.pagination-container');
                
                console.log('Populating modal:', modalId);
                console.log('Data length:', data.length);
                console.log('Pagination:', pagination);
                
                // Update table content
                if (data.length > 0) {
                    let html = '';
                    data.forEach(animal => {
                        html += `
                            <tr>
                                <td>${animal.name || 'N/A'}</td>
                                <td>${animal.type || 'N/A'}</td>
                                <td>${animal.gender || 'N/A'}</td>
                                <td>${animal.age || 'N/A'}</td>
                                <td>${animal.quantity ?? ''}</td>
                                <td>${animal.purok ?? ''}</td>
                                <td>${animal.owner_name}</td>
                                <td>${animal.survey_date}</td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = html;
                } else {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center">No animals found in your assigned barangay</td></tr>';
                }
                
                // Always update pagination - show it if there are multiple pages
                if (paginationContainer && pagination) {
                    console.log('Pagination container found, last_page:', pagination.last_page);
                    if (pagination.last_page > 1) {
                        console.log('Updating pagination for modal:', modalId);
                        updateModalPagination(paginationContainer, pagination, modalId);
                    } else {
                        console.log('Clearing pagination - only one page');
                        paginationContainer.innerHTML = '';
                    }
                } else {
                    console.log('No pagination container or pagination data');
                }
            }
        }
        
        // Function to update modal pagination
        function updateModalPagination(container, pagination, modalId) {
            console.log('updateModalPagination called with:', { container, pagination, modalId });
            
            if (pagination.last_page <= 1) {
                container.innerHTML = '';
                return;
            }
            
            let html = '<nav aria-label="Pagination">';
            html += '<ul class="pagination pagination-sm">';
            
            // Previous Page Link
            if (pagination.on_first_page) {
                html += '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
            } else {
                html += `<li class="page-item"><a class="page-link" href="?page=${pagination.current_page - 1}" data-modal="${modalId.replace('#', '')}">&laquo;</a></li>`;
            }
            
            // Pagination Elements
            for (let page = 1; page <= pagination.last_page; page++) {
                if (page == pagination.current_page) {
                    html += `<li class="page-item active"><span class="page-link">${page}</span></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="?page=${page}" data-modal="${modalId.replace('#', '')}">${page}</a></li>`;
                }
            }
            
            // Next Page Link
            if (pagination.has_more_pages) {
                html += `<li class="page-item"><a class="page-link" href="?page=${pagination.current_page + 1}" data-modal="${modalId.replace('#', '')}">&raquo;</a></li>`;
            } else {
                html += '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
            }
            
            html += '</ul></nav>';
            container.innerHTML = html;
            console.log('Pagination HTML set:', html);
        }
        
        // Function to load modal data via AJAX (for pagination)
        function loadModalData(modalId, page = 1) {
            console.log('loadModalData called:', { modalId, page });
            
            const url = new URL(window.location);
            url.searchParams.set('page', page);
            url.searchParams.set('modal', modalId.replace('#', ''));
            
            console.log('Fetching URL:', url.toString());
            
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.status === 'success') {
                    // Update the table content
                    const modal = document.querySelector(modalId);
                    const tbody = modal.querySelector('tbody');
                    const paginationContainer = modal.querySelector('.pagination-container');
                    
                    // Update table rows
                    tbody.innerHTML = data.html;
                    
                    // Update pagination
                    if (paginationContainer) {
                        paginationContainer.innerHTML = data.pagination;
                    }
                    
                    console.log('Modal updated successfully');
                } else {
                    console.error('Error loading data:', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    });
    </script>
    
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