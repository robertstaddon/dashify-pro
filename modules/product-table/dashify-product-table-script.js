document.addEventListener('DOMContentLoaded', () => {
	dashifyProductTableFilters();
});

function dashifyProductTableFilters() {
	// Stock status filter
	dashifyFilterCustomDropdown('stock', 'stock', '[name="stock_status"]', '[selected="selected"]:not([value=""])');

	// Product category filter
	dashifyFilterCustomDropdown('category', 'category', '#product_cat', '[selected="selected"]:not([value=""])');

	// Product type filter
	dashifyFilterCustomDropdown('type', 'type', '#dropdown_product_type', '[selected="selected"]:not([value=""])');

	dashifyAdjustCustomDropdownPosition('category');
	dashifyAdjustCustomDropdownPosition('stock');

	dashifyClearFilters(['[name="stock_status"]', '#product_cat', '#dropdown_product_type']);
}
