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
