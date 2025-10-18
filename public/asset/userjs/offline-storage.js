// IndexedDB Service for Offline Survey Storage
class OfflineSurveyStorage {
    constructor() {
        this.dbName = 'FurEverCareDB';
        this.dbVersion = 1;
        this.storeName = 'pendingSurveys';
        this.db = null;
        this.init();
    }

    async init() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.dbVersion);

            request.onerror = () => {
                console.error('IndexedDB error:', request.error);
                reject(request.error);
            };

            request.onsuccess = () => {
                this.db = request.result;
                console.log('IndexedDB initialized successfully');
                resolve();
            };

            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                
                // Create the pending surveys store
                if (!db.objectStoreNames.contains(this.storeName)) {
                    const store = db.createObjectStore(this.storeName, { keyPath: 'id' });
                    
                    // Create indexes for efficient querying
                    store.createIndex('status', 'status', { unique: false });
                    store.createIndex('createdAt', 'createdAt', { unique: false });
                    store.createIndex('barangayName', 'barangayInfo.barangay_name', { unique: false });
                    store.createIndex('ownerName', 'ownerInfo.firstname', { unique: false });
                }
            };
        });
    }

    // Generate UUID for offline surveys
    generateUUID() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            const r = Math.random() * 16 | 0;
            const v = c == 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }

    // Save a survey to IndexedDB
    async saveSurvey(surveyData) {
        await this.init();
        
        const survey = {
            id: this.generateUUID(),
            status: 'offline',
            createdAt: new Date().toISOString(),
            lastModified: new Date().toISOString(),
            ...surveyData
        };

        // Debug: Log the survey data being saved
        console.log('Saving survey to IndexedDB:', JSON.stringify(survey, null, 2));
        
        // Debug: Check animal age data specifically
        if (survey.animals && survey.animals.length > 0) {
            console.log('Animal age data being saved to IndexedDB:');
            survey.animals.forEach((animal, index) => {
                console.log(`Animal ${index + 1} age:`, animal.age, 'Type:', typeof animal.age);
            });
        }

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readwrite');
            const store = transaction.objectStore(this.storeName);
            const request = store.add(survey);

            request.onsuccess = () => {
                console.log('Survey saved offline:', survey.id);
                resolve(survey.id);
            };

            request.onerror = () => {
                console.error('Error saving survey offline:', request.error);
                reject(request.error);
            };
        });
    }

    // Get all pending surveys
    async getPendingSurveys() {
        await this.init();
        
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readonly');
            const store = transaction.objectStore(this.storeName);
            const request = store.getAll();

            request.onsuccess = () => {
                const surveys = request.result.sort((a, b) => 
                    new Date(b.createdAt) - new Date(a.createdAt)
                );
                resolve(surveys);
            };

            request.onerror = () => {
                console.error('Error getting pending surveys:', request.error);
                reject(request.error);
            };
        });
    }

    // Get a specific survey by ID
    async getSurvey(id) {
        await this.init();
        
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readonly');
            const store = transaction.objectStore(this.storeName);
            const request = store.get(id);

            request.onsuccess = () => {
                resolve(request.result);
            };

            request.onerror = () => {
                console.error('Error getting survey:', request.error);
                reject(request.error);
            };
        });
    }

    // Update survey status
    async updateSurveyStatus(id, status) {
        await this.init();
        
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readwrite');
            const store = transaction.objectStore(this.storeName);
            
            // First get the survey
            const getRequest = store.get(id);
            
            getRequest.onsuccess = () => {
                const survey = getRequest.result;
                if (survey) {
                    survey.status = status;
                    survey.lastModified = new Date().toISOString();
                    
                    const putRequest = store.put(survey);
                    putRequest.onsuccess = () => resolve();
                    putRequest.onerror = () => reject(putRequest.error);
                } else {
                    reject(new Error('Survey not found'));
                }
            };
            
            getRequest.onerror = () => reject(getRequest.error);
        });
    }

    // Update entire survey
    async updateSurvey(id, updatedSurvey) {
        await this.init();
        
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readwrite');
            const store = transaction.objectStore(this.storeName);
            
            // Ensure the ID is preserved
            updatedSurvey.id = id;
            
            const putRequest = store.put(updatedSurvey);
            putRequest.onsuccess = () => {
                console.log('Survey updated in IndexedDB:', id);
                resolve();
            };
            putRequest.onerror = () => reject(putRequest.error);
        });
    }

    // Delete a survey from IndexedDB
    async deleteSurvey(id) {
        await this.init();
        
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([this.storeName], 'readwrite');
            const store = transaction.objectStore(this.storeName);
            const request = store.delete(id);

            request.onsuccess = () => {
                console.log('Survey deleted from IndexedDB:', id);
                resolve();
            };

            request.onerror = () => {
                console.error('Error deleting survey:', request.error);
                reject(request.error);
            };
        });
    }

    // Delete multiple surveys
    async deleteSurveys(ids) {
        await this.init();
        
        const promises = ids.map(id => this.deleteSurvey(id));
        return Promise.all(promises);
    }

    // Check if online
    isOnline() {
        return navigator.onLine;
    }

    // Get survey count
    async getSurveyCount() {
        const surveys = await this.getPendingSurveys();
        return surveys.length;
    }
}

// Initialize the offline storage
const offlineStorage = new OfflineSurveyStorage();

// Export for use in other files
window.OfflineSurveyStorage = OfflineSurveyStorage;
window.offlineStorage = offlineStorage;
