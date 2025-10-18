document.addEventListener('DOMContentLoaded', function() {
    let populationChart;
    function fetchAndRenderPopulationChart(period = 'weekly') {
        const ctx = document.getElementById('populationChart');
        if (!ctx) return;
        fetch(`/admin/analytics/animal-population-barangay?period=${period}`)
            .then(response => response.json())
            .then(data => {
                // Assign a color to each barangay
                const backgroundColors = data.labels.map((_, i) => getColor(i));
                const chartData = {
                    labels: data.labels,
                datasets: [{
                        ...data.datasets[0],
                        backgroundColor: backgroundColors,
            borderRadius: 6,
                }]
        };
                if (populationChart) {
                    populationChart.data = chartData;
                    populationChart.update();
                } else {
        populationChart = new Chart(ctx, {
            type: 'bar',
                        data: chartData,
            options: {
                responsive: true,
                plugins: { 
                    legend: {
                        display: true,
                        position: 'bottom',
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    } 
                }
            }
        });
                }
            });
    }

    // Helper to get color for each barangay
    function getColor(index) {
        const colors = [
            '#4ECDC4', '#FF6B6B', '#FFD93D', '#1A535C', '#FF9F1C', '#2EC4B6', '#B388FF', '#FF6F91', '#6A4C93', '#FFB400',
            '#00B8A9', '#F6416C', '#43D8C9', '#FFDE7D', '#3A86FF', '#8338EC', '#FF006E', '#FB5607', '#FFBE0B', '#3A86FF',
            '#06D6A0', '#118AB2', '#EF476F', '#FFD166', '#073B4C', '#FFD23F', '#EE6C4D', '#3D5A80', '#98C1D9', '#E0FBFC'
        ];
        return colors[index % colors.length];
    }

    // Update chart data based on selected period (real data)
    function updatePopulationChart(period) {
        fetchAndRenderPopulationChart(period);
        return Promise.resolve();
    }

    // Update population growth data
    function updatePopulationGrowth(period) {
        console.log('Updating population growth for period:', period);
        
        return fetch(`/admin/analytics/population-growth?period=${period}`)
            .then(response => response.json())
            .then(data => {
                console.log('Growth data received:', data);
                
                // Update the Total Animal Population card
                const totalPopulationCard = document.querySelector('.report-card .stat-value');
                const growthText = document.querySelector('.report-card .stat-subtext');
                
                if (totalPopulationCard && growthText) {
                    // Update total population (sum of current period data)
                    totalPopulationCard.textContent = data.current.toLocaleString();
                    
                    // Update growth percentage
                    let html = '';
                    if (data.isIncrease === true) {
                        html = `<i class="fas fa-arrow-up"></i> increase`;
                        growthText.className = 'stat-subtext text-success';
                    } else if (data.isIncrease === false) {
                        html = `<i class="fas fa-arrow-down"></i> decrease`;
                        growthText.className = 'stat-subtext text-danger';
                    } else {
                        html = 'no change';
                        growthText.className = 'stat-subtext text-secondary';
                    }
                    growthText.innerHTML = html;
                }
                
                return data;
            })
            .catch(error => {
                console.error('Error fetching growth data:', error);
                throw error;
            });
    }

    // Helper to update the Total Animal Population card (total and growth)
    function updateTotalAnimalPopulationCardWithGrowth(period = 'weekly') {
        // Fetch the total (matches the chart)
        fetch(`/admin/analytics/total-animal-population?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const valueDiv = document.getElementById('total-animal-population-value');
                if (valueDiv) {
                    valueDiv.textContent = data.total.toLocaleString();
                }
            });
        // Fetch the percentage (growth)
        fetch(`/admin/analytics/population-growth?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const growthDiv = document.getElementById('total-animal-population-growth');
                if (growthDiv) {
                    let html = '';
                    if (data.percentage === null) {
                        html = 'no change';
                        growthDiv.className = 'stat-subtext text-secondary';
                    } else if (data.isIncrease === true) {
                        html = `<i class="fas fa-arrow-up"></i> Increase`;
                        growthDiv.className = 'stat-subtext text-success';
                    } else if (data.isIncrease === false) {
                        html = `<i class="fas fa-arrow-down"></i> Decrease`;
                        growthDiv.className = 'stat-subtext text-danger';
                    } else {
                        html = 'no change';
                        growthDiv.className = 'stat-subtext text-secondary';
                    }
                    growthDiv.innerHTML = html;
                }
            });
    }

    let vaccinationChart;
    function fetchAndRenderVaccinationChart(period = 'weekly') {
        const ctx = document.getElementById('vaccinationChart');
        if (!ctx) return;
        fetch(`/admin/analytics/vaccination-coverage?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const chartData = {
                    labels: ['Vaccinated', 'Unvaccinated'],
                    datasets: [{
                        data: [data.vaccinated, data.unvaccinated],
                        backgroundColor: ['#4ECDC4', '#FF6B6B'],
                        borderWidth: 0
                    }]
                };
                if (vaccinationChart) {
                    vaccinationChart.data = chartData;
                    vaccinationChart.update();
                } else {
                    vaccinationChart = new Chart(ctx, {
                        type: 'doughnut',
                        data: chartData,
                        options: {
                            responsive: true,
                            plugins: { legend: { position: 'bottom' } },
                            cutout: '65%'
                        }
                    });
                }
            });
    }

    // Update Vaccination Coverage Card
    function updateVaccinationCoverageCard(period = 'weekly') {
        fetch(`/admin/analytics/vaccination-coverage?period=${period}`)
            .then(response => response.json())
            .then(data => {
                // Main value: vaccinated percentage
                const valueDiv = document.querySelector('.report-card .fa-syringe').closest('.report-card').querySelector('.stat-value');
                if (valueDiv) {
                    valueDiv.textContent = data.vaccinated_percentage + '%';
                }
                // Subtext: unvaccinated percentage
                const subtextDiv = document.querySelector('.report-card .fa-syringe').closest('.report-card').querySelector('.stat-subtext');
                if (subtextDiv) {
                    const percent = data.unvaccinated_percentage;
                    let colorClass = 'text-secondary';
                    if (percent >= 51 && percent <= 100) {
                        colorClass = 'text-danger';
                    } else if (percent >= 11 && percent <= 50) {
                        colorClass = 'text-warning';
                    } else if (percent >= 1 && percent <= 10) {
                        colorClass = 'text-success';
                    }
                    subtextDiv.textContent = percent + '% need to be vaccinated';
                    subtextDiv.className = 'stat-subtext ' + colorClass;
                }
            });
    }

    let serviceNeedsChart;
    function fetchAndRenderServiceNeedsChart(period = 'weekly') {
        fetch(`/admin/analytics/service-needs-distribution?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const labels = [
                    'Pet Animals Vaccination',
                    'Livestock Services',
                    'Poultry Services'
                ];
                const values = [data.pet.total, data.livestock.total, data.poultry.total];
                const barangays = [data.pet.barangay, data.livestock.barangay, data.poultry.barangay];
                const ctx = document.getElementById('serviceNeedsChart');
                const chartData = {
                    labels: labels,
                    datasets: [{
                        label: 'Service Requests',
                        data: values,
                        backgroundColor: '#FF6B6B',
                        borderRadius: 6,
                    }]
                };
                const options = {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const idx = context.dataIndex;
                                    return [
                                        `Barangay: ${barangays[idx]}`,
                                        `Total: ${values[idx]}`
                                    ];
                                }
                            }
                        }
                    },
                    scales: { y: { beginAtZero: true } }
                };
                if (serviceNeedsChart) {
                    serviceNeedsChart.data = chartData;
                    serviceNeedsChart.options = options;
                    serviceNeedsChart.update();
                } else {
                    serviceNeedsChart = new Chart(ctx, {
                        type: 'bar',
                        data: chartData,
                        options: options
                    });
                }
            });
    }

    function updateServiceNeedsCard(period = 'weekly') {
        fetch(`/admin/analytics/service-needs-distribution?period=${period}`)
            .then(response => response.json())
            .then(data => {
                console.log('Service Needs fetch data:', data);
                const categories = [
                    { label: 'Pet Animals Vaccination', total: data.pet.total, barangay: data.pet.barangay },
                    { label: 'Livestock Services', total: data.livestock.total, barangay: data.livestock.barangay },
                    { label: 'Poultry Services', total: data.poultry.total, barangay: data.poultry.barangay }
                ];
                const maxCat = categories.reduce((a, b) => (a.total >= b.total ? a : b));
                const card = document.querySelector('.service-needs-card');
                console.log('Service Needs card found:', !!card);
                if (card) {
                    const labelDiv = card.querySelector('.stat-label');
                    const valueDiv = card.querySelector('.stat-value');
                    const subtextDiv = card.querySelector('.stat-subtext');
                    if (labelDiv) labelDiv.textContent = 'Service Needs';
                    if (valueDiv) valueDiv.textContent = maxCat.total;
                    if (subtextDiv) subtextDiv.textContent = `Barangay: ${maxCat.barangay}, Total: ${maxCat.total}, Type: ${maxCat.label}`;
                }
            });
    }

    let supplyUsageChart;
    function fetchAndRenderSupplyUsageChart(period = 'weekly') {
        const ctx = document.getElementById('supplyUsageChart');
        if (!ctx) return;
        fetch(`/admin/analytics/supply-usage-trends?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const chartData = {
                    labels: data.labels,
                    datasets: data.datasets.map((ds, i) => ({
                        ...ds,
                        borderColor: getColor(i),
                        backgroundColor: getColor(i),
                        tension: 0.4,
                        fill: false
                    }))
                };
                const options = {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                };
                if (supplyUsageChart) {
                    supplyUsageChart.data = chartData;
                    supplyUsageChart.options = options;
                    supplyUsageChart.update();
                } else {
                    supplyUsageChart = new Chart(ctx, {
                        type: 'line',
                        data: chartData,
                        options: options
                    });
                }
            });
    }

    // Update Supply Usage Card
    function updateSupplyUsageCard(period = 'weekly') {
        fetch(`/admin/analytics/supply-usage-percentage?period=${period}`)
            .then(response => response.json())
            .then(data => {
                const valueDiv = document.querySelector('.report-card .fa-box').closest('.report-card').querySelector('.stat-value');
                const subtextDiv = document.querySelector('.report-card .fa-box').closest('.report-card').querySelector('.stat-subtext');
                if (valueDiv && subtextDiv) {
                    valueDiv.textContent = data.average_percentage_used + '%';
                    let msg = 'Optimal level', color = 'text-info';
                    const percent = data.average_percentage_used;
                    if (percent <= 30) {
                        msg = 'Excellent level'; color = 'text-success';
                    } else if (percent <= 60) {
                        msg = 'Optimal level'; color = 'text-info';
                    } else if (percent <= 80) {
                        msg = 'Warning: Getting Low'; color = 'text-warning';
                    } else {
                        msg = 'Critical: Restock Now!'; color = 'text-danger';
                    }
                    subtextDiv.textContent = msg;
                    subtextDiv.className = 'stat-subtext ' + color;
                }
            });
    }

    // Handle period button clicks
    document.querySelectorAll('.period-btn').forEach(button => {
        button.addEventListener('click', function() {
            const period = this.getAttribute('data-period');
            console.log('Button clicked for period:', period);
            
            // Remove active/blue class from all buttons
            document.querySelectorAll('.period-btn').forEach(btn => {
                btn.classList.remove('btn-primary', 'active');
                btn.classList.add('btn-outline-primary');
            });
            // Add active/blue class to clicked button only
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');
            
            // Show loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            this.disabled = true;
            
            // Update chart with new period
            updatePopulationChart(period).then(data => {
                // Update total animal population card (with growth)
                updateTotalAnimalPopulationCardWithGrowth(period);
                // Update vaccination coverage chart
                fetchAndRenderVaccinationChart(period);
                // Update Vaccination Coverage Card
                updateVaccinationCoverageCard(period);
                // Update Service Needs Distribution Chart
                fetchAndRenderServiceNeedsChart(period);
                // Update Service Needs Card
                updateServiceNeedsCard(period);
                // Update Supply Usage Trends Chart
                fetchAndRenderSupplyUsageChart(period);
                // Update Supply Usage Card
                updateSupplyUsageCard(period);
                // Restore button text
                const buttonTexts = {
                    'weekly': 'Weekly',
                    'monthly': 'Monthly',
                    'yearly': 'Yearly'
                };
                this.innerHTML = buttonTexts[period];
                this.disabled = false;
            });
            // updateAnalyticsSummary(period); // Disabled due to missing function
        });
    });

    // Initialize the chart, total animal population card, and growth with weekly data
    fetchAndRenderPopulationChart('weekly');
    updateTotalAnimalPopulationCardWithGrowth('weekly');

    // Vaccination Coverage Chart - initialize with weekly data
    fetchAndRenderVaccinationChart('weekly');
    updateVaccinationCoverageCard('weekly'); // Ensure this is called on page load

    // Service Needs Chart - initialize with weekly data
    fetchAndRenderServiceNeedsChart('weekly');

    // Supply Usage Chart - initialize with weekly data
    fetchAndRenderSupplyUsageChart('weekly');

    // Supply Usage Card - initialize with weekly data
    updateSupplyUsageCard('weekly');

    // Service Trend Chart
    new Chart(document.getElementById('serviceTrendChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Services Provided',
                data: [120, 150, 180, 160, 200, 220],
                borderColor: '#4ECDC4',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(78, 205, 196, 0.1)'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // On page load, set default summary
    // updateAnalyticsSummary('weekly'); // Disabled due to missing function
    // On page load, set default vaccination coverage card
    updateVaccinationCoverageCard('weekly');
    // On page load, set default service needs card
    updateServiceNeedsCard('weekly');
});
