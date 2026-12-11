# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.3.3] - 2026-12-11

### Fixed
- The gift note's 200-character limit was only the field's `maxlength`, so a longer note could still be saved (for example through the Store API). It is now cut to 200 characters on the server too, in both checkouts.

### Added
- Automated tests (`php tests/run.php`, 47 checks): settings fallbacks, the price and "Free above" (incl. tax), the price label, the fee for both checkouts (session, classic submit with the box unticked), the checkout refresh `post_data`, the Store API session and order meta, and the note limit. GitHub Actions runs them with a PHP lint on PHP 8.0 / 8.2 / 8.4, plus a JavaScript syntax check. Tests are not part of the release zip.
 - 2026-12-08

### Changed
- Tested up to WordPress 7.2 (WooCommerce stays at 11.3: 11.4 is not out yet). Checked against the WordPress 7.2 changes that touch plugins (SVG admin menu and admin bar icons, jQuery Migrate 3.6 ahead of jQuery 4, script loader and REST API changes, client-side media processing).

---

## [1.3.1] - 2026-11-17

### Security
- Escape the redirect URL of the shared ttrp.gr Plugins menu page (`esc_url()` / `esc_js()`).

### Added
- Shared ttrp-common library 1.1.1: a one-time admin notice on what update checks send to plugins.ttrp.gr, a "Data and privacy" box on **ttrp.gr Plugins → All Plugins**, and a suggested paragraph for the WordPress privacy policy guide.

### Changed
- Tested up to WordPress 7.1 and WooCommerce 11.3.

---

## [1.3.0] - 2026-09-26

### Added
- **Orders list column and filter**: a "Gift wrap" column after the order status (badge + the start of the gift note, full note on hover) and a "With / Without gift wrap" filter. "Without" also includes orders from before the plugin was active. Works with both HPOS and legacy (posts) order storage.
- **Free above**: gift wrapping becomes free when the products total (after discounts, including tax) reaches a set amount. The checkbox shows "(€3.00, free from €50.00)" below the amount and "(Free)" above it, updated live on both checkout types (e.g. when a coupon changes the total).

---

## [1.2.0] - 2026-09-26

### Added
- **Position settings**: choose where the gift wrap option appears, separately for each checkout type.
  - Classic checkout: above the order summary, above the payment methods (default, as before), above the Place order button, or below the order notes.
  - Block checkout: in the order summary sidebar (default, as before), above the payment methods, above the Place order button, or below the order notes. If the chosen section isn't on the checkout page (e.g. order notes are turned off), the option is shown in the order summary.
- `tools/i18n/`: regenerates the POT / Greek PO / MO with Node (no WP-CLI or gettext needed).

### Fixed
- Clearing the **Checkbox Label** or **Gift Note Label** setting showed an empty label at checkout. An empty label now falls back to the default (translated) text, which the settings page shows as a placeholder.
- Classic checkout: ticking the box didn't add the fee to the order totals until the order was placed. WooCommerce sends the form as `post_data` on each checkout refresh; the choice is now read from it, so the fee appears and disappears right away.
- Block checkout: after a page reload the box was shown unticked while the fee was still in the cart. The component now starts from the saved choice (sent with the cart data).
- Block checkout: ticking the box or typing the gift note right after editing the address could revert the address to its previous value. Pending address changes are now sent before the gift wrap update.

---

## [1.1.0] - 2026-09-25

### Added
- **"All Plugins" page** under **ttrp.gr Plugins**: lists the ttrp.gr plugins available to this site, with install / activate / update buttons. Installation goes through WordPress's own installer. This comes from the shared `ttrp-common/` library, which is bundled in each ttrp.gr plugin; only the newest copy on a site is loaded.

### Changed
- Updates now come through `ttrp-common/` instead of `update-checker.php` (removed). The update check also sends the installed plugin version, so the update server can show which site runs which version.

---

## [1.0.16] - 2026-09-25

### Fixed
- Help tooltips (`desc_tip`) on the settings page were empty. WooCommerce only loads its admin JS (tipTip) on its own screens, so the settings page is now registered via the `woocommerce_screen_ids` filter.

---

## [1.0.15] - 2026-09-25

