/**
 * Move WordPress Screen Options into Dashify's list-table page header.
 * Core toggles the panel by #show-settings-link, so the node can move without
 * changing #adv-settings. Help stays in the markup and is hidden in CSS.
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
