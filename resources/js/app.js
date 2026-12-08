import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();

const parseJson = (id) => {
    const element = document.getElementById(id);

    if (! element) {
        return null;
    }

    try {
        return JSON.parse(element.textContent);
    } catch {
        return null;
    }
};

const initRevenueChart = () => {
    const canvas = document.getElementById('revenueChart');
    const data = parseJson('revenueChartData');

    if (! canvas || ! data || ! window.Chart) {
        return;
    }

    const context = canvas.getContext('2d');
    const gradient = context.createLinearGradient(0, 0, 0, 320);
    gradient.addColorStop(0, 'rgba(65, 118, 58, 0.28)');
    gradient.addColorStop(1, 'rgba(65, 118, 58, 0)');

    new Chart(context, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Chiffre d’affaires',
                    data: data.revenue,
                    borderColor: '#41763a',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: '#0f2110',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f2110',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: (context) =>
                            new Intl.NumberFormat('fr-FR', {
                                style: 'currency',
                                currency: 'EUR',
                                maximumFractionDigits: 0,
                            }).format(context.parsed.y),
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: '#a8a29e', font: { size: 11 }, maxRotation: 0 },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(120, 113, 108, 0.12)', drawTicks: false },
                    border: { display: false },
                    ticks: {
                        color: '#a8a29e',
                        font: { size: 11 },
                        callback: (value) =>
                            new Intl.NumberFormat('fr-FR', {
                                notation: 'compact',
                                style: 'currency',
                                currency: 'EUR',
                                maximumFractionDigits: 0,
                            }).format(value),
                    },
                },
            },
        },
    });
};

const initStatusChart = () => {
    const canvas = document.getElementById('statusChart');
    const data = parseJson('ordersStatusData');

    if (! canvas || ! data || ! window.Chart) {
        return;
    }

    const colors = {
        pending: '#f59e0b',
        processing: '#0ea5e9',
        shipped: '#6366f1',
        delivered: '#10b981',
        cancelled: '#f43f5e',
    };

    new Chart(canvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: data.labels,
            datasets: [
                {
                    data: data.values,
                    backgroundColor: data.statuses.map((status) => colors[status] ?? '#a8a29e'),
                    borderWidth: 0,
                    hoverOffset: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        color: '#57534e',
                        font: { size: 11, weight: '500' },
                    },
                },
                tooltip: {
                    backgroundColor: '#0f2110',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                },
            },
        },
    });
};

const initCharts = () => {
    initRevenueChart();
    initStatusChart();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCharts);
} else {
    initCharts();
}

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

const setSubmitLoading = (form, loading) => {
    const button = form.querySelector('[data-submit-button], button[type="submit"]');

    if (! button) {
        return;
    }

    if (loading) {
        button.dataset.wasDisabled = button.disabled ? '1' : '0';
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
    } else {
        button.disabled = button.dataset.wasDisabled === '1';
        button.removeAttribute('aria-busy');
    }
};

const requestJson = async (url, formData) => {
    const response = await fetch(url, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
        },
    });

    let data = {};

    try {
        data = await response.json();
    } catch {
        data = {};
    }

    return { response, data };
};

const errorMessageFrom = (data) => {
    if (typeof data?.message === 'string' && data.message !== '') {
        return data.message;
    }

    const firstError = Object.values(data?.errors ?? {}).flat()[0];

    return typeof firstError === 'string' ? firstError : 'Une erreur est survenue. Réessayez.';
};

const formErrorContainer = (form) => form.parentElement?.querySelector('[data-form-errors]')
    ?? document.querySelector('[data-form-errors]');

const showFormErrors = (form, data) => {
    const container = formErrorContainer(form);

    if (! container) {
        showToast(errorMessageFrom(data), 'error');

        return;
    }

    const message = container.querySelector('[data-form-error-message]');

    if (message) {
        message.textContent = errorMessageFrom(data);
    }

    container.classList.remove('hidden');
    container.classList.add('flex');
};