### Changed
- The plugin title in admin ("Gift Wrap" in the ttrp.gr Plugins menu, the settings page heading and footer) is no longer translatable and always shows in English, for consistency across TTRP plugins. Customer-facing "Gift Wrap" text (fee line, emails, order notices) is still translated.
- `update-checker.php` passes plugin icons and banners from the update server through to WordPress, so the plugin gets an icon in **Dashboard → Updates** and the details modal.

---

## [1.0.14] - 2026-09-25

### Added
- Greek translation (`languages/tet-gift-wrap-el.po` / `.mo`) covering all plugin strings.
- `languages/tet-gift-wrap.pot` translation template.
- Help tooltips (`desc_tip`) on the Checkbox Label and Gift Note Label settings.

### Fixed
- Load the `tet-gift-wrap` text domain on `init`. Previously it was never loaded, so translations had no effect.
- Settings page header showed a hardcoded "v1.0.5"; it now shows the installed version.

---

## [1.0.13] - 2026-05-27

### Fixed
- Remove UTF-8 BOM from `update-checker.php` — the BOM was causing a stray character to be output before headers on sites that use the update checker's directory-rename feature.

---

## [1.0.12] - 2026-05-27

### Fixed
- Guard `$wp_filesystem` global before calling `move()` in the update checker's `fix_directory_name()` — call `WP_Filesystem()` if not already initialised to prevent a fatal error during plugin updates.
- `release.sh`: resolve staging path to absolute before computing relative ZIP entries; fixes broken ZIP paths on Windows.

### Changed
- Tested up to WordPress 7.0.

---

## [1.0.11] - 2026-05-14

### Changed
- Polished frontend checkout styles: stronger font weight on checkbox label, focus ring on textarea, divider between checkbox and note area, white background for the field container, smooth border-color transitions.

---

## [1.0.10] - 2026-05-14

### Changed
- Admin settings footer logo width increased to 40 px and opacity set to 1 in `assets/ttrp-admin.css`.

---

## [1.0.9] - 2026-05-14

### Changed
- Derive `TET_GIFT_WRAP_VERSION` constant from the plugin header at runtime via `get_file_data()` — version now only needs to be updated in one place.

## [1.0.8] - 2026-05-13

### Fixed
- Add missing `assets/ttrp.svg` so the settings page header logo renders correctly.
- Include `assets/ttrp.svg` in the release script.

---

## [1.0.7] - 2026-05-13

### Changed
- Admin settings footer now uses `ttrp.svg` instead of `ttrp-logo.svg`.

---

## [1.0.6] - 2026-05-13

### Fixed
- Removed UTF-8 BOM from the main plugin file. The BOM was being output before the HTML document, causing a stray character to appear at the start of every page.

---

## [1.0.5] – 2026-05-13

### Added
- `.github/workflows/release.yml` — GitHub Actions workflow that runs `release.sh` and publishes a GitHub release on every `v*` tag push.

### Changed
- Admin settings page now uses `.ttrp-wrap`, `.ttrp-plugin-header` (with version pill), and `.ttrp-settings-footer` (ttrp.gr logo and link) for consistency across all ttrp.gr plugins.
- Admin order panel migrated from plugin-specific `tet-gift-wrap-admin-panel` / `tet-gift-wrap-badge--yes/no` classes to the shared `ttrp-order-panel` / `ttrp-badge--success/neutral` components. `ttrp-admin.css` is now also enqueued on order edit screens (HPOS and legacy) so the panel styles load correctly.
- Expanded `assets/ttrp-admin.css` into the full shared TTRP admin design system (badges, notices, order panel, header/footer).
- Removed redundant admin panel CSS from `assets/css/gift-wrap.css` — panel heading, badge, and note styles are now served by `ttrp-admin.css`.

### Fixed
- `release.sh` now includes `assets/ttrp-admin.css` in the distribution zip (previously omitted).

---

## [1.0.4] – 2026-05-13

### Fixed

