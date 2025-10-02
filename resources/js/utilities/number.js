export function generateRandom(min = 0, max = 100) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}


/**
 * Format a number from GET param or string to fixed decimals
 * @param {string|number} value - Value from GET param
 * @param {number} decimals - Number of decimals (default 2)
 * @returns {string} Formatted number as string with fixed decimals
 */
export function formatDecimal(value, decimals = 2) {
    if (value === null || value === undefined || value === '') return (0).toFixed(decimals);
    
    // Convert to number
    let num = Number(value.toString().replace(/,/g, '')); // remove commas if any
    
    if (isNaN(num)) return (0).toFixed(decimals);
    
    return num.toFixed(decimals);
}
