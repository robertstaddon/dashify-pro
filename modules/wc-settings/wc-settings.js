document.addEventListener('DOMContentLoaded', dashifyProWCSettings);

async function dashifyProWCSettings() {
	try {
		showLoadingIndicator();
		insertStoreInfo();
		insertUserInfo();
		wrapElementsAfter(document.querySelector('.woo-nav-tab-wrapper'), 'dashify-wc-settings-fields-wrapper');
		// For some reason, WordPress always moves the notices after we move them,
		// so this is a way around that.
		await new Promise(resolve => setTimeout(resolve, 50));
		moveNotices();
		wrapSectionsWithin('#dashify-wc-settings-fields-wrapper');
		wrapSectionsWithin('#key-fields');
		wrapSectionsWithin('#webhook-options');
		wrapSectionsWithin('#webhook-actions');
		showH1();
		removeSubTabHorizontalLine();
	} finally {
		hideLoadingIndicator();
		showDashify();
	}
}

function insertStoreInfo() {
	document.querySelector('.woo-nav-tab-wrapper').prepend(
		document.querySelector('#dashify-store-info')
	);
}

function insertUserInfo() {
	document.querySelector('.woo-nav-tab-wrapper').append(
		document.querySelector('#dashify-user-info')
	);
}

function wrapElementsAfter(startElement, wrapperID, wrapperTag = 'div') {
	const wrapper = document.createElement(wrapperTag);
	if (wrapperID) {
		wrapper.id = wrapperID;
	}

	// Move all siblings after the start element into the wrapper
	while (startElement.nextElementSibling) {
		wrapper.appendChild(startElement.nextElementSibling);
	}

	// Insert the wrapper after the start element
	startElement.parentNode.insertBefore(wrapper, startElement.nextSibling);
}

function moveNotices() {
	const notices = document.querySelectorAll('div.notice');
	for (const notice of notices) {
		document.querySelector('div.wrap.woocommerce').prepend(notice);
	}
}

function wrapSectionsWithin(parentSelector, wrapperClass = 'dashify-wc-settings-section-wrapper') {
	const parentElement = document.querySelector(parentSelector);
	if (!parentElement) {
		return;
	}
	const children = Array.from(parentElement.children);
	let currentWrapper = null;

	for (const child of children) {
		if (child.tagName === 'P' && child.classList.contains('submit')) {
			break;
		}
		if (child.tagName === 'H2') {
			// Start a new wrapper when we encounter an H2
			currentWrapper = document.createElement('div');
			currentWrapper.className = wrapperClass;
			parentElement.insertBefore(currentWrapper, child);
			currentWrapper.appendChild(child);
		} else if (currentWrapper) {
			// Add elements to current wrapper
			if (child.tagName === 'TABLE') {
				// If it's a wp-list-table, find the next tablenav first
				let nextTablenav = null;
				if (child.classList.contains('wp-list-table')) {
					nextTablenav = child.nextElementSibling;
					while (nextTablenav && !nextTablenav.classList.contains('tablenav')) {
						nextTablenav = nextTablenav.nextElementSibling;
					}
				}

				// Append table to wrapper
				currentWrapper.appendChild(child);

				// If we found a tablenav, append it too
				if (nextTablenav) {
					currentWrapper.appendChild(nextTablenav);
					currentWrapper = null; // Reset wrapper
				}
			} else {
				currentWrapper.appendChild(child);
			}
		}
	}

	for (const child of Array.from(parentElement.children)) {
		if (
			child.tagName === 'TABLE' && child.classList.contains('form-table')
			|| child.id === 'wc_settings_site_visibility_slotfill'
		) {
			currentWrapper = document.createElement('div');
			currentWrapper.className = wrapperClass;
			parentElement.insertBefore(currentWrapper, child);
			currentWrapper.appendChild(child);
			currentWrapper = null;
		}
	}
}

function showH1() {
	const h1 = document.querySelector('#dashify-wc-settings-fields-wrapper h1.screen-reader-text');
	h1.classList.remove('screen-reader-text');
}

function removeSubTabHorizontalLine() {
	const tabs = document.querySelectorAll('ul.subsubsub li');
	for (const tab of tabs) {
		tab.innerHTML = tab.innerHTML.replace('|', '');
	}
}

function showLoadingIndicator() {
	document.querySelector('.dashify-loading-container').style.display = 'flex';
}

function hideLoadingIndicator() {
	document.querySelector('.dashify-loading-container').style.display = 'none';
}

function showDashify() {
	document.querySelector('#wpbody-content').classList.add('show');
}
