const KeyValueStore = require('./KeyValueStore');

// Create a new instance of the key-value store
const store = new KeyValueStore();

// Example 1: Basic operations
console.log('=== Basic Operations ===');
store.set('name', 'John');
console.log("Set: name = 'John'");
console.log('Get name:', store.get('name')); // Output: John
console.log('Has name?', store.has('name')); // Output: true

// Example 2: Delete operation
store.delete('name');
console.log('\nAfter delete:');
console.log('Get name:', store.get('name')); // Output: null
console.log('Has name?', store.has('name')); // Output: false

// Example 3: TTL (Time To Live)
console.log('\n=== TTL Example ===');
store.set('temp', 'This will expire', 3000); // Expires after 3 seconds
console.log('Get temp (immediately):', store.get('temp')); // Output: This will expire
console.log('TTL remaining:', store.getTTL('temp'), 'ms');

// Check after TTL expires
setTimeout(() => {
    console.log('\nAfter 4 seconds:');
    console.log('Get temp (after TTL):', store.get('temp')); // Output: null
    console.log('Has temp?', store.has('temp')); // Output: false
}, 4000);

// Example 4: Clear all data
console.log('\n=== Clear Example ===');
store.set('key1', 'value1');
store.set('key2', 'value2');
console.log('Before clear:');
console.log('key1:', store.get('key1')); // Output: value1
console.log('key2:', store.get('key2')); // Output: value2

store.clear();
console.log('After clear:');
console.log('key1:', store.get('key1')); // Output: null
console.log('key2:', store.get('key2')); // Output: null
