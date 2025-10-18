// Function to show a specific step
function showStep(stepNumber) {
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(step => {
        step.style.display = 'none';
    });
    
    // Show the selected step
    document.getElementById('step' + stepNumber).style.display = 'block';
    
    // Update stepper
    document.querySelectorAll('.survey-step').forEach(step => {
        step.classList.remove('active', 'completed');
    });
    
    // Mark previous steps as completed
    for (let i = 1; i < stepNumber; i++) {
        document.querySelector('.survey-step[data-step="' + i + '"]').classList.add('completed');
    }
    
    // Mark current step as active
    document.querySelector('.survey-step[data-step="' + stepNumber + '"]').classList.add('active');
}

// Function to handle next button click with validation
function nextStep(currentStep) {
    // Get the current form
    const currentForm = document.querySelector(`#step${currentStep} form`);
    if (!currentForm) return;

    // Check form validity
    if (!currentForm.checkValidity()) {
        // Show validation errors
        currentForm.classList.add('was-validated');
        return; // Do not proceed
    }

    // Store the form data in sessionStorage
    const formData = new FormData(currentForm);
    const stepData = {};
    formData.forEach((value, key) => {
        stepData[key] = value;
    });
    sessionStorage.setItem(`step${currentStep}Data`, JSON.stringify(stepData));

    // Hide current step
    document.getElementById(`step${currentStep}`).style.display = 'none';

    // Show next step
    document.getElementById(`step${currentStep + 1}`).style.display = 'block';

    // Update progress
    document.querySelector(`.survey-step[data-step="${currentStep}"]`).classList.remove('active');
    document.querySelector(`.survey-step[data-step="${currentStep + 1}"]`).classList.add('active');
}

// Function to handle previous button click
function prevStep(currentStep) {
    // Hide current step
    document.getElementById(`step${currentStep}`).style.display = 'none';
    
    // Show previous step
    document.getElementById(`step${currentStep - 1}`).style.display = 'block';
    
    // Update progress
    document.querySelector(`.survey-step[data-step="${currentStep}"]`).classList.remove('active');
    document.querySelector(`.survey-step[data-step="${currentStep - 1}"]`).classList.add('active');
}