const clearFormErrors = (form) => {
    const container = formErrorContainer(form);

    if (! container) {
        return;
    }

    container.classList.add('hidden');
    container.classList.remove('flex');
};

let toastTimer;

const showToast = (message, type = 'success') => {
    const toast = document.getElementById('ajax-toast');

    if (! toast) {
        return;
    }

    const icon = toast.querySelector('[data-toast-icon]');
    const successIcon = toast.querySelector('[data-toast-success]');
    const errorIcon = toast.querySelector('[data-toast-error]');
    const text = toast.querySelector('[data-toast-message]');

    if (text) {
        text.textContent = message;
    }

    if (icon) {
        icon.classList.toggle('bg-rose-50', type === 'error');
        icon.classList.toggle('text-rose-600', type === 'error');
        icon.classList.toggle('bg-brand-50', type !== 'error');
        icon.classList.toggle('text-brand-700', type !== 'error');
    }

    successIcon?.classList.toggle('hidden', type === 'error');
    errorIcon?.classList.toggle('hidden', type !== 'error');

    toast.classList.remove('hidden');

    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.add('hidden'), 5000);
};

window.showToast = showToast;

const updateCartCounts = (count) => {
    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
        badge.textContent = count > 9 ? '9+' : String(count);
        badge.hidden = count < 1;
    });
};

const replaceCartContent = (html) => {
    const current = document.getElementById('cart-content');

    if (! current || ! html) {
        return;
    }

    const template = document.createElement('template');
    template.innerHTML = html.trim();

    if (template.content.firstElementChild) {
        current.replaceWith(template.content.firstElementChild);
    }
};

const submitAjaxForm = async (form) => {
    if (form.dataset.submitting === '1') {
        return;
    }

    form.dataset.submitting = '1';
    setSubmitLoading(form, true);
    clearFormErrors(form);

    try {
        const { data } = await requestJson(form.action, new FormData(form));

        if (data.redirect) {
            window.location.assign(data.redirect);

            return;
        }

        if (data.success) {
            window.location.assign(data.redirect ?? window.location.href);

            return;
        }

        showFormErrors(form, data);
    } catch {
        showFormErrors(form, { message: 'Connexion impossible. Vérifiez votre réseau et réessayez.' });
    } finally {
        form.dataset.submitting = '0';
        setSubmitLoading(form, false);
    }
};

const submitCartForm = async (form) => {
    if (form.dataset.submitting === '1') {
        return;
    }

    form.dataset.submitting = '1';
    setSubmitLoading(form, true);

    const formData = new FormData(form);

    if (document.getElementById('cart-content')) {
        formData.append('with_cart_html', '1');
    }

    try {
        const { response, data } = await requestJson(form.action, formData);

        if (! response.ok || data.success === false) {
            showToast(errorMessageFrom(data), 'error');

            return;
        }

        if (typeof data.cart_count === 'number') {
            updateCartCounts(data.cart_count);
        }

        replaceCartContent(data.cart_html);

        if (data.message) {
            showToast(data.message, 'success');
        }
    } catch {
        showToast('Connexion impossible. Vérifiez votre réseau et réessayez.', 'error');
    } finally {
        form.dataset.submitting = '0';
        setSubmitLoading(form, false);
    }
};

document.addEventListener('submit', (event) => {
    const ajaxForm = event.target.closest('form[data-ajax-form]');

    if (ajaxForm) {
        event.preventDefault();
        submitAjaxForm(ajaxForm);

        return;
    }

    const cartForm = event.target.closest('form[data-cart-form]');

    if (cartForm) {
        event.preventDefault();
        submitCartForm(cartForm);
    }
});

document.addEventListener('change', (event) => {
    const cartForm = event.target.closest('form[data-cart-form][data-cart-auto-submit]');

    if (cartForm) {
        submitCartForm(cartForm);
    }
});

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-toast-close]')) {
        document.getElementById('ajax-toast')?.classList.add('hidden');
    }
});
