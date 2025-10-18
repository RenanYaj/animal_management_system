<!-- Step 3: Household Information -->
<div class="form-step" id="step3" style="display: none;">
    <div class="d-flex justify-content-center">
        <div class="survey-section-card w-100" style="max-width: 1100px;">
            <div class="survey-section-header">
                <i class="fas fa-home me-2"></i> Household Information
            </div>
            <form method="POST" action="{{ route('survey.store') }}" class="survey-section-body">
                @csrf
                @if($errors->has('household_number') || $errors->has('household_type') || $errors->has('purok') || $errors->has('survey_date'))
                    <div class="alert alert-danger">
                        Please fill in all required fields in the Household Information section.
                    </div>
                @endif
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Household Number <span class="text-muted">(optional)</span></label>
                            <input type="text" name="household_number" class="form-control @error('household_number') is-invalid @enderror" value="{{ old('household_number') }}">
                            @error('household_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Household Type <span class="text-danger">*</span></label>
                            <select name="household_type" class="form-select @error('household_type') is-invalid @enderror" required>
                                <option value="">Select Type</option>
                                <option value="Owned" {{ old('household_type') == 'Owned' ? 'selected' : '' }}>Owned</option>
                                <option value="Rented" {{ old('household_type') == 'Rented' ? 'selected' : '' }}>Rented</option>
                                <option value="Shared" {{ old('household_type') == 'Shared' ? 'selected' : '' }}>Shared</option>
                            </select>
                            @error('household_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Purok <span class="text-danger">*</span> </label>
                            <input type="text" name="purok" class="form-control @error('purok') is-invalid @enderror" value="{{ old('purok') }}" required oninput="if(this.value.length > 0) this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1)">
                            @error('purok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Survey Date <span class="text-danger">*</span></label>
                            <input type="date" name="survey_date" class="form-control @error('survey_date') is-invalid @enderror" value="{{ old('survey_date', date('Y-m-d')) }}" required>
                            @error('survey_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Owner's Signature <span class="text-muted">(optional)</span></label>
                            <div class="d-flex gap-2 mb-2">
                                <button type="button" class="btn btn-primary" id="takePhotoBtn">
                                    <i class="fas fa-camera me-2"></i> Take Photo
                                </button>
                                <button type="button" class="btn btn-secondary" id="closeCameraBtn" style="display: none;">
                                    <i class="fas fa-times me-2"></i> Close Camera
                                </button>
                            </div>
                            <video id="camera" class="w-100 mb-2" style="display: none;" autoplay></video>
                            <canvas id="canvas" style="display: none;"></canvas>
                            <img id="signaturePreview" class="img-fluid mb-2" style="display: none; max-height: 200px;">
                        </div>
                    </div>
                </div>
                <div class="survey-section-footer">
                    <button type="button" class="btn btn-secondary prev-btn" onclick="prevStep(3)">
                        <i class="fas fa-arrow-left me-2"></i> Previous
                    </button>
                    <button type="button" class="btn btn-primary next-btn" onclick="nextStep(3)">
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> 