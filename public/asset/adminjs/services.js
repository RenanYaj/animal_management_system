// Function to capitalize first letter
function capitalizeFirstLetter(string) {
    if (!string) return string;
    return string.charAt(0).toUpperCase() + string.slice(1).toLowerCase();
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

// Function to show success modal
function showSuccessModal(message) {
    document.getElementById('successModalBody').textContent = message;
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
}

// Helper: show success alert below page title and auto-fade, then optional reload
function showSuccessBelowTitle(message, reloadAfter = true) {
    const mainContent = document.querySelector('.main-content') || document.body;
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success alert-dismissible fade show';
    successDiv.id = 'successAlert';
    successDiv.role = 'alert';
    successDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
    const titleEl = document.querySelector('.main-content .dashboard-title') || document.querySelector('.dashboard-title');
    if (titleEl && titleEl.parentNode) {
        titleEl.insertAdjacentElement('afterend', successDiv);
    } else if (mainContent.firstChild) {
        mainContent.insertBefore(successDiv, mainContent.firstChild.nextSibling);
    } else {
        mainContent.appendChild(successDiv);
    }
    setTimeout(function() {
        var alertInstance = bootstrap.Alert.getOrCreateInstance(successDiv);
        alertInstance.close();
        if (reloadAfter) {
            setTimeout(function(){ location.reload(); }, 300);
        }
    }, 2000);
}

// Function to handle animal type change for "Other" option
function handleAnimalTypeChange() {
    const animalTypeSelect = document.getElementById('animal_type');
    const otherTypeInput = document.getElementById('animal_type_other');
    
    if (animalTypeSelect && otherTypeInput) {
        console.log('Animal type changed to:', animalTypeSelect.value);
        
        // Show/hide other type input based on selection
        if (animalTypeSelect.value === 'Other') {
            otherTypeInput.style.display = 'block';
            otherTypeInput.required = true;
            console.log('Showing other type input field');
        } else {
            otherTypeInput.style.display = 'none';
            otherTypeInput.required = false;
            otherTypeInput.value = '';
            console.log('Hiding other type input field');
        }
    }
}

// Function to reset the service form to its initial state
function resetServiceForm() {
    const form = document.getElementById('serviceForm');
    if (form) {
        form.reset();
    }
    
    // Clear hidden fields
    document.getElementById('serviceId').value = '';
    
    // Reset modal title
    document.getElementById('serviceModalLabel').textContent = 'Add New Service';
    
    // Reset original tracking variables
    originalServiceStatus = null;
    originalSupplies = null;
    previousStatusValue = null;
    
    // Reset supply checkboxes and quantities
    resetSupplySelection();
    
    // Clear error messages
    const suppliesError = document.getElementById('suppliesError');
    if (suppliesError) suppliesError.style.display = 'none';
    
    // Reset status select listener
    const statusSelect = document.getElementById('serviceStatus');
    if (statusSelect && statusSelect.dataset.listenerAttached === '1') {
        statusSelect.removeEventListener('change', handleStatusChange);
        statusSelect.dataset.listenerAttached = '0';
    }
    
    // Reset animal type other input
    const otherTypeInput = document.getElementById('animal_type_other');
    if (otherTypeInput) {
        otherTypeInput.style.display = 'none';
        otherTypeInput.required = false;
        otherTypeInput.value = '';
    }
}

// Function to reset supply selection
function resetSupplySelection() {
    // Uncheck all supply checkboxes
    document.querySelectorAll('.supply-checkbox').forEach(checkbox => {
        checkbox.checked = false;
        checkbox.disabled = false;
    });
    
    // Hide all quantity inputs
    document.querySelectorAll('.supply-quantity-input').forEach(input => {
        input.style.display = 'none';
    });
    
    // Clear all quantity values
    document.querySelectorAll('.supply-quantity').forEach(input => {
        input.value = '';
        input.readOnly = false;
    });
    
    // Clear all help text
    document.querySelectorAll('.supply-help').forEach(help => {
        help.textContent = '';
        help.className = 'text-muted supply-help';
    });
}

// Function to handle status change for edit modal
function handleStatusChange() {
    const statusSelect = document.getElementById('serviceStatus');
    const isCompleted = String(statusSelect.value).toLowerCase() === 'completed';

    if (isCompleted) {
        // If changing to completed, ensure supplies are selected and quantities are filled
        if (!validateSupplySelection()) {
            alert('Please select at least one supply and enter valid quantities before setting status to Completed.');
            statusSelect.value = originalServiceStatus; // Revert status
            setSupplyFieldsLocked(String(originalServiceStatus).toLowerCase() === 'completed'); // Re-apply original lock state
            return;
        }
        setSupplyFieldsLocked(true);
    } else {
        // Only unlock if it was not originally completed
        if (String(originalServiceStatus).toLowerCase() !== 'completed') {
            setSupplyFieldsLocked(false);
        }
    }
    previousStatusValue = this.value;
}

// Function to handle supply checkbox change
function handleSupplyCheckboxChange(checkbox) {
    const supplyId = checkbox.value;
    const quantityInput = document.querySelector(`input[name="supply_quantities[${supplyId}]"]`);
    const quantityContainer = quantityInput.closest('.supply-quantity-input');
    const helpText = document.getElementById(`supplyHelp_${supplyId}`);
    
    if (checkbox.checked) {
        // Show quantity input
        quantityContainer.style.display = 'block';
        quantityInput.focus();
        // Update help text with available quantity
        updateSupplyHelpText(supplyId);
    } else {
        // Hide quantity input and clear value
        quantityContainer.style.display = 'none';
        quantityInput.value = '';
        helpText.textContent = '';
        helpText.className = 'text-muted supply-help';
    }
    
    // Clear error message
    const suppliesError = document.getElementById('suppliesError');
    if (suppliesError) suppliesError.style.display = 'none';
}

// Function to handle supply quantity input
function handleSupplyQuantityInput(input) {
    const supplyId = input.name.match(/\[(\d+)\]/)[1];
    updateSupplyHelpText(supplyId);
}

// Function to update supply help text
function updateSupplyHelpText(supplyId) {
    const checkbox = document.getElementById(`supply_${supplyId}`);
    const quantityInput = document.querySelector(`input[name="supply_quantities[${supplyId}]"]`);
    const helpText = document.getElementById(`supplyHelp_${supplyId}`);
    
    if (!checkbox || !quantityInput || !helpText) return;
    
    const availableQuantity = parseInt(checkbox.dataset.quantity);
    const unit = checkbox.dataset.unit;
    const requestedQuantity = parseInt(quantityInput.value) || 0;
    
    // Check if this is an edit operation by looking for serviceId
    const serviceId = document.getElementById('serviceId').value;
    const isEditMode = serviceId && serviceId !== '';
    
    if (!quantityInput.value) {
        helpText.textContent = `${availableQuantity} ${unit} available`;
        helpText.className = 'text-muted supply-help';
        quantityInput.setCustomValidity('');
    } else if (requestedQuantity > availableQuantity) {
        helpText.textContent = `Error: Only ${availableQuantity} ${unit} available`;
        helpText.className = 'text-danger supply-help';
        quantityInput.setCustomValidity(`Maximum available quantity is ${availableQuantity}`);
    } else {
        if (isEditMode) {
            // For edit mode, we need to calculate the correct remaining quantity
            // The availableQuantity shown is the current inventory (after this service's deduction)
            // When editing, we need to show what the inventory will be after the change
            const originalQuantity = originalSupplies && originalSupplies[supplyId] ? parseInt(originalSupplies[supplyId]) : 0;
            
            // Total available = current inventory + what this service currently has deducted
            const totalAvailableForThisSupply = availableQuantity + originalQuantity;
            
            // Remaining after change = total available - new requested quantity
            const remainingAfterChange = totalAvailableForThisSupply - requestedQuantity;
            
            helpText.textContent = `${remainingAfterChange} ${unit} will remain after this service`;
            helpText.className = 'text-success supply-help';
        } else {
            // For new service, simple calculation
            helpText.textContent = `${availableQuantity - requestedQuantity} ${unit} will remain after this service`;
            helpText.className = 'text-success supply-help';
        }
        quantityInput.setCustomValidity('');
    }
}

// Function to validate supply selection
function validateSupplySelection() {
    const checkedBoxes = document.querySelectorAll('.supply-checkbox:checked');
    if (checkedBoxes.length === 0) {
        return false;
    }
    
    for (let checkbox of checkedBoxes) {
        const supplyId = checkbox.value;
        const quantityInput = document.querySelector(`input[name="supply_quantities[${supplyId}]"]`);
        if (!quantityInput.value || parseInt(quantityInput.value) < 1) {
            return false;
        }
    }
    
    return true;
}

// Function to set supply fields locked state
function setSupplyFieldsLocked(locked) {
    const checkboxes = document.querySelectorAll('.supply-checkbox');
    const quantityInputs = document.querySelectorAll('.supply-quantity');
    
    checkboxes.forEach(checkbox => {
        checkbox.disabled = !!locked;
    });
    
    quantityInputs.forEach(input => {
        input.readOnly = !!locked;
    });
}

// Add/Edit Service Form Submission with confirmation
(function() {
    const formEl = document.getElementById('serviceForm');
    if (!formEl) return;
    formEl.addEventListener('submit', function(e) {
    e.preventDefault();
        
        // Handle animal type "Other" option before submission (validate only here)
        const animalTypeSelect = document.getElementById('animal_type');
        const otherTypeInput = document.getElementById('animal_type_other');
        
        if (animalTypeSelect && otherTypeInput && animalTypeSelect.value === 'Other') {
            console.log('Processing "Other" animal type option');
            if (!otherTypeInput.value.trim()) {
                alert('Please specify the animal type when selecting "Other".');
                otherTypeInput.focus();
                return;
            }
            // Do NOT set select value to a non-existent option; we'll override FormData on confirm
        }
        
        const serviceId = document.getElementById('serviceId').value;
        const confirmModalEl = document.getElementById(serviceId ? 'updateConfirmationModal' : 'addConfirmationModal');
        const confirmBtn = document.getElementById(serviceId ? 'confirmUpdateBtn' : 'confirmAddServiceBtn');
        const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);

        // Position confirm modal above service modal
        if (confirmModalEl.parentNode !== document.body) document.body.appendChild(confirmModalEl);
        const topZ = 1065;
        confirmModalEl.style.zIndex = topZ;
        confirmModal.show();
        setTimeout(() => {
            const backs = document.querySelectorAll('.modal-backdrop');
            if (backs.length) backs[backs.length - 1].style.zIndex = topZ - 5;
        }, 0);

        const onConfirm = () => {
            confirmBtn.removeEventListener('click', onConfirm);
            confirmModal.hide();
            
            // Validate supply selection before submitting
            if (!validateSupplySelection()) {
                const suppliesError = document.getElementById('suppliesError');
                if (suppliesError) suppliesError.style.display = 'block';
                return;
            }
            
            const formData = new FormData(formEl);

            // Override animal_type with custom value if 'Other' selected
            const sel = formEl.querySelector('#animal_type');
            const otherInput = formEl.querySelector('#animal_type_other');
            if (sel && otherInput && sel.value === 'Other') {
                const customType = otherInput.value.trim();
                formData.set('animal_type', customType);
                console.log('Submitting custom animal type:', customType);
            }

            // Process supply quantities - only include checked supplies with quantities
            const checkedBoxes = document.querySelectorAll('.supply-checkbox:checked');
            const supplyQuantities = {};
            checkedBoxes.forEach(checkbox => {
                const supplyId = checkbox.value;
                const quantityInput = document.querySelector(`input[name="supply_quantities[${supplyId}]"]`);
                if (quantityInput.value && parseInt(quantityInput.value) > 0) {
                    supplyQuantities[supplyId] = quantityInput.value;
                }
            });
            
            // Clear existing supply_quantities and add only the checked ones
            formData.delete('supply_quantities');
            Object.keys(supplyQuantities).forEach(supplyId => {
                formData.append(`supply_quantities[${supplyId}]`, supplyQuantities[supplyId]);
            });

            const url = serviceId ? `/admin/services/${serviceId}` : '/admin/services';
            if (serviceId) formData.append('_method', 'PUT');
            
            // If originally completed, do not allow supply changes from UI submission
            if (serviceId && String(originalServiceStatus).toLowerCase() === 'completed') {
                // For completed services, restore original supplies
                formData.delete('supply_quantities');
                if (originalSupplies) {
                    Object.keys(originalSupplies).forEach(supplyId => {
                        formData.append(`supply_quantities[${supplyId}]`, originalSupplies[supplyId]);
                    });
                }
            }
    fetch(url, {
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
                const servicesModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('serviceModal'));
                servicesModal.hide();
                // Clean up any backdrops
                document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
        if (data.success) {
                    showSuccessBelowTitle(`Service ${serviceId ? 'updated' : 'created'} successfully`);
        } else {
            showSuccessModal(data.message || `An error occurred while ${serviceId ? 'updating' : 'creating'} the service`);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (error.errors) {
            const errorMessages = Object.values(error.errors).flat();
            showSuccessModal('Validation Error:\n' + errorMessages.join('\n'));
        } else {
             showSuccessModal(error.message || `An unexpected error occurred while ${serviceId ? 'updating' : 'creating'} the service`);
        }
    });
        };

        confirmBtn.addEventListener('click', onConfirm, { once: true });
});
})();

