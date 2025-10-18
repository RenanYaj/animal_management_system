<!-- Step 1: Barangay Information -->
<div class="form-step" id="step1" style="display: none;">
    <div class="d-flex justify-content-center">
        <div class="survey-section-card w-100" style="max-width: 1100px;">
            <div class="survey-section-header">
                <i class="fas fa-map-marker-alt me-2"></i> Barangay Information
            </div>
            <style>
                /* Scope only to step1 readonly location fields */
                #step1 input#barangay_name.form-control[readonly],
                #step1 input#zipcode.form-control[readonly],
                #step1 input#city.form-control[readonly],
                #step1 input#province.form-control[readonly] {
                    background-color: #fafafa !important; /* match step card body */
                    border-color: #fafafa !important;      /* blend border to background */
                    box-shadow: none !important;         /* remove any glow */
                    outline: none !important;
                    cursor: default;                     /* indicate non-editable */
                }
                #step1 input#barangay_name.form-control[readonly]:focus,
                #step1 input#zipcode.form-control[readonly]:focus,
                #step1 input#city.form-control[readonly]:focus,
                #step1 input#province.form-control[readonly]:focus {
                    background-color: #fafafa !important;
                    border-color: #fafafa !important;
                    box-shadow: none !important;
                    outline: none !important;
                }
            </style>
            <form method="POST" action="{{ route('survey.store') }}" class="survey-section-body">
                @csrf
                @if($errors->has('barangay_name') || $errors->has('purok') || $errors->has('city') || $errors->has('province'))
                    <div class="alert alert-danger">
                        Please fill in all required fields in the Barangay Information section.
                    </div>
                @endif
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="barangay_name" class="form-label">Barangay Name</label>
                            <input id="barangay_name" name="barangay_name" type="text" class="form-control @error('barangay_name') is-invalid @enderror" required readonly value="{{ auth()->user()->assigned_barangay }}">
                            @error('barangay_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="zipcode" class="form-label">Zipcode</label>
                            <input id="zipcode" name="zipcode" type="text" class="form-control @error('zipcode') is-invalid @enderror" required readonly value="8002">
                            @error('zipcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="city" class="form-label">City</label>
                            <input id="city" name="city" type="text" class="form-control @error('city') is-invalid @enderror" required readonly value="Digos City">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="province" class="form-label">Province</label>
                            <input id="province" name="province" type="text" class="form-control @error('province') is-invalid @enderror" required readonly value="Davao del Sur">
                            @error('province')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="survey-section-footer">
                    <button type="button" class="btn btn-primary next-btn" onclick="nextStep(1)">
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> 