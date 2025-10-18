// Decision Support JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the owners table filter
    initializeOwnersFilter();
    
    // Initialize owner details modal
    initializeOwnerDetailsModal();
});

function initializeOwnersFilter() {
    const dropdownButton = document.getElementById('ownersFilterDropdown');
    const dropdownItems = document.querySelectorAll('#ownersFilterDropdown + .dropdown-menu .dropdown-item');
    const ownerRows = document.querySelectorAll('.owner-row');
    
    // Set default filter to All and update button text
    filterOwnersTable('all');
    dropdownButton.textContent = 'All';
    
    // Add event listeners to dropdown items
    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            const filterValue = this.getAttribute('data-filter');
            const buttonText = this.textContent;
            
            // Update dropdown button text
            dropdownButton.textContent = buttonText;
            
            // Apply filter
            filterOwnersTable(filterValue);
        });
    });
}

function filterOwnersTable(limit) {
    const ownerRows = document.querySelectorAll('.owner-row');
    
    ownerRows.forEach((row, index) => {
        if (limit === 'all') {
            // Show all rows
            row.style.display = '';
        } else {
            // Convert limit to number and show only that many rows
            const numLimit = parseInt(limit);
            if (index < numLimit) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}

function initializeOwnerDetailsModal() {
    const viewButtons = document.querySelectorAll('.view-owner-btn');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const ownerId = this.getAttribute('data-owner-id');
            loadOwnerDetails(ownerId);
        });
    });
}

function loadOwnerDetails(ownerId) {
    const modal = new bootstrap.Modal(document.getElementById('ownerDetailsModal'));
    const contentDiv = document.getElementById('ownerDetailsContent');
    
    // Show loading spinner
    contentDiv.innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    // Show modal
    modal.show();
    
    // Fetch owner details via AJAX
    fetch(`/admin/decision-support/owner-details/${ownerId}`)
        .then(response => response.json())
        .then(data => {
            displayOwnerDetails(data);
        })
        .catch(error => {
            console.error('Error:', error);
            contentDiv.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    Error loading owner details. Please try again.
                </div>
            `;
        });
}

function displayOwnerDetails(data) {
    const contentDiv = document.getElementById('ownerDetailsContent');
    const owner = data.owner;
    const animals = data.animals;
    
    let animalsHtml = '';
    if (animals && animals.length > 0) {
        animalsHtml = animals.map(animal => {
            const isDogOrCat = animal.type && (animal.type.toLowerCase() === 'dog' || animal.type.toLowerCase() === 'cat');
            return `
                <tr>
                    <td>${animal.name || 'N/A'}</td>
                    <td>${animal.type || 'N/A'}</td>
                    <td>${animal.breed || 'N/A'}</td>
                    <td>${animal.gender || 'N/A'}</td>
                    <td>${animal.age || 'N/A'}</td>
                    <td>${animal.quantity || 'N/A'}</td>
                    <td>${isDogOrCat ? (animal.vaccination_status || 'N/A') : '-'}</td>
                    <td>${animal.birthdate || 'N/A'}</td>
                    <td>${isDogOrCat ? (animal.vaccination_date || 'N/A') : '-'}</td>
                </tr>
            `;
        }).join('');
    } else {
        animalsHtml = '<tr><td colspan="9" class="text-center">No animals found</td></tr>';
    }
    
    // Format the full name
    const fullName = `${owner.firstname || ''} ${owner.middlename || ''} ${owner.lastname || ''} ${owner.suffix || ''}`.trim();
    
    contentDiv.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold text-primary mb-3">Owner Information</h6>
                <table class="table table-sm">
                    <tr><td><strong>Name:</strong></td><td>${fullName}</td></tr>
                    <tr><td><strong>Contact Number:</strong></td><td>${owner.contact_number || 'N/A'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold text-primary mb-3">Barangay Information</h6>
                <table class="table table-sm">
                    <tr><td><strong>Barangay:</strong></td><td>${owner.barangay_name || 'N/A'}</td></tr>
                    <tr><td><strong>City:</strong></td><td>${owner.city || 'N/A'}</td></tr>
                    <tr><td><strong>Province:</strong></td><td>${owner.province || 'N/A'}</td></tr>
                    <tr><td><strong>Zipcode:</strong></td><td>${owner.zipcode || 'N/A'}</td></tr>
                </table>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <h6 class="fw-bold text-primary mb-3">Household Information</h6>
                <table class="table table-sm">
                    <tr><td><strong>Household Number:</strong></td><td>${owner.household_number || 'N/A'}</td></tr>
                    <tr><td><strong>Household Type:</strong></td><td>${owner.household_type || 'N/A'}</td></tr>
                    <tr><td><strong>Purok:</strong></td><td>${owner.purok || 'N/A'}</td></tr>
                    <tr><td><strong>Survey Date:</strong></td><td>${owner.survey_date || 'N/A'}</td></tr>
                    <tr><td><strong>Owner Signature:</strong></td><td>${owner.owner_signature || 'N/A'}</td></tr>
                </table>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <h6 class="fw-bold text-primary mb-3">Animal Information</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Breed</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Quantity</th>
                                <th>Vaccination Status</th>
                                <th>Birthdate</th>
                                <th>Vaccination Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${animalsHtml}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `;
}
