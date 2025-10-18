document.addEventListener('DOMContentLoaded', function() {
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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

    // Function to show error modal
    function showErrorModal(message) {
        document.getElementById('errorModalBody').textContent = message;
        const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
        errorModal.show();
    }

    // Password toggle for Add User form
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');
    if (togglePassword && passwordInput && togglePasswordIcon) {
        togglePassword.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePasswordIcon.classList.remove('fa-eye');
                togglePasswordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                togglePasswordIcon.classList.remove('fa-eye-slash');
                togglePasswordIcon.classList.add('fa-eye');
            }
        });
    }

    // Edit password toggle for Edit User modal
    const editPasswordInput = document.getElementById('edit_password');
    const toggleEditPassword = document.getElementById('toggleEditPassword');
    const toggleEditPasswordIcon = document.getElementById('toggleEditPasswordIcon');
    if (toggleEditPassword && editPasswordInput && toggleEditPasswordIcon) {
        toggleEditPassword.addEventListener('click', function() {
            if (editPasswordInput.type === 'password') {
                editPasswordInput.type = 'text';
                toggleEditPasswordIcon.classList.remove('fa-eye');
                toggleEditPasswordIcon.classList.add('fa-eye-slash');
            } else {
                editPasswordInput.type = 'password';
                toggleEditPasswordIcon.classList.remove('fa-eye-slash');
                toggleEditPasswordIcon.classList.add('fa-eye');
            }
        });
    }

    // Phone number input restriction
    const phoneInput = document.getElementById('phone');
    const editPhoneInput = document.getElementById('edit_phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
        });
    }
    if (editPhoneInput) {
        editPhoneInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
        });
    }

    // Add User Form Submission
    const addUserForm = document.getElementById('addUserForm');
    if (addUserForm) {
        // Intercept submit to show confirmation modal first
        addUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const confirmModalEl = document.getElementById('addConfirmModal');
            const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
            const addUserModalEl = document.getElementById('addUserModal');
            const addUserModal = bootstrap.Modal.getOrCreateInstance(addUserModalEl);
            let confirmed = false;

            // Move confirm modal to end of body to ensure top stacking and show it smoothly above Add modal
            if (confirmModalEl.parentNode !== document.body) {
                document.body.appendChild(confirmModalEl);
            }
            const topZ = 1065;
            confirmModalEl.style.zIndex = topZ;
            confirmModal.show();
            // Adjust newest backdrop z-index on next tick to avoid behind flicker
            setTimeout(() => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length) {
                    const lastBackdrop = backdrops[backdrops.length - 1];
                    lastBackdrop.style.zIndex = topZ - 5;
                }
            }, 0);

            // If confirm modal is closed without confirming, keep Add User modal open (noop)
            const onConfirmHidden = () => {
                confirmModalEl.removeEventListener('hidden.bs.modal', onConfirmHidden);
                if (!confirmed) {
                    // Do nothing; Add User modal remains open behind
                }
            };
            confirmModalEl.addEventListener('hidden.bs.modal', onConfirmHidden);

            // One-time handler for confirm button
            const confirmBtn = document.getElementById('confirmAddUserBtn');
            const onConfirm = () => {
                confirmBtn.removeEventListener('click', onConfirm);
                confirmed = true;
                confirmModal.hide();
                // proceed with actual submission
            const formData = new FormData(form);
            
            // Debug: Log form data
            console.log('Form data being submitted:');
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(key + ':', value.name, 'Size:', value.size, 'Type:', value.type);
                } else {
                    console.log(key + ':', value);
                }
            }

            // Clear previous validation errors
            document.querySelectorAll('#addUserForm .form-control').forEach(input => {
                input.classList.remove('is-invalid');
            });
            document.querySelectorAll('#addUserForm .invalid-feedback').forEach(feedback => {
                feedback.textContent = '';
            });

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        err.status = response.status;
                        return Promise.reject(err);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Hide Add User modal smoothly, clear form, then show success and auto-fade
                    const addUserModalInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById('addUserModal'));
                    addUserModalInstance.hide();
                    // Remove any lingering backdrops to prevent stacking issues
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(b => b.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    form.reset();
                    showSuccessBelowTitle('User created successfully!');
                } else {
                    showErrorModal(data.message || 'An error occurred while adding the user');
                }
            })
            .catch(error => {
                console.error('Error during add user:', error);
                console.error('Error details:', {
                    status: error.status,
                    message: error.message,
                    errors: error.errors
                });
                if (error.status === 422 && error.errors) {
                    Object.keys(error.errors).forEach(field => {
                        const input = document.getElementById(field);
                        const feedback = input.nextElementSibling;
                        if (input && feedback) {
                            input.classList.add('is-invalid');
                            feedback.textContent = error.errors[field][0];
                        }
                    });
                } else {
                    showErrorModal(error.message || 'An unexpected error occurred while adding the user');
                }
            });
            };
            // Ensure single binding
            confirmBtn.removeEventListener('click', onConfirm);
            confirmBtn.addEventListener('click', onConfirm, { once: true });
        });
    }

    // Make editUser function globally available
    window.editUser = function(userId, userDataStr) {
        try {
            const userData = JSON.parse(userDataStr);
            console.log('Parsed user data for edit:', userData);
            const form = document.getElementById('editUserForm');
            document.getElementById('editUserId').value = userId;

            // Populate form fields
            document.getElementById('edit_email').value = userData.email || '';
            document.getElementById('edit_first_name').value = userData.first_name || '';
            document.getElementById('edit_middle_initial').value = userData.middle_initial || '';
            document.getElementById('edit_last_name').value = userData.last_name || '';
            document.getElementById('edit_phone').value = userData.phone || '';
            document.getElementById('edit_address').value = userData.address || '';
            
            // Handle profile picture display
            const currentProfilePictureContainer = document.getElementById('current_profile_picture_container');
            const currentProfilePicture = document.getElementById('current_profile_picture');
            const newProfilePicturePreview = document.getElementById('new_profile_picture_preview');
            const profilePictureInput = document.getElementById('edit_profile_picture');
            
            if (userData.profile_picture) {
                // Show current profile picture - construct proper URL
                const baseUrl = window.location.origin;
                const filename = userData.profile_picture.split('/').pop(); // Get just the filename
                currentProfilePicture.src = `${baseUrl}/storage/profile_pictures/${filename}`;
                currentProfilePictureContainer.style.display = 'block';
                
                // Add error handling for image loading
                currentProfilePicture.onerror = function() {
                    this.src = `${baseUrl}/images/profile.jpg`;
                    this.onerror = null; // Prevent infinite loop
                };
            } else {
                // Hide current profile picture section
                currentProfilePictureContainer.style.display = 'none';
            }
            
            // Hide new profile picture preview initially
            newProfilePicturePreview.style.display = 'none';
            
            // Clear file input
            profilePictureInput.value = '';
            
            // Add event listener for new profile picture selection
            profilePictureInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const newProfilePicturePreview = document.getElementById('new_profile_picture_preview');
                const newProfilePictureImg = document.getElementById('new_profile_picture_img');
                
                if (file) {
                    // Show preview of new image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        newProfilePictureImg.src = e.target.result;
                        newProfilePicturePreview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Hide preview if no file selected
                    newProfilePicturePreview.style.display = 'none';
                }
            });
            
            // Assigned barangay is no longer editable in Edit modal; guard if elements exist
            const editAssignedBarangayContainer = document.getElementById('edit_assigned_barangay_container');
            const editAssignedBarangaySelect = document.getElementById('edit_assigned_barangay');
            if (editAssignedBarangayContainer) editAssignedBarangayContainer.style.display = 'none';
            if (editAssignedBarangaySelect) {
                editAssignedBarangaySelect.required = false;
            }
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            modal.show();
            // Add event listener for modal hidden event
            document.getElementById('editUserModal').addEventListener('hidden.bs.modal', function () {
                // Remove the modal backdrop
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.remove();
                }
                // Remove the modal-open class from body
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                
                // Clear profile picture previews
                const currentProfilePictureContainer = document.getElementById('current_profile_picture_container');
                const newProfilePicturePreview = document.getElementById('new_profile_picture_preview');
                const profilePictureInput = document.getElementById('edit_profile_picture');
                
                if (currentProfilePictureContainer) currentProfilePictureContainer.style.display = 'none';
                if (newProfilePicturePreview) newProfilePicturePreview.style.display = 'none';
                if (profilePictureInput) profilePictureInput.value = '';
            });
        } catch (error) {
            console.error('Error parsing user data for edit modal:', error);
            showErrorModal('Error loading user data for editing.');
        }
    };

    // Save Edit Button handler
    const saveEditBtn = document.getElementById('saveEditBtn');
    if (saveEditBtn) {
        saveEditBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Show the confirmation modal
            const updateConfirmModal = new bootstrap.Modal(document.getElementById('updateConfirmModal'));
            updateConfirmModal.show();
        });
    }

    // Handle confirmation for update
    const confirmUpdateBtn = document.getElementById('confirmUpdateBtn');
    if (confirmUpdateBtn) {
        confirmUpdateBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Hide the confirmation modal
            const updateConfirmModal = bootstrap.Modal.getInstance(document.getElementById('updateConfirmModal'));
            updateConfirmModal.hide();
            // Now proceed with the update logic
            const form = document.getElementById('editUserForm');
            const userId = document.getElementById('editUserId').value;
            const formData = new FormData(form);
            // Clear previous validation errors
            document.querySelectorAll('#editUserModal .form-control').forEach(input => {
                input.classList.remove('is-invalid');
            });
            document.querySelectorAll('#editUserModal .invalid-feedback').forEach(feedback => {
                feedback.textContent = '';
            });
            fetch(`/admin/users/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { 
                        err.status = response.status;
                        return Promise.reject(err);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
                    modal.hide();
                    // Remove the modal backdrop
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    // Show success message and auto-fade, then reload
                    showSuccessBelowTitle('User updated successfully!');
                } else {
                    showErrorModal(data.message || 'An error occurred during update.');
                }
            })
            .catch(error => {
                console.error('Error during update:', error);
                if (error.status === 422 && error.errors) {
                    Object.keys(error.errors).forEach(field => {
                        const inputId = 'edit_' + field;
                        const input = document.getElementById(inputId);
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = input.nextElementSibling;
                            if (feedback) {
                                feedback.textContent = error.errors[field][0];
                            }
                        }
                    });
                } else {
                    showErrorModal(error.message || 'An unexpected error occurred.');
                }
            });
        });
    }

    // Make confirmDelete function globally available
    window.confirmDelete = function(userId, userName) {
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('confirmDeleteBtn').setAttribute('data-user-id', userId);
        modal.show();
    };

    // Confirm Delete Button handler
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const userId = this.getAttribute('data-user-id');
            if (!userId) {
                console.error('User ID not found for deletion.');
                showErrorModal('Error: User ID not found for deletion.');
                return;
            }
            const url = `/admin/users/${userId}`;
            console.log('Attempting to delete user at URL:', url, 'with method: DELETE');
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        err.status = response.status;
                        return Promise.reject(err);
                    }).catch(() => {
                        return Promise.reject({ message: `Server error: ${response.status} ${response.statusText}` });
                    });
                }
                return response.json();
            })
            .then(data => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
                modal.hide();
                if (data.status === 'success') {
                    // Show success message and auto-fade, then reload
                    showSuccessBelowTitle('User deleted successfully!');
                } else {
                    showErrorModal(data.message || 'An error occurred during deletion.');
                }
            })
            .catch(error => {
                console.error('Error during deletion:', error);
                showErrorModal(error.message || 'An unexpected error occurred.');
            });
        });
    }

    // Always clean up modal-backdrop and body styles when delete modal is hidden
    document.getElementById('deleteConfirmModal').addEventListener('hidden.bs.modal', function () {
        // Remove any lingering modal-backdrop
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(b => b.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });

    // Initialize Bootstrap modals
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        new bootstrap.Modal(modal);
    });

    // Role change handler for Add User form
    const roleSelect = document.getElementById('role');
    const assignedBarangayContainer = document.getElementById('assigned_barangay_container');
    const assignedBarangaySelect = document.getElementById('assigned_barangay');
    if (roleSelect && assignedBarangayContainer && assignedBarangaySelect) {
        roleSelect.addEventListener('change', function() {
            if (this.value === 'user') {
                assignedBarangayContainer.style.display = 'block';
                assignedBarangaySelect.required = true;
            } else {
                assignedBarangayContainer.style.display = 'none';
                assignedBarangaySelect.required = false;
                assignedBarangaySelect.value = '';
            }
        });
    }

    // Auto-format name and address fields for Add User form (only on blur)
    const capitalizeFirst = value => value ? value.charAt(0).toUpperCase() + value.slice(1) : '';
    const nameFields = [
        { id: 'first_name', max: null },
        { id: 'middle_initial', max: 1 },
        { id: 'last_name', max: null },
        { id: 'address', max: null }
    ];
    nameFields.forEach(field => {
        const el = document.getElementById(field.id);
        if (el) {
            el.addEventListener('blur', function() {
                let val = this.value.replace(/\s+/g, ' ').trim();
                if (field.max) val = val.slice(0, field.max);
                // Only capitalize first letter for first/middle/last name, not address
                if (field.id === 'address') {
                    this.value = val;
                } else {
                    this.value = capitalizeFirst(val);
                }
            });
        }
    });

    // Auto-format name and address fields for Edit User form (only on blur)
    const editNameFields = [
        { id: 'edit_first_name', max: null },
        { id: 'edit_middle_initial', max: 1 },
        { id: 'edit_last_name', max: null },
        { id: 'edit_address', max: null }
    ];
    editNameFields.forEach(field => {
        const el = document.getElementById(field.id);
        if (el) {
            el.addEventListener('blur', function() {
                let val = this.value.replace(/\s+/g, ' ').trim();
                if (field.max) val = val.slice(0, field.max);
                if (field.id === 'edit_address') {
                    this.value = val;
                } else {
                    this.value = capitalizeFirst(val);
                }
            });
        }
    });

    const searchInput = document.querySelector('input[name="search"]');
    const searchForm = searchInput ? searchInput.closest('form') : null;
    let lastValue = searchInput ? searchInput.value : '';
    if (searchInput && searchForm) {
        searchInput.addEventListener('input', function() {
            if (lastValue && this.value === '') {
                searchForm.submit();
            }
            lastValue = this.value;
        });
    }
});