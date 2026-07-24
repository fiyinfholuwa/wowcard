(function () {
    var form = document.getElementById('newsletter-form');
    if (!form) {
        return;
    }

    function showToast(message, isError) {
        if (typeof Toastify === 'undefined') {
            return;
        }

        Toastify({
            text: message,
            duration: 3000,
            style: {
                background: isError
                    ? 'linear-gradient(to right, #DC143C, #D2691E)'
                    : 'linear-gradient(to right, #00b09b, #96c93d)',
            },
        }).showToast();
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        var emailInput = form.querySelector('input[name="email"]');
        var button = form.querySelector('button[type="submit"]');
        var originalButtonHtml = button ? button.innerHTML : null;

        if (button) {
            button.disabled = true;
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
            },
            body: JSON.stringify({ email: emailInput.value }),
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { ok: response.ok, data: data };
                });
            })
            .then(function (result) {
                if (result.ok) {
                    showToast(result.data.message || 'Thanks for subscribing!', false);
                    form.reset();
                } else {
                    var message = result.data.message || 'Something went wrong. Please try again.';
                    if (result.data.errors && result.data.errors.email) {
                        message = result.data.errors.email[0];
                    }
                    showToast(message, true);
                }
            })
            .catch(function () {
                showToast('Something went wrong. Please try again.', true);
            })
            .finally(function () {
                if (button) {
                    button.disabled = false;
                    button.innerHTML = originalButtonHtml;
                }
            });
    });
})();
