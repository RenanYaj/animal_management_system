// Pending Surveys Page JavaScript
class PendingSurveysManager {
    constructor() {
        this.surveys = [];
        this.filteredSurveys = [];
        this.currentEditingSurveyId = null;
        this.currentPage = 1;
        this.itemsPerPage = 5;
        this.init();
    }

    async init() {
        await this.loadSurveys();
        this.setupEventListeners();
        this.updateUI();
    }

    async loadSurveys() {
        try {
            this.surveys = await offlineStorage.getPendingSurveys();
            // Filter to current user
            const currentUserId = document.querySelector('meta[name="current-user-id"]').content;
            this.filteredSurveys = this.surveys.filter(s => String(s.user?.id || '') === String(currentUserId || ''));
            console.log('Loaded surveys:', this.surveys.length);
        } catch (error) {
            console.error('Error loading surveys:', error);
            this.surveys = [];
            this.filteredSurveys = [];
        }
    }

    setupEventListeners() {
        // If a refresh button exists, wire it; otherwise skip (button removed in UI)
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                this.loadSurveys().then(() => this.updateUI());
            });
        }

        // Sync all button
        document.getElementById('syncAllBtn').addEventListener('click', () => {
            this.syncAllSurveys();
        });

        // Status filter
        document.getElementById('statusFilter').addEventListener('change', (e) => {
            this.currentPage = 1; // Reset to first page when filtering
            this.filterSurveys();
        });

        // Mobile status filter
        const statusFilterMobile = document.getElementById('statusFilterMobile');
        if (statusFilterMobile) {
            statusFilterMobile.addEventListener('change', (e) => {
                this.currentPage = 1; // Reset to first page when filtering
                this.filterSurveys();
            });
        }

        // Search input
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.currentPage = 1; // Reset to first page when searching
            this.filterSurveys();
        });

        // Re-evaluate UI on connectivity changes so sync buttons enable/disable correctly
        window.addEventListener('online', () => this.updateUI());
        window.addEventListener('offline', () => this.updateUI());

        // Edit modal: add animal and save changes
        const addAnimalBtn = document.getElementById('add_edit_animal');
        if (addAnimalBtn) {
            addAnimalBtn.addEventListener('click', () => {
                const container = document.getElementById('edit_animals_container');
                if (!container) return;
                const nextIndex = container.querySelectorAll('.animal-entry-edit').length;
                this.addAnimalEntryToModal(container, nextIndex, {});
                this.updateAnimalNumbers();
            });
        }

        const saveChangesBtn = document.getElementById('saveChangesBtn');
        if (saveChangesBtn) {
            saveChangesBtn.addEventListener('click', () => {
                this.saveSurveyChanges();
            });
        }

        // Setup auto-capitalization for text inputs
        this.setupAutoCapitalization();
    }

    filterSurveys() {
        const statusFilter = document.getElementById('statusFilter').value || document.getElementById('statusFilterMobile')?.value || '';
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const currentUserId = document.querySelector('meta[name="current-user-id"]').content;

        this.filteredSurveys = this.surveys.filter(survey => {
            if (String(survey.user?.id || '') !== String(currentUserId || '')) return false;
            const matchesStatus = !statusFilter || survey.status === statusFilter;
            const matchesSearch = !searchTerm || 
                (survey.barangayInfo?.barangay_name || survey.barangay_name || '').toLowerCase().includes(searchTerm) ||
                (survey.ownerInfo?.firstname || survey.firstname || '').toLowerCase().includes(searchTerm) ||
                (survey.ownerInfo?.lastname || survey.lastname || '').toLowerCase().includes(searchTerm) ||
                survey.id.toLowerCase().includes(searchTerm);

            return matchesStatus && matchesSearch;
        });

        this.updateUI();
    }

    updateUI() {
        const loadingState = document.getElementById('loadingState');
        const emptyState = document.getElementById('emptyState');
        const surveysContainer = document.getElementById('surveysContainer');
        const syncAllBtn = document.getElementById('syncAllBtn');

        // Hide loading state
        loadingState.style.display = 'none';

        // Check if there are surveys
        if (this.surveys.length === 0) {
            emptyState.style.display = 'block';
            surveysContainer.style.display = 'none';
            syncAllBtn.disabled = true;
            return;
        }

        // Show surveys
        emptyState.style.display = 'none';
        surveysContainer.style.display = 'block';
        
        // Enable/disable sync all button
        const eligibleForSync = this.surveys.filter(s => s.status === 'offline' || s.status === 'failed');
        syncAllBtn.disabled = eligibleForSync.length === 0 || !navigator.onLine;

        // Render surveys
        this.renderSurveys();
    }

    renderSurveys() {
        const container = document.getElementById('surveysContainer');
        
        if (this.filteredSurveys.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-search" style="font-size: 3rem; opacity: 0.5;"></i>
                    <h5 class="mt-3">No surveys found</h5>
                    <p class="text-muted">Try adjusting your search or filter criteria.</p>
                </div>
            `;
            // Hide pagination if no surveys
            this.hidePagination();
            return;
        }

        // Calculate pagination
        const totalPages = Math.ceil(this.filteredSurveys.length / this.itemsPerPage);
        const startIndex = (this.currentPage - 1) * this.itemsPerPage;
        const endIndex = startIndex + this.itemsPerPage;
        const currentSurveys = this.filteredSurveys.slice(startIndex, endIndex);

        // Render current page surveys
        container.innerHTML = currentSurveys.map(survey => this.renderSurveyCard(survey)).join('');
        
        // Add event listeners to buttons
        this.addSurveyEventListeners();
        
        // Render pagination
        this.renderPagination(totalPages);
    }

    renderPagination(totalPages) {
        // Remove existing pagination
        const existingPagination = document.getElementById('surveysPagination');
        if (existingPagination) {
            existingPagination.remove();
        }

        // Don't show pagination if 5 or fewer surveys (only one page)
        if (this.filteredSurveys.length <= 5) {
            this.hidePagination();
            return;
        }

        // Create pagination container - Same structure as My Surveys
        const paginationContainer = document.createElement('div');
        paginationContainer.id = 'surveysPagination';
        paginationContainer.className = 'd-flex justify-content-center mt-4';
        
        // Create pagination HTML - Same structure as My Surveys
        let paginationHTML = '<nav aria-label="Page navigation"><ul class="pagination pagination-sm">';
        
        // Previous button - Same as My Surveys (using &laquo;)
        const prevDisabled = this.currentPage === 1 ? 'disabled' : '';
        if (this.currentPage === 1) {
            paginationHTML += `
                <li class="page-item disabled">
                    <span class="page-link">&laquo;</span>
                </li>
            `;
        } else {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${this.currentPage - 1}" rel="prev">&laquo;</a>
                </li>
            `;
        }
        
        // Page numbers - Same structure as My Surveys (show all pages)
        for (let i = 1; i <= totalPages; i++) {
            if (i === this.currentPage) {
                paginationHTML += `
                    <li class="page-item active">
                        <span class="page-link">${i}</span>
                    </li>
                `;
            } else {
                paginationHTML += `
                    <li class="page-item">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }
        }
        
        // Next button - Same as My Surveys (using &raquo;)
        if (this.currentPage === totalPages) {
            paginationHTML += `
                <li class="page-item disabled">
                    <span class="page-link">&raquo;</span>
                </li>
            `;
        } else {
            paginationHTML += `
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${this.currentPage + 1}" rel="next">&raquo;</a>
                </li>
            `;
        }
        
        paginationHTML += '</ul></nav>';
        paginationContainer.innerHTML = paginationHTML;
        
        // Add pagination to page
        const surveysContainer = document.getElementById('surveysContainer');
        surveysContainer.parentNode.insertBefore(paginationContainer, surveysContainer.nextSibling);
        
        // Add event listeners to pagination links
        this.addPaginationEventListeners();
        
        // Show pagination info
        this.showPaginationInfo(totalPages);
    }

    hidePagination() {
        const existingPagination = document.getElementById('surveysPagination');
        if (existingPagination) {
            existingPagination.remove();
        }
        
        const paginationInfo = document.getElementById('paginationInfo');
        if (paginationInfo) {
            paginationInfo.remove();
        }
    }

    showPaginationInfo(totalPages) {
        const startIndex = (this.currentPage - 1) * this.itemsPerPage + 1;
        const endIndex = Math.min(this.currentPage * this.itemsPerPage, this.filteredSurveys.length);
        
        // Remove existing info
        const existingInfo = document.getElementById('paginationInfo');
        if (existingInfo) {
            existingInfo.remove();
        }
        
        // Create info element
        const infoElement = document.createElement('div');
        infoElement.id = 'paginationInfo';
        infoElement.className = 'text-center text-muted mt-2';
        infoElement.innerHTML = `Showing ${startIndex}-${endIndex} of ${this.filteredSurveys.length} surveys`;
        
        // Add to page
        const surveysContainer = document.getElementById('surveysContainer');
        surveysContainer.parentNode.insertBefore(infoElement, surveysContainer.nextSibling);
    }

    addPaginationEventListeners() {
        const paginationLinks = document.querySelectorAll('#surveysPagination .page-link');
        paginationLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(e.target.closest('.page-link').dataset.page);
                if (page && page !== this.currentPage) {
                    this.goToPage(page);
                }
            });
        });
    }

    goToPage(page) {
        const totalPages = Math.ceil(this.filteredSurveys.length / this.itemsPerPage);
        if (page >= 1 && page <= totalPages) {
            this.currentPage = page;
            this.renderSurveys();
            
            // Scroll to top of surveys
            document.getElementById('surveysContainer').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }
    }

    renderSurveyCard(survey) {
        // Handle both structured and flat data formats
        const barangayName = survey.barangayInfo?.barangay_name || survey.barangay_name || 'Unknown Barangay';
        const ownerFirstName = survey.ownerInfo?.firstname || survey.firstname || '';
        const ownerLastName = survey.ownerInfo?.lastname || survey.lastname || '';
        const ownerName = `${ownerFirstName} ${ownerLastName}`.trim() || 'Unknown Owner';
        const contactNumber = survey.ownerInfo?.contact_number || survey.contact_number || 'No contact';
        const householdType = survey.householdInfo?.household_type || survey.household_type || 'Unknown';
        const city = survey.barangayInfo?.city || survey.city || '';
        const animals = this.formatAnimalsList(survey.animals || []);
        const createdAt = new Date(survey.createdAt).toLocaleString();
        
        const statusBadge = this.getStatusBadge(survey.status);
        const actionButtons = this.getActionButtons(survey);

        return `
            <div class="card shadow-sm mb-4 survey-card" data-survey-id="${survey.id}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h5 class="mb-1">Barangay Survey - ${barangayName}</h5>
                            ${statusBadge}
                        </div>
                        <small class="text-muted">Created: ${createdAt}</small>
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i><strong>Location:</strong> ${barangayName}, ${city}
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-user me-2"></i><strong>Owner:</strong> ${ownerName}
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-phone me-2"></i><strong>Contact:</strong> ${contactNumber}
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-home me-2"></i><strong>Household Type:</strong> ${householdType}
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-paw me-2"></i><strong>Animals:</strong> ${animals}
                    </div>
                    <div class="d-flex gap-2 mt-2 action-buttons">
                        ${actionButtons}
                    </div>
                </div>
            </div>
        `;
    }

    getStatusBadge(status) {
        switch (status) {
            case 'offline':
                return '<span class="badge bg-warning text-dark"><i class="fas fa-wifi-slash"></i> Offline</span>';
            case 'syncing':
                return '<span class="badge bg-info text-dark"><i class="fas fa-sync sync-spinner"></i> Syncing</span>';
            case 'failed':
                return '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle"></i> Failed</span>';
            default:
                return '<span class="badge bg-secondary">Unknown</span>';
        }
    }

    getActionButtons(survey) {
        const isOnline = navigator.onLine;
        const canSyncStatus = survey.status === 'offline' || survey.status === 'failed';
        const isSyncing = survey.status === 'syncing';

        if (isSyncing) {
            return `
                <button class="btn btn-primary" disabled>
                    <i class="fas fa-sync sync-spinner"></i> Syncing...
                </button>
                <button class="btn btn-secondary" disabled>
                    <i class="fas fa-eye"></i> View
                </button>
                <button class="btn btn-danger" disabled>
                    <i class="fas fa-trash"></i> Delete
                </button>
            `;
        }

        return `
            <button class="btn btn-primary sync-btn" ${!isOnline || !canSyncStatus ? 'disabled' : ''} data-survey-id="${survey.id}">
                <i class="fas fa-sync"></i> Sync Now
            </button>
            <button class="btn btn-warning edit-btn" data-survey-id="${survey.id}">
                <i class="fas fa-edit"></i> Edit
            </button>
            <button class="btn btn-danger delete-btn" data-survey-id="${survey.id}">
                <i class="fas fa-trash"></i> Delete
            </button>
        `;
    }

    formatAnimalsList(animals) {
        if (!animals || animals.length === 0) {
            return 'No animals';
        }

        const animalCounts = {};
        animals.forEach(animal => {
            const rawType = animal.type || 'Unknown';
            const isOther = String(rawType).toLowerCase() === 'other';
            // If the animal type is 'other', use the specified other_type as the display label
            const displayType = isOther && animal.other_type ? animal.other_type : rawType;
            const quantity = parseInt(animal.quantity) || 1;
            const key = (displayType || 'Unknown').trim();
            animalCounts[key] = (animalCounts[key] || 0) + quantity;
        });

        return Object.entries(animalCounts)
            .map(([type, count]) => `${count} ${type}${count > 1 ? 's' : ''}`)
            .join(', ');
    }

    addSurveyEventListeners() {
        // Sync buttons
        document.querySelectorAll('.sync-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const surveyId = e.target.closest('.sync-btn').dataset.surveyId;
                this.syncSurvey(surveyId);
            });
        });

        // Delete buttons
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const surveyId = e.target.closest('.delete-btn').dataset.surveyId;
                this.deleteSurvey(surveyId);
            });
        });

        // Edit buttons
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const surveyId = e.target.closest('.edit-btn').dataset.surveyId;
                this.editSurvey(surveyId);
            });
        });
    }

    async syncSurvey(surveyId) {
        try {
            const survey = this.surveys.find(s => s.id === surveyId);
            if (!survey) {
                throw new Error('Survey not found');
            }

            // Debug: Log the survey data being sent
            console.log('Syncing survey data:', JSON.stringify(survey, null, 2));

            // Prepare CSRF and payload
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const xsrfCookie = document.cookie.split('; ').find(row => row.startsWith('XSRF-TOKEN='))?.split('=')[1] || '';
            const payload = { ...survey, _token: csrfToken };
            
            // Check animal age data specifically
            if (survey.animals && survey.animals.length > 0) {
                console.log('Animal age data being sent:');
                survey.animals.forEach((animal, index) => {
                    console.log(`Animal ${index + 1} age:`, animal.age, 'Type:', typeof animal.age);
                });
            }

            // Update status to syncing
            await offlineStorage.updateSurveyStatus(surveyId, 'syncing');
            this.updateSurveyInList(surveyId, 'syncing');

            // Send to server
            const response = await fetch('/user/pending-survey/sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-XSRF-TOKEN': xsrfCookie,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    // Remove from IndexedDB
                    await offlineStorage.deleteSurvey(surveyId);
                    this.removeSurveyFromList(surveyId);
                    
                    // Show success message
                    this.showNotification('Survey synced successfully!', 'success');
                } else {
                    throw new Error(result.message || 'Server returned an error');
                }
            } else {
                let errMessage = 'Server error';
                try {
                    const err = await response.json();
                    if (err && err.message) errMessage = err.message;
                } catch (_) {}
                throw new Error(errMessage);
            }

        } catch (error) {
            console.error('Error syncing survey:', error);
            
            // Update status to failed
            await offlineStorage.updateSurveyStatus(surveyId, 'failed');
            this.updateSurveyInList(surveyId, 'failed');
            
            this.showNotification('Failed to sync survey: ' + error.message, 'error');
        }
    }

    async syncAllSurveys() {
        const candidates = this.surveys.filter(s => s.status === 'offline' || s.status === 'failed');
        if (candidates.length === 0) {
            this.showNotification('No surveys to sync', 'info');
            return;
        }

        if (!navigator.onLine) {
            this.showNotification('You are offline. Please connect to the internet to sync surveys.', 'error');
            return;
        }

        // Show progress modal
        const modalElement = document.getElementById('syncProgressModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();

        const progressBar = document.getElementById('syncProgressBar');
        const progressText = document.getElementById('syncProgressText');
        let syncedCount = 0;
        const totalCount = candidates.length;

        try {
            for (const survey of candidates) {
                progressText.textContent = `Syncing survey ${syncedCount + 1} of ${totalCount}...`;
                
                await this.syncSurvey(survey.id);
                syncedCount++;
                
                const progress = (syncedCount / totalCount) * 100;
                progressBar.style.width = progress + '%';
            }

            progressText.textContent = 'All surveys synced successfully!';
            setTimeout(() => {
                modal.hide();
                this.showNotification(`Successfully synced ${syncedCount} surveys!`, 'success');
            }, 1000);

        } catch (error) {
            console.error('Error syncing all surveys:', error);
            modal.hide();
            this.showNotification('Error syncing surveys: ' + error.message, 'error');
        }
    }

    async deleteSurvey(surveyId) {
        if (!confirm('Are you sure you want to delete this survey? This action cannot be undone.')) {
            return;
        }

        try {
            await offlineStorage.deleteSurvey(surveyId);
            this.removeSurveyFromList(surveyId);
            this.showNotification('Survey deleted successfully', 'success');
        } catch (error) {
            console.error('Error deleting survey:', error);
            this.showNotification('Error deleting survey: ' + error.message, 'error');
        }
    }

    editSurvey(surveyId) {
        const survey = this.surveys.find(s => s.id === surveyId);
        if (!survey) {
            this.showNotification('Survey not found', 'error');
            return;
        }

        console.log('Editing survey:', surveyId);
        console.log('Full survey data:', survey);

        // Store the survey ID for saving changes
        this.currentEditingSurveyId = surveyId;

        // Populate the modal with survey data
        this.populateEditModal(survey);

        // Show the modal
        const modalElement = document.getElementById('editSurveyModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    }
    
    generateSurveySummary(survey) {
        // Debug: Log the survey data being processed
        console.log('Generating summary for survey:', survey);
        console.log('Animals data:', survey.animals);
        
        // Handle both structured and flat data formats
        const barangayName = survey.barangayInfo?.barangay_name || survey.barangay_name || 'Unknown';
        const zipcode = survey.barangayInfo?.zipcode || survey.zipcode || 'Unknown';
        const city = survey.barangayInfo?.city || survey.city || 'Unknown';
        const province = survey.barangayInfo?.province || survey.province || 'Unknown';
        
        const firstName = survey.ownerInfo?.firstname || survey.firstname || 'Unknown';
        const middleName = survey.ownerInfo?.middlename || survey.middlename || '';
        const lastName = survey.ownerInfo?.lastname || survey.lastname || 'Unknown';
        const suffix = survey.ownerInfo?.suffix || survey.suffix || '';
        const contactNumber = survey.ownerInfo?.contact_number || survey.contact_number || 'Not provided';
        
        const householdNumber = survey.householdInfo?.household_number || survey.household_number || 'Not provided';
        const householdType = survey.householdInfo?.household_type || survey.household_type || 'Unknown';
        const purok = survey.householdInfo?.purok || survey.purok || 'Unknown';
        const surveyDate = survey.householdInfo?.survey_date || survey.survey_date || 'Unknown';
        
        // Try multiple ways to get animals data
        let animals = [];
        if (survey.animals && Array.isArray(survey.animals)) {
            animals = survey.animals;
            console.log('Found animals in survey.animals:', animals);
        } else if (survey.animals && typeof survey.animals === 'object') {
            // If animals is an object, convert to array
            animals = Object.values(survey.animals);
            console.log('Converted animals object to array:', animals);
        } else {
            // Try to find animal data in flat structure
            const animalKeys = Object.keys(survey).filter(key => key.startsWith('animals['));
            if (animalKeys.length > 0) {
                console.log('Found animal keys in flat structure:', animalKeys);
                // Group by animal index
                const animalGroups = {};
                animalKeys.forEach(key => {
                    const match = key.match(/animals\[(\d+)\]\[([^\]]+)\]/);
                    if (match) {
                        const [, index, field] = match;
                        if (!animalGroups[index]) animalGroups[index] = {};
                        animalGroups[index][field] = survey[key];
                    }
                });
                animals = Object.values(animalGroups);
                console.log('Extracted animals from flat structure:', animals);
            }
        }
        
        const createdAt = new Date(survey.createdAt).toLocaleString();
        
        // Generate detailed animal information
        let animalsDetails = '';
        if (animals.length > 0) {
            animalsDetails = animals.map((animal, index) => {
                console.log(`Processing animal ${index}:`, animal);
                
                const animalType = animal.type || 'Unknown';
                const otherType = animal.other_type || '';
                const displayType = animalType === 'other' && otherType ? otherType : animalType;
                
                return `ANIMAL ${index + 1}:
  Type: ${displayType}
  Name: ${animal.name || 'Not provided'}
  Breed: ${animal.breed || 'Not specified'}
  Age: ${animal.age || 'Not specified'}
  Gender: ${animal.gender || 'Not specified'}
  Quantity: ${animal.quantity || '1'}
  Vaccination Status: ${animal.vaccination_status || 'Not specified'}
  Birthdate: ${animal.birthdate || 'Not specified'}
  Vaccination Date: ${animal.vaccination_date || 'Not specified'}
  Other Type: ${otherType || 'N/A'}`;
            }).join('\n\n');
        } else {
            animalsDetails = 'No animals recorded';
        }
        
        return `SURVEY DETAILS

Survey ID: ${survey.id}
Created: ${createdAt}
Status: Offline

BARANGAY INFORMATION:
Barangay: ${barangayName}
Zipcode: ${zipcode}
City: ${city}
Province: ${province}

OWNER INFORMATION:
First Name: ${firstName}
Middle Name: ${middleName || 'Not provided'}
Last Name: ${lastName}
Suffix: ${suffix || 'Not provided'}
Contact Number: ${contactNumber}

HOUSEHOLD INFORMATION:
Household Number: ${householdNumber}
Household Type: ${householdType}
Purok: ${purok}
Survey Date: ${surveyDate}

ANIMAL INFORMATION:
Total Animals: ${animals.length}

${animalsDetails}

RAW DATA (for debugging):
${JSON.stringify(survey, null, 2)}`;
    }

    populateEditModal(survey) {
        // Populate Barangay Information
        document.getElementById('edit_barangay_name').value = survey.barangayInfo?.barangay_name || survey.barangay_name || '';
        document.getElementById('edit_zipcode').value = survey.barangayInfo?.zipcode || survey.zipcode || '';
        document.getElementById('edit_city').value = survey.barangayInfo?.city || survey.city || '';
        document.getElementById('edit_province').value = survey.barangayInfo?.province || survey.province || '';

        // Populate Owner Information
        document.getElementById('edit_firstname').value = survey.ownerInfo?.firstname || survey.firstname || '';
        document.getElementById('edit_middlename').value = survey.ownerInfo?.middlename || survey.middlename || '';
        document.getElementById('edit_lastname').value = survey.ownerInfo?.lastname || survey.lastname || '';
        document.getElementById('edit_suffix').value = survey.ownerInfo?.suffix || survey.suffix || '';
        document.getElementById('edit_contact_number').value = survey.ownerInfo?.contact_number || survey.contact_number || '';

        // Populate Household Information
        document.getElementById('edit_household_number').value = survey.householdInfo?.household_number || survey.household_number || '';
        document.getElementById('edit_household_type').value = survey.householdInfo?.household_type || survey.household_type || '';
        document.getElementById('edit_purok').value = survey.householdInfo?.purok || survey.purok || '';
        document.getElementById('edit_survey_date').value = survey.householdInfo?.survey_date || survey.survey_date || '';

        // Populate Animals
        this.populateAnimalsInModal(survey.animals || []);
    }

    populateAnimalsInModal(animals) {
        const container = document.getElementById('edit_animals_container');
        container.innerHTML = '';

        if (animals.length === 0) {
            // Add one empty animal entry if none exist
            this.addAnimalEntryToModal(container, 0, {});
        } else {
            animals.forEach((animal, index) => {
                this.addAnimalEntryToModal(container, index, animal);
            });
        }
    }

    addAnimalEntryToModal(container, index, animal) {
        const animalEntry = document.createElement('div');
        animalEntry.className = 'animal-entry-edit card mb-3';
        animalEntry.innerHTML = `
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Animal ${index + 1}</h6>
                    ${index > 0 ? `<button type="button" class="btn btn-danger btn-sm remove-edit-animal" data-index="${index}">
                        <i class="fas fa-trash"></i> Remove
                    </button>` : ''}
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control edit-animal-name" value="${animal.name || ''}" placeholder="Animal name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type <span class="required-asterisk">*</span></label>
                        <select class="form-select edit-animal-type" required>
                            <option value="">Select Type</option>
                            <option value="Dog" ${animal.type === 'Dog' ? 'selected' : ''}>Dog</option>
                            <option value="Cat" ${animal.type === 'Cat' ? 'selected' : ''}>Cat</option>
                            <option value="Buffalo" ${animal.type === 'Buffalo' ? 'selected' : ''}>Buffalo</option>
                            <option value="Cattle" ${animal.type === 'Cattle' ? 'selected' : ''}>Cattle</option>
                            <option value="Goat" ${animal.type === 'Goat' ? 'selected' : ''}>Goat</option>
                            <option value="Horse" ${animal.type === 'Horse' ? 'selected' : ''}>Horse</option>
                            <option value="Sheep" ${animal.type === 'Sheep' ? 'selected' : ''}>Sheep</option>
                            <option value="Swine" ${animal.type === 'Swine' ? 'selected' : ''}>Swine</option>
                            <option value="Chicken" ${animal.type === 'Chicken' ? 'selected' : ''}>Chicken</option>
                            <option value="Duck" ${animal.type === 'Duck' ? 'selected' : ''}>Duck</option>
                            <option value="Goose" ${animal.type === 'Goose' ? 'selected' : ''}>Goose</option>
                            <option value="Turkey" ${animal.type === 'Turkey' ? 'selected' : ''}>Turkey</option>
                            <option value="Quail" ${animal.type === 'Quail' ? 'selected' : ''}>Quail</option>
                            <option value="other" ${animal.type === 'other' ? 'selected' : ''}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 other-type-wrapper" style="display: ${animal.type === 'other' ? 'block' : 'none'};">
                        <label class="form-label">Other Type</label>
                        <input type="text" class="form-control edit-animal-other-type" value="${animal.other_type || ''}" placeholder="Specify if other">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Breed</label>
                        <input type="text" class="form-control edit-animal-breed" value="${animal.breed || ''}" placeholder="Animal breed">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate</label>
                        <input type="month" class="form-control edit-animal-birthdate" value="${animal.birthdate || ''}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Age</label>
                        <div class="input-group">
                            <input type="number" class="form-control edit-animal-age-number" value="${this.extractAgeNumber(animal.age) || ''}" placeholder="Age">
                            <select class="form-select edit-animal-age-unit">
                                <option value="weeks" ${this.extractAgeUnit(animal.age) === 'weeks' ? 'selected' : ''}>Weeks</option>
                                <option value="months" ${this.extractAgeUnit(animal.age) === 'months' ? 'selected' : ''}>Months</option>
                                <option value="years" ${this.extractAgeUnit(animal.age) === 'years' ? 'selected' : ''}>Years</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender</label>
                        <select class="form-select edit-animal-gender">
                            <option value="">Select Gender</option>
                            <option value="Male" ${animal.gender === 'Male' ? 'selected' : ''}>Male</option>
                            <option value="Female" ${animal.gender === 'Female' ? 'selected' : ''}>Female</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity <span class="required-asterisk">*</span></label>
                        <input type="number" class="form-control edit-animal-quantity" value="${animal.quantity || '1'}" required min="1">
                    </div>
                    <div class="col-md-6 vaccination-status-wrapper" style="display: ${(animal.type === 'Dog' || animal.type === 'Cat') ? 'block' : 'none'};">
                        <label class="form-label">Vaccination Status <span class="required-asterisk">*</span></label>
                        <select class="form-select edit-animal-vaccination-status" ${(animal.type === 'Dog' || animal.type === 'Cat') ? 'required' : ''}>
                            <option value="">Select Status</option>
                            <option value="Vaccinated" ${animal.vaccination_status === 'Vaccinated' ? 'selected' : ''}>Vaccinated</option>
                            <option value="Unvaccinated" ${animal.vaccination_status === 'Unvaccinated' ? 'selected' : ''}>Unvaccinated</option>
                        </select>
                    </div>
                    <div class="col-md-12 vaccination-date-wrapper" style="display: ${animal.vaccination_status === 'Vaccinated' ? 'block' : 'none'};">
                        <label class="form-label">Vaccination Date <span class="required-asterisk">*</span></label>
                        <input type="date" class="form-control edit-animal-vaccination-date" value="${animal.vaccination_date || ''}" ${animal.vaccination_status === 'Vaccinated' ? 'required' : ''}>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(animalEntry);

        // Add event listener for remove button
        const removeBtn = animalEntry.querySelector('.remove-edit-animal');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                animalEntry.remove();
                this.updateAnimalNumbers();
            });
        }

        // Conditional field visibility
        const typeSelect = animalEntry.querySelector('.edit-animal-type');
        const otherTypeWrapper = animalEntry.querySelector('.other-type-wrapper');
        const vaccinationStatusWrapper = animalEntry.querySelector('.vaccination-status-wrapper');
        const vaccinationStatusSelect = animalEntry.querySelector('.edit-animal-vaccination-status');
        const vaccinationDateWrapper = animalEntry.querySelector('.vaccination-date-wrapper');
        const vaccinationDateInput = animalEntry.querySelector('.edit-animal-vaccination-date');

        const updateConditionalFields = () => {
            const selectedType = typeSelect.value;
            otherTypeWrapper.style.display = selectedType === 'other' ? 'block' : 'none';

            const isDogOrCat = selectedType === 'Dog' || selectedType === 'Cat';
            vaccinationStatusWrapper.style.display = isDogOrCat ? 'block' : 'none';
            
            // Update required attribute for vaccination status
            if (vaccinationStatusSelect) {
                vaccinationStatusSelect.required = isDogOrCat;
            }
            
            if (!isDogOrCat) {
                vaccinationDateWrapper.style.display = 'none';
                if (vaccinationDateInput) {
                    vaccinationDateInput.required = false;
                }
            }

            if (isDogOrCat && vaccinationStatusSelect && vaccinationStatusSelect.value === 'Vaccinated') {
                vaccinationDateWrapper.style.display = 'block';
                if (vaccinationDateInput) {
                    vaccinationDateInput.required = true;
                }
            } else if (isDogOrCat && vaccinationStatusSelect && vaccinationStatusSelect.value !== 'Vaccinated') {
                vaccinationDateWrapper.style.display = 'none';
                if (vaccinationDateInput) {
                    vaccinationDateInput.required = false;
                }
            }
        };

        typeSelect.addEventListener('change', updateConditionalFields);
        if (vaccinationStatusSelect) {
            vaccinationStatusSelect.addEventListener('change', () => {
                vaccinationDateWrapper.style.display = vaccinationStatusSelect.value === 'Vaccinated' ? 'block' : 'none';
                // Update required attribute for vaccination date
                if (vaccinationDateInput) {
                    vaccinationDateInput.required = vaccinationStatusSelect.value === 'Vaccinated';
                }
            });
        }

        // Initialize state
        updateConditionalFields();

        // Apply auto-capitalization to text inputs in this animal entry
        const textInputs = animalEntry.querySelectorAll('input[type="text"]');
        const capitalizeWords = (str) => {
            return str.replace(/\b\w/g, (char) => char.toUpperCase());
        };

        const handleInput = (e) => {
            const input = e.target;
            const cursorPosition = input.selectionStart;
            const originalValue = input.value;
            const capitalizedValue = capitalizeWords(originalValue);
            
            if (originalValue !== capitalizedValue) {
                input.value = capitalizedValue;
                input.setSelectionRange(cursorPosition, cursorPosition);
            }
        };

        textInputs.forEach(input => {
            input.addEventListener('input', handleInput);
            input.addEventListener('blur', handleInput);
        });
    }

    extractAgeNumber(age) {
        if (!age) return '';
        const match = age.toString().match(/^(\d+)/);
        return match ? match[1] : '';
    }

    extractAgeUnit(age) {
        if (!age) return '';
        const match = age.toString().match(/\s*(\w+)$/);
        return match ? match[1] : '';
    }

    updateAnimalNumbers() {
        const entries = document.querySelectorAll('.animal-entry-edit');
        entries.forEach((entry, index) => {
            const title = entry.querySelector('h6');
            if (title) title.textContent = `Animal ${index + 1}`;
            
            const removeBtn = entry.querySelector('.remove-edit-animal');
            if (removeBtn) {
                removeBtn.dataset.index = index;
                if (index === 0) {
                    removeBtn.style.display = 'none';
                } else {
                    removeBtn.style.display = 'block';
                }
            }
        });
    }

    async saveSurveyChanges() {
        try {
            // Validate form
            const form = document.getElementById('editSurveyForm');
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            // Collect all the edited data
            const editedData = {
                barangayInfo: {
                    barangay_name: document.getElementById('edit_barangay_name').value,
                    zipcode: document.getElementById('edit_zipcode').value,
                    city: document.getElementById('edit_city').value,
                    province: document.getElementById('edit_province').value
                },
                ownerInfo: {
                    firstname: document.getElementById('edit_firstname').value,
                    middlename: document.getElementById('edit_middlename').value,
                    lastname: document.getElementById('edit_lastname').value,
                    suffix: document.getElementById('edit_suffix').value,
                    contact_number: document.getElementById('edit_contact_number').value
                },
                householdInfo: {
                    household_number: document.getElementById('edit_household_number').value,
                    household_type: document.getElementById('edit_household_type').value,
                    purok: document.getElementById('edit_purok').value,
                    survey_date: document.getElementById('edit_survey_date').value
                },
                animals: []
            };

            // Collect animal data
            const animalEntries = document.querySelectorAll('.animal-entry-edit');
            animalEntries.forEach((entry, index) => {
                const ageNumber = entry.querySelector('.edit-animal-age-number').value;
                const ageUnit = entry.querySelector('.edit-animal-age-unit').value;
                const age = ageNumber && ageUnit ? `${ageNumber} ${ageUnit}` : '';

                const animal = {
                    name: entry.querySelector('.edit-animal-name').value,
                    type: entry.querySelector('.edit-animal-type').value,
                    other_type: entry.querySelector('.edit-animal-other-type').value,
                    breed: entry.querySelector('.edit-animal-breed').value,
                    birthdate: entry.querySelector('.edit-animal-birthdate').value,
                    age: age,
                    gender: entry.querySelector('.edit-animal-gender').value,
                    quantity: entry.querySelector('.edit-animal-quantity').value,
                    vaccination_status: entry.querySelector('.edit-animal-vaccination-status').value,
                    vaccination_date: entry.querySelector('.edit-animal-vaccination-date').value
                };

                editedData.animals.push(animal);
            });

            // Also include flat data for backward compatibility
            Object.assign(editedData, {
                barangay_name: editedData.barangayInfo.barangay_name,
                zipcode: editedData.barangayInfo.zipcode,
                city: editedData.barangayInfo.city,
                province: editedData.barangayInfo.province,
                firstname: editedData.ownerInfo.firstname,
                middlename: editedData.ownerInfo.middlename,
                lastname: editedData.ownerInfo.lastname,
                suffix: editedData.ownerInfo.suffix,
                contact_number: editedData.ownerInfo.contact_number,
                household_number: editedData.householdInfo.household_number,
                household_type: editedData.householdInfo.household_type,
                purok: editedData.householdInfo.purok,
                survey_date: editedData.householdInfo.survey_date
            });

            // Update the survey in IndexedDB
            const survey = this.surveys.find(s => s.id === this.currentEditingSurveyId);
            if (survey) {
                // Preserve the original ID, status, and timestamps
                const updatedSurvey = {
                    ...survey,
                    ...editedData,
                    lastModified: new Date().toISOString()
                };

                // Update in IndexedDB
                await offlineStorage.updateSurvey(this.currentEditingSurveyId, updatedSurvey);

                // Update in local array
                Object.assign(survey, updatedSurvey);

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('editSurveyModal'));
                modal.hide();

                // Show success message
                this.showNotification('Survey updated successfully!', 'success');

                // Refresh the UI
                this.renderSurveys();
            }

        } catch (error) {
            console.error('Error saving survey changes:', error);
            this.showNotification('Error saving changes: ' + error.message, 'error');
        }
    }



    updateSurveyInList(surveyId, status) {
        const survey = this.surveys.find(s => s.id === surveyId);
        if (survey) {
            survey.status = status;
            this.renderSurveys();
        }
    }

    removeSurveyFromList(surveyId) {
        this.surveys = this.surveys.filter(s => s.id !== surveyId);
        this.filterSurveys();
    }

    setupAutoCapitalization() {
        // Function to capitalize first letter of each word
        const capitalizeWords = (str) => {
            return str.replace(/\b\w/g, (char) => char.toUpperCase());
        };

        // Function to handle input events
        const handleInput = (e) => {
            const input = e.target;
            const cursorPosition = input.selectionStart;
            const originalValue = input.value;
            const capitalizedValue = capitalizeWords(originalValue);
            
            if (originalValue !== capitalizedValue) {
                input.value = capitalizedValue;
                // Restore cursor position
                input.setSelectionRange(cursorPosition, cursorPosition);
            }
        };

        // Add event listeners to all text inputs in the edit modal
        const editModal = document.getElementById('editSurveyModal');
        if (editModal) {
            // Listen for when modal is shown to setup capitalization
            editModal.addEventListener('shown.bs.modal', () => {
                const textInputs = editModal.querySelectorAll('input[type="text"]:not([readonly])');
                textInputs.forEach(input => {
                    input.addEventListener('input', handleInput);
                    input.addEventListener('blur', handleInput);
                });
            });

            // Clean up event listeners when modal is hidden
            editModal.addEventListener('hidden.bs.modal', () => {
                const textInputs = editModal.querySelectorAll('input[type="text"]:not([readonly])');
                textInputs.forEach(input => {
                    input.removeEventListener('input', handleInput);
                    input.removeEventListener('blur', handleInput);
                });
            });
        }
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new PendingSurveysManager();
});
