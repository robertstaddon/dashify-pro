/**
 * Bridge Admin Columns Pro Smart Filtering to Dashify's hidden list-table submit.
 * ACP stores rules client-side but relies on #post-query-submit / #order-query-submit,
 * which Dashify hides in dashifyFilters().
 */
const dashifyAcpSmartFiltersInit = () => {
	dashifyAcpSmartFilterBridge();
	dashifyAcpColumnFilterBridge();
	dashifyHookDashifyClearFiltersForAcp();
	dashifyAcpInlineEditBridge();
};

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', dashifyAcpSmartFiltersInit);
} else {
	dashifyAcpSmartFiltersInit();
}

const DASHIFY_ACP_SUBMIT_RETRY_MS = 10;
const DASHIFY_ACP_SUBMIT_MAX_WAIT_MS = 500;

function dashifyAcpSmartFilterBridge() {
	waitForElement('.dashify-filters .acp-smartfilters').then(() => {
		dashifyBindAcpFilterSubmitTriggers();
		dashifyHookDashifyClearFiltersForAcp();
	});
}

function dashifyAcpColumnFilterBridge() {
	waitForElement('.dashify-filters').then(() => {
		dashifyBindAcpColumnFilterSubmit();
	});
}

let dashifyAcpColumnFilterSubmitTimer = 0;

function dashifyScheduleAcpColumnFilterSubmit() {
	window.clearTimeout(dashifyAcpColumnFilterSubmitTimer);
	// Svelte writes the hidden input during the click. Wait until that finishes.
	dashifyAcpColumnFilterSubmitTimer = window.setTimeout(() => {
		dashifyAcpColumnFilterSubmitTimer = 0;
		dashifySubmitListTableFilters();
	}, 50);
}

function dashifyBindAcpColumnFilterSubmit() {
	const filters = document.querySelector('.dashify-filters');
	if (!filters || filters.dataset.dashifyAcpColumnFiltersBound) {
		return;
	}

	filters.dataset.dashifyAcpColumnFiltersBound = '1';

	const dashifyOnAcpColumnFilterChoice = (event) => {
		const container = event.target.closest('.acp-filter-container');
		if (!container) {
			return;
		}

		const option = event.target.closest('.list-item, .item');
		if (option?.matches('.not-selectable') || option?.querySelector('.not-selectable') || event.target.closest('.item.not-selectable')) {
			return;
		}

		if (!option && !event.target.closest('.clear-select, .multi-item-clear')) {
			return;
		}

		dashifyScheduleAcpColumnFilterSubmit();
	};

	// Capture runs before Svelte stops the click from bubbling out of the list.
	filters.addEventListener('click', dashifyOnAcpColumnFilterChoice, true);

	filters.addEventListener('keydown', (event) => {
		if (event.key !== 'Enter' || !event.target.closest('.acp-filter-container .svelte-select')) {
			return;
		}

		event.preventDefault();
		dashifyScheduleAcpColumnFilterSubmit();
	});

	filters.addEventListener('change', (event) => {
		if (!event.target.closest('.acp-filter-container') || event.target.closest('.svelte-select')) {
			return;
		}

		dashifyScheduleAcpColumnFilterSubmit();
	});
}

function dashifyHasAcpColumnFilterValues() {
	return Array.from(document.querySelectorAll('.dashify-filters .acp-filter-container input')).some((input) => input.value !== '');
}

function dashifyClearAcpColumnFilters() {
	document.querySelectorAll('.dashify-filters .acp-filter-container input').forEach((input) => {
		input.value = '';
		input.disabled = true;
	});
}

function dashifySubmitListTableFilters() {
	const submit = document.querySelector('#order-query-submit') ?? document.querySelector('#post-query-submit');
	if (submit) {
		submit.click();
	}
}

let dashifyAcpFilterSubmitScheduled = false;

function dashifyScheduleAcpFilterSubmit() {
	if (dashifyAcpFilterSubmitScheduled) {
		return;
	}

	dashifyAcpFilterSubmitScheduled = true;

	requestAnimationFrame(() => {
		requestAnimationFrame(() => {
			setTimeout(() => {
				dashifySubmitListTableFiltersWhenReady(0);
			}, 0);
		});
	});
}

