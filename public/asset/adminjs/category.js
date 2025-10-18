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

// Add Category Form Submission
document.getElementById('addCategoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const categoryName = formData.get('category_name');
    const description = formData.get('description');
    formData.set('category_name', categoryName);
    formData.set('description', description);
    const errorDiv = document.getElementById('addCategoryError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';

    fetch('/admin/category', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
            showSuccessBelowTitle('Category added successfully!', true);
        } else {
            // Show error if duplicate
            if (data.message && data.message.toLowerCase().includes('already')) {
                errorDiv.textContent = "This category is already on the list.";
                errorDiv.style.display = 'block';
            } else {
                errorDiv.textContent = data.message || 'An error occurred while creating the category';
                errorDiv.style.display = 'block';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorDiv.textContent = 'An error occurred while creating the category';
        errorDiv.style.display = 'block';
    });
});

// Clear error message when typing a new name or closing modal
document.getElementById('categoryName').addEventListener('input', function() {
    const errorDiv = document.getElementById('addCategoryError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});
document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function() {
    const errorDiv = document.getElementById('addCategoryError');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
});

// Edit Category Form Submission
document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const categoryName = formData.get('category_name');
    const description = formData.get('description');
    formData.set('category_name', categoryName);
    formData.set('description', description);
    const categoryId = formData.get('category_id');

    const updateModal = new bootstrap.Modal(document.getElementById('updateConfirmationModal'));
    updateModal.show();

    document.getElementById('confirmUpdateBtn').onclick = function() {
        fetch(`/admin/category/${categoryId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-HTTP-Method-Override': 'PUT'
            }
        })
        .then(response => response.json())
        .then(data => {
            updateModal.hide();
            bootstrap.Modal.getInstance(document.getElementById('editCategoryModal')).hide();
            if (data.status === 'success') {
                showSuccessBelowTitle('Category updated successfully!', true);
            } else {
                // showSuccessModal(data.message || 'An error occurred while updating the category');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateModal.hide();
            // showSuccessModal('An error occurred while updating the category');
        });
    };
});

// Delete Category
function deleteCategory(categoryId) {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
    deleteModal.show();

    document.getElementById('confirmDeleteBtn').onclick = function() {
        fetch(`/admin/category/${categoryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteModal.hide();
            if (data.status === 'success') {
                showSuccessBelowTitle('Category deleted successfully!', true);
            } else {
                // showSuccessModal(data.message || 'An error occurred while deleting the category');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            deleteModal.hide();
            // showSuccessModal('An error occurred while deleting the category');
        });
    };
}

// PAGINATION, SEARCH, SORT LOGIC FOR CATEGORY TABLE
(function() {
    const rows = Array.from(document.querySelectorAll('#categoryTableBody tr'));
    let filteredRows = rows.slice();
    let currentPage = 1;
    const rowsPerPage = 10;
    const tbody = document.getElementById('categoryTableBody');
    const pagination = document.getElementById('categoryPagination');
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
            const aDate = new Date(a.children[3].textContent);
            const bDate = new Date(b.children[3].textContent);
            const aId = parseInt(a.children[0].textContent);
            const bId = parseInt(b.children[0].textContent);
            if (sortBy === 'newest') {
                if (bDate - aDate !== 0) return bDate - aDate;
                return bId - aId;
            } else if (sortBy === 'oldest') {
                if (aDate - bDate !== 0) return aDate - bDate;
                return aId - bId;
            } else if (sortBy === 'name') {
                const aValue = a.children[1].textContent;
                const bValue = b.children[1].textContent;
                return aValue.localeCompare(bValue);
            }
                return 0;
        });
        currentPage = 1;
        renderTable(currentPage);
    });

    // Initial render
    renderTable(currentPage);
})();

// Modal Functions
function openAddModal() {
    var modal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
    modal.show();
}

function openEditModal(id, name, description) {
    document.getElementById('editCategoryId').value = id;
    document.getElementById('editCategoryName').value = name;
    document.getElementById('editCategoryDescription').value = description;
    var modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    modal.show();
} 