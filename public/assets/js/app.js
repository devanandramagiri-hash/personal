/**
 * Chess Academy – Main JavaScript
 */

'use strict';

// ──────────────────────────────────────────────────────────
// Dark / Light Mode Toggle
// ──────────────────────────────────────────────────────────
(function initTheme() {
    const saved = localStorage.getItem('ca_theme') || 'light';
    setTheme(saved);
})();

function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('ca_theme', theme);

    const toggleBtn = document.getElementById('themeToggle');
    if (toggleBtn) {
        toggleBtn.classList.toggle('active', theme === 'dark');
        toggleBtn.title = theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Theme toggle
    const toggleBtn = document.getElementById('themeToggle');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme');
            setTheme(current === 'dark' ? 'light' : 'dark');
        });
    }

    // ──────────────────────────────────────────────────────
    // Sidebar toggle (mobile)
    // ──────────────────────────────────────────────────────
    const sidebarToggle  = document.getElementById('sidebarToggle');
    const sidebar        = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }

    // ──────────────────────────────────────────────────────
    // Auto-dismiss alerts after 5 seconds
    // ──────────────────────────────────────────────────────
    document.querySelectorAll('.alert.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // ──────────────────────────────────────────────────────
    // Drag-and-drop upload zone
    // ──────────────────────────────────────────────────────
    const uploadZone = document.getElementById('uploadZone');
    if (uploadZone) {
        ['dragenter', 'dragover'].forEach(evt => {
            uploadZone.addEventListener(evt, e => {
                e.preventDefault();
                uploadZone.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            uploadZone.addEventListener(evt, e => {
                e.preventDefault();
                uploadZone.classList.remove('drag-over');
            });
        });

        uploadZone.addEventListener('drop', e => {
            const file = e.dataTransfer.files[0];
            const input = document.getElementById('screenshotFile');
            if (input && file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                input.dispatchEvent(new Event('change'));
            }
        });
    }

    // ──────────────────────────────────────────────────────
    // Confirm dangerous actions
    // ──────────────────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) e.preventDefault();
        });
    });

    // ──────────────────────────────────────────────────────
    // Form validation – disable submit on double-click
    // ──────────────────────────────────────────────────────
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('[type="submit"]');
            if (btn && !btn.disabled) {
                setTimeout(() => {
                    btn.disabled = true;
                    btn.style.opacity = '0.7';
                }, 0);
            }
        });
    });

    // ──────────────────────────────────────────────────────
    // Tooltip init (Bootstrap)
    // ──────────────────────────────────────────────────────
    document.querySelectorAll('[title]').forEach(el => {
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        }
    });
});

// ──────────────────────────────────────────────────────────
// Utility: Format currency client-side
// ──────────────────────────────────────────────────────────
function formatINR(amount) {
    return '₹' + parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}
