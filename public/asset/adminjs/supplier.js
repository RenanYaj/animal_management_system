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

// Apply auto-capitalize to all inputs with the class
document.querySelectorAll('.auto-capitalize').forEach(input => {
    autoCapitalizeInput(input);
});

// Add Supplier Form Submission
document.getElementById('addSupplierForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const phone = document.getElementById('phone').value;
    const errorDiv = document.getElementById('addSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
    
    if (phone.length !== 11) {
        errorDiv.textContent = 'Phone number must be exactly 11 digits';
        errorDiv.style.display = 'block';
        return;
    }

    const formData = new FormData(this);

    fetch('/admin/supplier', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            bootstrap.Modal.getInstance(document.getElementById('addSupplierModal')).hide();
            showSuccessBelowTitle('Supplier added successfully!', true);
        } else {
            // Show error if duplicate
            if (data.message && data.message.toLowerCase().includes('already')) {
                errorDiv.textContent = "This supplier is already on the list.";
                errorDiv.style.display = 'block';
            } else {
                errorDiv.textContent = data.message || 'An error occurred while creating the supplier';
                errorDiv.style.display = 'block';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorDiv.textContent = 'This supplier is already on the list.';
        errorDiv.style.display = 'block';
    });
});

// Clear error message when typing a new name or closing modal
document.getElementById('supplierName').addEventListener('input', function() {
    const errorDiv = document.getElementById('addSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});
document.getElementById('addSupplierModal').addEventListener('hidden.bs.modal', function() {
    const errorDiv = document.getElementById('addSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});

// Edit Supplier Form Submission
document.getElementById('editSupplierForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const phone = document.getElementById('editPhone').value;
    const errorDiv = document.getElementById('editSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
    
    if (phone.length !== 11) {
        errorDiv.textContent = 'Phone number must be exactly 11 digits';
        errorDiv.style.display = 'block';
        return;
    }

    const updateModal = new bootstrap.Modal(document.getElementById('updateConfirmationModal'));
    updateModal.show();

    document.getElementById('confirmUpdateBtn').onclick = function() {
        const formData = new FormData();
        formData.append('company_name', document.getElementById('editSupplierName').value);
        formData.append('contact_person', document.getElementById('editContactPerson').value);
        formData.append('phone', phone);
        formData.append('email', document.getElementById('editEmail').value);
        formData.append('address', document.getElementById('editAddress').value);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('_method', 'PUT');

        const supplierId = document.getElementById('editSupplierId').value;

        fetch(`/admin/supplier/${supplierId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            updateModal.hide();
            if (data.status === 'success') {
                bootstrap.Modal.getInstance(document.getElementById('editSupplierModal')).hide();
                showSuccessBelowTitle('Supplier updated successfully!', true);
            } else {
                // Show error if duplicate
                if (data.message && data.message.toLowerCase().includes('already')) {
                    errorDiv.textContent = "This supplier is already on the list.";
                    errorDiv.style.display = 'block';
                } else {
                    errorDiv.textContent = data.message || 'An error occurred while updating the supplier';
                    errorDiv.style.display = 'block';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateModal.hide();
            errorDiv.textContent = 'This supplier is already on the list.';
            errorDiv.style.display = 'block';
        });
    };
});

// Clear error message when typing a new name or closing modal
document.getElementById('editSupplierName').addEventListener('input', function() {
    const errorDiv = document.getElementById('editSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});
document.getElementById('editSupplierModal').addEventListener('hidden.bs.modal', function() {
    const errorDiv = document.getElementById('editSupplierError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});

// Delete Supplier
function deleteSupplier(supplierId) {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
    deleteModal.show();

    document.getElementById('confirmDeleteBtn').onclick = function() {
        fetch(`/admin/supplier/${supplierId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteModal.hide();
            if (data.status === 'success') {
                showSuccessBelowTitle('Supplier deleted successfully!', true);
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
    var modal = new bootstrap.Modal(document.getElementById('addSupplierModal'));
    modal.show();
}

function openEditModal(id, name, contactPerson, phone, email, address) {
    document.getElementById('editSupplierId').value = id;
    document.getElementById('editSupplierName').value = name;
    document.getElementById('editContactPerson').value = contactPerson;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editEmail').value = email;
    document.getElementById('editAddress').value = address;
    var modal = new bootstrap.Modal(document.getElementById('editSupplierModal'));
    modal.show();
}



// PAGINATION, SEARCH, SORT LOGIC FOR SUPPLIER TABLE
(function() {
    const rows = Array.from(document.querySelectorAll('#supplierTableBody tr'));
    let filteredRows = rows.slice();
    let currentPage = 1;
    const rowsPerPage = 10;
    const tbody = document.getElementById('supplierTableBody');
    const pagination = document.getElementById('supplierPagination');
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');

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
            const aDate = new Date(a.children[5].textContent);
            const bDate = new Date(b.children[5].textContent);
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