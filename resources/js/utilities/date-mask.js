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