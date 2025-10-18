<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Analytics - Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/analytics.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
    <style>
        /* Improved text readability styles */
        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.85);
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
        .text-success.small, .text-warning.small, .text-danger.small, .text-info.small {
            font-size: 1rem;
            font-weight: 500;
        }
        .h5 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        .small {
            font-size: 1rem !important;
            line-height: 1.5;
        }
        .fw-bold {
            font-weight: 600 !important;
        }
        .badge {
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5em 1em;
        }
        .btn {
            font-size: 1rem;
            font-weight: 500;
        }
        .table th {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
        }
        .table td {
            font-size: 1rem;
            color: #34495e;
        }
        .progress {
            height: 10px;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card-body {
            padding: 1.5rem;
        }
        .report-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .report-card:hover {
            transform: translateY(-5px);
        }
        .report-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background-color: var(--primary-color, #4ECDC4);
            color: white;
        }
        .stat-label {
            font-size: 0.95rem;
            color: #555;
            font-weight: 500;
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin: 0.25rem 0;
        }
        .stat-subtext {
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 1.8rem;
                margin-bottom: 1rem;
            }
            
            .card-title {
                font-size: 1.2rem;
                margin-bottom: 0.75rem;
            }
            
            .h5 {
                font-size: 1.3rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .report-card {
                margin-bottom: 1rem;
            }
            
            .report-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }
            
            .report-icon i {
                font-size: 1.2rem !important;
            }
            
            .stat-label {
                font-size: 0.85rem;
            }
            
            .stat-value {
                font-size: 1.3rem;
                margin: 0.2rem 0;
            }
            
            .stat-subtext {
                font-size: 0.75rem;
            }
            
            .btn {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
            
            .period-btn {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
            }
            
            /* Ensure charts are responsive */
            canvas {
                max-width: 100% !important;
                height: auto !important;
            }
            
            /* Fix chart container heights */
            .card canvas {
                max-height: 300px !important;
            }
            
            /* Keep period buttons horizontal on mobile */
            @media (max-width: 480px) {
                .d-flex.gap-2.flex-wrap {
                    flex-direction: row;
                    gap: 0.25rem !important;
                }
                
                .period-btn {
                    width: auto;
                    margin-bottom: 0;
                    font-size: 0.7rem;
                    padding: 0.3rem 0.6rem;
                }
                
                .dashboard-title {
                    font-size: 1.5rem;
                }
                
                .card-title {
                    font-size: 1.1rem;
                }
                
                .report-icon {
                    width: 35px;
                    height: 35px;
                }
                
                .report-icon i {
                    font-size: 1rem !important;
                }
                
                .stat-value {
                    font-size: 1.1rem;
                }
                
                .stat-label {
                    font-size: 0.8rem;
                }
                
                .stat-subtext {
                    font-size: 0.7rem;
                }
            }
        }
        
        /* Extra small devices */
        @media (max-width: 360px) {
            .dashboard-title {
                font-size: 1.3rem;
            }
            
            .card-title {
                font-size: 1rem;
            }
            
            .report-icon {
                width: 30px;
                height: 30px;
            }
            
            .report-icon i {
                font-size: 0.9rem !important;
            }
            
            .stat-value {
                font-size: 1rem;
            }
            
            .stat-label {
                font-size: 0.75rem;
            }
            
            .stat-subtext {
                font-size: 0.65rem;
            }
            
            .card-body {
                padding: 0.75rem;
            }
        }
        
        /* Ensure no horizontal overflow */
        body {
            overflow-x: hidden;
        }
        
        /* Fix chart responsiveness */
        .chart-container {
            position: relative;
            height: 100%;
            width: 100%;
        }
        
        /* Ensure proper spacing on mobile */
        @media (max-width: 768px) {
            .row.g-4 {
                --bs-gutter-x: 1rem;
                --bs-gutter-y: 1rem;
            }
            
            .mb-4 {
                margin-bottom: 1rem !important;
            }
            
            .gap-2 {
                gap: 0.5rem !important;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">Analytics</h1>

            <div class="row g-4 mb-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-paw fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Total Animal Population</div>
                                <div class="stat-value" id="total-animal-population-value">{{ number_format($totalPopulation) }}</div>
                                <div class="stat-subtext" id="total-animal-population-growth"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-syringe fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Vaccination Coverage</div>
                                <div class="stat-value"></div>
                                <div class="stat-subtext"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card service-needs-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-clipboard-list fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Service Needs</div>
                                <div class="stat-value"></div>
                                <div class="stat-subtext"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-box fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Supply Usage</div>
                                <div class="stat-value"></div>
                                <div class="stat-subtext text-info">Optimal level</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                        <h2 class="h5 mb-0">Analytics Overview</h2>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-primary btn-sm period-btn active" data-period="weekly">Weekly</button>
                            <button class="btn btn-outline-primary btn-sm period-btn" data-period="monthly">Monthly</button>
                            <button class="btn btn-outline-primary btn-sm period-btn" data-period="yearly">Yearly</button>
                        </div>
                    </div>
                    <div id="analytics-summary" class="mb-3 fs-5 fw-semibold text-primary"></div>
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card h-100 mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Animal Population by Barangay</h5>
                                    <canvas id="populationChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Vaccination Coverage Rates</h5>
                                    <canvas id="vaccinationChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Service Needs Distribution</h5>
                                    <canvas id="serviceNeedsChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">Supply Usage Trends</h5>
                                    <canvas id="supplyUsageChart" height="180"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Priority Actions card removed -->
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Analytics JavaScript -->
    <script src="{{ asset('asset/adminjs/analytics.js') }}"></script>
</body>
</html> 