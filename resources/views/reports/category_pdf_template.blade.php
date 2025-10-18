<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0.5in;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .logo-left, .logo-right {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            border: 2px solid #333;
        }
        
        .logo-left img, .logo-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .header-center {
            text-align: center;
            flex: 1;
            margin: 0 5px;
        }
        
        .header-center h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
        }
        
        .header-center h2 {
            font-size: 14px;
            margin: 5px 0;
            font-weight: bold;
        }
        
        .header-center p {
            font-size: 12px;
            margin: 0;
        }
        
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .date-info {
            text-align: right;
            margin-bottom: 20px;
            font-size: 12px;
        }
        
        .category-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .category-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 8px;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }
        
        .print-button:hover {
            background-color: #0056b3;
        }
        
        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">Print / Save as PDF</button>
    
    <div class="header">
        <div class="logo-left">
            <img src="{{ asset('images/digos.png') }}" alt="Digos City Logo">
        </div>
        <div class="header-center">
            <h1>Republic of the Philippines</h1>
            <h2>Office of the City Veterinarian - Digos City</h2>
            <p>P9V4+9QP, City of Digos, Davao del Sur</p>
        </div>
        <div class="logo-right">
            <img src="{{ asset('images/logo1.png') }}" alt="Furever Care Logo">
        </div>
    </div>
    
    <div class="report-title">{{ $title }}</div>
    
    <div class="date-info">Date: {{ $date }}</div>
    
    @foreach($categoryData as $categoryName => $animals)
        <div class="category-section">
            <div class="category-title">{{ $categoryName }}</div>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Breed</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($animals as $animal)
                        <tr>
                            <td>{{ $animal->type }}</td>
                            <td>{{ $animal->name }}</td>
                            <td>{{ $animal->age }}</td>
                            <td>{{ $animal->gender }}</td>
                            <td>{{ $animal->breed }}</td>
                            <td>{{ $animal->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">No animals found in this category</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>