// Delete Service
function deleteService(id) {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
    // Ensure delete confirm stacks over any open modal
    const delEl = document.getElementById('deleteConfirmationModal');
    if (delEl.parentNode !== document.body) document.body.appendChild(delEl);
    delEl.style.zIndex = 1065;
    deleteModal.show();
    setTimeout(() => {
        const backs = document.querySelectorAll('.modal-backdrop');
        if (backs.length) backs[backs.length - 1].style.zIndex = 1060;
    }, 0);

    document.getElementById('confirmDeleteBtn').onclick = function() {
        fetch(`/admin/services/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            deleteModal.hide();
            if (data.success) {
                showSuccessBelowTitle('Service deleted successfully');
            } else {
                showSuccessModal(data.message || 'An error occurred while deleting the service');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            deleteModal.hide();
            showSuccessModal('An error occurred while deleting the service');
        });
    };
}

// View Service Details
function viewService(id) {
    fetch(`/admin/services/${id}`)
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(service => {
            // Populate basic service details
            document.getElementById('viewServiceName').textContent = service.service_name;
            document.getElementById('viewServiceDate').textContent = new Date(service.date_provided).toLocaleDateString();
            document.getElementById('viewBarangay').textContent = service.barangay;
            document.getElementById('viewProvider').textContent = service.service_provider;
            document.getElementById('viewTotalAnimals').textContent = service.total_animals || 'N/A';
            document.getElementById('viewAnimalTypes').textContent = service.animal_type || 'N/A';
            document.getElementById('viewStatus').textContent = service.status;
            document.getElementById('viewDescription').textContent = service.description || 'No description provided';

            // Populate supplies list
            const suppliesList = document.getElementById('viewSuppliesList');
            if (service.supplies && service.supplies.length > 0) {
                let suppliesHtml = '<div class="list-group">';
                service.supplies.forEach(supply => {
                    suppliesHtml += `
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${supply.name}</strong>
                                <br><small class="text-muted">Unit: ${supply.unit}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">${supply.pivot.quantity_used}</span>
                        </div>
                    `;
                });
                suppliesHtml += '</div>';
                suppliesList.innerHTML = suppliesHtml;
            } else {
                suppliesList.innerHTML = '<p class="text-muted">No supplies used in this service.</p>';
            }

            const modal = new bootstrap.Modal(document.getElementById('viewServiceModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error fetching service details:', error);
            showSuccessModal('Error loading service details');
        });
}

// Search and Sort Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Modal autofill/fake filler protection
    var serviceModalEl = document.getElementById('serviceModal');
    var searchField = document.querySelector('input[name="search"]');
    var sortField = document.getElementById('sortSelect');
    var statusField = document.getElementById('statusSelect');
    var filterFields = [searchField, sortField, statusField];
    if (serviceModalEl) {
        serviceModalEl.addEventListener('show.bs.modal', function() {
            filterFields.forEach(function(field) {
                if (field) field.disabled = true;
    });
});
        serviceModalEl.addEventListener('hidden.bs.modal', function() {
            filterFields.forEach(function(field) {
                if (field) field.disabled = false;
            });
            // Reset form when modal is hidden
            resetServiceForm();
        });
}

    // Add event listener for animal type change
    const animalTypeSelect = document.getElementById('animal_type');
    if (animalTypeSelect) {
        animalTypeSelect.addEventListener('change', handleAnimalTypeChange);
    }

    // Add event listeners for supply checkboxes
    document.querySelectorAll('.supply-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            handleSupplyCheckboxChange(this);
        });
    });

    // Add event listeners for supply quantity inputs
    document.querySelectorAll('.supply-quantity').forEach(input => {
        input.addEventListener('input', function() {
            handleSupplyQuantityInput(this);
        });
    });

    // Only auto-submit when search is cleared
    if (searchField) {
        let lastValue = searchField.value;
        searchField.addEventListener('input', function(e) {
            if (lastValue && this.value === '') {
                document.getElementById('filterForm').submit();
}
            lastValue = this.value;
        });
        // Prevent form submit on every keystroke except Enter
        searchField.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                // Allow form submit on Enter
                return true;
            }
            // Otherwise, do nothing (no live search)
        });
        }
});

// Track original state while editing a service
let originalServiceStatus = null;
let originalSupplies = null;
let previousStatusValue = null;

function setupStatusLocking(originallyCompleted) {
    const statusSelect = document.getElementById('serviceStatus');
    if (!statusSelect) return;
    if (statusSelect.dataset.listenerAttached === '1') return;
    previousStatusValue = statusSelect.value;
    statusSelect.addEventListener('change', handleStatusChange);
    statusSelect.dataset.listenerAttached = '1';
}

function openAddServiceModal() {
    console.log('openAddServiceModal called');
    // Reset form before opening
    resetServiceForm();
    
    // Ensure animal type other input is hidden for new service
    const otherTypeInput = document.getElementById('animal_type_other');
    if (otherTypeInput) {
        otherTypeInput.style.display = 'none';
        otherTypeInput.required = false;
        otherTypeInput.value = '';
    }
    
    const serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
    serviceModal.show();
}

function editService(id) {
    fetch(`/admin/services/${id}`)
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(service => {
            document.getElementById('serviceId').value = service.id;
            document.getElementById('serviceName').value = service.service_name;
            // Format the date to YYYY-MM-DD for the date input
            const serviceDate = new Date(service.date_provided);
            const formattedDate = serviceDate.getFullYear() + '-' + 
                                String(serviceDate.getMonth() + 1).padStart(2, '0') + '-' + 
                                String(serviceDate.getDate()).padStart(2, '0');
            document.getElementById('serviceDate').value = formattedDate;
            document.getElementById('barangay').value = service.barangay;
            document.getElementById('serviceProvider').value = service.service_provider;
            document.getElementById('total_animals').value = service.total_animals;
            document.getElementById('serviceStatus').value = service.status;
            document.getElementById('serviceDescription').value = service.description || '';

            // Set the animal type
            const animalTypeSelect = document.getElementById('animal_type');
            const otherTypeInput = document.getElementById('animal_type_other');
            if (service.animal_type) {
                console.log('Setting animal type for edit:', service.animal_type);
                // Check if the animal type is in the predefined list
                const predefinedTypes = Array.from(animalTypeSelect.options).map(option => option.value);
                if (predefinedTypes.includes(service.animal_type)) {
                animalTypeSelect.value = service.animal_type;
                    console.log('Using predefined animal type:', service.animal_type);
                    // Hide other type input if it's a predefined type
                    if (otherTypeInput) {
                        otherTypeInput.style.display = 'none';
                        otherTypeInput.required = false;
                        otherTypeInput.value = '';
                    }
                } else {
                    // If it's a custom type, set to "Other" and show the input
                    animalTypeSelect.value = 'Other';
                    console.log('Using custom animal type, setting to "Other":', service.animal_type);
                    if (otherTypeInput) {
                        otherTypeInput.style.display = 'block';
                        otherTypeInput.required = true;
                        otherTypeInput.value = service.animal_type;
                    }
                }
            } else {
                 animalTypeSelect.value = '';
                 console.log('No animal type set');
                 if (otherTypeInput) {
                     otherTypeInput.style.display = 'none';
                     otherTypeInput.required = false;
                     otherTypeInput.value = '';
                 }
            }
            // Trigger change event to update total animals field
            const event = new Event('change');
            animalTypeSelect.dispatchEvent(event);

            // Set the supplies and quantities
            if (service.supplies && service.supplies.length > 0) {
                // Reset first
                resetSupplySelection();
                
                // Set original supplies for tracking
                originalSupplies = {};
                
                service.supplies.forEach(supply => {
                    const checkbox = document.getElementById(`supply_${supply.id}`);
                    const quantityInput = document.querySelector(`input[name="supply_quantities[${supply.id}]"]`);
                    const quantityContainer = quantityInput.closest('.supply-quantity-input');
                    
                    if (checkbox && quantityInput) {
                        checkbox.checked = true;
                        quantityInput.value = supply.pivot.quantity_used;
                        quantityContainer.style.display = 'block';
                        
                        // Store original for tracking
                        originalSupplies[supply.id] = supply.pivot.quantity_used;
                        
                        // Update the checkbox data-quantity to show current available (after deduction)
                        // This is the key fix - use the current inventory quantity, not the original
                        checkbox.dataset.quantity = supply.available_quantity || supply.quantity;
                        
                        // Update help text
                        updateSupplyHelpText(supply.id);
                    }
                });
            } else {
                // Legacy support for single supply
                if (service.supply_id) {
                    resetSupplySelection();
                    const checkbox = document.getElementById(`supply_${service.supply_id}`);
                    const quantityInput = document.querySelector(`input[name="supply_quantities[${service.supply_id}]"]`);
                    const quantityContainer = quantityInput.closest('.supply-quantity-input');
                    
                    if (checkbox && quantityInput) {
                        checkbox.checked = true;
                        quantityInput.value = service.supply_quantity || 1;
                        quantityContainer.style.display = 'block';
                        
                        // Update the checkbox data-quantity to show current available (after deduction)
                        checkbox.dataset.quantity = service.available_supply_quantity || service.supply_quantity;
                        
                        originalSupplies = {[service.supply_id]: service.supply_quantity || 1};
                        updateSupplyHelpText(service.supply_id);
                    }
                } else {
                    resetSupplySelection();
                    originalSupplies = {};
                }
            }

            document.getElementById('serviceModalLabel').textContent = 'Edit Service';
            const modal = new bootstrap.Modal(document.getElementById('serviceModal'));
            modal.show();

            // Save originals for submission guard
            originalServiceStatus = service.status;

            // Lock supply fields only if originally completed
            const originallyCompleted = String(service.status).toLowerCase() === 'completed';
            setSupplyFieldsLocked(originallyCompleted);

            // Setup status listener to enforce lock/require rules
            setupStatusLocking(originallyCompleted);
        })
        .catch(error => {
            console.error('Error fetching service for edit:', error);
            if (error.message) {
                showSuccessModal('Error loading service for editing: ' + error.message);
            } else {
                showSuccessModal('An error occurred while fetching service details for editing.');
            }
        });
}

