<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard/admin_design.css') }}">
    <!-- PWA Manifest & Meta -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1976d2">
    <link rel="apple-touch-icon" href="/images/logo1.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="application-name" content="Capstone">
    <meta name="apple-mobile-web-app-title" content="Capstone">
    <meta name="description" content="A progressive web app for the Capstone Project.">
    <!-- End PWA -->

     <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo1.png') }}?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo1.png') }}?v=1">
</head>
<body>
    <div id="app">
        @include('admin_partials.navbar')
        @include('admin_partials.sidebar')

        <main class="main-content">
            <h1 class="dashboard-title">Dashboard</h1>

            <!-- Dashboard Content Row -->
            <div class="row g-4 mb-4">
                <!-- Left Side: Stats Cards Carousel -->
                <div class="col-lg-6">
                    <div class="stats-carousel-container">
                        <div class="stats-carousel" id="statsCarousel">
                            <!-- Slide 1: Total Animals + Total Users -->
                            <div class="slide">
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Total Animals</h3>
                                        <p>{{ $total_animals }}</p>
                                    </div>
                                </div>
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Total Users</h3>
                                        <p>{{ $total_users }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 2: Total Users + Supplies -->
                            <div class="slide">
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Total Users</h3>
                                        <p>{{ $total_users }}</p>
                                    </div>
                                </div>
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Supplies</h3>
                                        <p>{{ $total_supplies }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 3: Supplies + Total Animals -->
                            <div class="slide">
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Supplies</h3>
                                        <p>{{ $total_supplies }}</p>
                                    </div>
                                </div>
                                <div class="stat-card shadow-sm">
                                    <div class="stat-icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h3>Total Animals</h3>
                                        <p>{{ $total_animals }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Carousel Indicators -->
                        <div class="carousel-indicators">
                            <span class="indicator active" data-slide="0"></span>
                            <span class="indicator" data-slide="1"></span>
                            <span class="indicator" data-slide="2"></span>
                        </div>
                    </div>
                    <!-- Unvaccinated Pet Animals Pie Chart Card -->
                    <div class="card shadow-sm mt-4 translucent-card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-pie text-danger me-2"></i>
                                Unvaccinated Pet Animals by Barangay
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="position: relative; height: 320px;">
                                <canvas id="unvaccinatedPieChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Services Calendar -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                Services Calendar
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="calendar-container" id="servicesCalendar">
                                <!-- Calendar will be loaded here -->
                                <div class="text-center p-3">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js for Pie Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
    <!-- Stats Carousel Styles -->
    <style>
        .stats-carousel-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }
        
        .stats-carousel {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 300%; /* 3 slides, each taking 33.33% */
        }
        
        .slide {
            flex: 0 0 33.33%; /* Each slide takes 33.33% of the container */
            display: flex;
            gap: 1rem;
        }
        
        .stat-card {
            flex: 1; /* Each card takes equal space within the slide */
            min-height: 80px;
            display: flex;
            align-items: center;
            padding: 1rem;
            background: white;
            color: #333;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            font-size: 1.8rem;
            margin-right: 0.8rem;
            opacity: 0.9;
        }
        
        .stat-info h3 {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            opacity: 0.9;
        }
        
        .stat-info p {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0;
        }
        
        /* Calendar Styles */
        .calendar-container {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .calendar {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        
        .calendar th {
            background-color: #f8f9fa;
            padding: 0.5rem;
            text-align: center;
            font-weight: 600;
            border: 1px solid #dee2e6;
            font-size: 0.8rem;
        }
        
        .calendar td {
            padding: 0.5rem;
            text-align: center;
            border: 1px solid #dee2e6;
            height: 60px;
            vertical-align: top;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .calendar td:hover {
            transform: scale(1.05);
            z-index: 10;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .calendar-day {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
            transition: all 0.3s ease;
            justify-content: flex-start;
            align-items: center;
        }
        
        .day-number {
            font-weight: bold;
            font-size: 0.9rem;
            line-height: 1;
            margin-bottom: 2px;
        }
        
        .day-barangay {
            font-size: 0.7rem;
            line-height: 1;
            opacity: 0.8;
            text-align: center;
            word-break: break-word;
            max-width: 100%;
        }
        
        .calendar-day.other-month {
            color: #ccc;
        }
        
        .calendar-day.today {
            background-color: #e3f2fd;
            font-weight: bold;
        }
        
        /* Service status highlighting - whole day */
        .calendar-day.has-service-ongoing {
            background-color: #0056b3 !important;
            color: white !important;
            font-weight: bold !important;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8) !important;
            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.3) !important;
            border: 2px solid #004085 !important;
        }
        
        .calendar-day.has-service-ongoing .day-barangay {
            color: white !important;
            opacity: 0.9 !important;
        }
        
        /* Ensure ongoing services override any other styles with higher specificity */
        .calendar td .calendar-day.has-service-ongoing {
            background-color: #0056b3 !important;
            color: white !important;
            font-weight: bold !important;
        }
        
        /* Override today styling for ongoing services */
        .calendar-day.today.has-service-ongoing {
            background-color: #0056b3 !important;
            color: white !important;
        }
        
        .calendar-day.has-service-upcoming {
            background-color: #ffc107 !important;
            color: #333 !important;
            font-weight: bold;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
            box-shadow: 0 2px 4px rgba(255, 193, 7, 0.3);
        }
        
        .calendar-day.has-service-upcoming .day-barangay {
            color: #333 !important;
            opacity: 0.8 !important;
        }
        
        .calendar-day.has-service-completed {
            background-color: #28a745 !important;
            color: white !important;
            font-weight: bold;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
        }
        
        .calendar-day.has-service-completed .day-barangay {
            color: white !important;
            opacity: 0.9 !important;
        }
        
        /* Override today styling when there's a service */
        .calendar-day.today.has-service-ongoing,
        .calendar-day.today.has-service-upcoming,
        .calendar-day.today.has-service-completed {
            background-color: #28a745 !important;
            color: white !important;
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .calendar-nav {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .calendar-nav:hover {
            background-color: #f8f9fa;
        }
        
        .calendar-title {
            font-weight: 600;
            margin: 0;
        }
        
        .calendar-legend {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
            font-size: 0.8rem;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        
        .carousel-indicators {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 0.5rem;
            position: static; /* ensure they render below, not overlay */
        }
        
        .indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #ccc;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .indicator.active {
            background-color: #667eea;
        }
        
        .indicator:hover {
            background-color: #999;
        }
        
        /* Responsive adjustments */
        .translucent-card {
            background-color: rgba(255, 255, 255, 0.88) !important;
        }
        .translucent-card .card-header {
            background-color: rgba(248, 249, 250, 0.9) !important; /* light header */
        }
        .translucent-card .card-body {
            background-color: transparent !important;
        }

        @media (max-width: 768px) {
            .slide {
                flex: 0 0 100%; /* Each slide takes full width on mobile */
                flex-direction: column;
            }
            
            .stats-carousel {
                width: 300%; /* 3 slides on mobile */
            }
        }
    </style>
    
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          // Unregister old service worker first
          navigator.serviceWorker.getRegistrations().then(function(registrations) {
            for(let registration of registrations) {
              registration.unregister();
            }
          });
          
          // Register new service worker
          navigator.serviceWorker.register('/service-worker.js');
        });
      }
      
      // Stats Carousel JavaScript
      document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('statsCarousel');
        const indicators = document.querySelectorAll('.indicator');
        const carouselContainer = document.querySelector('.stats-carousel-container');
        let currentSlide = 0;
        const totalSlides = 3; // We have 3 slides
        let autoTimer = null;
        
        function updateCarousel() {
          const translateX = -currentSlide * 33.33; // Each slide moves 33.33%
          carousel.style.transform = `translateX(${translateX}%)`;
          
          // Update indicators
          indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentSlide);
          });
        }
        
        function nextSlide() {
          currentSlide = (currentSlide + 1) % totalSlides;
          updateCarousel();
        }
        
        // Auto-advance controls
        function startAuto() {
          if (autoTimer) return;
          autoTimer = setInterval(nextSlide, 2000);
        }
        function stopAuto() {
          if (!autoTimer) return;
          clearInterval(autoTimer);
          autoTimer = null;
        }
        // Start auto sliding
        startAuto();

        // Pause on hover over the carousel/cards, resume on leave
        if (carouselContainer) {
          carouselContainer.addEventListener('mouseenter', stopAuto);
          carouselContainer.addEventListener('mouseleave', startAuto);
        }
        
        // Manual navigation via indicators
        indicators.forEach((indicator, index) => {
          indicator.addEventListener('click', function() {
            currentSlide = index;
            updateCarousel();
          });
        });
        
        // Initialize carousel
        updateCarousel();
        
        // Load services calendar
        loadServicesCalendar();

        // Load unvaccinated per barangay pie chart
        loadUnvaccinatedPie();
      });
      
      // Calendar variables
      let currentDate = new Date();
      let servicesData = [];
      
      // Load services calendar function
      function loadServicesCalendar() {
        fetch('{{ route("admin.services.calendar") }}', {
          method: 'GET',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          credentials: 'same-origin'
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(services => {
          servicesData = services;
          renderCalendar();
        })
        .catch(error => {
          console.error('Error loading services:', error);
          const calendarContainer = document.getElementById('servicesCalendar');
          calendarContainer.innerHTML = '<div class="text-center p-3 text-danger">Error loading calendar</div>';
        });
      }
      
      // Render calendar function
      function renderCalendar() {
        const calendarContainer = document.getElementById('servicesCalendar');
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startDate = new Date(firstDay);
        startDate.setDate(startDate.getDate() - firstDay.getDay());
        
        const daysInMonth = lastDay.getDate();
        const daysInWeek = 7;
        const weeks = Math.ceil((firstDay.getDay() + daysInMonth) / daysInWeek);
        
        let calendarHtml = `
          <div class="calendar-header">
            <button class="calendar-nav" onclick="previousMonth()">‹</button>
            <h6 class="calendar-title">${currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</h6>
            <button class="calendar-nav" onclick="nextMonth()">›</button>
          </div>
          <table class="calendar">
            <thead>
              <tr>
                <th>Sun</th>
                <th>Mon</th>
                <th>Tue</th>
                <th>Wed</th>
                <th>Thu</th>
                <th>Fri</th>
                <th>Sat</th>
              </tr>
            </thead>
            <tbody>
        `;
        
        for (let week = 0; week < weeks; week++) {
          calendarHtml += '<tr>';
          for (let day = 0; day < daysInWeek; day++) {
            const cellDate = new Date(startDate);
            cellDate.setDate(startDate.getDate() + (week * daysInWeek) + day);
            
            const isCurrentMonth = cellDate.getMonth() === month;
            const isToday = cellDate.toDateString() === new Date().toDateString();
            const dayNumber = cellDate.getDate();
            
            // Check for services on this date
            const servicesOnDate = getServicesOnDate(cellDate);
            let serviceClass = '';
            let barangayText = '';
            if (servicesOnDate.length > 0) {
              // Get the most recent service status for this date
              const latestService = servicesOnDate[servicesOnDate.length - 1];
              serviceClass = `has-service-${latestService.status}`;
              barangayText = latestService.barangay || '';
            }
            
            calendarHtml += `
              <td>
                <span class="calendar-day ${!isCurrentMonth ? 'other-month' : ''} ${isToday ? 'today' : ''} ${serviceClass}">
                  <div class="day-number">${dayNumber}</div>
                  ${barangayText ? `<div class="day-barangay">${barangayText}</div>` : ''}
                </span>
              </td>
            `;
          }
          calendarHtml += '</tr>';
        }
        
        calendarHtml += `
            </tbody>
          </table>
          <div class="calendar-legend">
            <div class="legend-item">
              <div class="legend-dot" style="background-color: #0056b3; width: 20px; height: 15px; border-radius: 3px;"></div>
              <span>Ongoing</span>
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background-color: #ffc107; width: 20px; height: 15px; border-radius: 3px;"></div>
              <span>Upcoming</span>
            </div>
            <div class="legend-item">
              <div class="legend-dot" style="background-color: #28a745; width: 20px; height: 15px; border-radius: 3px;"></div>
              <span>Completed</span>
            </div>
          </div>
        `;
        
        calendarContainer.innerHTML = calendarHtml;
      }
      
      // Get services on a specific date
      function getServicesOnDate(date) {
        const dateString = date.toISOString().split('T')[0];
        const servicesOnDate = servicesData.filter(service => {
          const serviceDate = new Date(service.service_date).toISOString().split('T')[0];
          return serviceDate === dateString;
        });
        return servicesOnDate;
      }
      
      // Navigation functions
      function previousMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
      }
      
      function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
      }

      // ========= Unvaccinated Pie Chart =========
      let unvaccinatedChart = null;
      function loadUnvaccinatedPie() {
        fetch('{{ route("admin.analytics.unvaccinated_per_barangay") }}', {
          method: 'GET',
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(data => {
          if (!Array.isArray(data)) return;
          const labels = data.map(d => d.barangay);
          const values = data.map(d => d.unvaccinated);
          renderUnvaccinatedPie(labels, values);
        })
        .catch(err => {
          console.error('Error loading unvaccinated analytics:', err);
        });
      }

      function renderUnvaccinatedPie(labels, values) {
        const ctx = document.getElementById('unvaccinatedPieChart');
        if (!ctx) return;
        if (unvaccinatedChart) { unvaccinatedChart.destroy(); }
        const palette = [
          '#e6194B','#3cb44b','#ffe119','#4363d8','#f58231','#911eb4','#46f0f0','#f032e6','#bcf60c','#fabebe',
          '#008080','#e6beff','#9A6324','#fffac8','#800000','#aaffc3','#808000','#ffd8b1','#000075','#808080',
          '#a9a9a9','#ffd1dc','#b0e0e6','#c0c0c0','#98fb98','#dda0dd','#cd5c5c','#87ceeb'
        ];
        const colors = labels.map((_, i) => palette[i % palette.length]);
        unvaccinatedChart = new Chart(ctx, {
          type: 'pie',
          data: {
            labels: labels,
            datasets: [{
              label: 'Unvaccinated Pets',
              data: values,
              backgroundColor: colors,
              borderColor: '#ffffff',
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { position: 'bottom' },
              tooltip: {
                callbacks: {
                  label: function(context) {
                    const label = context.label || '';
                    const value = context.raw || 0;
                    return label + ': ' + value;
                  }
                }
              }
            }
          }
        });
      }
    </script>
</body>
</html> 