function dashifySubmitListTableFiltersWhenReady(elapsedMs) {
	if (document.querySelector('.dashify-filters .acp-smartfilters-filter.-form')) {
		if (elapsedMs >= DASHIFY_ACP_SUBMIT_MAX_WAIT_MS) {
			dashifyAcpFilterSubmitScheduled = false;
			return;
		}

		setTimeout(() => {
			dashifySubmitListTableFiltersWhenReady(elapsedMs + DASHIFY_ACP_SUBMIT_RETRY_MS);
		}, DASHIFY_ACP_SUBMIT_RETRY_MS);
		return;
	}

	dashifyAcpFilterSubmitScheduled = false;
	dashifySubmitListTableFilters();
}

function dashifyBindAcpFormEnterListeners(filters) {
	const bindEnterpress = (element) => {
		if (!element || element.dataset.dashifyAcpEnterBound) {
			return;
		}

		element.dataset.dashifyAcpEnterBound = '1';
		element.addEventListener('enterpress', () => {
			dashifyScheduleAcpFilterSubmit();
		});
	};

	document.querySelectorAll('.dashify-filters .acp-smartfilters-filter.-form').forEach((form) => {
		bindEnterpress(form);
		bindEnterpress(form.querySelector('.acp-smartfilters-filter__value'));
	});

	const smartfilters = filters.querySelector('.acp-smartfilters');
	if (!smartfilters || smartfilters.dataset.dashifyAcpEnterObserver) {
		return;
	}

	smartfilters.dataset.dashifyAcpEnterObserver = '1';

	const observer = new MutationObserver(() => {
		document.querySelectorAll('.dashify-filters .acp-smartfilters-filter.-form').forEach((form) => {
			bindEnterpress(form);
			bindEnterpress(form.querySelector('.acp-smartfilters-filter__value'));
		});
	});

	observer.observe(smartfilters, { childList: true, subtree: true });
}

function dashifyBindAcpFilterSubmitTriggers() {
	const filters = document.querySelector('.dashify-filters');
	if (!filters || filters.dataset.dashifyAcpBridgeBound) {
		return;
	}

	filters.dataset.dashifyAcpBridgeBound = '1';

	// Confirm bubbles; delete uses stopPropagation in ACP, so capture is required.
	filters.addEventListener('click', (event) => {
		if (event.target.closest('.acp-smartfilters-filter__button.-confirm')) {
			dashifyScheduleAcpFilterSubmit();
		}
	});

	filters.addEventListener('click', (event) => {
		if (event.target.closest('.acp-smartfilters-filter__delete')) {
			dashifyScheduleAcpFilterSubmit();
		}
	}, true);

	// Enter in the value field confirms via ACP enterpress, not the checkmark click.
	filters.addEventListener('keydown', (event) => {
		if (event.key !== 'Enter') {
			return;
		}

		if (!event.target.closest('.acp-smartfilters-filter.-form')) {
			return;
		}

		event.preventDefault();
		dashifyScheduleAcpFilterSubmit();
	});

	dashifyBindAcpFormEnterListeners(filters);
}

function dashifyClearNativeListTableFilters() {
	document.querySelectorAll('.dashify-filters select').forEach((select) => {
		select.value = '';
	});
}

function dashifyClearAcpSmartFilters() {
	const acpClear = document.querySelector('.dashify-filters .ac-clear-filters')
		?? document.querySelector('.ac-clear-filters');

	if (acpClear) {
		acpClear.click();
		return;
	}

	const deleteButtons = document.querySelectorAll(
		'.dashify-filters .acp-smartfilters-filter:not(.-form) .acp-smartfilters-filter__delete'
	);

	if (deleteButtons.length) {
		deleteButtons.forEach((button) => button.click());
		dashifyScheduleAcpFilterSubmit();
		return;
	}

	const url = new URL(window.location.href);
	if (!url.searchParams.has('ac-rules')) {
		return;
	}

	url.searchParams.delete('ac-rules');
	window.location.assign(url.toString());
}

let dashifyAcpClearHookBound = false;

function dashifyHookDashifyClearFiltersForAcp() {
	if (dashifyAcpClearHookBound) {
		return;
	}

	dashifyAcpClearHookBound = true;

	document.addEventListener(
		'click',
		(event) => {
			if (!event.target.closest('.dashify-clear-filter')) {
				return;
			}

			const hasSmartFilters = document.querySelector('.dashify-filters .acp-smartfilters-filter');
			const hasColumnFilters = dashifyHasAcpColumnFilterValues();
			if (!hasSmartFilters && !hasColumnFilters) {
				return;
			}

			dashifyClearAcpColumnFilters();

			if (!hasSmartFilters) {
				return;
			}

			event.preventDefault();
			event.stopImmediatePropagation();
			dashifyClearNativeListTableFilters();
			dashifyClearAcpSmartFilters();
		},
		true
	);
}

