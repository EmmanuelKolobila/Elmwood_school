/**
 * Elmwood International School Management System
 * Core Client Application Script
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto dismiss alerts after 6 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                alert.style.transition = 'opacity 0.4s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            }
        }, 6000);
    });

    // 2. Password Visibility Toggle
    const toggleBtns = document.querySelectorAll('.btn-toggle-password');
    toggleBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        });
    });

    // 3. Confirm Dialog on Dangerous Actions
    document.addEventListener('click', function (e) {
        const target = e.target.closest('[data-confirm]');
        if (target && target.tagName !== 'FORM') {
            const msg = target.getAttribute('data-confirm') || 'Are you sure you want to proceed with this action?';
            if (!confirm(msg)) {
                e.preventDefault();
                e.stopPropagation();
            }
        }
    });

    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-confirm]');
        if (form) {
            const msg = form.getAttribute('data-confirm') || 'Are you sure you want to proceed with this action?';
            if (!confirm(msg)) {
                e.preventDefault();
                e.stopPropagation();
            }
        }
    });

    // 4. Attach CSRF token to all standard AJAX Fetch requests
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        window.CSRF_TOKEN = csrfMeta.getAttribute('content');
    }

    // 5. Periodic Session Keepalive and Auto Token Refresh
    setInterval(pingSessionKeepalive, 10 * 60 * 1000);

    // Refresh token when tab becomes visible again after being idle
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            pingSessionKeepalive();
        }
    });
});

/**
 * Determine dynamic application base path for endpoints
 */
function getAppUrl(path) {
    const cleanPath = path.startsWith('/') ? path : '/' + path;
    const pathSegments = window.location.pathname.split('/').filter(Boolean);
    if (pathSegments.length > 0 && pathSegments[0].toLowerCase() === '1_elmwood') {
        return '/1_ElmWood' + cleanPath;
    }
    return cleanPath;
}

/**
 * Update CSRF token across DOM elements and global memory
 */
function updateCsrfToken(newToken) {
    if (!newToken) return;
    window.CSRF_TOKEN = newToken;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) {
        meta.setAttribute('content', newToken);
    }
    document.querySelectorAll('input[name="csrf_token"]').forEach(function (input) {
        input.value = newToken;
    });
}

/**
 * Background Keepalive Ping to extend session and refresh CSRF token
 */
async function pingSessionKeepalive() {
    try {
        const res = await fetch(getAppUrl('/session/keepalive'), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (res.ok) {
            const data = await res.json();
            if (data && data.csrf_token) {
                updateCsrfToken(data.csrf_token);
            }
        }
    } catch (e) {
        // Silently ignore background ping errors
    }
}

/**
 * Global helper for making authenticated JSON POST requests
 */
async function postData(url, data = {}) {
    let csrfToken = window.CSRF_TOKEN || '';
    if (!csrfToken) {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) csrfToken = meta.getAttribute('content');
    }

    const payload = Object.assign({}, data);
    if (!payload.csrf_token && csrfToken) {
        payload.csrf_token = csrfToken;
    }

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
    });

    if (response.status === 419) {
        await pingSessionKeepalive();
        console.warn('Security token was refreshed. Please re-submit.');
    }

    return await response.json();
}
