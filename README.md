# Coding Assessment

## Task 1: Generate Parentheses

### How to Run:
```bash
cd task1
node generateParentheses.js
```

### Output:
The script will output the results of `generateParentheses(3)`, `generateParentheses(1)`, and `generateParentheses(2)`.

## Task 2: Lightweight MVC Framework

### Requirements:
- PHP 7.4 or higher
- Web server (Apache/Nginx) or PHP's built-in server

### How to Run:
1. Install PHP and add it to your system PATH
2. Navigate to the task2 directory:
   ```bash
   cd task2
   ```
3. Start the PHP development server:
   ```bash
   php -S localhost:8000 -t public/
   ```
4. Open your browser and visit:
   - Home: http://localhost:8000
   - About: http://localhost:8000/about
   - Profile: http://localhost:8000/profile/1

### Key Features:
- Dynamic routing with parameters
- Controller-View architecture
- No external dependencies
- Simple configuration

## Task 3: In-Memory Key-Value Store

### How to Run:
```bash
cd task3
node example.js
```

### Output:
The script demonstrates:
1. Basic operations (set, get, delete)
2. TTL (Time To Live) functionality
3. Clear operation

## Notes:
- All code is well-commented for easy understanding
- The MVC framework follows PSR-4 autoloading standards
- The key-value store is implemented using ES6 classes and Map

## Testing:
- Task 1 and 3 can be tested directly with Node.js
- Task 2 requires PHP to be installed and configured