/**
 * Restore Admin Columns Pro table actions (Inline Edit toggle) on Dashify list tables.
 * Dashify hides .tablenav.top where ACP mounts #ac-table-actions, so buttons end up hidden.
 */
function dashifyAcpInlineEditBridge() {
	if (typeof acp_editing === 'undefined' || !acp_editing.inline_edit?.active) {
		return;
	}

	const getAcServices = () => window.AC_SERVICES;

	const runWhenHeaderReady = (callback) => {
		waitForElement('.dashify-page-actions, .dashify-orders-table-header-1').then(() => {
			waitForElement('#ac-table-actions').then(callback);
		});
	};

	const onTableReady = () => {
		runWhenHeaderReady(() => {
			dashifyRelocateAcpTableActions();
			dashifyTryRestoreAcpInlineEditButton();
		});
	};

	const onInlineEditRegistered = () => {
		runWhenHeaderReady(() => {
			dashifyRelocateAcpTableActions();
			dashifyTryRestoreAcpInlineEditButton();
		});
	};

	const registerListeners = () => {
		const acServices = getAcServices();
		if (!acServices?.addListener || acServices._dashifyInlineEditBridge) {
			return false;
		}

		acServices._dashifyInlineEditBridge = true;
		acServices.addListener('Table.Ready', onTableReady);
		acServices.addListener('Service.Registered.Editing.InlineEdit', onInlineEditRegistered);
		return true;
	};

	const tryLateInit = () => {
		runWhenHeaderReady(() => {
			dashifyRelocateAcpTableActions();
			dashifyTryRestoreAcpInlineEditButton();
		});

		if (!getAcServices()?.getService('Editing')?.getService?.('InlineEdit')) {
			dashifyPollForAcpInlineEditService(0);
		}
	};

	if (registerListeners()) {
		tryLateInit();
		return;
	}

	let elapsed = 0;
	const poll = setInterval(() => {
		elapsed += 25;
		if (registerListeners()) {
			clearInterval(poll);
			tryLateInit();
		} else if (elapsed >= 5000) {
			clearInterval(poll);
			tryLateInit();
		}
	}, 25);
}

function dashifyPollForAcpInlineEditService(elapsedMs) {
	if (document.getElementById('ac-table-actions')?.dataset.dashifyInlineEditRestored === '1') {
		return;
	}

	if (dashifyTryRestoreAcpInlineEditButton()) {
		return;
	}

	if (elapsedMs >= 10000) {
		return;
	}

	setTimeout(() => {
		dashifyPollForAcpInlineEditService(elapsedMs + 100);
	}, 100);
}

function dashifyRelocateAcpTableActions() {
	const container = document.getElementById('ac-table-actions');
	const pageActions = document.querySelector('.dashify-page-actions');
	const header = document.querySelector('.dashify-orders-table-header-1');
	const target = pageActions ?? header;

	if (!container || !target) {
		return container;
	}

	if (container.parentElement !== target) {
		if (pageActions && target === pageActions) {
			pageActions.insertBefore(container, pageActions.firstChild);
		} else {
			target.appendChild(container);
		}

		container.classList.add('-init');
		container.dataset.dashifyRelocated = '1';
	}

	container.classList.remove('-hidden');
	container.style.removeProperty('display');

	return container;
}

function dashifyTryRestoreAcpInlineEditButton() {
	if (typeof acp_editing === 'undefined' || !acp_editing.inline_edit?.active) {
		return false;
	}

	dashifyRelocateAcpTableActions();

	const container = document.getElementById('ac-table-actions');
	if (!container) {
		return false;
	}

	if (container.querySelector('.ac-table-button.inline-edit-button')) {
		container.dataset.dashifyInlineEditRestored = '1';
		return true;
	}

	const acServices = window.AC_SERVICES;
	const table = acServices?.getService?.('Table');
	if (!table?.Actions) {
		return false;
	}

	const inlineEdit = acServices.getService('Editing')?.getService?.('InlineEdit');
	if (!inlineEdit?.button) {
		return false;
	}

	const button = inlineEdit.button.getButton();
	button.toggle(true);
	table.Actions.addButton(button, 50);
	table.Actions.refresh();

	if (!container.querySelector('.ac-table-button.inline-edit-button')) {
		return false;
	}

	container.dataset.dashifyInlineEditRestored = '1';
	return true;
}
