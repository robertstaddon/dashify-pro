/**
 * Move WordPress Screen Options and Help into Dashify's list-table page header.
 * Core toggles the panels by #show-settings-link / #contextual-help-link, so the
 * nodes can move without changing #adv-settings.
 */
const dashifyPlaceScreenOptions = (attempt = 0) => {
	const links = document.getElementById('screen-meta-links');
	const actions = document.querySelector('.dashify-page-actions');

	if (!links || !actions) {
		if (attempt < 30) {
			window.requestAnimationFrame(() => dashifyPlaceScreenOptions(attempt + 1));
		}
		return;
	}

	if (actions.firstElementChild !== links) {
		actions.insertBefore(links, actions.firstChild);
	}
};

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', dashifyPlaceScreenOptions);
} else {
	dashifyPlaceScreenOptions();
}
