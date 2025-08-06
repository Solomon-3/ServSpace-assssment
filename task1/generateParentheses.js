/**
 * Generates all valid combinations of n pairs of parentheses.
 * @param {number} n - Number of pairs of parentheses
 * @return {string[]} Array of valid parentheses combinations
 */
function generateParentheses(n) {
    const result = [];
    
    /**
     * Helper function to generate parentheses combinations recursively
     * @param {string} current - Current combination being built
     * @param {number} open - Count of open parentheses used
     * @param {number} close - Count of close parentheses used
     */
    function backtrack(current, open, close) {
        // Base case: if we've used all pairs
        if (current.length === n * 2) {
            result.push(current);
            return;
        }
        
        // Add open parenthesis if we haven't used all open ones
        if (open < n) {
            backtrack(current + '(', open + 1, close);
        }
        
        // Add close parenthesis if we have more open than close
        if (close < open) {
            backtrack(current + ')', open, close + 1);
        }
    }
    
    // Start the backtracking with empty string and 0 open/close counts
    backtrack('', 0, 0);
    return result;
}

// Test cases
console.log("generateParentheses(3):", generateParentheses(3));
console.log("generateParentheses(1):", generateParentheses(1));
console.log("generateParentheses(2):", generateParentheses(2));

// Export the function for testing
module.exports = { generateParentheses };
