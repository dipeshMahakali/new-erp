export function dateMask(date) {
    if (date) {
        date.addEventListener('input', event => {
            date.value = formatDate(event.target.value, {
                delimiter: '-',
                datePattern: ['d', 'm', 'Y']
            });
        });

        registerCursorTracker({
            input: date,
            delimiter: '-'
        });
    }
}

export function formatDateToYMD(dateStr) {
    const parts = dateStr.split('-');
    if (parts.length === 3) {
        const [day, month, year] = parts;
        if (day.length === 2 && month.length === 2 && year.length === 4) {
            return `${year}-${month}-${day}`;
        }
    }
    return dateStr; 
}

export function formatDateToDMY(dateStr) {
    const parts = dateStr.split('-');
    if (parts.length === 3) {
        const [year, month, day] = parts;
        if (day.length === 2 && month.length === 2 && year.length === 4) {
            return `${day}-${month}-${year}`;
        }
    }
    return dateStr; // fallback if format is not correct
}



export function calculateDueDate(baseDateStr, daysToAdd) {
    // baseDateStr in format DD-MM-YYYY
    const [day, month, year] = baseDateStr.split('-').map(Number);
    const baseDate = new Date(year, month - 1, day); // JS months are 0-based

    baseDate.setDate(baseDate.getDate() + Number(daysToAdd));

    // Format result as DD-MM-YYYY
    const dd = String(baseDate.getDate()).padStart(2, '0');
    const mm = String(baseDate.getMonth() + 1).padStart(2, '0');
    const yyyy = baseDate.getFullYear();

    return `${dd}-${mm}-${yyyy}`;
}

export function isWithinFY(dateInput, financialYearStart, financialYearEnd) {
    if (!dateInput || !financialYearStart || !financialYearEnd) return false;
    const date = new Date(dateInput);
    return date >= new Date(financialYearStart) && date <= new Date(financialYearEnd);
}

export function isValidDateDMY(dateStr) {
    // Regex to match DD-MM-YYYY
    const regex = /^(\d{2})-(\d{2})-(\d{4})$/;
    const match = dateStr.match(regex);
  
    if (!match) return false; // format not matched
  
    const day = parseInt(match[1], 10);
    const month = parseInt(match[2], 10);
    const year = parseInt(match[3], 10);
  
    // Check valid ranges
    if (month < 1 || month > 12) return false;
  
    const daysInMonth = new Date(year, month, 0).getDate(); // last day of month
    if (day < 1 || day > daysInMonth) return false;
  
    return true;
  }