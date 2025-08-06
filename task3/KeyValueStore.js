/**
 * In-Memory Key-Value Store with TTL support
 */
class KeyValueStore {
    constructor() {
        this.store = new Map();
        this.ttlMap = new Map(); // To track TTLs
    }

    /**
     * Set a key-value pair with optional TTL (in milliseconds)
     * @param {string} key - The key to set
     * @param {*} value - The value to store
     * @param {number} [ttl] - Optional time-to-live in milliseconds
     */
    set(key, value, ttl = null) {
        // Store the value
        this.store.set(key, value);
        
        // Clear any existing TTL for this key
        this._clearTTL(key);
        
        // Set new TTL if provided
        if (ttl && typeof ttl === 'number' && ttl > 0) {
            const timer = setTimeout(() => {
                this.delete(key);
            }, ttl);
            
            this.ttlMap.set(key, {
                timer,
                expiry: Date.now() + ttl
            });
        }
        
        return true;
    }

    /**
     * Get a value by key
     * @param {string} key - The key to retrieve
     * @returns {*|null} The stored value or null if not found/expired
     */
    get(key) {
        // Check if key exists and hasn't expired
        if (this.store.has(key)) {
            return this.store.get(key);
        }
        return null;
    }

    /**
     * Delete a key-value pair
     * @param {string} key - The key to delete
     * @returns {boolean} True if the key existed and was deleted, false otherwise
     */
    delete(key) {
        this._clearTTL(key);
        return this.store.delete(key);
    }

    /**
     * Clear all stored data
     */
    clear() {
        // Clear all timeouts
        for (const [key] of this.ttlMap) {
            this._clearTTL(key);
        }
        
        // Clear the store
        this.store.clear();
    }

    /**
     * Check if a key exists
     * @param {string} key - The key to check
     * @returns {boolean} True if the key exists and is not expired
     */
    has(key) {
        return this.store.has(key);
    }

    /**
     * Get time remaining in milliseconds until key expiration
     * @param {string} key - The key to check
     * @returns {number|null} Remaining TTL in milliseconds, or null if no TTL or key doesn't exist
     */
    getTTL(key) {
        if (!this.ttlMap.has(key) || !this.store.has(key)) {
            return null;
        }
        
        const ttlData = this.ttlMap.get(key);
        return Math.max(0, ttlData.expiry - Date.now());
    }

    /**
     * Clear TTL for a key
     * @private
     * @param {string} key - The key to clear TTL for
     */
    _clearTTL(key) {
        if (this.ttlMap.has(key)) {
            clearTimeout(this.ttlMap.get(key).timer);
            this.ttlMap.delete(key);
        }
    }
}

module.exports = KeyValueStore;
