document.addEventListener('DOMContentLoaded', () => {
	dashifySetDefaultMenuOrderSort();
	dashifyAddMenuOrderSaveOptionHandlers();
});

function dashifySetDefaultMenuOrderSort() {
	if (
		dashifyScreenOptions.lineItemMenuOrderColumnEnabled
		&& dashifyScreenOptions.lineItemMenuOrderColumnDefaultSort !== 'none'
	) {
		setTimeout(() => {
			const th = document.getElementById('dashify_line_item_menu_order_column_th');
			th.click();
			setTimeout(() => {
				const hasMatchingSortingClass =
					document
						.querySelector('#dashify_line_item_menu_order_column_th')
						.classList
						.value
						.includes(dashifyScreenOptions.lineItemMenuOrderColumnDefaultSort);
				if (!hasMatchingSortingClass) {
					th.click();
				}
			}, 500);
		}, 500);
	}
}

function dashifyAddMenuOrderSaveOptionHandlers() {
	// Line item sort additional options
	const lineItemSortRadios = document.querySelectorAll(
		'input[name="dashify_line_item_menu_order_column_default_sort"]'
	);
	for (const radio of lineItemSortRadios) {
		radio.addEventListener(
			'input',
			dashifyCreateSaveOptionHandler_SortableMenuOrder(radio.name, element => element.value)
		);
	}
}

function dashifyCreateSaveOptionHandler_SortableMenuOrder(optionName, getValue) {
	return async (event) => {
		const formData = new FormData();
		formData.append('_ajax_nonce', dashifyScreenOptions.nonce);
		formData.append('action', 'save_dashify_option');
		formData.append('option_name', optionName);
		formData.append('option_value', getValue(event.target));

		await fetch(ajaxurl, {
			method: 'POST',
			body: formData
		});

		location.reload();
	};
}