- Release ZIP was built with Windows backslash path separators (`woo-tet-gift-wrap\file.php`) by PowerShell's `Compress-Archive`; PHP's `ZipArchive` on Linux treats `\` as a literal character so all files extracted to the archive root instead of the `woo-tet-gift-wrap/` subdirectory, causing WordPress to show duplicate plugin entries and a "plugin not found" error on activation. The `release.sh` Windows fallback now uses the .NET `ZipFile` API directly to write entry names with forward slashes.

## [1.0.3] – 2026-05-12

### Added

- `update-checker.php` — shared TTRP update checker; polls `https://plugins.ttrp.gr/` so sites receive automatic updates without the plugin being listed on WordPress.org
- `release.sh` — build and package script that produces a clean distribution ZIP containing only runtime files (excludes `src/`, `node_modules/`, build tooling, and dev docs)

### Fixed

- Block checkout Store API namespace registration: added `register_endpoint_data` call alongside `register_update_callback`; without the schema declaration the client rejected `extensionCartUpdate` calls with "no such namespace registered"
- Switched Store API registration from the `woocommerce_store_api_register_update_callbacks` hook to `ExtendRestApi`/`ExtendSchema` via the WC Blocks DI container (wrapped in `woocommerce_blocks_loaded`) for correct timing and WC 7–9 compatibility
- Gift Wrap Price setting was invisible — `price` is not a valid WC Settings API field type; changed to `text` with `type="number"` via `custom_attributes`
- Price label in block checkout showed raw HTML entities (`&nbsp;&euro;`); fixed with `html_entity_decode` after `wp_strip_all_tags`

## [1.0.2] – 2026-05-12

### Added

- Block checkout support — the gift wrap checkbox and note now appear in the WooCommerce block checkout (Gutenberg) via a React component registered with `registerPlugin` / `ExperimentalOrderMeta`
- `class-gift-wrap-store-api.php` — Store API extension that receives `extensionCartUpdate` calls from the JS component and writes to the WC session; saves order meta via `woocommerce_store_api_checkout_order_processed`
- `class-gift-wrap-blocks.php` — implements `IntegrationInterface` to register the block script and pass plugin settings to JS via `getSetting('tet-gift-wrap_data')`
- `src/gift-wrap-blocks.js` — JSX source for the block checkout component (debounced note updates to avoid excessive Store API calls)
- `webpack.config.js` — extends `@wordpress/scripts` webpack config to map `@woocommerce/*` imports to their runtime globals and generate the correct `asset.php` script dependency list
- `package.json` — build tooling (`npm run build` compiles the block JS; `npm start` watches)
- HPOS and block checkout feature compatibility declared via `FeaturesUtil`

### Fixed

- Classic checkout `save_meta` now returns early on REST requests, preventing it from writing `_tet_gift_wrap = no` on block checkout orders before the Store API handler runs

## [1.0.1] – 2026-05-10

### Changed

- Plugin name updated to "Gift Wrap for WooCommerce" for consistency with other plugins in the suite
- Author set to Michalis Tetteris; Author URI added (`https://ttrp.gr`)
- Added `Requires Plugins: woocommerce` and `WC tested up to: 9.9` to plugin header

## [1.0.0] – 2026-05-08

### Added

- Checkout checkbox above the payment section (`woocommerce_review_order_before_payment`)
- Configurable gift wrap fee added as a WooCommerce cart fee (not a product line item)
- Optional gift note textarea that slides in when the checkbox is ticked (max 200 characters)
- Session-backed fee persistence — checkbox state survives WooCommerce AJAX fragment refreshes and page reloads
- Order meta: `_tet_gift_wrap` (`yes`/`no`) and `_tet_gift_wrap_note` saved via the `WC_Order` API (HPOS-compatible)
- Admin order view: green "Yes – gift wrapped" / red "No" badge and gift note displayed below the billing address
- Gift wrap row injected into WooCommerce HTML and plain-text order confirmation emails
- Customer notice on the thank-you page and My Account → order detail
- WooCommerce Settings section: **Products → Gift Wrap** with five configurable options (master switch, price, checkbox label, note toggle, note label)
- CSS and JS assets enqueued only on the checkout page; JS uses jQuery already bundled by WooCommerce

[Unreleased]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.5...HEAD
[1.0.5]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.4...v1.0.5
[1.0.4]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.3...v1.0.4
[1.0.3]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/tetterip/woo-tet-gift-wrap/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/tetterip/woo-tet-gift-wrap/releases/tag/v1.0.0
