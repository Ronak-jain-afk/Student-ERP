document.addEventListener('DOMContentLoaded', () => {
    const firstInvalid = document.querySelector('[aria-invalid="true"]');

    if (firstInvalid instanceof HTMLElement) {
        firstInvalid.focus({ preventScroll: false });
    }
});
