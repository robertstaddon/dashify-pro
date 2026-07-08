/**
 * Restore Admin Columns Pro table actions (Inline Edit toggle) on Dashify list tables.
 * Dashify hides .tablenav.top where ACP mounts #ac-table-actions, so ACP removes buttons
 * during Actions.refresh() when the container has no offsetParent.
 */
(function () {
	if (typeof acp_editing === 'undefined' || !acp_editing.inline_edit?.active) {
		return;
	}

	const getAcServices = () => window.AC_SERVICES;
	const INLINE_EDIT_POLL_MS = 100;
	const INLINE_EDIT_MAX_WAIT_MS = 10000;

	const runWhenHeaderReady = (callback) => {
		waitForElement('.dashify-orders-table-header-1').then(() => {
			waitForElement('#ac-table-actions').then(callback);
		});
	};

	const onTableReady = () => {
		runWhenHeaderReady(() => {
			dashifyRelocateAcpTableActions();
			getAcServices()?.getService('Table')?.Actions?.refresh();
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
		const acServices = getAcServices();
		if (!acServices) {
			return;
		}

		if (acServices.getService('Table')) {
			onTableReady();
		} else {
			runWhenHeaderReady(() => {
				dashifyRelocateAcpTableActions();
			});
		}

		if (acServices.getService('Editing')?.getService?.('InlineEdit')) {
			onInlineEditRegistered();
		} else {
			dashifyPollForAcpInlineEditService(0);
		}
	};

	const boot = () => {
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
			}
		}, 25);
	};

	boot();
})();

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
	const header = document.querySelector('.dashify-orders-table-header-1');

	if (!container || !header) {
		return container;
	}

	if (!container.dataset.dashifyRelocated) {
		header.appendChild(container);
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