// Function to submit the entire survey
async function submitSurvey() {
    // Get all form data from sessionStorage
    const allData = {};
    for (let i = 1; i <= 4; i++) {
        const stepData = sessionStorage.getItem(`step${i}Data`);
        if (stepData) {
            Object.assign(allData, JSON.parse(stepData));
        }
    }

    // Also get the current form data (in case user is on step 4 and hasn't clicked next)
    const currentForm = document.querySelector(`#step4 form`);
    if (currentForm) {
        // Collect all animal fields for each animal entry
        const animalEntries = currentForm.querySelectorAll('.animal-entry');
        animalEntries.forEach((entry, idx) => {
            const name = entry.querySelector(`[name="animals[${idx}][name]"]`);
            const type = entry.querySelector(`[name="animals[${idx}][type]"]`);
            const other_type = entry.querySelector(`[name="animals[${idx}][other_type]"]`);
            const breed = entry.querySelector(`[name="animals[${idx}][breed]"]`);
            const birthdate = entry.querySelector(`[name="animals[${idx}][birthdate]"]`);
            const ageNumber = entry.querySelector(`[name="animals[${idx}][age_number]"]`);
            const ageUnit = entry.querySelector(`[name="animals[${idx}][age_unit]"]`);
            const gender = entry.querySelector(`[name="animals[${idx}][gender]"]`);
            const quantity = entry.querySelector(`[name="animals[${idx}][quantity]"]`);
            const vaccination_status = entry.querySelector(`[name="animals[${idx}][vaccination_status]"]`);
            const vaccination_date = entry.querySelector(`[name="animals[${idx}][vaccination_date]"]`);

            if (name) allData[`animals[${idx}][name]`] = name.value;
            if (type) allData[`animals[${idx}][type]`] = type.value;
            if (other_type) allData[`animals[${idx}][other_type]`] = other_type.value;
            if (breed) allData[`animals[${idx}][breed]`] = breed.value;
            // Always include birthdate, even if empty
            allData[`animals[${idx}][birthdate]`] = birthdate ? birthdate.value : '';
            if (ageNumber && ageUnit) allData[`animals[${idx}][age]`] = `${ageNumber.value} ${ageUnit.value}`;
            if (gender) allData[`animals[${idx}][gender]`] = gender.value;
            if (quantity) allData[`animals[${idx}][quantity]`] = quantity.value;
            if (vaccination_status) allData[`animals[${idx}][vaccination_status]`] = vaccination_status.value;
            // Always include vaccination_date, even if empty
            allData[`animals[${idx}][vaccination_date]`] = vaccination_date ? vaccination_date.value : '';
        });
    }

    // --- FIX: Ensure 'purok' is included from step 3 ---
    // If 'purok' is missing, try to get it from the step 3 form directly
    if (!allData.purok) {
        const step3Form = document.querySelector('#step3 form');
        if (step3Form) {
            const purokInput = step3Form.querySelector('[name="purok"]');
            if (purokInput && purokInput.value) {
                allData.purok = purokInput.value;
            }
        }
    }
    // --- END FIX ---

    // Check if online
    if (navigator.onLine) {
        // Online: Use the original form submission method
        try {
            // Create a form and submit it (original method)
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = document.querySelector('meta[name="survey-store-route"]')?.content || '/survey/store';

    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
    form.appendChild(csrfToken);

    // Add all form data
    Object.keys(allData).forEach(key => {
        if (key !== '_token') {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = allData[key];
            form.appendChild(input);
        }
    });

    // Clear all form fields and sessionStorage before submitting
    for (let i = 1; i <= 4; i++) {
        const stepForm = document.querySelector(`#step${i} form`);
        if (stepForm) {
            stepForm.reset();
        }
        sessionStorage.removeItem(`step${i}Data`);
    }

            // Submit the form (original behavior)
    document.body.appendChild(form);
    form.submit();
        } catch (error) {
            console.error('Error submitting survey:', error);
            // Fallback to offline storage
            await saveSurveyOffline(allData);
        }
    } else {
        // Offline: Save to IndexedDB
        await saveSurveyOffline(allData);
    }
}

