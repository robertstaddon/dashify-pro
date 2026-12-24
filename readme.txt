=== Dashify Pro ===
Contributors: dashify
Requires at least: 7.2
Tested up to: 7.2
Stable tag: 2.0.19
Requires PHP: 7.2.24

A modern WooCommerce admin experience—orders, products, settings, navigation, order search, and more in one plugin.

== Description ==

Dashify Pro brings a modern design and UI to the WooCommerce admin. Manage, search, and navigate orders faster. Just activate the plugin—no separate free Dashify plugin is required.

This plugin is based on the no-longer-available Dashify and Dashify Pro plugins. It is maintained by Abundant Designs (https://www.abundantdesigns.com). Source: https://github.com/robertstaddon/dashify-pro

### Features

#### WooCommerce-focused admin menu

- Clear separation of WooCommerce from other WordPress menu items.
- Orders and other WooCommerce submenu items are easier to find in the main admin menu.
- Modern navigation style; compatible with Admin Menu Editor.
- Can be turned off without affecting the rest of Dashify.

#### Orders and subscriptions

- Shopify-like order list and order edit screens.
- Order trend graphs (total, refunded, completed) and subscription analytics when WooCommerce Subscriptions is active.
- Next/previous order navigation, status-aware jumps, and a clearer timeline for order notes.
- Responsive list tables with grouped search and filters.

#### More WooCommerce admin pages

- Product list and WooCommerce settings screens use the same Dashify theme.
- Screen Options and list-table polish, including Admin Columns Pro bridges where installed.

#### Productivity tools

- Search for orders from the WordPress admin toolbar (ID, customer, email, phone, SKU) with recent orders.
- Hide specific custom fields on order and subscription edit screens.
- Sort order line items by SKU or by product menu order.

== Changelog ==

### 2.0.19 (2026-12-24)

#### Improvements
- WooCommerce settings: use the wide layout on every settings tab.

### 2.0.18 (2026-12-24)

#### Improvements
- WooCommerce shipping method settings: use the same wider layout as the shipping zone screen.

### 2.0.17 (2026-12-24)

#### Improvements
- Order and subscription edit screens: allow about 200 extra pixels of width on large displays so the main column is less cramped.
- Order notes: keep the Enhanced Order Notes template picker compact and right-aligned instead of stretching it across the Timeline box.

### 2.0.16 (2026-12-08)

#### Bug fixes
- Admin navigation: draw unfilled menu SVGs, such as the LearnDash mark, in the menu color. They were invisible as background images because the artwork has no fill.

### 2.0.15 (2026-12-08)

#### Bug fixes
- Admin navigation: draw the Divi logo smaller so the full circle fits in the menu icon slot.

### 2.0.14 (2026-12-08)

#### Bug fixes
- Admin navigation: enlarge the Divi logo, show the LiteSpeed icon font without requiring the generic menu class, and paint WPML’s globe on the icon itself.

### 2.0.13 (2026-12-08)

#### Bug fixes
- Admin navigation: show the AffiliateWP, Divi, and LiteSpeed icon fonts in front of the generic cog, and use WPML’s globe for its menu item.

### 2.0.12 (2026-12-08)

#### Bug fixes
- Admin navigation: show the AffiliateWP, Divi, and LiteSpeed icon fonts, and fit background logos such as Novamira and Site Kit inside the icon slot.

### 2.0.11 (2026-12-08)

#### Bug fixes
- Admin navigation: draw the Forms, Clarity, Site Kit, oopspam, and Jetpack logos in black so they match the light menu.

### 2.0.10 (2026-12-08)

#### Bug fixes
- Admin navigation: draw menu icons in a 16px slot and drop the extra right margin on WordPress menu images so they line up with Dashify’s icons.

### 2.0.9 (2026-12-08)

#### Bug fixes
- Admin navigation: scale only WordPress Icons Registry SVGs. Plugin logos stay at 18px without per-plugin rules, and Clarity, Site Kit, and oopspam use the normal dashicon size.

### 2.0.8 (2026-12-08)

#### Bug fixes
- Admin navigation: stop scaling dashicon glyphs that already fill the menu slot, such as Forms, dFlip Books, Divi, Jetpack, and LiteSpeed. Padded icons stay at the larger size.

### 2.0.7 (2026-12-08)

#### Bug fixes
- Admin navigation: keep menu icons visible when a row is focused or pressed, including a right-click on Settings or Pages.

### 2.0.6 (2026-12-08)

#### Bug fixes
- Admin navigation: keep the larger scale on padded WordPress icons, and leave full-bleed plugin logos such as Novamira, Complianz, and ACF at the 18px slot.

### 2.0.5 (2026-12-08)

#### Bug fixes
- Admin navigation: scale every WordPress and plugin menu icon in the Dashify slot, so padded dashicons and plugin logos match Dashify’s own icons.

### 2.0.4 (2026-12-08)

#### Bug fixes
- Admin navigation: draw the white Complianz and Novamira logos in black, and scale the WordPress groups dashicon so it matches the other menu icons.

### 2.0.3 (2026-12-08)

#### Bug fixes
- Admin navigation: draw Icons Registry SVGs, dashicons, and custom menu images in the same 18px slot as Dashify’s own icons.

### 2.0.2 (2026-12-08)

#### Bug fixes
- Admin navigation: hide the gear icon on Admin Menu Editor headings such as Content and Site management.
- Admin navigation: show Dashboard, Orders, Customers, and More icons when Admin Menu Editor stores those items as `admin.php?page=` copies or with an empty icon.

### 2.0.1 (2026-12-08)

#### Bug fixes
- Admin navigation: restore icons for Orders, Customers, More, and other WooCommerce items when Admin Menu Editor Pro promotes them to the top level.
- Admin navigation: render WordPress 7.2 Icons Registry / inline SVG icons in the Dashify menu (core styles `#adminmenu`, which Dashify hides).

#### Improvements
- Requires WordPress 7.2+ and PHP 7.2.24+. Removed legacy polyfills for older WordPress versions.

### 2.0.0 (2026-12-03)

#### Breaking changes
- Dashify Pro is now a standalone plugin that includes the full Dashify admin experience. The separate free Dashify plugin is no longer required and is no longer supported with this release.
- Before or after upgrading, deactivate and delete the free Dashify plugin (`dashify`). If both remain active, Dashify Pro shows an admin notice and will not load until free Dashify is removed.

#### Improvements
- Combined the former free Dashify shell (orders, subscriptions, navigation, settings) into Dashify Pro.
- Removed “Upgrade to Pro” upsell links and dual-plugin feature gates.

### 1.5.27 (2026-10-21)

#### Bug fixes
- List tables: the page header keeps the Screen Options gear and drops the Help button. The extra arrow on the gear is gone.

### 1.5.26 (2026-10-15)

#### Bug fixes
- Any Visibility opens its menu above the product table, and choosing an option filters the list.
- List tables: the Screen Options gear and Help sit in the page header. The columns panel stays hidden until the gear is opened.

### 1.5.25 (2026-10-15)

#### Improvements
- Admin Columns Pro column filters, such as Any Visibility, use the same pill style as the other list filters. Choosing or clearing one submits with the rest of the filter bar.
- List tables: Screen Options and Help are in the page header again. The columns and pagination panel is restyled to match Dashify, and Apply still saves through WordPress.

### 1.5.24 (2026-10-07)

#### Bug fixes
- Order and subscription edit: keep the customer card at the top of the sidebar for administrators and shop managers when a saved layout still lists it in the main column.
- Order edit: vertically center the “More actions” label in its select.

### 1.5.23 (2026-10-07)

#### Bug fixes
- WooCommerce order notes: remove the card border and radius WooCommerce added around each note.
- Order edit: keep the Timeline at the bottom of the main column for administrators and shop managers when a saved layout still lists it in the sidebar.

### 1.5.22 (2026-07-24)

#### Bug fixes
- Divi Engine Loop Extender: prevent `.toplevel_page_divi-engine img` styles from absolute-positioning Dashify navigation icons on Divi Engine admin screens.
- Flowmattic: keep Dashify menu chevrons at 10px under `.toplevel_page_flowmattic` despite Flowmattic’s broader img width rule.

### 1.5.21 (2026-07-13)

#### Bug fixes
- Microsoft Clarity: close Clarity’s malformed self-closing iframe so `#dashify-navigation` is not parsed as iframe fallback and deleted when the embed loads.

### 1.5.20 (2026-07-08)

#### Bug fixes
- Flowmattic: improve Dashify navigation styling on Flowmattic admin screens (menu padding, chevron size, Admin Menu Editor heading dividers).

### 1.5.19 (2026-07-08)

#### Bug fixes
- Flowmattic: restore Dashify navigation and admin styles on Flowmattic admin screens after Flowmattic strips third-party plugin assets.

### 1.5.18 (2026-06-27)

#### Bug fixes
- Admin Columns Pro table actions: move `#ac-table-actions` into the page header action bar so Edit columns, Export, and Inline Edit stay visible without horizontal scrolling.

### 1.5.17 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Inline Edit: run the toggle bridge from the smart filters bundle (the separate script used a wrong ACP handle and never loaded) and relocate `#ac-table-actions` into the visible Dashify table header.

### 1.5.16 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Inline Edit: load the bridge script after the smart filters bundle so the toggle reliably appears on Dashify list tables.

### 1.5.15 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Smart Filtering: “Clear filters” now clears ACP custom filter rules (via ACP clear control, chip removal, or URL fallback) and unhides the ACP filter mount inside Dashify’s filter bar.
- Admin Columns Pro Inline Edit: the toggle bridge now loads reliably after ACP editing scripts register and restores the button even when ACP initializes before Dashify Pro.

### 1.5.13 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Inline Edit: the toggle is restored on Dashify list tables by relocating ACP table actions into the visible table header.

### 1.5.12 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Smart Filtering: pressing Enter in the filter value field now applies the filter, and clicking the chip remove button correctly clears the filter.

### 1.5.11 (2026-06-27)

#### Bug fixes
- Admin Columns Pro Smart Filtering now applies correctly on Dashify list tables by submitting filters when a rule is confirmed or removed, and clearing ACP rules when “Clear filters” is used.

### 1.5.10 (2026-06-27)

#### Improvements
- Admin Columns Pro Smart Filtering: restyled the “Add Filter” control and active filter chips on Dashify list tables to match the Shopify-style filter pills.

### 1.5.9 (2026-05-29)

#### Improvements
- Order search overlay now shows a loading spinner while results are being fetched.
- Raised the search overlay z-index so it appears above other elements in the WordPress admin.

### 1.5.8 (2026-05-19)

#### Improvements
- Added admin-wide styles for the Dashify navigation: AME menu headings (full width, divider, centered titles), menu icon sizing and stacking for custom Admin Menu Editor images, and orders table filter overflow when the header is expanded.

### 1.5.7 (2026-02-11)

#### Improvements
- WPML/WCML: on the WooCommerce products admin list, the language strip (`.icl_subsubsub`) now hides when Dashify’s expanded search UI is active, matching the behavior of the status tabs. Flex layout when WPML is present gives that language strip more natural space instead of being squeezed beside the search icons. The Dashify theme itself is unchanged; this ships in Dashify Pro only.

### 1.5.6 (2026-02-11)

#### Removed
- The "Dashify Pro" settings tab (WooCommerce → Settings) and all license key functionality have been removed. The plugin no longer requires or checks a license; all Pro features are available as soon as the plugin is active. The "License" link under the plugin name on the Plugins screen has also been removed.

### 1.5.5 (2026-02-11)

#### Improvements
- Search orders shortcut is now **Ctrl+O** (Windows/Linux) or **⌘+O** (Mac) instead of Ctrl+K / ⌘+K.
- Search orders appears only in the WordPress admin (backend) admin bar; it is no longer shown on the frontend when viewing the site.

#### Bug fixes
- Scoped the search overlay’s hidden state so the global `.hidden` class no longer affects other plugins. This fixes the MonsterInsights "Insights" link in the admin bar not working when Dashify Pro was enabled.

### 1.5.4 (2026-02-11)

#### Bug fixes
- Fixed a JavaScript error on the frontend when logged in as an admin: the search script no longer throws "Cannot read properties of null (reading 'addEventListener')" when the search overlay is not in the DOM. The overlay is only output in the admin area, so on the frontend the script now safely skips attaching listeners to missing elements instead of throwing.

### 1.5.3 (2025-06-17)

#### Bug fixes
- Adjust WooCommerce settings styling after recent WooCommerce update.

### 1.5.2 (2025-05-15)

#### Improvements
- License status is cached, resulting in a faster admin load since Dashify Pro won’t have to constantly validate its license.
- If the license server is ever down, Dashify Pro will assume a valid license so as to not disrupt your usage of Dashify Pro.

### 1.5.1 (2025-03-14)

#### Improvements
- Added compatibility for TaxJar’s Sync Queue settings.
- Previously after downloading a Dashify update, you may have had to perform a hard refresh to see changes. Now, CSS, JS, and other assets are cache busted upon update, so you’ll see changes right away if there are any.

#### Bug fixes
- Fixed too much text showing for the Dashify Search admin bar item in admin bar editors.
- Fixed “View version x details” not showing for updates of Dashify Pro.

#### Removed
- The rounded top corners of the settings page were removed due to compatibility issues. If they’re reintroduced, they will be reintroduced across the entire admin.

### 1.5.0 (2025-01-08)

#### New features
- The WooCommerce settings get the Dashify theme!

#### Improvements
- In the global search, you can search for orders by their full order number (works with plugins that add a prefix, suffix, or that set a custom number that’s different from the order ID).

### 1.4.2 (2024-12-01)

#### Improvements
- Dashify Pro will only run when it’s needed, improving performance and load time.
- Clicking “Show version details” for Dashify Pro in the plugins list will show a changelog.

#### Bug fixes
- Fixed “License settings” link in the plugins list not showing unless a license has already been entered.

### 1.4.1 (2024-11-07)

#### Bug fixes
- Fixed line item menu order sort not sorting the values as true numbers, which caused some items to be out of place.

### 1.4.0 (2024-10-30)

*This update requires version 1.3.7 or above of the free version of Dashify.*

#### New features
- You can sort the line items in a customer’s order by the product “menu order”, meaning that in the order, they’ll be sorted the same as they are on the Shop page. There are options to show the items in ascending order, descending order, and no order—where the menu order number will be displayed, but the items won’t be sorted, so it can accommodate any workflow.

### 1.3.1 (2024-09-12)

#### Improvements
- From the global search, find orders by customer name, email, phone, as well as by product SKUs within orders.
- When the global search is opened, you can start typing right away—no need to click the search box.

### 1.3.0 (2024-08-17)

#### New features
- The products list under **Products → All Products** has Dashify styles, just like the Orders list.

#### Improvements
- You can active a license on a staging site without it counting as a used license. If the license *did* count, please send us a message—we can add an exception for your hosting provider.

#### Bug fixes
- Prevent an error that made it appear as though something went wrong when saving the Dashify Pro settings when there is already an active, valid license.

### 1.2.1 (2024-08-05)

#### Bug fixes
- Fixed the order line item SKU column not sorting when clicked on.

### 1.2.0 (2024-07-20)

#### New features
- Hide custom fields that you don’t need to see across all orders and subscriptions. After choosing which fields to hide, they will not show in any order or subscription edit view.

### 1.1.0 (2024-07-08)

#### New features
- Search for orders from anywhere in the WordPress admin with **Dashify Search**. Click a button in the WordPress admin toolbar, or use a shortcut, and a window opens where you can see recent orders and search all orders by ID.

### 1.0.0 (2024-06-11)

This is the first release of Dashify Pro!

#### New features
- When viewing an order, SKU is shown in column that you can sort, allowing for faster packing of physical goods, especially for orders with many items.
