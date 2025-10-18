/* Lightweight IndexedDB helper for offline auth caching */
(function() {
  const DB_NAME = 'furever-auth';
  const DB_VERSION = 1;
  const STORE = 'profiles';

  function openDb() {
    return new Promise((resolve, reject) => {
      const request = indexedDB.open(DB_NAME, DB_VERSION);
      request.onupgradeneeded = function(event) {
        const db = event.target.result;
        if (!db.objectStoreNames.contains(STORE)) {
          const store = db.createObjectStore(STORE, { keyPath: 'key' });
          store.createIndex('byEmailRole', 'key', { unique: true });
        }
      };
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  function makeKey(email, role) {
    return `${(email || '').toLowerCase()}::${(role || '').toLowerCase()}`;
  }

  async function saveAuthProfile(profile) {
    try {
      const db = await openDb();
      const tx = db.transaction(STORE, 'readwrite');
      const store = tx.objectStore(STORE);
      const key = makeKey(profile.email, profile.role);
      const record = {
        key,
        email: (profile.email || '').toLowerCase(),
        role: (profile.role || '').toLowerCase(),
        name: profile.name || '',
        userId: profile.userId || null,
        savedAt: Date.now()
      };
      store.put(record);
      return tx.complete;
    } catch (_) {
      // no-op
    }
  }

  async function getAuthProfileByEmailRole(email, role) {
    try {
      const db = await openDb();
      const tx = db.transaction(STORE, 'readonly');
      const store = tx.objectStore(STORE);
      const key = makeKey(email, role);
      return new Promise((resolve, reject) => {
        const req = store.get(key);
        req.onsuccess = () => resolve(req.result || null);
        req.onerror = () => reject(req.error);
      });
    } catch (_) {
      return null;
    }
  }

  window.FurEverIDBAuth = {
    saveAuthProfile,
    getAuthProfileByEmailRole
  };
})();