// Function to save survey offline
async function saveSurveyOffline(surveyData) {
    try {
        // Wait for offline storage to be ready
        await offlineStorage.init();
        
        // Structure the data properly for offline storage
        const structuredData = {
            // Tag with current user
            user: {
                id: document.querySelector('meta[name="current-user-id"]')?.content || null,
                email: document.querySelector('meta[name="current-user-email"]')?.content || null
            },
            // Barangay Info
            barangayInfo: {
                barangay_name: surveyData.barangay_name || '',
                zipcode: surveyData.zipcode || '',
                city: surveyData.city || '',
                province: surveyData.province || ''
            },
            // Owner Info
            ownerInfo: {
                firstname: surveyData.firstname || '',
                middlename: surveyData.middlename || '',
                lastname: surveyData.lastname || '',
                suffix: surveyData.suffix || '',
                contact_number: surveyData.contact_number || ''
            },
            // Household Info
            householdInfo: {
                household_number: surveyData.household_number || '',
                household_type: surveyData.household_type || '',
                purok: surveyData.purok || '',
                survey_date: surveyData.survey_date || ''
            },
            // Animals - convert flat structure to array
            animals: []
        };

        // Convert flat animal data to structured array
        const animalEntries = document.querySelectorAll('.animal-entry');
        console.log('Found animal entries:', animalEntries.length);
        
        animalEntries.forEach((entry, idx) => {
            // Get age components and construct the full age string
            const ageNumber = entry.querySelector(`[name="animals[${idx}][age_number]"]`)?.value || '';
            const ageUnit = entry.querySelector(`[name="animals[${idx}][age_unit]"]`)?.value || '';
            const age = ageNumber && ageUnit ? `${ageNumber} ${ageUnit}` : '';
            
            const animal = {
                name: entry.querySelector(`[name="animals[${idx}][name]"]`)?.value || '',
                type: entry.querySelector(`[name="animals[${idx}][type]"]`)?.value || '',
                other_type: entry.querySelector(`[name="animals[${idx}][other_type]"]`)?.value || '',
                breed: entry.querySelector(`[name="animals[${idx}][breed]"]`)?.value || '',
                birthdate: entry.querySelector(`[name="animals[${idx}][birthdate]"]`)?.value || '',
                age: age,
                gender: entry.querySelector(`[name="animals[${idx}][gender]"]`)?.value || '',
                quantity: entry.querySelector(`[name="animals[${idx}][quantity]"]`)?.value || '',
                vaccination_status: entry.querySelector(`[name="animals[${idx}][vaccination_status]"]`)?.value || '',
                vaccination_date: entry.querySelector(`[name="animals[${idx}][vaccination_date]"]`)?.value || ''
            };
            
            console.log(`Animal ${idx + 1} data:`, animal);
            structuredData.animals.push(animal);
        });

        // Also include the flat data for backward compatibility, but preserve the animals array
        const flatData = { ...surveyData };
        delete flatData.animals; // Remove animals from flat data to avoid overwriting
        Object.assign(structuredData, flatData);
        
        console.log('Final structured data for IndexedDB:', structuredData);
        
        // Save to IndexedDB
        const surveyId = await offlineStorage.saveSurvey(structuredData);
        
        // Clear all form fields and sessionStorage
        for (let i = 1; i <= 4; i++) {
            const stepForm = document.querySelector(`#step${i} form`);
            if (stepForm) {
                stepForm.reset();
            }
            sessionStorage.removeItem(`step${i}Data`);
        }

        // Show success message
        alert('Survey saved offline! You can sync it when you\'re back online.');
        
        // Redirect to pending surveys page
        window.location.href = '/user/pending-survey';
    } catch (error) {
        console.error('Error saving survey offline:', error);
        alert('Error saving survey offline. Please try again.');
    }
}

