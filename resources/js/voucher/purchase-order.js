

let dateMask = document.getElementById('date-mask');
class DateInput {
    constructor(selector, options = {}) {
        this.inputs = typeof selector === 'string'
            ? document.querySelectorAll(selector)
            : [selector];

        this.maxDay = 31;
        this.maxMonth = 12;

        // Optional default year to auto-fill
        this.defaultYear = options.year || null;

        this.inputs.forEach(input => {
            input.addEventListener("input", this.handleInput.bind(this));
        });
    }

    handleInput(e) {
        const input = e.target;
        let value = input.value;

        // Remove unwanted chars
        value = value.replace(/[^\d\/]/g, "");

        // Split parts
        let parts = value.split("/").map(v => v.replace(/\D/g, ""));

        // Limit digits
        if (parts[0]) parts[0] = parts[0].slice(0, 2);
        if (parts[1]) parts[1] = parts[1].slice(0, 2);
        if (parts[2]) parts[2] = parts[2].slice(0, 4);

        // Insert slashes after 2 digits day/month
        let formatted = "";
        if (parts[0]) formatted += parts[0];
        if (parts[0] && parts[0].length === 2) formatted += " / ";
        if (parts[1]) formatted += parts[1];
        if (parts[1] && parts[1].length === 2) formatted += " / ";
        
        // Auto-fill default year if set and user has typed day/month fully
        if (this.defaultYear && parts[0] && parts[0].length === 2 && parts[1] && parts[1].length === 2) {
            formatted += this.defaultYear;
        } else if (parts[2]) {
            formatted += parts[2];
        }

        input.value = formatted;
    }
}

// Usage with default year
new DateInput(dateMask, { year: 2025 });
