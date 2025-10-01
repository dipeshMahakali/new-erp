export class DateInput {
    constructor(selector, financialYearStartDate, financialYearEndDate) {
        this.selector = selector;
        this.financialYearStartDate = new Date(financialYearStartDate);
        this.financialYearEndDate   = new Date(financialYearEndDate);

        this.init();
        // this.addBlurValidation(); // optional, you can remove if you want to call individually
    }

    init() {
        const self = this;

        $(document).on('keyup', this.selector, function (e) {
            self.handleKeyup(this, e);
        });
    }

    // addBlurValidation() {
    //     const self = this;
    //     $(document).on('blur', this.selector, function () {
    //         self.handleBlur(this);
    //     });
    // }

    handleKeyup(inputElement, e) {
        let input = inputElement.value;
        let currentDate = new Date();

        let currentYear = currentDate.getFullYear().toString();
        let financialStartYear = this.financialYearStartDate.getFullYear().toString();
        let financialEndYear   = this.financialYearEndDate.getFullYear().toString();

        let year = (currentYear === financialStartYear || currentYear === financialEndYear) 
            ? currentYear 
            : financialEndYear;

        if (input) {
            var values = input.split("-").map(v => v.replace(/\D/g, ""));
            if (values[1]) values[1] = this.checkValue(values[1], 12);
            if (values[0]) values[0] = this.checkValue(values[0], 31);

            if (values.length == 3) {
                if (e.key === "Backspace") {
                    values[2] = financialStartYear;
                } else {
                    values[2] = year;
                }
            }

            if (values[0]?.length === 2 && values[1]?.length === 2 && !values[2]) {
                values[2] = year;
            }

            var output = values.map((v, i) => v.length == 2 && i < 2 ? v + "-" : v);
            inputElement.value = output.join("").substr(0, 10);
        }
    }

    // handleBlur(inputElement) {
    //     let input = inputElement.value;
    //     if (!input) return;

    //     let parts = input.split("-");
    //     if (parts.length !== 3) {
    //         inputElement.value = "";
    //         return;
    //     }

    //     let day = parseInt(parts[0], 10);
    //     let month = parseInt(parts[1], 10);
    //     let year = parseInt(parts[2], 10);

    //     let date = new Date(year, month - 1, day); // month is 0-based
    //     if (
    //         date.getFullYear() !== year ||
    //         date.getMonth() !== (month - 1) ||
    //         date.getDate() !== day
    //     ) {
    //         inputElement.value = ""; // invalid date, clear
    //         if (typeof notyf !== 'undefined') {
    //             notyf.open({
    //                 type: 'error',
    //                 message: 'Invalid date! Please enter a valid date'
    //             });
    //         }
    //     }
    // }

    checkValue(str, max) {
        if (str.charAt(0) !== "0" || str == "00") {
            var num = parseInt(str);
            if (isNaN(num) || num <= 0 || num > max) num = 1;
            str = num > parseInt(max.toString().charAt(0)) && num.toString().length == 1 
                ? "0" + num 
                : num.toString();
        }
        return str;
    }
}
