document.addEventListener('DOMContentLoaded', () => {
	dashifySearch.addShortcutKey();

	const overlay = document.querySelector('.dashify-search-overlay');
	if (!overlay) {
		return;
	}

	const menuItem = document.querySelector('.dashify-search-menu-item');
	const menuItemMobile = document.querySelector('.dashify-search-menu-item-mobile');
	const modalInput = document.querySelector('.dashify-search-modal input');

	if (menuItem) {
		menuItem.addEventListener('click', dashifySearch.openModal);
	}
	if (menuItemMobile) {
		menuItemMobile.addEventListener('click', dashifySearch.openModal);
	}
	overlay.addEventListener('click', dashifySearch.handleOverlayClick);

	// Opening and closing the modal with keyboard
	document.addEventListener('keydown', dashifySearch.handleOpenShortcut);
	document.addEventListener('keydown', dashifySearch.handleEscapeKey);

	// Alter what gets focused when the modal’s input is focused
	if (modalInput) {
		modalInput.addEventListener('focus', dashifySearch.handleModalInputFocus);
		modalInput.addEventListener('blur', dashifySearch.handleModalInputBlur);
		modalInput.addEventListener('keyup', dashifySearch.debounce(dashifySearch.search, 250));
	}
});

const dashifySearch = {
	searchRequestId: 0,
	loadingHtml: '<div class="dashify-search-loading"><div class="dashify-loader"></div></div>',
	/**
	 * Determine whether to show command symbol (Mac) or Ctrl (others) and place
	 * it in the search input.
	 */
	addShortcutKey: function () {
		const shortcutKey = document.getElementById('shortcut-key');
		if (!shortcutKey) {
			return;
		}

		function isMacOS() {
			if (navigator.userAgentData) {
				return navigator.userAgentData.platform === "macOS";
			} else {
				return /Mac|iPod|iPhone|iPad/.test(navigator.userAgent);
			}
		}

		if (isMacOS()) {
			shortcutKey.innerHTML = '&#8984; + O'; // Command symbol (⌘)
		} else {
			shortcutKey.innerHTML = 'Ctrl + O';
		}
	},
	openModal: function () {
		const overlay = document.querySelector('.dashify-search-overlay');
		const modalInput = document.querySelector('.dashify-search-modal input');
		if (!overlay || !modalInput) {
			return;
		}
		overlay.classList.remove('hidden');
		modalInput.focus();
	},
	handleOpenShortcut: function (event) {
		if ((event.metaKey || event.ctrlKey) && event.key === 'o') {
			event.preventDefault();
			dashifySearch.openModal();
		}
	},
	handleEscapeKey: function (event) {
		if (event.key === 'Escape') {
			dashifySearch.closeModal();
		}
	},
	handleOverlayClick: function (event) {
		if (event.target.closest('.dashify-search-modal') !== null) {
			return;
		}
		const overlay = document.querySelector('.dashify-search-overlay');
		if (overlay) {
			overlay.classList.add('hidden');
		}
	},
	closeModal: function () {
		const overlay = document.querySelector('.dashify-search-overlay');
		if (overlay) {
			overlay.classList.add('hidden');
		}
	},
	handleModalInputFocus: function (event) {
		event.target.parentElement.classList.add('focus');
	},
	handleModalInputBlur: function (event) {
		event.target.parentElement.classList.remove('focus');
	},
	search: async function (event) {
		const resultList = document.querySelector('.dashify-search-modal .result-list');
		if (!resultList) {
			return;
		}
		const query = event.target.value;
		if (query === '') {
			dashifySearch.searchRequestId++;
			resultList.innerHTML = '<p class="hint-text">You can search orders by customer name, email, phone, order ID, or product SKUs within an order.</p>';
			return;
		}
		const requestId = ++dashifySearch.searchRequestId;
		resultList.innerHTML = dashifySearch.loadingHtml;
		const url = window['ajaxurl'] ? ajaxurl : dashify_ajaxurl;
		try {
			const response = await fetch(`${url}?action=dashify_search&query=${encodeURIComponent(query)}`);
			if (requestId !== dashifySearch.searchRequestId) {
				return;
			}
			resultList.innerHTML = await response.text();
		} catch {
			if (requestId !== dashifySearch.searchRequestId) {
				return;
			}
			resultList.innerHTML = '<p class="hint-text">Search failed. Please try again.</p>';
		}
	},

	debounce: function (func, wait) {
		let timeout;
		// This is the function that is returned and will be executed many times.
		return function executedFunction(...args) {
			const later = () => {
				clearTimeout(timeout);
				func(...args);
			};
			clearTimeout(timeout);
			timeout = setTimeout(later, wait);
		};
	},
}
