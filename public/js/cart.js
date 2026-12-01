document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const countBadge = document.getElementById('cart-count');

    // textContent (not innerHTML) so product names can never inject HTML
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toastEl = document.createElement('div');
        toastEl.className = `toast align-items-center text-bg-${type} border-0`;
        toastEl.setAttribute('role', 'alert');

        const wrapper = document.createElement('div');
        wrapper.className = 'd-flex';

        const body = document.createElement('div');
        body.className = 'toast-body';
        body.textContent = message;

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'btn-close btn-close-white me-2 m-auto';
        close.setAttribute('data-bs-dismiss', 'toast');

        wrapper.append(body, close);
        toastEl.append(wrapper);
        container.append(toastEl);

        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        new bootstrap.Toast(toastEl, { delay: 3000 }).show();
    }

    document.querySelectorAll('.add-to-cart-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });

                const data = await response.json();

                if (response.ok) {
                    countBadge.textContent = data.count;
                    showToast(data.message);
                } else {
                    showToast(data.message ?? 'Could not add to cart.', 'danger');
                }
            } catch (error) {
                showToast('Network error. Please try again.', 'danger');
            } finally {
                button.disabled = false;
            }
        });
    });
});