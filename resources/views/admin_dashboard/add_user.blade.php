<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Add User - Admin Dashboard</title>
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
        .search-container {
            position: relative;
            width: 350px;
        }
        .search-input {
            padding-right: 35px;
            border-radius: 20px;
            border: 1px solid #333;
        }
        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }
        .search-input:focus {
            box-shadow: none;
            border-color: var(--primary-color);
        }
        .btn-add-user {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            min-width: 120px;
        }
        .btn-add-user:hover {
            background-color: var(--primary-color);
            opacity: 0.9;
            color: white;
        }
        .search-add-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 767.98px) {
            .search-add-container {
                flex-direction: row;
                align-items: center;
                gap: 10px;
                width: 100%;
            }
            
            .search-container {
                width: 100%;
                max-width: none;
                flex: 1;
            }
            
            .btn-add-user {
                width: auto;
                padding: 6px 16px;
                font-size: 14px;
                white-space: nowrap;
                min-width: 120px;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }
            
            .h4.mb-0 {
                text-align: center;
                margin-bottom: 0 !important;
            }
            
            /* Make table more mobile-friendly */
            .table-responsive {
                font-size: 0.85rem;
                border: 0;
            }
            
            .table {
                min-width: 600px; /* Ensure table has minimum width for scrolling */
            }
            
            .table th, .table td {
                padding: 0.5rem 0.25rem;
                font-size: 0.8rem;
                white-space: nowrap; /* Prevent text wrapping */
            }
            
            /* Profile picture sizing for mobile */
            .table td img {
                width: 35px !important;
                height: 35px !important;
            }
            
            /* Stack action buttons vertically on very small screens */
            @media (max-width: 480px) {
                .table th, .table td {
                    padding: 0.25rem 0.1rem;
                    font-size: 0.75rem;
                }
                
                .btn-sm {
                    padding: 0.25rem 0.4rem;
                    font-size: 0.7rem;
                }
                
                .btn-sm i {
                    font-size: 0.8rem;
                }
                
                /* Action buttons layout for very small screens */
                .btn-sm.me-1 {
                    margin-right: 0.25rem !important;
                }
                
                /* Ensure buttons don't wrap */
                .btn-sm {
                    white-space: nowrap;
                    min-width: 32px;
                }
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 1rem 0.5rem !important;
            }
            
            .card-body {
                padding: 1rem 0.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 0.75rem 0.25rem !important;
            }
            
            .card-body {
                padding: 0.75rem 0.5rem;
            }
        }
        
        /* Modal Responsiveness */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 0.5rem;
                max-width: calc(100% - 1rem);
            }
            
            .modal-dialog.modal-lg {
                max-width: calc(100% - 1rem);
            }
            
            .modal-body {
                padding: 1rem 0.75rem;
            }
            
            .modal-footer {
                padding: 0.75rem;
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .modal-footer .btn {
                width: 100%;
                margin: 0;
            }
        }
        
        @media (max-width: 480px) {
            .modal-dialog {
                margin: 0.25rem;
                max-width: calc(100% - 0.5rem);
            }
            
            .modal-body {
                padding: 0.75rem 0.5rem;
            }
            
            .modal-footer {
                padding: 0.5rem;
            }
        }
        
        /* Form Field Responsiveness */
        @media (max-width: 768px) {
            .row.g-3 > .col-md-6,
            .row.g-3 > .col-md-4 {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .row.g-3 > .col-12 {
                margin-bottom: 1rem;
            }
            
            .form-label {
                font-size: 0.9rem;
                margin-bottom: 0.5rem;
            }
            
            .form-control, .form-select {
                font-size: 16px; /* Prevents zoom on iOS */
                padding: 0.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .form-control, .form-select {
                padding: 0.6rem;
                font-size: 14px;
            }
            
            .form-label {
                font-size: 0.85rem;
            }
        }
        
        /* Pagination Responsiveness */
        @media (max-width: 768px) {
            .pagination {
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.25rem;
            }
            
            .pagination .page-link {
                padding: 0.375rem 0.5rem;
                font-size: 0.8rem;
                min-width: 35px;
                text-align: center;
            }
            
            .pagination .page-item:not(.active):not(.disabled) .page-link {
                border-radius: 0.25rem;
            }
        }
        
        @media (max-width: 480px) {
            .pagination .page-link {
                padding: 0.25rem 0.4rem;
                font-size: 0.75rem;
                min-width: 30px;
            }
        }
        
        /* Search input mobile responsiveness */
        @media (max-width: 768px) {
            .search-input {
                font-size: 16px; /* Prevents zoom on iOS */
                padding: 0.75rem 2.5rem 0.75rem 1rem;
            }
            
            .search-icon {
                right: 15px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .search-input {
                padding: 0.6rem 2.2rem 0.6rem 0.75rem;
                font-size: 14px;
            }
            
            .search-icon {
                right: 12px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">User Management</h1>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Accounts Section -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">Accounts</h2>
                        <form method="GET" action="" class="search-add-container" style="margin-bottom:0;">
                            <div class="search-container">
                                <input type="text" class="form-control search-input" name="search" value="{{ request('search', $search ?? '') }}" placeholder="Search accounts...">
                                <i class="fas fa-search search-icon"></i>
                            </div>
                            <button type="submit" class="btn btn-primary d-none">Search</button>
                            <button type="button" class="btn btn-add-user" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                <i class="fas fa-plus"></i> Add New Account
                            </button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Profile</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Phone</th>
                                    <th>Assigned Barangay</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    @if($user->email !== 'admin@admin.com')
                                    <tr>
                                        <td>
                                            @if($user->profile_picture)
                                                @php
                                                    $imageUrl = \Illuminate\Support\Facades\Storage::url($user->profile_picture);
                                                @endphp
                                                <img src="{{ $imageUrl }}" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" onerror="this.src='{{ url('images/profile.jpg') }}'" title="Profile Picture: {{ $user->profile_picture }} | URL: {{ $imageUrl }}">
                                            @else
                                                <img src="{{ url('images/profile.jpg') }}" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" title="Default Profile Picture">
                                            @endif
                                        </td>
                                        <td>{{ $user->first_name }} {{ $user->middle_initial ? $user->middle_initial . '. ' : '' }}{{ $user->last_name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td><span class="badge {{ $user->role == 'admin' ? 'bg-primary' : 'bg-success' }}">{{ ucfirst($user->role) }}</span></td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->assigned_barangay ?? 'Not assigned' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info me-1" data-bs-toggle="modal" data-bs-target="#editUserModal" onclick="editUser('{{ $user->id }}', '{{ json_encode($user) }}')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" onclick="confirmDelete('{{ $user->id }}', '{{ $user->first_name }} {{ $user->last_name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $users->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Confirmation Modal -->
    <div class="modal fade" id="addConfirmModal" tabindex="-1" aria-labelledby="addConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addConfirmModalLabel">Confirm Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to add this user?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmAddUserBtn">Yes, Add User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm" method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3 position-relative">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <div class="invalid-feedback"></div>
                                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="middle_initial" class="form-label">Middle Initial <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" id="middle_initial" name="middle_initial" maxlength="1">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required maxlength="11" pattern="[0-9]{11}" inputmode="numeric">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="">Select Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="user">User</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-12" id="assigned_barangay_container" style="display: none;">
                                <div class="mb-3">
                                    <label for="assigned_barangay" class="form-label">Assigned Barangay</label>
                                    <select class="form-select" id="assigned_barangay" name="assigned_barangay">
                                        <option value="">Select Barangay</option>
                                        <option value="Aplaya">Aplaya</option>
                                        <option value="Balabag">Balabag</option>
                                        <option value="Binaton">Binaton</option>
                                        <option value="Cogon">Cogon</option>
                                        <option value="Colorado">Colorado</option>
                                        <option value="Dawis">Dawis</option>
                                        <option value="Dulangan">Dulangan</option>
                                        <option value="Goma">Goma</option>
                                        <option value="Igpit">Igpit</option>
                                        <option value="Kiagot">Kiagot</option>
                                        <option value="Lungag">Lungag</option>
                                        <option value="Mahayahay">Mahayahay</option>
                                        <option value="Matti">Matti</option>
                                        <option value="Kapatagan (Rizal)">Kapatagan (Rizal)</option>
                                        <option value="Ruparan">Ruparan</option>
                                        <option value="San Agustin">San Agustin</option>
                                        <option value="San Jose (Balutakay)">San Jose (Balutakay)</option>
                                        <option value="San Miguel (Odaca)">San Miguel (Odaca)</option>
                                        <option value="San Roque">San Roque</option>
                                        <option value="Sinawilan">Sinawilan</option>
                                        <option value="Soong">Soong</option>
                                        <option value="Tiguman">Tiguman</option>
                                        <option value="Tres de Mayo">Tres de Mayo</option>
                                        <option value="Zone 1 (Poblacion)">Zone 1 (Poblacion)</option>
                                        <option value="Zone 2 (Poblacion)">Zone 2 (Poblacion)</option>
                                        <option value="Zone 3 (Poblacion)">Zone 3 (Poblacion)</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Profile Picture <span class="text-muted">(optional)</span></label>
                                    <div class="border rounded p-3 text-center">
                                        <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="addUserForm" class="btn btn-primary" style="background-color: var(--primary-color); border: none;">Add User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="editUserId" name="id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="edit_email" name="email" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3 position-relative">
                                    <label for="edit_password" class="form-label">Password (leave blank to keep current)</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="edit_password" name="password">
                                        <div class="invalid-feedback"></div>
                                        <button type="button" class="btn btn-outline-secondary" id="toggleEditPassword" tabindex="-1">
                                            <i class="fas fa-eye" id="toggleEditPasswordIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="edit_first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="edit_middle_initial" class="form-label">Middle Initial <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" id="edit_middle_initial" name="middle_initial" maxlength="1">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="edit_last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="edit_phone" name="phone" required maxlength="11" pattern="[0-9]{11}" inputmode="numeric">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="edit_address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="edit_address" name="address" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            

                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Profile Picture <span class="text-muted">(optional)</span></label>
                                    <div class="border rounded p-3 text-center">
                                        <!-- Current Profile Picture Display -->
                                        <div id="current_profile_picture_container" class="mb-3" style="display: none;">
                                            <label class="form-label text-muted">Current Profile Picture:</label>
                                            <div class="d-flex justify-content-center">
                                                <img id="current_profile_picture" src="" alt="Current Profile" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #dee2e6;">
                                            </div>
                                            <small class="text-muted">Upload a new image to replace the current one</small>
                                        </div>
                                        
                                        <!-- File Input -->
                                        <input type="file" class="form-control" id="edit_profile_picture" name="profile_picture" accept="image/*">
                                        <div class="invalid-feedback"></div>
                                        
                                        <!-- Preview for new image -->
                                        <div id="new_profile_picture_preview" class="mt-3" style="display: none;">
                                            <label class="form-label text-muted">New Profile Picture Preview:</label>
                                            <div class="d-flex justify-content-center">
                                                <img id="new_profile_picture_img" src="" alt="New Profile Preview" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #28a745;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveEditBtn" style="background-color: var(--primary-color); border: none;">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <span id="deleteUserName" class="fw-bold"></span>?</p>
                    <p class="text-danger mb-0"><i class="fas fa-exclamation-triangle"></i> This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn" data-user-id="" data-bs-dismiss="modal">Delete User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Message Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">Error</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="errorModalBody">
                    An error occurred.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Confirmation Modal -->
    <div class="modal fade" id="updateConfirmModal" tabindex="-1" aria-labelledby="updateConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateConfirmModalLabel">Confirm Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to update this user?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmUpdateBtn">Yes, Update</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('asset/adminjs/add_user.js') }}"></script>
</body>
</html> 