document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.chapter-input').forEach(input => {
        let lastValue = input.value;

        input.addEventListener('focus', function () {
            lastValue = this.value;
        });

        input.addEventListener('blur', function () {
            if (this.value !== lastValue) {
                this.closest('form').submit();
            }
        });
    });
});