<!-- Step 2: Owner Information -->
<div class="form-step" id="step2" style="display: none;">
    <div class="d-flex justify-content-center">
        <div class="survey-section-card w-100" style="max-width: 1100px;">
            <div class="survey-section-header">
                <i class="fas fa-user me-2"></i> Owner Information
            </div>
            <form method="POST" action="{{ route('survey.store') }}" class="survey-section-body">
                @csrf
                @if($errors->has('firstname') || $errors->has('middlename') || $errors->has('lastname'))
                    <div class="alert alert-danger">
                        Please fill in all required fields in the Owner Information section.
                    </div>
                @endif
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="firstname" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" id="firstname" name="firstname" class="form-control text-capitalize @error('firstname') is-invalid @enderror" value="{{ old('firstname') }}" required oninput="this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
                            @error('firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="middlename" class="form-label">Middle Initial <span class="text-muted">(optional)</span></label>
                            <input type="text" id="middlename" name="middlename" class="form-control text-capitalize @error('middlename') is-invalid @enderror" value="{{ old('middlename') }}" maxlength="1" pattern="[A-Za-z]" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '').slice(0,1)">
                            @error('middlename')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="lastname" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" id="lastname" name="lastname" class="form-control text-capitalize @error('lastname') is-invalid @enderror" value="{{ old('lastname') }}" required oninput="this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
                            @error('lastname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="suffix" class="form-label">Suffix <span class="text-muted">(optional)</span></label>
                            <input type="text" id="suffix" name="suffix" class="form-control text-capitalize @error('suffix') is-invalid @enderror" value="{{ old('suffix') }}" maxlength="10" placeholder="e.g. Jr, Sr, III">
                            @error('suffix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label for="contact_number" class="form-label">Contact Number <span class="text-muted">(optional)</span></label>
                            <input type="tel" id="contact_number" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number') }}" pattern="[0-9]{11}" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="09XXXXXXXXX">
                            <small class="form-text text-muted">Enter 11-digit mobile number (e.g., 09XXXXXXXXX)</small>
                            @error('contact_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="survey-section-footer">
                    <button type="button" class="btn btn-secondary prev-btn" onclick="prevStep(2)">
                        <i class="fas fa-arrow-left me-2"></i> Previous
                    </button>
                    <button type="button" class="btn btn-primary next-btn" onclick="nextStep(2)">
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> 