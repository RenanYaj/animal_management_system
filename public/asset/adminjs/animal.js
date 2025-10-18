
        // Global variables for modals
        let editModal, confirmDeleteModal, viewModal;
        let currentSurveyId = null;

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

        // Global function to add animal field
        function addAnimalField(animal = null) {
            const container = document.getElementById('edit_animals_container');
            const animalDiv = document.createElement('div');
            animalDiv.className = 'animal-entry mb-3 p-3 border rounded';
            
            console.log('addAnimalField called with animal:', animal);
            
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
                            <option value="other" ${animal && !['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'].includes(animal.type) ? 'selected' : ''}>Other</option>
                        </select>
                        <input type="text" class="form-control mt-2 other-type-input" name="animals[${container.children.length}][other_type]" 
                               placeholder="Specify other type" style="display: none;" value="${animal && !['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'].includes(animal.type) ? animal.type : ''}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Breed <span class="text-muted">(optional)</span></label>
                        <input type="text" class="form-control" name="animals[${container.children.length}][breed]" value="${animal && animal.breed ? animal.breed : ''}" oninput="if(this.value.length > 0) this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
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
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gender <span class="text-muted">(optional)</span></label>
                        <select class="form-select" name="animals[${container.children.length}][gender]">
                            <option value="">Select Gender</option>
                            <option value="Male" ${animal && animal.gender === 'Male' ? 'selected' : ''}>Male</option>
                            <option value="Female" ${animal && animal.gender === 'Female' ? 'selected' : ''}>Female</option>
                        </select>
                    </div>
                </div>
                <div class="row">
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
            
            console.log('Found elements:', {
                typeSelect: typeSelect,
                otherTypeInput: otherTypeInput,
                vaccinationGroup: vaccinationGroup
            });
            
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
            
            // Show other type input if animal type is not in predefined list
            const predefinedTypes = ['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
            console.log('Animal type check:', animal?.type, 'Is predefined:', predefinedTypes.includes(animal?.type));
            if (animal && !predefinedTypes.includes(animal.type)) {
                console.log('Setting other type input for:', animal.type);
                otherTypeInput.style.display = 'block';
                otherTypeInput.value = animal.type; // Use the actual type (e.g., "pigeon")
            }
            
            // Show vaccination status for existing Dog/Cat animals
            if (animal && (animal.type === 'Dog' || animal.type === 'Cat')) {
                if (vaccinationGroup) {
                    vaccinationGroup.style.display = 'block';
                }
            }
            
            // Trigger change event to set initial state
            console.log('Before triggering change event, dropdown value:', typeSelect.value);
            typeSelect.dispatchEvent(new Event('change'));
            console.log('After triggering change event, dropdown value:', typeSelect.value);
            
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

        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            editModal = new bootstrap.Modal(document.getElementById('editSurveyModal'));
            confirmDeleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
            const viewModalEl = document.getElementById('animalViewModal');
            if (viewModalEl) {
                viewModal = new bootstrap.Modal(viewModalEl);
            }

            // Handle Save Changes button click
            document.getElementById('saveSurveyChangesBtn').addEventListener('click', function() {
                const form = document.getElementById('editSurveyForm');
                const formData = new FormData(form);
                
                // Log form data for debugging
                console.log('Form data before submission:');
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }
                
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
                            // Set empty string for age if either is empty
                            formData.set(`animals[${idx}][age]`, '');
                        }
                        formData.delete(`animals[${idx}][age_number]`);
                        formData.delete(`animals[${idx}][age_unit]`);
                    }
                });
                
                // Add CSRF token and method
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('_method', 'PUT');
                
                // Disable the update button and show loading state
                const updateBtn = this;
                const originalText = updateBtn.innerHTML;
                updateBtn.disabled = true;
                updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                
                console.log('Sending update request for survey:', currentSurveyId);
                
                fetch(`/admin/surveys/${currentSurveyId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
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
                        // Close modal
                        editModal.hide();
                        
                        // Show success message
                        alert('Survey updated successfully!');
                        
                        // Reload the page
                        window.location.reload();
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
            


            // Handle confirm delete button
            document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
                const deleteBtn = this;
                const originalText = deleteBtn.innerHTML;
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                
                fetch(`/admin/surveys/${currentSurveyId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        confirmDeleteModal.hide();
                        alert('Survey deleted successfully!');
                        window.location.reload();
                    } else {
                        throw new Error(data.message || 'Unknown error occurred');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting survey: ' + error.message);
                })
                .finally(() => {
                    deleteBtn.disabled = false;
                    deleteBtn.innerHTML = originalText;
                });
            });

        // Original search functionality
        const searchInput = document.getElementById('searchInput');
        const searchForm = searchInput.closest('form');
        let lastValue = searchInput.value;
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchForm.action = searchForm.action.split('#')[0] + '#animal-table';
                searchForm.submit();
            }
        });
        searchInput.addEventListener('input', function() {
            if (lastValue && this.value === '') {
                searchForm.action = searchForm.action.split('#')[0] + '#animal-table';
                searchForm.submit();
            }
            lastValue = this.value;
        });

        // Vaccination filter functionality
        const vaccinationFilter = document.getElementById('vaccinationFilter');
        if (vaccinationFilter) {
            // Set initial value based on URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const currentVaccinationStatus = urlParams.get('vaccination_status') || 'all';
            vaccinationFilter.value = currentVaccinationStatus;
            
            const vaccinationForm = vaccinationFilter.closest('form');
            vaccinationFilter.addEventListener('change', function() {
                // Get current URL parameters
                const urlParams = new URLSearchParams(window.location.search);
                
                // Update vaccination_status parameter
                if (this.value === 'all') {
                    urlParams.delete('vaccination_status');
                } else {
                    urlParams.set('vaccination_status', this.value);
                }
                
                // Preserve other parameters (search, sort, page)
                const searchInput = document.getElementById('searchInput');
                if (searchInput && searchInput.value) {
                    urlParams.set('search', searchInput.value);
                }
                
                // Build new URL
                const newUrl = window.location.pathname + '?' + urlParams.toString() + '#animal-table';
                window.location.href = newUrl;
            });
        }
    });

        function editSurvey(id) {
            currentSurveyId = id;
            console.log('Editing survey:', id);
            
            fetch(`/admin/surveys/${id}/edit`)
                .then(response => response.json())
                .then(data => {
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
        }

        function deleteSurvey(id) {
            currentSurveyId = id;
            console.log('Deleting survey:', id);
            confirmDeleteModal.show();
        }

        function viewSurvey(id) {
            currentSurveyId = id;
            console.log('Viewing survey:', id);
            const content = document.getElementById('animalViewContent');
            if (content) {
                content.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                `;
            }
            if (viewModal) {
                viewModal.show();
            }

            fetch(`/admin/surveys/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.survey) {
                        const s = data.survey;
                        const barangay = s.barangayInfo || {};
                        const owner = s.ownerInfo || {};
                        const household = s.householdInfo || {};
                        const animals = Array.isArray(s.animalInfo) ? s.animalInfo : [];

                        const ownerName = [owner.firstname, owner.middlename, owner.lastname, owner.suffix].filter(Boolean).join(' ');

                        const animalsHtml = animals.length > 0 ? animals.map((a, idx) => {
                            return `
                                <div class="info-section">
                                    <h6>Animal ${idx + 1}</h6>
                                    <ul>
                                        ${a.name ? `<li><strong>Name:</strong> ${a.name}</li>` : ''}
                                        <li><strong>Type:</strong> ${a.type || ''}</li>
                                        ${a.other_type ? `<li><strong>Other Type:</strong> ${a.other_type}</li>` : ''}
                                        ${a.breed ? `<li><strong>Breed:</strong> ${a.breed}</li>` : ''}
                                        ${a.age ? `<li><strong>Age:</strong> ${a.age}</li>` : ''}
                                        ${a.gender ? `<li><strong>Gender:</strong> ${a.gender}</li>` : ''}
                                        <li><strong>Quantity:</strong> ${a.quantity ?? ''}</li>
                                        ${a.vaccination_status ? `<li><strong>Vaccination Status:</strong> ${a.vaccination_status}</li>` : ''}
                                        ${a.vaccination_date ? `<li><strong>Vaccination Date:</strong> ${a.vaccination_date}</li>` : ''}
                                        ${a.birthdate ? `<li><strong>Birthdate:</strong> ${a.birthdate}</li>` : ''}
                                    </ul>
                                </div>
                            `;
                        }).join('') : '<div class="text-muted">No animals recorded.</div>';

                        const html = `
                            <div class="info-section">
                                <h6>Barangay Information</h6>
                                <ul>
                                    <li><strong>Barangay:</strong> ${barangay.barangay_name || ''}</li>
                                    <li><strong>Zipcode:</strong> ${barangay.zipcode || ''}</li>
                                    <li><strong>City:</strong> ${barangay.city || ''}</li>
                                    <li><strong>Province:</strong> ${barangay.province || ''}</li>
                                </ul>
                            </div>
                            <div class="info-section">
                                <h6>Owner Information</h6>
                                <ul>
                                    <li><strong>Name:</strong> ${ownerName || ''}</li>
                                    ${owner.contact_number ? `<li><strong>Contact:</strong> ${owner.contact_number}</li>` : ''}
                                </ul>
                            </div>
                            <div class="info-section">
                                <h6>Household Information</h6>
                                <ul>
                                    ${household.household_number ? `<li><strong>Number:</strong> ${household.household_number}</li>` : ''}
                                    ${household.household_type ? `<li><strong>Type:</strong> ${household.household_type}</li>` : ''}
                                    ${household.purok ? `<li><strong>Purok:</strong> ${household.purok}</li>` : ''}
                                    ${household.survey_date ? `<li><strong>Survey Date:</strong> ${household.survey_date}</li>` : ''}
                                </ul>
                            </div>
                            <div class="info-section">
                                <h6>Animals</h6>
                                ${animalsHtml}
                            </div>
                        `;

                        if (content) {
                            content.innerHTML = html;
                        }
                    } else {
                        throw new Error(data.message || 'Failed to load survey');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (content) {
                        content.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
                    }
                });
        }
    