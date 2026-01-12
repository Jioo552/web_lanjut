import './bootstrap';
import './theme'; // Import theme utilities (showAlert, formatCurrency, etc.)
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

// Use persist plugin
Alpine.plugin(persist);

// Store for UI state (simplified - no theme toggle)
Alpine.store('ui', {
	// Toast notifications
	showToast(message, type = 'success') {
		window.showAlert({ type, message });
	}
});

// Quick View functionality
window.quickView = {
	open: false,
	product: null,

	show(productData) {
		this.product = productData;
		this.open = true;
		document.body.style.overflow = 'hidden';
	},

	close() {
		this.open = false;
		this.product = null;
		document.body.style.overflow = '';
	}
};

// Fly to cart animation
window.flyToCart = function (element) {
	const cartIcon = document.querySelector('[data-lucide="shopping-cart"]')?.parentElement ||
		document.querySelector('a[href*="cart"]');

	if (!cartIcon || !element) return;

	const startRect = element.getBoundingClientRect();
	const endRect = cartIcon.getBoundingClientRect();

	// Create flying element
	const flyingEl = document.createElement('div');
	flyingEl.className = 'fixed z-[100] w-12 h-12 rounded-full bg-gradient-to-r from-violet-500 to-cyan-500 shadow-lg pointer-events-none';
	flyingEl.style.left = startRect.left + startRect.width / 2 - 24 + 'px';
	flyingEl.style.top = startRect.top + startRect.height / 2 - 24 + 'px';
	flyingEl.innerHTML = '<svg class="w-6 h-6 m-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>';
	document.body.appendChild(flyingEl);

	// Animate
	requestAnimationFrame(() => {
		flyingEl.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
		flyingEl.style.left = endRect.left + endRect.width / 2 - 24 + 'px';
		flyingEl.style.top = endRect.top + endRect.height / 2 - 24 + 'px';
		flyingEl.style.transform = 'scale(0.3)';
		flyingEl.style.opacity = '0';
	});

	// Remove after animation
	setTimeout(() => {
		flyingEl.remove();
		// Pulse the cart icon
		cartIcon.classList.add('animate-bounce');
		setTimeout(() => cartIcon.classList.remove('animate-bounce'), 500);
	}, 600);
};

// Format currency helper
window.formatRupiah = function (amount) {
	return new Intl.NumberFormat('id-ID', {
		style: 'currency',
		currency: 'IDR',
		minimumFractionDigits: 0,
		maximumFractionDigits: 0
	}).format(amount);
};

// Image lazy loading with modern approach
document.addEventListener('DOMContentLoaded', () => {
	// Lazy load images
	const lazyImages = document.querySelectorAll('img[data-src]');

	if ('IntersectionObserver' in window) {
		const imageObserver = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					const img = entry.target;
					img.src = img.dataset.src;
					img.classList.remove('skeleton');
					img.classList.add('loaded');
					imageObserver.unobserve(img);
				}
			});
		}, {
			rootMargin: '100px'
		});

		lazyImages.forEach(img => imageObserver.observe(img));
	} else {
		// Fallback for older browsers
		lazyImages.forEach(img => {
			img.src = img.dataset.src;
		});
	}

	// Initialize Lucide icons
	if (typeof lucide !== 'undefined') {
		lucide.createIcons();
	}
});

// Initialize Alpine
window.Alpine = Alpine;
Alpine.start();

// Re-initialize Lucide after Alpine updates DOM
document.addEventListener('alpine:initialized', () => {
	if (typeof lucide !== 'undefined') {
		lucide.createIcons();
	}
});

// Also reinitialize on turbo navigation if used
document.addEventListener('turbo:load', () => {
	if (typeof lucide !== 'undefined') {
		lucide.createIcons();
	}
});