// Handle form submission
document.addEventListener('DOMContentLoaded', function() {
    // Show the appropriate step based on session data
    const currentStep = parseInt(document.querySelector('meta[name="current-step"]')?.content || '1');
    showStep(currentStep);

    // Restore form data for current step if it exists
    const currentStepData = sessionStorage.getItem(`step${currentStep}Data`);
    if (currentStepData) {
        const currentForm = document.querySelector(`#step${currentStep} form`);
        const data = JSON.parse(currentStepData);
        Object.keys(data).forEach(key => {
            const input = currentForm.querySelector(`[name="${key}"]`);
            if (input) {
                if (input.type === 'checkbox' || input.type === 'radio') {
                    input.checked = data[key] === 'on';
                } else if (!input.readOnly) {
                    // Do not override read-only fields (e.g., assigned barangay, zipcode, city, province)
                    input.value = data[key];
                }
            }
        });
    }

    // Handle camera functionality
    const takePhotoBtn = document.getElementById('takePhotoBtn');
    const closeCameraBtn = document.getElementById('closeCameraBtn');
    const camera = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    const signaturePreview = document.getElementById('signaturePreview');
    let stream = null;

    if (takePhotoBtn) {
        takePhotoBtn.addEventListener('click', async function() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
                camera.srcObject = stream;
                camera.style.display = 'block';
                takePhotoBtn.style.display = 'none';
                closeCameraBtn.style.display = 'block';
            } catch (err) {
                console.error('Error accessing camera:', err);
                alert('Error accessing camera. Please make sure you have granted camera permissions.');
            }
        });
    }

    if (closeCameraBtn) {
        closeCameraBtn.addEventListener('click', function() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            camera.style.display = 'none';
            takePhotoBtn.style.display = 'block';
            closeCameraBtn.style.display = 'none';
        });
    }

    // Handle photo capture
    if (camera) {
        camera.addEventListener('click', function() {
            canvas.width = camera.videoWidth;
            canvas.height = camera.videoHeight;
            canvas.getContext('2d').drawImage(camera, 0, 0);
            signaturePreview.src = canvas.toDataURL('image/png');
            signaturePreview.style.display = 'block';
            
            // Create a hidden input to store the image data
            let hiddenInput = document.querySelector('input[name="owner_signature_data"]');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'owner_signature_data';
                const form = document.querySelector('form');
                if (form) {
                    form.appendChild(hiddenInput);
                }
            }
            hiddenInput.value = signaturePreview.src;
        });
    }

    // Handle final submit button
    const submitBtn = document.getElementById('submitSurveyBtn');
    if (submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            // Validate animal info required fields before showing modal
            const animalEntries = document.querySelectorAll('.animal-entry');
            let valid = true;
            let errorMsg = '';
            animalEntries.forEach((entry, idx) => {
                const type = entry.querySelector(`[name="animals[${idx}][type]"]`);
                const gender = entry.querySelector(`[name="animals[${idx}][gender]"]`);
                const quantity = entry.querySelector(`[name="animals[${idx}][quantity]"]`);
                const vaccStatus = entry.querySelector(`[name="animals[${idx}][vaccination_status]"]`);
                const vaccDate = entry.querySelector(`[name="animals[${idx}][vaccination_date]"]`);
                // Type
                if (!type || !type.value) {
                    valid = false;
                    errorMsg = 'Please select the animal type for all entries.';
                }
                // Gender - removed validation since it's now optional
                // Quantity
                if (!quantity || !quantity.value || parseInt(quantity.value) < 1) {
                    valid = false;
                    errorMsg = 'Please enter a valid quantity for all animals.';
                }
                // Vaccination status for Dog/Cat
                if (type && (type.value === 'Dog' || type.value === 'Cat')) {
                    if (!vaccStatus || !vaccStatus.value) {
                        valid = false;
                        errorMsg = 'Please select the vaccination status for all dogs and cats.';
                    }
                    if (vaccStatus && vaccStatus.value === 'Vaccinated') {
                        if (!vaccDate || !vaccDate.value) {
                            valid = false;
                            errorMsg = 'Please enter the vaccination date for all vaccinated dogs and cats.';
                        }
                    }
                }
            });
            if (!valid) {
                e.preventDefault();
                alert(errorMsg);
                return false;
            }
            // If valid, show the confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('confirmSubmitModal'));
            modal.show();
        });
    }

    // Handle confirm submit button in modal
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    if (confirmSubmitBtn) {
        confirmSubmitBtn.addEventListener('click', function() {
            submitSurvey();
        });
    }

    // Handle modal close events to ensure proper cleanup
    const confirmModal = document.getElementById('confirmSubmitModal');
    if (confirmModal) {
        confirmModal.addEventListener('hidden.bs.modal', function() {
            // Ensure modal backdrop is removed
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
            // Remove modal-open class from body
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        });

        // Handle cancel button click
        const cancelBtn = confirmModal.querySelector('[data-bs-dismiss="modal"]');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                const modal = bootstrap.Modal.getInstance(confirmModal);
                if (modal) {
                    modal.hide();
                }
            });
        }
    }

    // If there is a success message, reset all forms and show step 1
    const successMessage = document.querySelector('.alert-success');
    if (successMessage) {
        // Clear all form fields
        for (let i = 1; i <= 4; i++) {
            const stepForm = document.querySelector(`#step${i} form`);
            if (stepForm) {
                stepForm.reset();
            }
            sessionStorage.removeItem(`step${i}Data`);
        }
        // Show step 1 and update stepper
        showStep(1);
    }

    // Remove validation error highlighting on input
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('input', function() {
            form.classList.remove('was-validated');
        });
    });

    var successAlert = document.getElementById('successAlert');
    if (successAlert) {
        setTimeout(function() {
            // Use Bootstrap's alert fade out
            var alertInstance = bootstrap.Alert.getOrCreateInstance(successAlert);
            alertInstance.close();
        }, 2000); // 2 seconds
    }
});
