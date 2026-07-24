/*
This file controls the responsive menu, training buttons, and other common page actions.
The comments explain what the browser does after the user clicks something.
*/

// This waits until the HTML page is ready.
document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('menu-button');
    const navigation = document.getElementById('main-navigation');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', function () {
            const open = navigation.classList.toggle('open');
            menuButton.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('[data-auto-submit]').forEach(function (field) {
        field.addEventListener('change', function () {
            field.form.submit();
        });
    });

    document.querySelectorAll('[data-confirm]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm(button.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    const steps = Array.from(document.querySelectorAll('.training-step'));
    let stepIndex = 0;

    function showStep(index) {
        steps.forEach(function (step, current) {
            step.classList.toggle('active', current === index);
        });
        const counter = document.getElementById('training-counter');
        if (counter) counter.textContent = `Step ${index + 1} of ${steps.length}`;
    }

    const next = document.getElementById('training-next');
    const back = document.getElementById('training-back');
    if (steps.length && next && back) {
        showStep(0);
        next.addEventListener('click', function () {
            stepIndex = Math.min(steps.length - 1, stepIndex + 1);
            showStep(stepIndex);
        });
        back.addEventListener('click', function () {
            stepIndex = Math.max(0, stepIndex - 1);
            showStep(stepIndex);
        });
    }
});
