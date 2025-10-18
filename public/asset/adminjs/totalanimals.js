
        // Global variables for modals
        let editModal;
        let currentAnimalId = null;

        // Birthdate functionality removed

        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            editModal = new bootstrap.Modal(document.getElementById('editAnimalModal'));

            // Handle animal type change
            document.getElementById('edit_type').addEventListener('change', function() {
                const otherTypeInput = document.getElementById('edit_other_type');
                const vaccinationGroup = document.querySelector('.vaccination-status-group');
                const vaccinationDateGroup = document.querySelector('.vaccination-date-group');

                // Show/hide other type input
                otherTypeInput.style.display = this.value === 'other' ? 'block' : 'none';
                if (this.value !== 'other') {
                    otherTypeInput.value = '';
                }

                // Show/hide vaccination status for Dog and Cat
                if (vaccinationGroup) {
                    vaccinationGroup.style.display = (this.value === 'Dog' || this.value === 'Cat') ? 'block' : 'none';
                    if (this.value !== 'Dog' && this.value !== 'Cat') {
                        vaccinationGroup.querySelector('select').value = '';
                        vaccinationDateGroup.style.display = 'none';
                    }
                }
            });

            // Handle vaccination status change
            document.getElementById('edit_vaccination_status').addEventListener('change', function() {
                const vaccinationDateGroup = document.querySelector('.vaccination-date-group');
                if (this.value === 'Vaccinated') {
                    vaccinationDateGroup.style.display = 'block';
                    document.getElementById('edit_vaccination_date').required = true;
                } else {
                    vaccinationDateGroup.style.display = 'none';
                    document.getElementById('edit_vaccination_date').value = '';
                    document.getElementById('edit_vaccination_date').required = false;
                }
            });

            // Handle save changes button
            document.getElementById('saveAnimalChangesBtn').addEventListener('click', function() {
                const form = document.getElementById('editAnimalForm');
                const formData = new FormData(form);
                
                
                // Add CSRF token and method
                formData.append('_token', csrfToken);
                formData.append('_method', 'PUT');
                
                // Disable button and show loading
                const saveBtn = this;
                const originalText = saveBtn.innerHTML;
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                
                fetch(`/admin/animals/${currentAnimalId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        editModal.hide();
                        alert('Animal information updated successfully!');
                        window.location.reload();
                    } else {
                        throw new Error(data.message || 'Unknown error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating animal: ' + error.message);
                })
                .finally(() => {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                });
            });

        });

        function editAnimal(id) {
            currentAnimalId = id;
            console.log('Editing animal:', id);
            
            fetch(`/admin/animals/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.animal) {
                        const animal = data.animal;
                        console.log('Animal data received:', animal);
                        
                        // Fill animal information
                        document.getElementById('edit_animal_id').value = animal.id;
                        document.getElementById('edit_name').value = animal.name || '';
                        document.getElementById('edit_type').value = animal.type;
                        document.getElementById('edit_breed').value = animal.breed || '';
                        
                        document.getElementById('edit_age').value = animal.age || '';
                        
                        document.getElementById('edit_gender').value = animal.gender || '';
                        document.getElementById('edit_quantity').value = animal.quantity || '';
                        document.getElementById('edit_vaccination_status').value = animal.vaccination_status || '';
                        document.getElementById('edit_vaccination_date').value = animal.vaccination_date || '';
                        // Birthdate field removed
                        document.getElementById('edit_other_type').value = animal.other_type || '';
                        
                        // Fill barangay information
                        if (animal.survey && animal.survey.barangayInfo) {
                            document.getElementById('edit_barangay_name').value = animal.survey.barangayInfo.barangay_name || '';
                            document.getElementById('edit_zipcode').value = animal.survey.barangayInfo.zipcode || '';
                            document.getElementById('edit_city').value = animal.survey.barangayInfo.city || '';
                            document.getElementById('edit_province').value = animal.survey.barangayInfo.province || '';
                        }
                        
                        // Fill owner information
                        if (animal.survey && animal.survey.ownerInfo) {
                            document.getElementById('edit_firstname').value = animal.survey.ownerInfo.firstname || '';
                            document.getElementById('edit_middlename').value = animal.survey.ownerInfo.middlename || '';
                            document.getElementById('edit_lastname').value = animal.survey.ownerInfo.lastname || '';
                            document.getElementById('edit_suffix').value = animal.survey.ownerInfo.suffix || '';
                            document.getElementById('edit_contact_number').value = animal.survey.ownerInfo.contact_number || '';
                        }
                        
                        // Fill household information
                        if (animal.survey && animal.survey.householdInfo) {
                            document.getElementById('edit_household_number').value = animal.survey.householdInfo.household_number || '';
                            document.getElementById('edit_household_type').value = animal.survey.householdInfo.household_type || '';
                            document.getElementById('edit_purok').value = animal.survey.householdInfo.purok || '';
                            document.getElementById('edit_survey_date').value = animal.survey.householdInfo.survey_date || '';
                        }
                        
                        // Trigger change events to show/hide appropriate fields
                        document.getElementById('edit_type').dispatchEvent(new Event('change'));
                        document.getElementById('edit_vaccination_status').dispatchEvent(new Event('change'));
                        
                        // Show the modal
                        editModal.show();
                    } else {
                        alert('Error loading animal data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading animal data: ' + error.message);
                });
        }

    
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const form = searchInput.closest('form');
        let lastValue = searchInput.value;
        searchInput.addEventListener('input', function() {
            if (lastValue && this.value === '') {
                form.submit();
            }
            lastValue = this.value;
        });
    });
    
