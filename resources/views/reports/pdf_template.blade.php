<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 1in;
            size: A4 landscape;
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
            padding-bottom: 20px;
        }
        
        .logo-left {
            width: 80px;
            height: 80px;
            border: 2px solid #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .logo-left img {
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
            text-decoration: underline;
        }
        
        .header-center p {
            font-size: 12px;
            margin: 2px 0;
        }
        
        .logo-right {
            width: 80px;
            height: 80px;
            border: 2px solid #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .logo-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .date-section {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 30px 0;
            text-decoration: underline;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .data-table th,
        .data-table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            font-size: 10px;
        }
        
        .data-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        /* Print styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .print-button {
                display: none;
            }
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .print-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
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
    
    <div class="date-section">
        <strong>Date: {{ $date }}</strong>
    </div>
    
    <div class="report-title">
        {{ $title }}
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if($data->count() > 0)
                @foreach($data as $item)
                    <tr>
                        @foreach($dataMapper($item) as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="{{ count($headers) }}" style="text-align: center; font-style: italic;">
                        No data available
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
    
    <div class="footer">
        <p>Generated on {{ $date }} | Office of the City Veterinarian - Digos City</p>
    </div>
    
    <button class="print-button" onclick="window.print()">
        🖨️ Print / Save as PDF
    </button>
    
    <script>
        // Auto-focus on the page for better user experience
        window.onload = function() {
            // Optional: Auto-print after a short delay
            // setTimeout(() => window.print(), 1000);
        };
    </script>
</body>
</html>
