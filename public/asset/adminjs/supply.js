// Function to capitalize first letter
function capitalizeFirstLetter(string) {
    if (!string) return string;
    return string.charAt(0).toUpperCase() + string.slice(1).toLowerCase();
}

// Function to show success message below title
function showSuccessBelowTitle(message, reloadAfter = false) {
    const container = document.getElementById('successMessageContainer');
    
    // Remove any existing success messages
    container.innerHTML = '';
    
    // Create success alert
    const alert = document.createElement('div');
    alert.className = 'alert alert-success success-alert alert-dismissible fade show';
    alert.innerHTML = `
        <i class="fas fa-check-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Add to container
    container.appendChild(alert);
    
    // Auto-fade after 3 seconds
    setTimeout(() => {
        alert.classList.add('fade-out');
        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, 500);
    }, 3000);
    
    // Reload page if specified
    if (reloadAfter) {
        setTimeout(() => {
            location.reload();
        }, 3500);
    }
}

// Function to auto-capitalize input
function autoCapitalizeInput(input) {
    input.addEventListener('input', function(e) {
        const cursorPosition = this.selectionStart;
        const value = this.value;
        const words = value.split(' ');
        const capitalizedWords = words.map(word => {
            if (word.length > 0) {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }
            return word;
        });
        this.value = capitalizedWords.join(' ');
        this.setSelectionRange(cursorPosition, cursorPosition);
    });
}

// Function to validate expiration date
function validateExpirationDate(input, errorElement) {
    const selectedDate = new Date(input.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Reset time to start of day for accurate comparison
    
    if (input.value === '') {
        errorElement.textContent = 'Expiration date is required';
        errorElement.style.display = 'block';
        input.classList.add('is-invalid');
        return false;
    } else if (isNaN(selectedDate.getTime())) {
        errorElement.textContent = 'Please enter a valid date';
        errorElement.style.display = 'block';
        input.classList.add('is-invalid');
        return false;
    } else if (selectedDate < today) {
        errorElement.textContent = 'Expiration date cannot be in the past';
        errorElement.style.display = 'block';
        input.classList.add('is-invalid');
        return false;
    } else {
        errorElement.style.display = 'none';
        input.classList.remove('is-invalid');
        return true;
    }
}

// Add expiration date validation listeners
document.addEventListener('DOMContentLoaded', function() {
    const addExpirationDate = document.getElementById('expirationDate');
    const editExpirationDate = document.getElementById('editExpirationDate');
    
    if (addExpirationDate) {
        addExpirationDate.addEventListener('change', function() {
            const errorElement = document.getElementById('addExpirationError') || 
                               document.createElement('div');
            if (!document.getElementById('addExpirationError')) {
                errorElement.id = 'addExpirationError';
                errorElement.className = 'text-danger mt-1';
                errorElement.style.display = 'none';
                addExpirationDate.parentNode.appendChild(errorElement);
            }
            validateExpirationDate(this, errorElement);
        });
    }
    
    if (editExpirationDate) {
        editExpirationDate.addEventListener('change', function() {
            const errorElement = document.getElementById('editExpirationError') || 
                               document.createElement('div');
            if (!document.getElementById('editExpirationError')) {
                errorElement.id = 'editExpirationError';
                errorElement.className = 'text-danger mt-1';
                errorElement.style.display = 'none';
                editExpirationDate.parentNode.appendChild(errorElement);
            }
            validateExpirationDate(this, errorElement);
        });
    }
});

// Add Supply Form Submission
document.addEventListener('DOMContentLoaded', function() {
    const addSupplyForm = document.getElementById('addSupplyForm');
    if (addSupplyForm) {
        addSupplyForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
            
            // Clear any previous error
            const errorDiv = document.getElementById('addSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
    
    // Validate expiration date before submission
    const expirationDate = document.getElementById('expirationDate');
    const errorElement = document.getElementById('addExpirationError');
    
    if (!validateExpirationDate(expirationDate, errorElement)) {
        return; // Stop submission if validation fails
    }
    
    fetch('/admin/supply', {
        method: 'POST',
        body: formData,
        headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
    .then(data => {
        if (data.status === 'success') {
            bootstrap.Modal.getInstance(document.getElementById('addSupplyModal')).hide();
                    showSuccessBelowTitle('Supply added successfully!', true);
                } else {
                    // Show error if duplicate
                    if (data.message && data.message.toLowerCase().includes('already')) {
                        errorDiv.textContent = "This supply is already on the list.";
                        errorDiv.style.display = 'block';
        } else {
                        errorDiv.textContent = data.message || 'An error occurred while creating the supply';
                        errorDiv.style.display = 'block';
                    }
        }
    })
    .catch(error => {
        console.error('Error:', error);
                if (error && error.errors) {
                    const messages = Object.values(error.errors).flat().join('\n');
                    errorDiv.textContent = messages;
                    errorDiv.style.display = 'block';
                } else if (error && error.message) {
                    errorDiv.textContent = error.message;
                    errorDiv.style.display = 'block';
                } else {
                    errorDiv.textContent = 'This supply is already on the list.';
                    errorDiv.style.display = 'block';
                }
            });
        });
    }
    
    // Clear error message when typing a new name or closing modal
    const addSupplyName = document.getElementById('supplyName');
    if (addSupplyName) {
        addSupplyName.addEventListener('input', function() {
            const errorDiv = document.getElementById('addSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        });
    }
    
    const addSupplyModal = document.getElementById('addSupplyModal');
    if (addSupplyModal) {
        addSupplyModal.addEventListener('hidden.bs.modal', function() {
            const errorDiv = document.getElementById('addSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        });
    }
});

// Edit Supply Form Submission
document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editSupplyForm');
    if (editForm) {
        console.log('Edit form found, adding submit listener'); // Debug log
        
        editForm.addEventListener('submit', function(e) {
    e.preventDefault();
            console.log('Edit form submitted'); // Debug log
            
            // Clear any previous error
            const errorDiv = document.getElementById('editSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
    
    // Validate expiration date before submission
    const expirationDate = document.getElementById('editExpirationDate');
            let errorElement = document.getElementById('editExpirationError');
            
            // Create error element if it doesn't exist
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.id = 'editExpirationError';
                errorElement.className = 'text-danger mt-1';
                errorElement.style.display = 'none';
                expirationDate.parentNode.appendChild(errorElement);
            }
    
    if (!validateExpirationDate(expirationDate, errorElement)) {
                console.log('Expiration date validation failed'); // Debug log
        return; // Stop submission if validation fails
    }
    
            console.log('Showing confirmation modal'); // Debug log
            
            // Show confirmation modal instead of submitting directly
    const updateModal = new bootstrap.Modal(document.getElementById('updateConfirmationModal'));
    updateModal.show();
            
            // Set up the confirmation button action
            const confirmBtn = document.getElementById('confirmUpdateBtn');
            console.log('Confirm button found:', confirmBtn); // Debug log
            
            if (confirmBtn) {
                confirmBtn.onclick = function() {
                    console.log('Confirm button clicked'); // Debug log
                    const form = document.getElementById('editSupplyForm');
                    const formData = new FormData(form);
                    const supplyId = formData.get('supply_id');
                    
                    // Add the PUT method override
        formData.append('_method', 'PUT');
                    
        fetch(`/admin/supply/${supplyId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            updateModal.hide();
            bootstrap.Modal.getInstance(document.getElementById('editSupplyModal')).hide();
            if (data.status === 'success') {
                            showSuccessBelowTitle('Supply updated successfully!', true);
                        } else {
                            // Show error if duplicate
                            if (data.message && data.message.toLowerCase().includes('already')) {
                                errorDiv.textContent = "This supply is already on the list.";
                                errorDiv.style.display = 'block';
            } else {
                                errorDiv.textContent = data.message || 'An error occurred while updating the supply';
                                errorDiv.style.display = 'block';
                            }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateModal.hide();
            if (error.errors) {
                // Handle validation errors
                const errorMessages = Object.values(error.errors).flat();
                            console.error('Validation errors:', errorMessages);
                            errorDiv.textContent = errorMessages.join(', ');
                            errorDiv.style.display = 'block';
                        } else if (error.message) {
                            errorDiv.textContent = error.message;
                            errorDiv.style.display = 'block';
            } else {
                            console.error('Update failed:', error.message);
                            errorDiv.textContent = 'This supply is already on the list.';
                            errorDiv.style.display = 'block';
            }
        });
    };
            } else {
                console.error('Confirm update button not found');
            }
        });
    } else {
        console.error('Edit form not found');
    }
    
    // Clear error message when typing a new name or closing modal
    const editSupplyName = document.getElementById('editSupplyName');
    if (editSupplyName) {
        editSupplyName.addEventListener('input', function() {
            const errorDiv = document.getElementById('editSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        });
    }
    
    const editSupplyModal = document.getElementById('editSupplyModal');
    if (editSupplyModal) {
        editSupplyModal.addEventListener('hidden.bs.modal', function() {
            const errorDiv = document.getElementById('editSupplyError');
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        });
    }
});

// Delete Supply
function deleteSupply(supplyId) {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
    deleteModal.show();
    document.getElementById('confirmDeleteBtn').onclick = function() {
        fetch(`/admin/supply/${supplyId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteModal.hide();
            if (data.status === 'success') {
                showSuccessBelowTitle('Supply deleted successfully!', true);
            } else {
                // Optionally show an inline error here
            }
        })
        .catch(error => {
            console.error('Error:', error);
            deleteModal.hide();
            // Optionally show an inline error here
        });
    };
}

// Modal Functions
function openAddModal() {
    var modal = new bootstrap.Modal(document.getElementById('addSupplyModal'));
    modal.show();
}

function openEditModal(id, name, description, categoryId, supplierId, quantity, unit, expirationDate) {
    console.log('Opening edit modal for supply ID:', id); // Debug log
    
    document.getElementById('editSupplyId').value = id;
    document.getElementById('editSupplyName').value = name;
    document.getElementById('editDescription').value = description;
    document.getElementById('editCategoryId').value = categoryId;
    document.getElementById('editSupplierId').value = supplierId;
    document.getElementById('editQuantity').value = quantity;
    document.getElementById('editUnit').value = unit;
    document.getElementById('editExpirationDate').value = expirationDate;
    
    var modal = new bootstrap.Modal(document.getElementById('editSupplyModal'));
    modal.show();
    
    // Test if the form exists
    const form = document.getElementById('editSupplyForm');
    console.log('Edit form found:', form); // Debug log
    
    // Test if the submit button exists
    const submitBtn = form.querySelector('button[type="submit"]');
    console.log('Submit button found:', submitBtn); // Debug log
}

// PAGINATION, SEARCH, SORT LOGIC FOR SUPPLY TABLE - SIMPLE WORKING PATTERN
(function() {
    const rows = Array.from(document.querySelectorAll('#supplyTableBody tr'));
    let filteredRows = rows.slice();
    let currentPage = 1;
    const rowsPerPage = 10;
    const tbody = document.getElementById('supplyTableBody');
    const pagination = document.getElementById('supplyPagination');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');

    if (!tbody || !pagination || !searchInput || !sortSelect) {
        console.log('Table elements not found, skipping table logic');
        return;
    }

    function renderTable(page = 1) {
        tbody.innerHTML = '';
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        filteredRows.slice(start, end).forEach(row => tbody.appendChild(row));
        renderPagination(page);
    }

    function renderPagination(page) {
        pagination.innerHTML = '';
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;
        const prevLi = document.createElement('li');
        prevLi.className = 'page-item' + (page === 1 ? ' disabled' : '');
        prevLi.innerHTML = `<a class="page-link" href="#">&laquo;</a>`;
        prevLi.onclick = function(e) { e.preventDefault(); if (page > 1) { renderTable(page - 1); currentPage = page - 1; } };
        pagination.appendChild(prevLi);
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement('li');
            li.className = 'page-item' + (i === page ? ' active' : '');
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.onclick = function(e) { e.preventDefault(); renderTable(i); currentPage = i; };
            pagination.appendChild(li);
        }
        const nextLi = document.createElement('li');
        nextLi.className = 'page-item' + (page === totalPages ? ' disabled' : '');
        nextLi.innerHTML = `<a class="page-link" href="#">&raquo;</a>`;
        nextLi.onclick = function(e) { e.preventDefault(); if (page < totalPages) { renderTable(page + 1); currentPage = page + 1; } };
        pagination.appendChild(nextLi);
    }

    // Search
    let lastSearchValue = searchInput.value;
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const searchTerm = this.value.toLowerCase();
            filteredRows = rows.filter(row => row.textContent.toLowerCase().includes(searchTerm));
            currentPage = 1;
            renderTable(currentPage);
        }
    });
    searchInput.addEventListener('input', function() {
        if (lastSearchValue && this.value === '') {
            filteredRows = rows.slice();
            currentPage = 1;
            renderTable(currentPage);
        }
        lastSearchValue = this.value;
    });

    // Sort
    sortSelect.addEventListener('change', function() {
        const sortBy = this.value;
        filteredRows.sort((a, b) => {
            const aName = a.children[0].textContent;
            const bName = b.children[0].textContent;
            const aDate = new Date(a.children[7].textContent);
            const bDate = new Date(b.children[7].textContent);
            if (sortBy === 'newest') {
                return bDate - aDate;
            } else if (sortBy === 'oldest') {
                return aDate - bDate;
            } else if (sortBy === 'name') {
                return aName.localeCompare(bName);
            }
            return 0;
        });
        currentPage = 1;
        renderTable(currentPage);
    });

    // Initial render
    renderTable(currentPage);
})();

// Apply auto-capitalize to form inputs only
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.auto-capitalize').forEach(input => {
        autoCapitalizeInput(input);
    });
});