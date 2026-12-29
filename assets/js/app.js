document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-confirm]').forEach(function (button) {

        button.addEventListener('click', function (event) {

            if (!window.confirm(button.dataset.confirm)) {
                event.preventDefault();
            }

        });

    });

    document.querySelectorAll('[data-toast]').forEach(function (toast) {

        var closeButton = toast.querySelector('[data-toast-close]');
        var timeoutId;

        function closeToast() {

            if (toast.classList.contains('toast-hiding')) {
                return;
            }

            window.clearTimeout(timeoutId);
            toast.classList.add('toast-hiding');

            window.setTimeout(function () {
                toast.remove();
            }, 260);

        }

        if (closeButton) {
            closeButton.addEventListener('click', closeToast);
        }

        timeoutId = window.setTimeout(closeToast, 6000);

    });

});
