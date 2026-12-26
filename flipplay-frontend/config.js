// config.js
const API_BASE_URL = 'http://localhost:8000/api';

function handleExpiredSession() {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userName');
    localStorage.removeItem('userId');
    alert('Sesi kamu telah berakhir atau tidak valid. Silakan login kembali.');
    window.location.href = 'login.html';
}

async function apiFetch(endpoint, options = {}) {
    const token = localStorage.getItem('token');
    const headers = {
        'Accept': 'application/json',
        ...options.headers,
    };

    if (!(options.body instanceof FormData) && options.body) {
        headers['Content-Type'] = 'application/json';
    }

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...options,
        headers,
    });

    if (response.status === 401 && !endpoint.includes('/auth/login')) {
        handleExpiredSession();
        throw new Error('Sesi berakhir, silakan login ulang.');
    }

    if (!response.ok) {
        const errorBody = await response.json().catch(() => null);
        const error = new Error(errorBody?.message || 'Terjadi kesalahan pada server');
        error.status = response.status;
        error.body = errorBody;
        throw error;
    }

    if (response.status === 204) return null;
    return response.json();
}

function showFieldErrors(form, errors) {
    if (!errors) return;
    Object.entries(errors).forEach(([field, messages]) => {
        const errorEl = form.querySelector(`#error-${field}`);
        if (errorEl) errorEl.textContent = messages[0];
    });
}

function clearFieldErrors(form) {
    form.querySelectorAll('[id^="error-"]').forEach(el => el.textContent = '');
}

async function logout() {
    try {
        await apiFetch('/auth/logout', { method: 'POST' });
    } catch (e) {
        // Tetap bersihkan sesi lokal
    } finally {
        localStorage.removeItem('token');
        localStorage.removeItem('userRole');
        localStorage.removeItem('userName');
        localStorage.removeItem('userId');
        window.location.href = 'login.html';
    }
}
