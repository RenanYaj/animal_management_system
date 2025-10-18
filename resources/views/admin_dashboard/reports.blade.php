<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Reports Dashboard</title>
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
            background-color: var(--primary-color);
            color: white;
        }
        .btn-generate {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
        }
        /* Keep text black and readable during generating (disabled state) */
        .btn-generate:disabled,
        .btn-generate[disabled] {
            color: #000 !important;
            opacity: 1 !important;
        }
        .btn-generate:hover {
            background-color: var(--primary-color);
            opacity: 0.9;
            color: white;
        }
        .search-container {
            position: relative;
            width: 300px;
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
        /* New styles for better readability */
        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1.5rem;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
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
        .report-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        .report-description {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.4;
            margin-bottom: 0.75rem;
        }
        .table th {
            font-weight: 600;
            color: #333;
            font-size: 0.95rem;
        }
        .table td {
            font-size: 0.9rem;
            color: #444;
            vertical-align: middle;
        }
        .badge {
            font-weight: 500;
            padding: 0.4em 0.8em;
        }
        /* Format selector circles */
        .format-selector {
            position: relative;
        }
        .format-radio {
            display: none;
        }
        .format-circle {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #ddd;
            cursor: pointer;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .csv-circle {
            background-color: #fff;
            border-color: #28a745;
        }
        .csv-circle:hover {
            background-color: #d4edda;
        }
        .format-radio:checked + .csv-circle {
            background-color: #28a745;
            border-color: #28a745;
        }
        .pdf-circle {
            background-color: #fff;
            border-color: #dc3545;
        }
        .pdf-circle:hover {
            background-color: #f8d7da;
        }
        .format-radio:checked + .pdf-circle {
            background-color: #dc3545;
            border-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <h1 class="dashboard-title mb-4">Summary Reports</h1>

            <div class="d-flex flex-row gap-2 align-items-center justify-content-end mb-4">
                <button class="btn btn-generate d-flex align-items-center" id="adminGenerateReportBtn">
                    <i class="fas fa-file-alt me-2"></i> Generate Report
                </button>
            </div>

            <div class="row g-4 mb-4" id="summaryRow">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-syringe fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Unvaccinated Pet Animals</div>
                                <div class="stat-value" data-stat="unvaccinated">{{ $unvaccinatedCount }}</div>
                                <div class="stat-subtext text-warning">Due to age</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-paw fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Registered Animals</div>
                                <div class="stat-value" data-stat="registered">{{ $registeredCount }}</div>
                                <div class="stat-subtext text-success">Total count</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-dog fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Pet Animals</div>
                                <div class="stat-value" data-stat="pet">{{ $petCount }}</div>
                                <div class="stat-subtext text-primary">Total count</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-cow fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Livestock</div>
                                <div class="stat-value" data-stat="livestock">{{ $livestockCount }}</div>
                                <div class="stat-subtext text-primary">Total count</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-dove fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Poultry</div>
                                <div class="stat-value" data-stat="poultry">{{ $poultryCount }}</div>
                                <div class="stat-subtext text-primary">Total count</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-ellipsis-h fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Others</div>
                                <div class="stat-value" data-stat="others">{{ $otherCount }}</div>
                                <div class="stat-subtext text-primary">Total count</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 report-card">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="report-icon">
                                <i class="fas fa-stethoscope fs-4"></i>
                            </div>
                            <div>
                                <div class="stat-label">Barangay with Services</div>
                                <div class="stat-value" data-stat="services">{{ $totalServices }}</div>
                                <div class="stat-subtext text-info">Total services</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Reports Card (always visible) -->
            <div class="card mb-4" id="availableReportsCard">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h5 mb-0">Available Reports</h2>
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="format-circle pdf-circle" style="width: 16px; height: 16px; border: 2px solid #dc3545; background-color: #dc3545;"></div>
                                <small class="text-muted">PDF File</small>
                    </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="format-circle csv-circle" style="width: 16px; height: 16px; border: 2px solid #28a745; background-color: #28a745;"></div>
                                <small class="text-muted">CSV File</small>
                            </div>
                        </div>
                    </div>
                    <!-- Report list (always visible) -->
                    <div id="reports-list">
                    <div class="row g-4">
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="card bg-light h-100 report-card">
                                <div class="card-body d-flex gap-3 align-items-center">
                                    <div class="report-icon">
                                        <i class="fas fa-syringe fs-3"></i>
                                    </div>
                                    <div>
                                        <div class="report-name">Unvaccinated Animals Report</div>
                                        <div class="report-description">List of animals due for vaccination by age</div>
                                        <div class="d-flex gap-2 align-items-center">
                                        <div class="d-flex gap-2">
                                                <div class="format-selector">
                                                    <input type="radio" name="unvaccinated-format" id="unvaccinated-csv" value="csv" class="format-radio">
                                                    <label for="unvaccinated-csv" class="format-circle csv-circle" title="Download CSV"></label>
                                                </div>
                                                <div class="format-selector">
                                                    <input type="radio" name="unvaccinated-format" id="unvaccinated-pdf" value="pdf" class="format-radio">
                                                    <label for="unvaccinated-pdf" class="format-circle pdf-circle" title="Download PDF"></label>
                                                </div>
                                            </div>
                                            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye"></i> View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="card bg-light h-100 report-card">
                                <div class="card-body d-flex gap-3 align-items-center">
                                    <div class="report-icon">
                                        <i class="fas fa-paw fs-3"></i>
                                    </div>
                                    <div>
                                        <div class="report-name">Animal Registration Report</div>
                                        <div class="report-description">Complete list of registered animals</div>
                                        <div class="d-flex gap-2 align-items-center">
                                        <div class="d-flex gap-2">
                                                <div class="format-selector">
                                                    <input type="radio" name="registration-format" id="registration-csv" value="csv" class="format-radio">
                                                    <label for="registration-csv" class="format-circle csv-circle" title="Download CSV"></label>
                                                </div>
                                                <div class="format-selector">
                                                    <input type="radio" name="registration-format" id="registration-pdf" value="pdf" class="format-radio">
                                                    <label for="registration-pdf" class="format-circle pdf-circle" title="Download PDF"></label>
                                                </div>
                                            </div>
                                            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye"></i> View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="card bg-light h-100 report-card">
                                <div class="card-body d-flex gap-3 align-items-center">
                                    <div class="report-icon">
                                        <i class="fas fa-list fs-3"></i>
                                    </div>
                                    <div>
                                        <div class="report-name">Animal Category Report</div>
                                        <div class="report-description">Distribution of animals by category</div>
                                        <div class="d-flex gap-2 align-items-center">
                                        <div class="d-flex gap-2">
                                                <div class="format-selector">
                                                    <input type="radio" name="category-format" id="category-csv" value="csv" class="format-radio">
                                                    <label for="category-csv" class="format-circle csv-circle" title="Download CSV"></label>
                                                </div>
                                                <div class="format-selector">
                                                    <input type="radio" name="category-format" id="category-pdf" value="pdf" class="format-radio">
                                                    <label for="category-pdf" class="format-circle pdf-circle" title="Download PDF"></label>
                                                </div>
                                            </div>
                                            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye"></i> View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="card bg-light h-100 report-card">
                                <div class="card-body d-flex gap-3 align-items-center">
                                    <div class="report-icon">
                                        <i class="fas fa-stethoscope fs-3"></i>
                                    </div>
                                    <div>
                                        <div class="report-name">Barangay Services Report</div>
                                        <div class="report-description">List of all services provided by barangay</div>
                                        <div class="d-flex gap-2 align-items-center">
                                        <div class="d-flex gap-2">
                                                <div class="format-selector">
                                                    <input type="radio" name="barangay-services-format" id="barangay-services-csv" value="csv" class="format-radio">
                                                    <label for="barangay-services-csv" class="format-circle csv-circle" title="Download CSV"></label>
                                                </div>
                                                <div class="format-selector">
                                                    <input type="radio" name="barangay-services-format" id="barangay-services-pdf" value="pdf" class="format-radio">
                                                    <label for="barangay-services-pdf" class="format-circle pdf-circle" title="Download PDF"></label>
                                                </div>
                                            </div>
                                            <button class="btn btn-outline-secondary btn-sm btn-view-barangay-services"><i class="fas fa-eye"></i> View</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // All data and reports are now visible by default
            
            // Handle radio button selection - only one across ALL reports
            document.querySelectorAll('.format-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    // Uncheck ALL other radios across all reports
                    document.querySelectorAll('.format-radio').forEach(otherRadio => {
                        if (otherRadio !== this) {
                            otherRadio.checked = false;
                        }
                    });
                });
            });
            
            // Handle circle clicks - toggle selection
            document.querySelectorAll('.format-circle').forEach(circle => {
                circle.addEventListener('click', function() {
                    const radio = this.previousElementSibling; // Get the associated radio input
                    if (radio) {
                        if (radio.checked) {
                            // If already selected, unselect it
                            radio.checked = false;
                        } else {
                            // If not selected, select it
                            radio.checked = true;
                            radio.dispatchEvent(new Event('change')); // Trigger change event
                        }
                    }
                });
            });
            
            // Generate Report Button Functionality
            const generateBtn = document.getElementById('adminGenerateReportBtn');
            if (generateBtn) {
                generateBtn.addEventListener('click', function() {
                    // Find which report format is selected
                    const selectedFormat = getSelectedFormat();
                    if (!selectedFormat) {
                        alert('Please select a report and format first!');
                        return;
                    }
                    
                    // Show loading effect
                    showLoadingEffect();
                    
                    // Generate the report after 2 seconds
                    setTimeout(() => {
                        generateReport(selectedFormat.report, selectedFormat.format);
                        hideLoadingEffect();
                    }, 2000);
                });
            }
            
            function showLoadingEffect() {
                const generateBtn = document.getElementById('adminGenerateReportBtn');
                if (generateBtn) {
                    // Disable button and show loading state
                    generateBtn.disabled = true;
                    generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Generating...';
                    generateBtn.style.opacity = '0.7';
                }
            }
            
            function hideLoadingEffect() {
                const generateBtn = document.getElementById('adminGenerateReportBtn');
                if (generateBtn) {
                    // Re-enable button and restore original text
                    generateBtn.disabled = false;
                    generateBtn.innerHTML = '<i class="fas fa-file-alt me-2"></i> Generate Report';
                    generateBtn.style.opacity = '1';
                }
            }
            
            function getSelectedFormat() {
                // Find the single selected radio button across all reports
                const selectedRadio = document.querySelector('.format-radio:checked');
                
                if (selectedRadio) {
                    const radioId = selectedRadio.id;
                    const parts = radioId.split('-');
                    
                    console.log('Selected radio ID:', radioId); // Debug log
                    console.log('Parts:', parts); // Debug log
                    
                    // Handle barangay-services case (has hyphen in name)
                    let reportType, format;
                    if (radioId.includes('barangay-services')) {
                        reportType = 'barangay-services';
                        format = parts[parts.length - 1]; // Last part is the format
                    } else {
                        reportType = parts[0];
                        format = parts[1];
                    }
                    
                    console.log('Parsed reportType:', reportType, 'format:', format); // Debug log
                    return { report: reportType, format: format };
                }
                console.log('No radio button selected'); // Debug log
                return null;
            }
            
            function generateReport(reportType, format) {
                console.log('Generating report:', reportType, format); // Debug log
                
                if (format === 'csv') {
                    // Download CSV file
                    let url = '';
                    switch(reportType) {
                        case 'unvaccinated':
                            url = '/admin/reports/unvaccinated-csv';
                            break;
                        case 'registration':
                            url = '/admin/reports/registration-csv';
                            break;
                        case 'category':
                            url = '/admin/reports/category-csv';
                            break;
                        case 'barangay-services':
                            url = '/admin/reports/barangay-services-csv';
                            break;
                    }
                    console.log('CSV URL:', url); // Debug log
                    if (url) {
                        window.location.href = url;
                    }
                } else if (format === 'pdf') {
                    // Generate and download PDF file
                    let url = '';
                    switch(reportType) {
                        case 'unvaccinated':
                            url = '/admin/reports/unvaccinated-pdf';
                            break;
                        case 'registration':
                            url = '/admin/reports/registration-pdf';
                            break;
                        case 'category':
                            url = '/admin/reports/category-pdf';
                            break;
                        case 'barangay-services':
                            url = '/admin/reports/barangay-services-pdf';
                            break;
                    }
                    console.log('PDF URL:', url); // Debug log
                    if (url) {
                        window.open(url, '_blank');
                    }
                }
            }

            // View Unvaccinated Animals Report
            document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (this.closest('.report-name')?.textContent?.includes('Unvaccinated Animals Report') ||
                        this.closest('.card-body')?.querySelector('.report-name')?.textContent?.includes('Unvaccinated Animals Report')) {
                        e.preventDefault();
                        fetchUnvaccinatedReport();
                    }
                });
            });

            function fetchUnvaccinatedReport(page = 1) {
                const tbody = document.getElementById('unvaccinated-report-table-body');
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">Loading...</td></tr>';
                fetch(`{{ route('admin.reports.unvaccinated') }}?page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        tbody.innerHTML = '';
                        if (!data.data || data.data.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="4" class="text-center">No data found.</td></tr>';
                        } else {
                            data.data.forEach(row => {
                                tbody.innerHTML += `<tr><td>${row.type}</td><td>${row.age}</td><td>${row.barangay}</td><td>${row.reason}</td></tr>`;
                            });
                        }
                        renderUnvaccinatedPagination(data.current_page, data.last_page);
                        const modal = new bootstrap.Modal(document.getElementById('unvaccinatedReportModal'));
                        modal.show();
                    })
                    .catch(() => {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger">Failed to load data.</td></tr>';
                    });
            }

            // View Animal Registration Report
            let registrationModalInstance = null;
            document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (
                        this.closest('.report-name')?.textContent?.includes('Animal Registration Report') ||
                        this.closest('.card-body')?.querySelector('.report-name')?.textContent?.includes('Animal Registration Report')
                    ) {
                        e.preventDefault();
                        fetchRegistrationReport(1, true);
                    }
                });
            });
            function fetchRegistrationReport(page, showModal = false) {
                const tbody = document.getElementById('registration-report-table-body');
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>';
                fetch(`{{ route('admin.reports.registeredAnimals') }}?page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        tbody.innerHTML = '';
                        if (!data.data || data.data.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No data found.</td></tr>';
                        } else {
                            data.data.forEach(row => {
                                tbody.innerHTML += `<tr><td>${row.type}</td><td>${row.name}</td><td>${row.age}</td><td>${row.gender}</td><td>${row.breed}</td><td>${row.quantity}</td></tr>`;
                            });
                        }
                        renderRegistrationPagination(data.current_page, data.last_page);
                        if (showModal) {
                            if (!registrationModalInstance) {
                                registrationModalInstance = new bootstrap.Modal(document.getElementById('registrationReportModal'));
                            }
                            registrationModalInstance.show();
                        }
                    })
                    .catch(() => {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Failed to load data.</td></tr>';
                    });
            }
            function renderRegistrationPagination(current, last) {
                const pag = document.getElementById('registration-report-pagination');
                pag.innerHTML = '';
                if (last <= 1) return;
                let windowSize = 3;
                let windowStart = current;
                let windowEnd = Math.min(windowStart + windowSize - 1, last);
                // If near the end, always show the last 3 pages
                if (windowEnd === last && last >= 3) {
                    windowStart = last - windowSize + 1;
                    windowEnd = last;
                }
                let pages = [];
                if (windowStart > 1) {
                    pages.push(1);
                    if (windowStart > 2) {
                        pages.push('...');
                    }
                }
                for (let i = windowStart; i <= windowEnd; i++) {
                    pages.push(i);
                }
                if (windowEnd < last) {
                    pages.push('...');
                }
                // Add Previous arrow
                pag.innerHTML += `<li class=\"page-item${current === 1 ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"prev\">&laquo;</a></li>`;
                // Add page numbers
                pages.forEach(p => {
                    if (p === '...') {
                        pag.innerHTML += `<li class=\"page-item disabled\"><span class=\"page-link\">...</span></li>`;
                    } else {
                        pag.innerHTML += `<li class=\"page-item${p === current ? ' active' : ''}\"><a class=\"page-link\" href=\"#\">${p}</a></li>`;
                    }
                });
                // Add Next arrow
                pag.innerHTML += `<li class=\"page-item${current === last ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"next\">&raquo;</a></li>`;
                // Event listeners
                pag.querySelectorAll('a').forEach((a) => {
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (this.dataset.nav === 'prev' && current > 1) {
                            fetchRegistrationReport(current - 1, false);
                        } else if (this.dataset.nav === 'next' && current < last) {
                            fetchRegistrationReport(current + 1, false);
                        } else {
                            const pageNum = parseInt(this.textContent);
                            if (!isNaN(pageNum)) fetchRegistrationReport(pageNum, false);
                        }
                    });
                });
            }
            // Reset modal instance on close
            const regModalEl = document.getElementById('registrationReportModal');
            regModalEl.addEventListener('hidden.bs.modal', function () {
                // Optionally clear table or reset state here
            });

            // Add this function for unvaccinated modal pagination
            function renderUnvaccinatedPagination(current, last) {
                const pag = document.getElementById('unvaccinated-report-pagination');
                pag.innerHTML = '';
                // Always show Previous arrow
                pag.innerHTML += `<li class=\"page-item${current === 1 ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"prev\">&laquo;</a></li>`;
                if (last <= 1) {
                    // Always show 1,2,3, but disable those that are not real pages
                    for (let i = 1; i <= 3; i++) {
                        pag.innerHTML += `<li class=\"page-item${current === i ? ' active' : ''}${i > last ? ' disabled' : ''}\"><a class=\"page-link${i > last ? ' disabled' : ''}\" href=\"#\">${i}</a></li>`;
                    }
                    // Always show Next arrow
                    pag.innerHTML += `<li class=\"page-item${current === last ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"next\">&raquo;</a></li>`;
                    pag.querySelectorAll('a').forEach((a) => {
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (this.dataset.nav === 'prev' && current > 1) {
                                fetchUnvaccinatedReport(current - 1);
                            } else if (this.dataset.nav === 'next' && current < last) {
                                fetchUnvaccinatedReport(current + 1);
                            } else {
                                const pageNum = parseInt(this.textContent);
                                if (!isNaN(pageNum) && pageNum <= last) fetchUnvaccinatedReport(pageNum);
                            }
                        });
                    });
                    return;
                }
                let windowSize = 3;
                let windowStart = current;
                let windowEnd = Math.min(windowStart + windowSize - 1, last);
                if (windowEnd === last && last >= 3) {
                    windowStart = last - windowSize + 1;
                    windowEnd = last;
                }
                let pages = [];
                if (windowStart > 1) {
                    pages.push(1);
                    if (windowStart > 2) {
                        pages.push('...');
                    }
                }
                for (let i = windowStart; i <= windowEnd; i++) {
                    pages.push(i);
                }
                if (windowEnd < last) {
                    pages.push('...');
                }
                // Add page numbers
                pages.forEach(p => {
                    if (p === '...') {
                        pag.innerHTML += `<li class=\"page-item disabled\"><span class=\"page-link\">...</span></li>`;
                    } else {
                        pag.innerHTML += `<li class=\"page-item${p === current ? ' active' : ''}\"><a class=\"page-link\" href=\"#\">${p}</a></li>`;
                    }
                });
                // Always show Next arrow
                pag.innerHTML += `<li class=\"page-item${current === last ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"next\">&raquo;</a></li>`;
                pag.querySelectorAll('a').forEach((a) => {
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (this.dataset.nav === 'prev' && current > 1) {
                            fetchUnvaccinatedReport(current - 1);
                        } else if (this.dataset.nav === 'next' && current < last) {
                            fetchUnvaccinatedReport(current + 1);
                        } else {
                            const pageNum = parseInt(this.textContent);
                            if (!isNaN(pageNum) && pageNum <= last) fetchUnvaccinatedReport(pageNum);
                        }
                    });
                });
            }
        });
    </script>

    <!-- Modal for Unvaccinated Animals Report (centered) -->
    <div class="modal fade" id="unvaccinatedReportModal" tabindex="-1" aria-labelledby="unvaccinatedReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="unvaccinatedReportModalLabel">Unvaccinated Animals Due to Age</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Type</th>
                                    <th>Age</th>
                                    <th>Barangay</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody id="unvaccinated-report-table-body">
                                <tr><td colspan="4" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav><ul class="pagination justify-content-center mt-3" id="unvaccinated-report-pagination"></ul></nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Animal Registration Report (centered) -->
    <div class="modal fade" id="registrationReportModal" tabindex="-1" aria-labelledby="registrationReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registrationReportModalLabel">Animal Registration Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Breed</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody id="registration-report-table-body">
                                <tr><td colspan="6" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav>
                        <ul class="pagination justify-content-center mt-3" id="registration-report-pagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Animal Category Report (centered) -->
    <div class="modal fade" id="categoryReportModal" tabindex="-1" aria-labelledby="categoryReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryReportModalLabel">Animal Category Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-center gap-3 mb-4">
                        <button class="btn btn-outline-primary category-card" data-category="pet">Pet Animals</button>
                        <button class="btn btn-outline-success category-card" data-category="livestock">Livestock</button>
                        <button class="btn btn-outline-warning category-card" data-category="poultry">Poultry</button>
                        <button class="btn btn-outline-secondary category-card" data-category="others">Others</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Breed</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody id="category-report-table-body">
                                <tr><td colspan="6" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav><ul class="pagination justify-content-center mt-3" id="category-report-pagination"></ul></nav>
                </div>
            </div>
        </div>
    </div>
    <script>
        // --- Animal Category Report Modal Logic ---
        let currentCategory = 'pet';
        function fetchCategoryReport(page = 1, showModal = false) {
            const tbody = document.getElementById('category-report-table-body');
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>';
            fetch(`{{ route('admin.reports.categoryAnimals') }}?category=${currentCategory}&page=${page}`)
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = '';
                    if (!data.data || data.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No data found.</td></tr>';
                    } else {
                        data.data.forEach(row => {
                            tbody.innerHTML += `<tr><td>${row.type}</td><td>${row.name}</td><td>${row.age}</td><td>${row.gender}</td><td>${row.breed}</td><td>${row.quantity}</td></tr>`;
                        });
                    }
                    renderCategoryPagination(data.current_page, data.last_page);
                    if (showModal) {
                        const modal = new bootstrap.Modal(document.getElementById('categoryReportModal'));
                        modal.show();
                    }
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Failed to load data.</td></tr>';
                });
        }
        function renderCategoryPagination(current, last) {
            const pag = document.getElementById('category-report-pagination');
            pag.innerHTML = '';
            let windowSize = 3;
            let windowStart = current;
            let windowEnd = Math.min(windowStart + windowSize - 1, last);
            if (windowEnd === last && last >= 3) {
                windowStart = last - windowSize + 1;
                windowEnd = last;
            }
            let pages = [];
            if (windowStart > 1) {
                pages.push(1);
                if (windowStart > 2) {
                    pages.push('...');
                }
            }
            for (let i = windowStart; i <= windowEnd; i++) {
                pages.push(i);
            }
            if (windowEnd < last) {
                pages.push('...');
            }
            // Add Previous arrow
            pag.innerHTML += `<li class=\"page-item${current === 1 ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"prev\">&laquo;</a></li>`;
            // Add page numbers
            pages.forEach(p => {
                if (p === '...') {
                    pag.innerHTML += `<li class=\"page-item disabled\"><span class=\"page-link\">...</span></li>`;
                } else {
                    pag.innerHTML += `<li class=\"page-item${p === current ? ' active' : ''}\"><a class=\"page-link\" href=\"#\">${p}</a></li>`;
                }
            });
            // Add Next arrow
            pag.innerHTML += `<li class=\"page-item${current === last ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"next\">&raquo;</a></li>`;
            pag.querySelectorAll('a').forEach((a) => {
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (this.dataset.nav === 'prev' && current > 1) {
                        fetchCategoryReport(current - 1);
                    } else if (this.dataset.nav === 'next' && current < last) {
                        fetchCategoryReport(current + 1);
                    } else {
                        const pageNum = parseInt(this.textContent);
                        if (!isNaN(pageNum) && pageNum <= last) fetchCategoryReport(pageNum);
                    }
                });
            });
        }
        document.addEventListener('DOMContentLoaded', function() {
            // View Animal Category Report
            document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (
                        this.closest('.report-name')?.textContent?.includes('Animal Category Report') ||
                        this.closest('.card-body')?.querySelector('.report-name')?.textContent?.includes('Animal Category Report')
                    ) {
                        e.preventDefault();
                        currentCategory = 'pet';
                        document.querySelectorAll('.category-card').forEach(card => card.classList.remove('active'));
                        document.querySelector('.category-card[data-category="pet"]').classList.add('active');
                        fetchCategoryReport(1, true);
                    }
                });
            });
            // Handle card clicks
            document.querySelectorAll('.category-card').forEach(card => {
                card.addEventListener('click', function() {
                    currentCategory = this.getAttribute('data-category');
                    document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    fetchCategoryReport(1);
                });
            });
        });
    </script>

    <!-- Modal for Barangay Services Report (centered) -->
    <div class="modal fade" id="barangayServicesReportModal" tabindex="-1" aria-labelledby="barangayServicesReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barangayServicesReportModalLabel">Barangay Services Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Service Name</th>
                                    <th>Date</th>
                                    <th>Barangay</th>
                                    <th>Provider</th>
                                    <th>Status</th>
                                    <th>Supply</th>
                                    <th>Quantity</th>
                                    <th>Animal Type</th>
                                    <th>Total Animals</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody id="barangay-services-report-table-body">
                                <tr><td colspan="10" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav><ul class="pagination justify-content-center mt-3" id="barangay-services-report-pagination"></ul></nav>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // View Barangay Services Report
        document.querySelectorAll('.btn-view-barangay-services').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                fetchBarangayServicesReport(1, true);
            });
        });
        function fetchBarangayServicesReport(page = 1, showModal = false) {
            const tbody = document.getElementById('barangay-services-report-table-body');
            tbody.innerHTML = '<tr><td colspan="10" class="text-center">Loading...</td></tr>';
            fetch(`{{ route('admin.reports.barangayServices') }}?page=${page}`)
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = '';
                    if (!data.data || data.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="10" class="text-center">No data found.</td></tr>';
                    } else {
                        data.data.forEach(row => {
                            tbody.innerHTML += `<tr>
                                <td>${row.service_name}</td>
                                <td>${row.date_provided}</td>
                                <td>${row.barangay}</td>
                                <td>${row.provider}</td>
                                <td>${row.status}</td>
                                <td>${row.supply || ''}</td>
                                <td>${row.supply_quantity || ''}</td>
                                <td>${row.animal_type || ''}</td>
                                <td>${row.total_animals || ''}</td>
                                <td>${row.description || ''}</td>
                            </tr>`;
                        });
                    }
                    renderBarangayServicesPagination(data.current_page, data.last_page);
                    if (showModal) {
                        const modal = new bootstrap.Modal(document.getElementById('barangayServicesReportModal'));
                        modal.show();
                    }
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td colspan="10" class="text-center text-danger">Failed to load data.</td></tr>';
                });
        }
        function renderBarangayServicesPagination(current, last) {
            const pag = document.getElementById('barangay-services-report-pagination');
            pag.innerHTML = '';
            if (last <= 1) return;
            let windowSize = 3;
            let windowStart = current;
            let windowEnd = Math.min(windowStart + windowSize - 1, last);
            if (windowEnd === last && last >= 3) {
                windowStart = last - windowSize + 1;
                windowEnd = last;
            }
            let pages = [];
            if (windowStart > 1) {
                pages.push(1);
                if (windowStart > 2) {
                    pages.push('...');
                }
            }
            for (let i = windowStart; i <= windowEnd; i++) {
                pages.push(i);
            }
            if (windowEnd < last) {
                pages.push('...');
            }
            // Add Previous arrow
            pag.innerHTML += `<li class=\"page-item${current === 1 ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"prev\">&laquo;</a></li>`;
            // Add page numbers
            pages.forEach(p => {
                if (p === '...') {
                    pag.innerHTML += `<li class=\"page-item disabled\"><span class=\"page-link\">...</span></li>`;
                } else {
                    pag.innerHTML += `<li class=\"page-item${p === current ? ' active' : ''}\"><a class=\"page-link\" href=\"#\">${p}</a></li>`;
                }
            });
            // Add Next arrow
            pag.innerHTML += `<li class=\"page-item${current === last ? ' disabled' : ''}\"><a class=\"page-link\" href=\"#\" data-nav=\"next\">&raquo;</a></li>`;
            pag.querySelectorAll('a').forEach((a) => {
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (this.dataset.nav === 'prev' && current > 1) {
                        fetchBarangayServicesReport(current - 1);
                    } else if (this.dataset.nav === 'next' && current < last) {
                        fetchBarangayServicesReport(current + 1);
                    } else {
                        const pageNum = parseInt(this.textContent);
                        if (!isNaN(pageNum)) fetchBarangayServicesReport(pageNum);
                    }
                });
            });
        }
    });
    </script>

</body>
</html> 