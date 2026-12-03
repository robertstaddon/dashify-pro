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
	const lineItemSortRadios = document.querySelectorAll(
		'input[name="dashify_line_item_menu_order_column_default_sort"]'
	);
	for (const radio of lineItemSortRadios) {
		radio.addEventListener(
			'input',
			dashifyCreateSaveOptionHandler(radio.name, element => element.value)
		);
	}
}
