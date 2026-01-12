// ===== Sweet Alert Helper =====
window.showAlert = function (options) {
    const event = new CustomEvent('sweet-alert', {
        detail: {
            type: options.type || 'success',
            title: options.title || '',
            message: options.message || '',
            duration: options.duration || 3000,
            autoClose: options.autoClose !== false,
            onConfirm: options.onConfirm || null
        }
    });
    window.dispatchEvent(event);
};

// ===== Utility Functions =====

// Format number as Indonesian Rupiah
window.formatCurrency = function (amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
};

// Format date to Indonesian locale
window.formatDate = function (date, options = {}) {
    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        ...options
    }).format(new Date(date));
};

// Debounce function for performance
window.debounce = function (func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

// Copy text to clipboard
window.copyToClipboard = async function (text) {
    try {
        await navigator.clipboard.writeText(text);
        window.showAlert({
            type: 'success',
            message: 'Berhasil disalin ke clipboard!'
        });
        return true;
    } catch (err) {
        console.error('Failed to copy:', err);
        window.showAlert({
            type: 'error',
            message: 'Gagal menyalin ke clipboard'
        });
        return false;
    }
};

// Smooth scroll to element
window.scrollToElement = function (selector, offset = 80) {
    const element = document.querySelector(selector);
    if (element) {
        const top = element.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({
            top,
            behavior: 'smooth'
        });
    }
};

console.log('Theme utilities loaded');
