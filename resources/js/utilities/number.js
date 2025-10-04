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


export function toNumber(value, decimals = 2) {
    let num = parseFloat(value);
    // return num;
  if (isNaN(num)) num = 0;
  if (decimals !== null) num = Number(num.toFixed(decimals)); // rounding if needed
  return num;
}


export function formatIndianNumber(num, decimals = 2) {
     if (isNaN(num) || num === null) return '';

  let [intPart, decPart] = Number(num).toFixed(decimals).split('.');

  // If number has more than 3 digits
  if (intPart.length > 3) {
    const lastThree = intPart.slice(-3);
    const otherNumbers = intPart.slice(0, -3);
    const formattedInt = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
    return decPart ? formattedInt + '.' + decPart : formattedInt;
  } else {
    return decPart ? intPart + '.' + decPart : intPart;
  }
}

