document.addEventListener('DOMContentLoaded', () => {
	dashifySearch.addShortcutKey()

	// Opening and closing the modal through clicking
	document.querySelector('.dashify-search-menu-item').addEventListener('click', dashifySearch.openModal);
	document.querySelector('.dashify-search-menu-item-mobile').addEventListener('click', dashifySearch.openModal);
	document.querySelector('.dashify-search-overlay').addEventListener('click', dashifySearch.handleOverlayClick);

	// Opening and closing the modal with keyboard
	document.addEventListener('keydown', dashifySearch.handleOpenShortcut);
	document.addEventListener('keydown', dashifySearch.handleEscapeKey);

	// Alter what gets focused when the modal’s input is focused
	document.querySelector('.dashify-search-modal input').addEventListener('focus', dashifySearch.handleModalInputFocus);
	document.querySelector('.dashify-search-modal input').addEventListener('blur', dashifySearch.handleModalInputBlur);
	document.querySelector('.dashify-search-modal input').addEventListener('keyup', dashifySearch.debounce(dashifySearch.search, 250));
});

const dashifySearch = {
	/**
	 * Determine whether to show command symbol (Mac) or Ctrl (others) and place
	 * it in the search input.
	 */
	addShortcutKey: function () {
		const shortcutKey = document.getElementById('shortcut-key');

		function isMacOS() {
			if (navigator.userAgentData) {
				return navigator.userAgentData.platform === "macOS";
			} else {
				return /Mac|iPod|iPhone|iPad/.test(navigator.userAgent);
			}
		}

		if (isMacOS()) {
			shortcutKey.innerHTML = '&#8984; + K'; // Command symbol (⌘)
		} else {
			shortcutKey.innerHTML = 'Ctrl + K';
		}
	},
	openModal: function () {
		document.querySelector('.dashify-search-overlay').classList.remove('hidden');
		document.querySelector('.dashify-search-modal input').focus();
	},
	handleOpenShortcut: function (event) {
		if ((event.metaKey || event.ctrlKey) && event.key === 'k') {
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
		// If someone clicked on the overlay to close it
		if (event.target.closest('.dashify-search-modal') !== null) {
			return;
		}
		document.querySelector('.dashify-search-overlay').classList.add('hidden');
	},
	closeModal: function () {
		document.querySelector('.dashify-search-overlay').classList.add('hidden');
	},
	handleModalInputFocus: function (event) {
		event.target.parentElement.classList.add('focus');
	},
	handleModalInputBlur: function (event) {
		event.target.parentElement.classList.remove('focus');
	},
	search: async function (event) {
		const query = event.target.value;
		if (query === '') {
			document.querySelector('.dashify-search-modal .result-list').innerHTML = '<p class="hint-text">You can search orders by customer name, email, phone, order ID, or product SKUs within an order.</p>';
			return;
		}
		const url = window['ajaxurl'] ? ajaxurl : dashify_ajaxurl;
		const response = await fetch(`${url}?action=dashify_search&query=${event.target.value}`);
		document.querySelector('.dashify-search-modal .result-list').innerHTML = await response.text();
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
