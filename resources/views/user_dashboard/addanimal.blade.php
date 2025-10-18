<!-- Step 4: Animal Information -->
<div class="form-step" id="step4" style="display: none;">
    <div class="d-flex justify-content-center">
        <div class="survey-section-card w-100" style="max-width: 1100px;">
            <div class="survey-section-header">
                <i class="fas fa-paw me-2"></i> Animal Information
            </div>
            <form method="POST" action="{{ route('survey.store') }}" class="survey-section-body">
                @csrf
                @if($errors->has('animals.*.type') || $errors->has('animals.*.breed') || $errors->has('animals.*.age') || $errors->has('animals.*.gender') || $errors->has('animals.*.quantity'))
                    <div class="alert alert-danger">
                        Please fill in all required fields in the Animal Information section.
                    </div>
                @endif
                <div id="animals-container">
                    <!-- Template for animal entry -->
                    <div class="animal-entry card mb-3">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Name <span class="text-muted">(optional)</span></label>
                                        <input type="text" name="animals[0][name]" class="form-control animal-name">
                                        @error('animals.0.name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Type <span class="text-danger">*</span></label>
                                        <select name="animals[0][type]" class="form-select animal-type @error('animals.0.type') is-invalid @enderror" required>
                                            <option value="">Select Type</option>
                                            <option value="Dog" {{ old('animals.0.type') == 'Dog' ? 'selected' : '' }}>Dog</option>
                                            <option value="Cat" {{ old('animals.0.type') == 'Cat' ? 'selected' : '' }}>Cat</option>
                                            <option value="Buffalo" {{ old('animals.0.type') == 'Buffalo' ? 'selected' : '' }}>Buffalo</option>
                                            <option value="Cattle" {{ old('animals.0.type') == 'Cattle' ? 'selected' : '' }}>Cattle</option>
                                            <option value="Goat" {{ old('animals.0.type') == 'Goat' ? 'selected' : '' }}>Goat</option>
                                            <option value="Horse" {{ old('animals.0.type') == 'Horse' ? 'selected' : '' }}>Horse</option>
                                            <option value="Sheep" {{ old('animals.0.type') == 'Sheep' ? 'selected' : '' }}>Sheep</option>
                                            <option value="Swine" {{ old('animals.0.type') == 'Swine' ? 'selected' : '' }}>Swine</option>
                                            <option value="Chicken" {{ old('animals.0.type') == 'Chicken' ? 'selected' : '' }}>Chicken</option>
                                            <option value="Duck" {{ old('animals.0.type') == 'Duck' ? 'selected' : '' }}>Duck</option>
                                            <option value="Goose" {{ old('animals.0.type') == 'Goose' ? 'selected' : '' }}>Goose</option>
                                            <option value="Turkey" {{ old('animals.0.type') == 'Turkey' ? 'selected' : '' }}>Turkey</option>
                                            <option value="Quail" {{ old('animals.0.type') == 'Quail' ? 'selected' : '' }}>Quail</option>
                                            <option value="other" {{ old('animals.0.type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('animals.0.type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <input type="text" name="animals[0][other_type]" class="form-control mt-2 other-type-input @error('animals.0.other_type') is-invalid @enderror" style="display: none;" placeholder="Specify animal type" value="{{ old('animals.0.other_type') }}">
                                        @error('animals.0.other_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="vaccination-status-group mt-2" style="display:none;">
                                            <label class="form-label">Vaccination Status <span class="text-danger">*</span></label>
                                            <select name="animals[0][vaccination_status]" class="form-select animal-vaccination-status">
                                                <option value="">Select Status</option>
                                                <option value="Vaccinated">Vaccinated</option>
                                                <option value="Unvaccinated">Unvaccinated</option>
                                            </select>
                                            <div class="vaccination-date-group mt-2" style="display:none;">
                                                <label class="form-label">Vaccination Date <span class="text-danger">*</span></label>
                                                <input type="date" name="animals[0][vaccination_date]" class="form-control animal-vaccination-date">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Breed <span class="text-muted">(optional)</span></label>
                                        <input type="text" name="animals[0][breed]" class="form-control animal-breed">
                                        @error('animals.0.breed')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Birthdate <span class="text-muted">(optional)</span></label>
                                        <input type="month" name="animals[0][birthdate]" class="form-control animal-birthdate">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Age <span class="text-muted">(optional)</span></label>
                                        <div class="input-group">
                                            <input type="number" name="animals[0][age_number]" class="form-control animal-age-number">
                                            <select name="animals[0][age_unit]" class="form-select animal-age-unit">
                                                <option value="weeks">Weeks</option>
                                                <option value="months">Months</option>
                                                <option value="years">Years</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Gender <span class="text-muted">(optional)</span></label>
                                        <select name="animals[0][gender]" class="form-select @error('animals.0.gender') is-invalid @enderror">
                                            <option value="">Select Gender</option>
                                            <option value="Male" {{ old('animals.0.gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('animals.0.gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                        @error('animals.0.gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" name="animals[0][quantity]" class="form-control @error('animals.0.quantity') is-invalid @enderror" value="{{ old('animals.0.quantity') }}" required min="1">
                                        @error('animals.0.quantity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger mt-3 remove-animal" style="display: none;">
                                <i class="fas fa-trash me-2"></i> Remove Animal
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <button type="button" class="btn btn-primary" id="add-animal">
                        <i class="fas fa-plus me-2"></i> Add Another Animal
                    </button>
                </div>
                <div class="survey-section-footer">
                    <button type="button" class="btn btn-secondary prev-btn" onclick="prevStep(4)">
                        <i class="fas fa-arrow-left me-2"></i> Previous
                    </button>
                    <button type="button" class="btn btn-primary" id="submitSurveyBtn">
                        <i class="fas fa-check me-2"></i> Submit Survey
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> 

<script>
document.addEventListener('DOMContentLoaded', function() {
    const animalsContainer = document.getElementById('animals-container');
    const addAnimalBtn = document.getElementById('add-animal');

    // Attach event listener to the initial animal-type select
    const initialAnimalType = animalsContainer.querySelector('.animal-type');
    if (initialAnimalType) {
        initialAnimalType.addEventListener('change', handleAnimalTypeChange);
    }

    // Helper to calculate age from birthdate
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
        // If months is 12 or more, convert to years
        const years = Math.floor(months / 12);
        return {number: years, unit: 'years'};
    }

    function attachBirthdateListener(entry) {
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

    // Attach to initial entry
    attachBirthdateListener(animalsContainer.querySelector('.animal-entry'));

    addAnimalBtn.addEventListener('click', function() {
        // Always clone ONLY the first .animal-entry inside the container
        const template = animalsContainer.querySelector('.animal-entry');
        const clone = template.cloneNode(true);

        // Update index for new entry
        const index = animalsContainer.querySelectorAll('.animal-entry').length;

        // Reset all input/select values in the clone
        clone.querySelectorAll('input, select').forEach(input => {
            // Update name and id attributes
            if (input.name) input.name = input.name.replace(/\[\d+\]/, `[${index}]`);
            if (input.id) input.id = input.id.replace(/\d+/, index);
            // Reset value
            if (input.tagName === 'SELECT') {
                input.selectedIndex = 0;
            } else {
                input.value = '';
            }
        });

        // Hide vaccination status group by default
        const vaccGroup = clone.querySelector('.vaccination-status-group');
        if (vaccGroup) {
            vaccGroup.style.display = 'none';
            vaccGroup.querySelector('select').value = '';
        }

        // Attach event listener to the new animal-type select
        const animalTypeSelect = clone.querySelector('.animal-type');
        if (animalTypeSelect) {
            animalTypeSelect.addEventListener('change', handleAnimalTypeChange);
        }

        // Show remove button for additional entries
        const removeBtn = clone.querySelector('.remove-animal');
        if (removeBtn) {
            removeBtn.style.display = 'block';
            removeBtn.addEventListener('click', function() {
                clone.remove();
            });
        }

        animalsContainer.appendChild(clone);
        console.log('Add animal clicked, should add only 1 entry');
        attachBirthdateListener(clone);
        
        // Attach vaccination status listener to the new clone
        attachVaccinationStatusListener(clone);
    });

    // Only show remove button for clones, not the first entry
    const firstRemoveBtn = animalsContainer.querySelector('.animal-entry .remove-animal');
    if (firstRemoveBtn) firstRemoveBtn.style.display = 'none';

    // Handler function for animal type change
    function handleAnimalTypeChange() {
        const otherTypeInput = this.parentElement.querySelector('.other-type-input');
        if (this.value === 'other') {
            otherTypeInput.style.display = 'block';
            otherTypeInput.required = true;
        } else {
            otherTypeInput.style.display = 'none';
            otherTypeInput.required = false;
        }
        // Vaccination status show/hide
        const vaccGroup = this.parentElement.querySelector('.vaccination-status-group');
        if (this.value === 'Dog' || this.value === 'Cat') {
            vaccGroup.style.display = 'block';
        } else {
            vaccGroup.style.display = 'none';
            vaccGroup.querySelector('select').value = '';
            // Hide vaccination date if not dog/cat
            const vaccDateGroup = vaccGroup.querySelector('.vaccination-date-group');
            if (vaccDateGroup) {
                vaccDateGroup.style.display = 'none';
                vaccDateGroup.querySelector('input').value = '';
        }
    }
    }

    // Add event listener for vaccination status change
    function attachVaccinationStatusListener(entry) {
        const vaccStatusSelect = entry.querySelector('.animal-vaccination-status');
        const vaccDateGroup = entry.querySelector('.vaccination-date-group');
        const vaccDateInput = entry.querySelector('.animal-vaccination-date');
        if (vaccStatusSelect && vaccDateGroup && vaccDateInput) {
            vaccStatusSelect.addEventListener('change', function() {
                if (vaccStatusSelect.value === 'Vaccinated') {
                    vaccDateGroup.style.display = 'block';
                    vaccDateInput.required = true;
                } else {
                    vaccDateGroup.style.display = 'none';
                    vaccDateInput.value = '';
                    vaccDateInput.required = false;
                }
            });
        }
    }
    // Attach to initial entry
    attachVaccinationStatusListener(animalsContainer.querySelector('.animal-entry'));
    // In addAnimalBtn click, after cloning, attach listener
    // attachVaccinationStatusListener(clone); // This line is removed as per the new_code

    // Add JS validation before submitSurvey()
    const submitBtn = document.getElementById('submitSurveyBtn');
    if (submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            const animalEntries = document.querySelectorAll('.animal-entry');
            let valid = true;
            let errorMsg = '';
            animalEntries.forEach((entry, idx) => {
                const type = entry.querySelector(`[name="animals[${idx}][type]"]`);
                const otherType = entry.querySelector(`[name="animals[${idx}][other_type]"]`);
                const gender = entry.querySelector(`[name="animals[${idx}][gender]"]`);
                const quantity = entry.querySelector(`[name="animals[${idx}][quantity]"]`);
                const vaccStatus = entry.querySelector(`[name="animals[${idx}][vaccination_status]"]`);
                const vaccDate = entry.querySelector(`[name="animals[${idx}][vaccination_date]"]`);
                // Type
                if (!type || !type.value) {
                    valid = false;
                    errorMsg = 'Please select the animal type for all entries.';
                }
                        // Other type validation
                        if (type && type.value === 'other' && (!otherType || !otherType.value.trim())) {
                    valid = false;
                            errorMsg = 'Please specify the animal type when selecting "Other".';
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
});
</script> 