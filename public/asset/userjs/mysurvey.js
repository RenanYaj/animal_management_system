// Make these functions global for use in addAnimalField
function calculateAgeFromBirthdate(birthdate) {
    if (!birthdate) return {number: '', unit: 'years'};
    const [year, month] = birthdate.split('-').map(Number);
    const birth = new Date(year, month - 1);
    const now = new Date();
    let diff = now - birth;
    if (diff < 0) return {number: '', unit: 'years'};
    const weeks = Math.floor(diff / (1000 * 60 * 60 * 24 * 7));
    const months = (now.getFullYear() - year) * 12 + (now.getMonth() - (month - 1));
    if (weeks < 8) return {number: weeks, unit: 'weeks'};
    if (months < 12) return {number: months, unit: 'months'};
    const years = Math.floor(months / 12);
    return {number: years, unit: 'years'};
}

function attachBirthdateListenerEdit(entry) {
    const birthdateInput = entry.querySelector('.animal-birthdate');
    const ageNumberInput = entry.querySelector('.animal-age-number');
    const ageUnitSelect = entry.querySelector('.animal-age-unit');
    if (birthdateInput && ageNumberInput && ageUnitSelect) {
        birthdateInput.addEventListener('change', function() {
            if (!birthdateInput.value) {
                ageNumberInput.value = '';
                ageUnitSelect.value = '';
                return;
            }
            const age = calculateAgeFromBirthdate(birthdateInput.value);
            ageNumberInput.value = age.number;
            ageUnitSelect.value = age.unit;
        });
    }
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this survey? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/user/my-surveys/${id}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

// Function to add animal field
function addAnimalField(animal = null) {
    const container = document.getElementById('edit_animals_container');
    const animalDiv = document.createElement('div');
    animalDiv.className = 'animal-entry mb-3 p-3 border rounded';
    
    let birthdateValue = '';
    if (animal && animal.birthdate) {
        if (/^\d{4}-\d{2}$/.test(animal.birthdate)) {
            birthdateValue = animal.birthdate;
        } else if (/^\d{4}-\d{2}-\d{2}$/.test(animal.birthdate)) {
            birthdateValue = animal.birthdate.substring(0,7);
        }
    }
    
    animalDiv.innerHTML = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Name <span class="text-muted">(optional)</span></label>
                <input type="text" class="form-control" name="animals[${container.children.length}][name]" value="${animal && animal.name ? animal.name : ''}" oninput="if(this.value.length > 0) this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select class="form-select animal-type" name="animals[${container.children.length}][type]" required>
                    <option value="">Select Type</option>
                    <option value="Dog" ${animal && animal.type === 'Dog' ? 'selected' : ''}>Dog</option>
                    <option value="Cat" ${animal && animal.type === 'Cat' ? 'selected' : ''}>Cat</option>
                    <option value="Buffalo" ${animal && animal.type === 'Buffalo' ? 'selected' : ''}>Buffalo</option>
                    <option value="Cattle" ${animal && animal.type === 'Cattle' ? 'selected' : ''}>Cattle</option>
                    <option value="Goat" ${animal && animal.type === 'Goat' ? 'selected' : ''}>Goat</option>
                    <option value="Horse" ${animal && animal.type === 'Horse' ? 'selected' : ''}>Horse</option>
                    <option value="Sheep" ${animal && animal.type === 'Sheep' ? 'selected' : ''}>Sheep</option>
                    <option value="Swine" ${animal && animal.type === 'Swine' ? 'selected' : ''}>Swine</option>
                    <option value="Chicken" ${animal && animal.type === 'Chicken' ? 'selected' : ''}>Chicken</option>
                    <option value="Duck" ${animal && animal.type === 'Duck' ? 'selected' : ''}>Duck</option>
                    <option value="Goose" ${animal && animal.type === 'Goose' ? 'selected' : ''}>Goose</option>
                    <option value="Turkey" ${animal && animal.type === 'Turkey' ? 'selected' : ''}>Turkey</option>
                    <option value="Quail" ${animal && animal.type === 'Quail' ? 'selected' : ''}>Quail</option>
                    <option value="other" ${animal && animal.type === 'other' ? 'selected' : ''}>Other</option>
                </select>
                <input type="text" class="form-control mt-2 other-type-input" name="animals[${container.children.length}][other_type]" 
                       placeholder="Specify other type" style="display: none;" value="${animal && animal.type === 'other' ? animal.other_type : ''}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Breed <span class="text-muted">(optional)</span></label>
                <input type="text" class="form-control" name="animals[${container.children.length}][breed]" value="${animal && animal.breed ? animal.breed : ''}" oninput="if(this.value.length > 0) this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
            </div>
            <div class="col-md-4 mb-3 d-flex flex-column align-items-center justify-content-center">
                <label class="form-label">Birthdate <span class="text-muted">(optional)</span></label>
                <input type="month" class="form-control animal-birthdate" name="animals[${container.children.length}][birthdate]" value="${birthdateValue}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Age <span class="text-muted">(optional)</span></label>
                <div class="input-group">
                    <input type="number" class="form-control animal-age-number" name="animals[${container.children.length}][age_number]" value="${animal && animal.age && animal.age.match(/^\d+/) ? animal.age.match(/^\d+/)[0] : ''}">
                    <select class="form-select animal-age-unit" name="animals[${container.children.length}][age_unit]">
                        <option value="" ${(animal && (!animal.age || animal.age === '')) ? 'selected' : ''}></option>
                        <option value="weeks" ${(animal && animal.age && /weeks$/.test(animal.age)) ? 'selected' : ''}>Weeks</option>
                        <option value="months" ${(animal && animal.age && /months$/.test(animal.age)) ? 'selected' : ''}>Months</option>
                        <option value="years" ${(animal && animal.age && /years$/.test(animal.age)) ? 'selected' : ''}>Years</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                        <label class="form-label">Gender <span class="text-muted">(optional)</span></label>
                        <select class="form-select" name="animals[${container.children.length}][gender]">
                    <option value="">Select Gender</option>
                    <option value="Male" ${animal && animal.gender === 'Male' ? 'selected' : ''}>Male</option>
                    <option value="Female" ${animal && animal.gender === 'Female' ? 'selected' : ''}>Female</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" class="form-control" name="animals[${container.children.length}][quantity]" value="${animal && animal.quantity ? animal.quantity : ''}">
            </div>
            <div class="col-md-6 mb-3 vaccination-status-group" style="display: none;">
                <label class="form-label">Vaccination Status</label>
                <select class="form-select animal-vaccination-status" name="animals[${container.children.length}][vaccination_status]">
                    <option value="">Select Status</option>
                    <option value="Vaccinated" ${animal && animal.vaccination_status === 'Vaccinated' ? 'selected' : ''}>Vaccinated</option>
                    <option value="Unvaccinated" ${animal && animal.vaccination_status === 'Unvaccinated' ? 'selected' : ''}>Unvaccinated</option>
                </select>
                <div class="vaccination-date-group mt-2" style="display: none;">
                    <label class="form-label">Vaccination Date</label>
                    <input type="date" class="form-control animal-vaccination-date" name="animals[${container.children.length}][vaccination_date]" value="${animal && animal.vaccination_date ? animal.vaccination_date : ''}">
                </div>
            </div>
        </div>
        ${container.children.length > 0 ? `
        <button type="button" class="btn btn-danger remove-animal">
            <i class="fas fa-trash"></i> Remove Animal
        </button>
        ` : ''}
    `;
    
    container.appendChild(animalDiv);
    
    // Add event listener for animal type change
    const typeSelect = animalDiv.querySelector('.animal-type');
    const otherTypeInput = animalDiv.querySelector('.other-type-input');
    const vaccinationGroup = animalDiv.querySelector('.vaccination-status-group');
    
    typeSelect.addEventListener('change', function() {
        // Handle "other" type input
        otherTypeInput.style.display = this.value === 'other' ? 'block' : 'none';
        if (this.value !== 'other') {
            otherTypeInput.value = '';
        }
        
        // Show vaccination status only for Dog and Cat
        if (vaccinationGroup) {
            vaccinationGroup.style.display = (this.value === 'Dog' || this.value === 'Cat') ? 'block' : 'none';
            if (this.value !== 'Dog' && this.value !== 'Cat') {
                vaccinationGroup.querySelector('select').value = '';
            }
        }
    });
    
    // Show other type input if animal type is 'other'
    if (animal && animal.type === 'other') {
        otherTypeInput.style.display = 'block';
        if (animal.other_type) {
            otherTypeInput.value = animal.other_type;
        }
    }
    
    // Show vaccination status for existing Dog/Cat animals
    if (animal && (animal.type === 'Dog' || animal.type === 'Cat')) {
        if (vaccinationGroup) {
            vaccinationGroup.style.display = 'block';
        }
    }
    
    // Trigger change event to set initial state
    typeSelect.dispatchEvent(new Event('change'));
    
    // Add event listener for remove button
    const removeButton = animalDiv.querySelector('.remove-animal');
    if (removeButton) {
        removeButton.addEventListener('click', function() {
            animalDiv.remove();
        });
    }

    if (animal && animal.age) {
        const ageMatch = animal.age.match(/^(\d+)\s*(weeks|months|years)$/i);
        if (ageMatch) {
            animalDiv.querySelector('.animal-age-number').value = ageMatch[1];
            animalDiv.querySelector('.animal-age-unit').value = ageMatch[2].toLowerCase();
        } else {
            animalDiv.querySelector('.animal-age-number').value = '';
            animalDiv.querySelector('.animal-age-unit').value = 'years';
        }
    }
    attachBirthdateListenerEdit(animalDiv);

    // Add JS to show/hide vaccination date based on status
    const vaccStatusSelect = animalDiv.querySelector('.animal-vaccination-status');
    const vaccDateGroup = animalDiv.querySelector('.vaccination-date-group');
    const vaccDateInput = animalDiv.querySelector('.animal-vaccination-date');
    if (vaccStatusSelect && vaccDateGroup && vaccDateInput) {
        function updateVaccDateVisibility() {
            if (vaccStatusSelect.value === 'Vaccinated') {
                vaccDateGroup.style.display = 'block';
                vaccDateInput.required = true;
            } else {
                vaccDateGroup.style.display = 'none';
                vaccDateInput.value = '';
                vaccDateInput.required = false;
            }
        }
        vaccStatusSelect.addEventListener('change', updateVaccDateVisibility);
        updateVaccDateVisibility(); // Set initial state
    }
}

// Main initialization function
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editSurveyModal'));
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmUpdateModal'));
    
    // Handle Save Changes button click
    document.getElementById('saveChangesBtn').addEventListener('click', function() {
        const form = document.getElementById('editSurveyForm');
        const formData = new FormData(form);
        
        // Log form data for debugging
        console.log('Form data before submission:');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        // Show confirmation modal
        confirmModal.show();
    });
    
    // Handle confirmation button click
    document.getElementById('confirmUpdateBtn').addEventListener('click', function() {
        const surveyId = document.getElementById('edit_survey_id').value;
        const form = document.getElementById('editSurveyForm');
        const formData = new FormData(form);
        
        // Combine age_number and age_unit into age for each animal
        const animalEntries = document.querySelectorAll('#edit_animals_container .animal-entry');
        animalEntries.forEach((entry, idx) => {
            const ageNumber = entry.querySelector('.animal-age-number');
            const ageUnit = entry.querySelector('.animal-age-unit');
            if (ageNumber && ageUnit) {
                // Only set age if both number and unit have values
                if (ageNumber.value && ageUnit.value) {
                    const ageValue = `${ageNumber.value} ${ageUnit.value}`;
                    formData.set(`animals[${idx}][age]`, ageValue);
                } else {
                    formData.set(`animals[${idx}][age]`, '');
                }
                formData.delete(`animals[${idx}][age_number]`);
                formData.delete(`animals[${idx}][age_unit]`);
            }
            // Always collect and set birthdate and vaccination_date
            const birthdate = entry.querySelector('.animal-birthdate');
            formData.set(`animals[${idx}][birthdate]`, birthdate ? birthdate.value : '');
            const vaccinationDate = entry.querySelector('.animal-vaccination-date');
            formData.set(`animals[${idx}][vaccination_date]`, vaccinationDate ? vaccinationDate.value : '');
        });
        
        // Add CSRF token and method
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('_method', 'PUT');
        
        // Disable the update button and show loading state
        const updateBtn = this;
        const originalText = updateBtn.innerHTML;
        updateBtn.disabled = true;
        updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        
        console.log('Sending update request for survey:', surveyId);
        
        fetch(`/user/my-surveys/${surveyId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json().then(data => {
                if (!response.ok) {
                    throw new Error(data.message || 'Network response was not ok');
                }
                return data;
            });
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.status === 'success') {
                // Close both modals
                confirmModal.hide();
                editModal.hide();
                
                // Show success message like New Survey and auto-fade
                const mainContent = document.querySelector('.main-content') || document.body;
                const successDiv = document.createElement('div');
                successDiv.className = 'alert alert-success alert-dismissible fade show';
                successDiv.id = 'successAlert';
                successDiv.role = 'alert';
                successDiv.innerHTML = `Survey updated successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
                // Insert below the page title if present
                const titleEl = document.querySelector('.main-content .dashboard-title') || document.querySelector('.dashboard-title');
                if (titleEl && titleEl.parentNode) {
                    titleEl.insertAdjacentElement('afterend', successDiv);
                } else if (mainContent.firstChild) {
                    mainContent.insertBefore(successDiv, mainContent.firstChild.nextSibling);
                } else {
                    mainContent.appendChild(successDiv);
                }
                // Auto-dismiss after 2 seconds, then reload
                setTimeout(function() {
                    var alertInstance = bootstrap.Alert.getOrCreateInstance(successDiv);
                    alertInstance.close();
                    setTimeout(function(){ window.location.reload(); }, 300);
                }, 2000);
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating survey: ' + error.message);
        })
        .finally(() => {
            // Reset button state
            updateBtn.disabled = false;
            updateBtn.innerHTML = originalText;
        });
    });
    
    document.querySelectorAll('.edit-survey-btn').forEach(button => {
        button.addEventListener('click', function() {
            const surveyId = this.getAttribute('data-survey-id');
            console.log('Edit button clicked for survey:', surveyId);
            
            fetch(`/user/my-surveys/${surveyId}/edit`)
                .then(response => response.json())
                .then(data => {
                    console.log('Received survey data:', data);
                    
                    if (data.status === 'success' && data.survey) {
                        const survey = data.survey;
                        console.log('Processing survey data:', survey);
                        
                        // Fill in the form fields with null checks
                        const surveyIdField = document.getElementById('edit_survey_id');
                        const householdNumberField = document.getElementById('edit_household_number');
                        const householdTypeField = document.getElementById('edit_household_type');
                        const purokField = document.getElementById('edit_purok');
                        const surveyDateField = document.getElementById('edit_survey_date');
                        const barangayNameField = document.getElementById('edit_barangay_name');
                        const zipcodeField = document.getElementById('edit_zipcode');
                        const cityField = document.getElementById('edit_city');
                        const provinceField = document.getElementById('edit_province');
                        const firstnameField = document.getElementById('edit_firstname');
                        const middlenameField = document.getElementById('edit_middlename');
                        const lastnameField = document.getElementById('edit_lastname');
                        const contactNumberField = document.getElementById('edit_contact_number');

                        // Set values with null checks
                        if (surveyIdField) surveyIdField.value = survey.id || '';
                        if (householdNumberField) householdNumberField.value = survey.householdInfo?.household_number || '';
                        if (householdTypeField) householdTypeField.value = survey.householdInfo?.household_type || '';
                        if (purokField) purokField.value = survey.householdInfo?.purok || '';
                        if (surveyDateField) surveyDateField.value = survey.householdInfo?.survey_date || '';
                        
                        // Set barangay info
                        if (barangayNameField) {
                            barangayNameField.innerHTML = '';
                            if (survey.barangayInfo?.barangay_name) {
                                const option = document.createElement('option');
                                option.value = survey.barangayInfo.barangay_name;
                                option.textContent = survey.barangayInfo.barangay_name;
                                option.selected = true;
                                barangayNameField.appendChild(option);
                            }
                        }
                        if (zipcodeField) zipcodeField.value = survey.barangayInfo?.zipcode || '';
                        if (cityField) cityField.value = survey.barangayInfo?.city || '';
                        if (provinceField) provinceField.value = survey.barangayInfo?.province || '';
                        
                        // Set owner info
                        if (firstnameField) firstnameField.value = survey.ownerInfo?.firstname || '';
                        if (middlenameField) middlenameField.value = survey.ownerInfo?.middlename || '';
                        if (lastnameField) lastnameField.value = survey.ownerInfo?.lastname || '';
                        if (contactNumberField) contactNumberField.value = survey.ownerInfo?.contact_number || '';
                        
                        // Set suffix field
                        const suffixField = document.getElementById('edit_suffix');
                        if (suffixField) suffixField.value = survey.ownerInfo?.suffix || '';
                        
                        // Clear existing animal fields
                        const container = document.getElementById('edit_animals_container');
                        if (container) {
                            container.innerHTML = '';
                            
                            // Add animal fields
                            if (survey.animalInfo && survey.animalInfo.length > 0) {
                                console.log('Adding animal fields:', survey.animalInfo);
                                survey.animalInfo.forEach(animal => {
                                    addAnimalField(animal);
                                });
                            } else {
                                console.log('No animals found, adding empty field');
                                addAnimalField();
                            }
                        }
                        
                        // Show the modal
                        editModal.show();
                    } else {
                        console.error('Error in survey data:', data);
                        alert('Error loading survey data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading survey data: ' + error.message);
                });
        });
    });
    
    // Add event listener for adding new animal
    document.getElementById('add_animal_btn').addEventListener('click', function() {
        addAnimalField();
    });
    
    var searchInput = document.getElementById('searchInput');
    var searchForm = document.getElementById('searchForm');
    if (searchInput && searchForm) {
        searchInput.addEventListener('input', function() {
            if (this.value === '') {
                searchForm.submit();
            }
        });
    }

    // Auto-fade success message after 2 seconds
    var successAlert = document.getElementById('successAlert');
    if (successAlert) {
        setTimeout(function() {
            // Use Bootstrap's alert fade out
            var alertInstance = bootstrap.Alert.getOrCreateInstance(successAlert);
            alertInstance.close();
        }, 2000); // 2 seconds
    }
});
