<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Inventory - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/inventory.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        @include('admin_dashboard.navbar')
        @include('admin_partials.sidebar')

        <div class="main-content">
            <div class="dashboard-header">
                <h1>Inventory</h1>
                <div class="header-right">
                    <div class="search-box">
                        <input type="text" placeholder="Search supplies..." class="search-input">
                        <button class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                </div>
            </div>

            <div class="inventory-container">
                <div class="table-header">
                    <div class="table-filters">
                        <select class="filter-select">
                            <option value="">All Categories</option>
                            <option value="food">Food</option>
                            <option value="medicine">Medicine</option>
                            <option value="accessories">Accessories</option>
                        </select>
                        <select class="filter-select">
                            <option value="">Status</option>
                            <option value="in-stock">In Stock</option>
                            <option value="low-stock">Low Stock</option>
                            <option value="out-of-stock">Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div class="table-container">
                    <table class="inventory-table">
                        <thead>
                            <tr>
                                <th>Item Code</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>SUP001</td>
                                <td>Dog Food Premium</td>
                                <td>Food</td>
                                <td>50</td>
                                <td>kg</td>
                                <td><span class="status-badge in-stock">In Stock</span></td>
                                <td>2024-01-20</td>
                            </tr>
                            <tr>
                                <td>SUP002</td>
                                <td>Cat Food Regular</td>
                                <td>Food</td>
                                <td>5</td>
                                <td>kg</td>
                                <td><span class="status-badge low-stock">Low Stock</span></td>
                                <td>2024-01-19</td>
                            </tr>
                            <tr>
                                <td>SUP003</td>
                                <td>Antibiotics</td>
                                <td>Medicine</td>
                                <td>0</td>
                                <td>boxes</td>
                                <td><span class="status-badge out-of-stock">Out of Stock</span></td>
                                <td>2024-01-18</td>
                            </tr>
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>

                <div class="table-pagination">
                    <button class="pagination-btn"><i class="fas fa-chevron-left"></i></button>
                    <span class="pagination-info">Page 1 of 5</span>
                    <button class="pagination-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 