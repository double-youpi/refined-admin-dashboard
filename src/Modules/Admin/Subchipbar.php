<?php declare(strict_types=1);
namespace DoubleYoupi\Modules\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Subchipbar — taxonomy / sub-tab bar below the main chipbar.
 *
 * For the current top-level (e.g. Posts), displays its useful WP sub-pages
 * (Categories, Tags), or the significant tabs from plugins (e.g. Yoast
 * settings tabs, WooCommerce sub-views).
 *
 * For each current chip (parent chipbar), reads `$submenu[$parent_slug]`
 * and builds the list. Filters:
 *   - skip "Add New" / "Editor" / "Customize" which duplicate the H1 actions
 *   - skip if fewer than 2 sub-items (nothing to show as sub-tabs)
 */
final class Subchipbar {

	private Rail $rail;

	public function __construct( Rail $rail ) {
		$this->rail = $rail;
	}

	public function boot(): void {
		add_action( 'in_admin_header', [ $this, 'render' ], 7 );
		add_action( 'admin_footer', [ $this, 'print_redundancy_check' ], 1 );
	}

	public function render(): void {
		// Native tree: WordPress has two levels only, both drawn by the rail
		// and the chipbar; a third bar would repeat the chipbar.
		if ( Settings::is_native_navigation() ) {
			echo '<nav class="dy-subchipbar" id="dy-admin-subchipbar" hidden aria-hidden="true"></nav>';
			return;
		}
		$active_line = $this->rail->active_line();
		if ( ! $active_line ) {
			echo '<nav class="dy-subchipbar" id="dy-admin-subchipbar" hidden aria-hidden="true"></nav>';
			return;
		}

		$parent_slug = $this->current_parent_slug();

		// Split menu (Appearance): its pages are chips of their own, nothing
		// lives under them, and the Themes chip must not list the whole menu.
		if ( PluginMap::is_split_menu( $parent_slug ) ) {
			echo '<nav class="dy-subchipbar" id="dy-admin-subchipbar" hidden aria-hidden="true"></nav>';
			return;
		}

		$subitems    = $this->collect_submenu_items( $parent_slug );

		if ( count( $subitems ) < 2 ) {
			echo '<nav class="dy-subchipbar" id="dy-admin-subchipbar" hidden aria-hidden="true"></nav>';
			return;
		}

		$current_url = $this->current_url();

		printf(
			'<nav class="dy-subchipbar" id="dy-admin-subchipbar" data-line="line-%s" aria-label="%s">',
			esc_attr( $active_line ),
			esc_attr__( 'Sub-section navigation', 'doubleyoupi-refined-admin-dashboard' )
		);
		echo '<div class="dy-subchipbar-inner">';

		$current = $this->current_subitem_index( $subitems, $current_url );
		foreach ( $subitems as $i => $item ) {
			$is_current = $i === $current ? ' current' : '';
			echo '<a class="' . esc_attr( 'dy-subchip' . $is_current ) . '" href="' . esc_url( $item['url'] ) . '"><span class="dot" aria-hidden="true"></span>' . esc_html( $item['label'] ) . '</a>';
		}

		echo '</div></nav>';
	}

	/**
	 * Steps the sub-bar aside when the page already shows the same links.
	 *
	 * Many plugins draw their own tabs and also register each tab as a
	 * sub-page (Limit Login Attempts): the sub-bar then repeated the plugin's
	 * navigation right above it (translator feedback, 23/10/2026). The plugin's
	 * own tabs are part of its interface and stay; ours hides once most of its
	 * links are already on the page.
	 */
	public function print_redundancy_check(): void {
		wp_print_inline_script_tag( self::REDUNDANCY_JS, [ 'id' => 'doubleyoupi-subchipbar-redundancy' ] );
	}

	private const REDUNDANCY_JS = <<<'JS'
(function () {
	var nav = document.getElementById('dy-admin-subchipbar');
	var body = document.getElementById('wpbody-content');
	if (!nav || nav.hidden || !body) { return; }
	// Checked again once the page has loaded: apps drawn by script (Modern
	// Fields) put their tabs on the page after this script runs (03/11/2026).
	function check() {
	if (nav.hidden) { return; }
	function key(href) {
		try {
			var u = new URL(href, location.href), p = [];
			u.searchParams.forEach(function (v, k) { p.push(k + '=' + v); });
			// The hash counts: app menus route by it (FluentCRM's `#/subscribers`).
			return u.pathname + '?' + p.sort().join('&') + u.hash;
		} catch (e) { return href; }
	}
	var ours = [].map.call(nav.querySelectorAll('a.dy-subchip'), function (a) { return key(a.href); });
	var uniq = ours.filter(function (k, i) { return ours.indexOf(k) === i; });
	if (uniq.length < 2) { return; }
	// Only links gathered in one compact block count: a tab bar (low) or a
	// side menu (narrow). Links spread over the content do not: the SEOPress
	// dashboard has a "Settings" link on each feature card, and the sub-bar
	// stepped aside on a page with no navigation of its own (RAD 1.2.9).
	var need = Math.max(2, Math.ceil(uniq.length * 0.7));
	var groups = [];
	[].forEach.call(body.querySelectorAll('a[href]'), function (a) {
		if (a.closest('.notice, .error, .updated, [id^="dy-"], [class^="dy-"]')) { return; }
		var k = key(a.href);
		if (uniq.indexOf(k) === -1) { return; }
		for (var n = a.parentElement; n && n !== body; n = n.parentElement) {
			var g = null;
			for (var i = 0; i < groups.length; i++) { if (groups[i].el === n) { g = groups[i]; break; } }
			if (!g) { g = { el: n, keys: {} }; groups.push(g); }
			g.keys[k] = 1;
		}
	});
	var redundant = groups.some(function (g) {
		if (Object.keys(g.keys).length < need) { return false; }
		var r = g.el.getBoundingClientRect();
		return r.width > 0 && r.height > 0 && (r.height <= 200 || r.width <= 360);
	});
	if (redundant) {
		nav.hidden = true;
		nav.setAttribute('aria-hidden', 'true');
		document.body.classList.add('dy-subchipbar-redundant');
	}
	}
	check();
	window.addEventListener('load', function () { check(); window.setTimeout(check, 1200); });
})();
JS;

	private function current_parent_slug(): string {
		return Rail::resolve_top_level_slug() ?? '';
	}

	private function current_url(): string {
		// Reconstruct the URL with query string the user is currently on.
		// From the decoded parameters: sanitize_text_field() on the raw query
		// string dropped encoded octets, `path=%2Fmarketing` became
		// `path=marketing` and no sub-chip was lit (16/11/2026).
		$args = [];
		foreach ( $_GET as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only: which sub-chip is lit.
			if ( is_string( $value ) ) {
				$args[ sanitize_key( (string) $key ) ] = sanitize_text_field( wp_unslash( $value ) );
			}
		}
		$qs = http_build_query( $args );
		$base = admin_url( basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ?? '' ) ) ) );
		return $qs ? $base . '?' . $qs : $base;
	}

	/**
	 * Lists the sub-items of the current parent — filters out noise.
	 *
	 * Filtering by SLUG (i18n-agnostic) rather than by label:
	 *   - skip `post-new.php` and `post-new.php?post_type=X` (Add New, redundant
	 *     with the .page-title-action button next to the H1)
	 *   - skip slug exactly equal to the parent (first sub-item duplicating the
	 *     parent, e.g. "All Posts" for edit.php — already where we are)
	 *   - skip customize.php / theme-editor.php / plugin-editor.php
	 *
	 * @return array<int, array{label:string, url:string, slug:string}>
	 */
	private function collect_submenu_items( string $parent_slug ): array {
		global $submenu;
		if ( ! is_array( $submenu ) || empty( $submenu[ $parent_slug ] ) ) {
			return [];
		}

		// Slug prefixes (handle query-string variants like
		// `customize.php?return=…`, `post-new.php?post_type=page`, etc.)
		// and exacts to skip — duplicates of header buttons or non-section
		// pages (Customizer, Theme/Plugin Editor, Add New variants).
		$skip_slug_starts = [
			'post-new.php',
			'user-new.php',
			'media-new.php',
			'link-add.php',
			'customize.php',    // Customizer (may have ?return= query)
			'plugin-install.php',
			'theme-install.php',
			'theme-editor.php',
			'plugin-editor.php',
		];
		$skip_slug_exact  = [];

		$out = [];
		foreach ( $submenu[ $parent_slug ] as $entry ) {
			if ( ! is_array( $entry ) || empty( $entry[2] ) ) {
				continue;
			}
			$slug  = (string) $entry[2];
			$label = $this->strip_label( (string) ( $entry[0] ?? '' ) );
			if ( '' === $label ) {
				continue;
			}

			// NB: we keep the sub-item whose slug equals the parent.
			// For `themes.php` this yields "Themes" as the first chip, equivalent
			// to "All Posts" for edit.php. This is intentional — the user should
			// be able to navigate back to the section home from the subchipbar
			// (e.g. from Patterns back to Themes).
			// Skip all Add New / post-new variants.
			$skip = false;
			foreach ( $skip_slug_starts as $needle ) {
				if ( str_starts_with( $slug, $needle ) ) {
					$skip = true;
					break;
				}
			}
			if ( $skip || in_array( $slug, $skip_slug_exact, true ) ) {
				continue;
			}
			// A lifted sub-page is a chip of its own (PluginMap::LIFTED_SUBPAGES).
			if ( ! Settings::is_native_navigation() && in_array( PluginMap::normalize_slug( $slug ), PluginMap::lifted_subpages( $parent_slug ), true ) ) {
				continue;
			}

			// User override: sub-item hidden.
			if ( NavigationOverrides::is_subitem_hidden( $parent_slug, $slug ) ) {
				continue;
			}

			$out[] = [
				'label' => $label,
				'slug'  => $slug,
				'url'   => $this->resolve_submenu_url( $slug, $parent_slug ),
			];
		}

		// Inject demoted chips (chip → sub-page). For each chip whose
		// target parent is the current item, look up its metadata in the
		// global $menu and add it as a synthetic sub-item.
		foreach ( NavigationOverrides::demoted() as $chip_slug => $target ) {
			[ $line, $target_parent ] = explode( '::', $target, 2 );
			unset( $line );
			if ( $target_parent !== $parent_slug ) {
				continue;
			}
			if ( NavigationOverrides::is_chip_hidden( $chip_slug ) ) {
				continue;
			}
			$meta = $this->lookup_menu_meta( $chip_slug );
			if ( null === $meta ) {
				continue;
			}
			$out[] = [
				'label' => $meta['label'],
				'slug'  => $chip_slug,
				'url'   => $meta['url'],
			];
		}

		// Reorder by user override (subitem_order). The listed slugs come
		// first in the provided order; the rest follow.
		$custom_order = NavigationOverrides::subitem_order_for( $parent_slug );
		if ( null !== $custom_order && ! empty( $out ) ) {
			$by_slug = [];
			foreach ( $out as $item ) {
				$by_slug[ $item['slug'] ] = $item;
			}
			$reordered = [];
			foreach ( $custom_order as $ordered_slug ) {
				if ( isset( $by_slug[ $ordered_slug ] ) ) {
					$reordered[] = $by_slug[ $ordered_slug ];
					unset( $by_slug[ $ordered_slug ] );
				}
			}
			foreach ( $by_slug as $remaining ) {
				$reordered[] = $remaining;
			}
			$out = $reordered;
		}

		return $out;
	}

	/**
	 * Looks up a slug in the global `$menu` (top-level) and resolves its
	 * label + URL. Used to materialize a demoted chip as a sub-item.
	 *
	 * @return array{label:string, url:string}|null
	 */
	private function lookup_menu_meta( string $slug ): ?array {
		global $menu;
		if ( ! is_array( $menu ) ) {
			return null;
		}
		foreach ( $menu as $entry ) {
			if ( ! is_array( $entry ) || ( $entry[2] ?? '' ) !== $slug ) {
				continue;
			}
			$label = $this->strip_label( (string) ( $entry[0] ?? '' ) );
			$url   = str_contains( $slug, '.php' )
				? ColumnModel::screen_url( $slug )
				: ColumnModel::page_url( $slug );
			return [
				'label' => '' !== $label ? $label : $slug,
				'url'   => $url,
			];
		}
		return null;
	}

	private function resolve_submenu_url( string $slug, string $parent_slug ): string {
		// Taxonomy sub-menus carry `&amp;` in their slug (wp-admin/menu.php):
		// decoded, or the URL keeps a literal `&amp;` and the current-item
		// comparison reads a `amp;post_type` parameter ("Secteurs" never
		// current on its own screen, audit du banc, 14/09/2026).
		$slug = str_replace( '&amp;', '&', $slug );
		// If the slug contains .php or a query string, it is a standalone URL.
		if ( str_contains( $slug, '.php' ) || str_contains( $slug, '?' ) ) {
			return ColumnModel::screen_url( $slug );
		}
		// Otherwise it is a sub-slug ?page=…&parent=…
		// WP routes automatically via parent_slug for .php parents.
		// Dynamic glue: if parent_slug already contains ? (e.g. ACF
		// `edit.php?post_type=acf-field-group`), continue with &. Otherwise
		// open the query string. Without this, we would emit
		// `edit.php?post_type=acf-field-group?page=acf-tools` (double ?)
		// which breaks with "Invalid post type" on the WP side.
		if ( str_contains( $parent_slug, '.php' ) ) {
			$glue = str_contains( $parent_slug, '?' ) ? '&' : '?';
			return ColumnModel::page_url( $slug, $parent_slug . $glue );
		}
		return ColumnModel::page_url( $slug );
	}

	private function strip_label( string $raw ): string {
		return ColumnModel::strip_label( $raw );
	}

	/**
	 * The one sub-item to mark current. Several can match: a plugin whose tabs
	 * all share one `page` (Modern Fields: `page=modern-fields`, then
	 * `&tab=settings`…) makes its first entry, which carries no tab, match on
	 * every tab, and two entries showed current at once (03/11/2026). The most
	 * specific match, the one with the most query arguments, wins.
	 *
	 * @param array<int, array{url: string, label: string}> $subitems
	 */
	private function current_subitem_index( array $subitems, string $current_url ): ?int {
		$best       = null;
		$best_count = -1;
		foreach ( $subitems as $i => $item ) {
			if ( ! $this->is_current_subitem( $item, $current_url ) ) {
				continue;
			}
			parse_str( (string) wp_parse_url( $item['url'], PHP_URL_QUERY ), $qs );
			if ( count( $qs ) > $best_count ) {
				$best       = $i;
				$best_count = count( $qs );
			}
		}
		return $best;
	}

	private function is_current_subitem( array $item, string $current_url ): bool {
		// Case 1 — `admin.php?page=…` sub-page: compare the exact `page` param.
		// Why: `strpos($url, $slug)` matched as a substring, so the slug
		// `bricks` would declare itself current on `?page=bricks-settings`. Result:
		// the first sub-item (Getting started) stayed active everywhere in Bricks.
		// How to apply: if the sub-item URL carries a `page=`, switch to exact
		// match; otherwise compare the basename + key params (post_type,
		// taxonomy) for native WP screens (edit.php, edit-tags.php…).
		$item_page    = $this->extract_page_param( $item['url'] );
		$current_page = $this->extract_page_param( $current_url );

		if ( $item_page !== null ) {
			if ( $item_page !== $current_page ) {
				return false;
			}
			// Same page: the item's own arguments must match too. Limit Login
			// Attempts registers one sub-page per tab (`…&tab=settings`), all on
			// the same `page`, which would otherwise all be current at once.
			parse_str( (string) wp_parse_url( $item['url'], PHP_URL_QUERY ), $item_qs );
			parse_str( (string) wp_parse_url( $current_url, PHP_URL_QUERY ), $current_qs );
			foreach ( $item_qs as $key => $value ) {
				if ( 'page' !== $key && (string) ( $current_qs[ $key ] ?? '' ) !== (string) $value ) {
					return false;
				}
			}
			return true;
		}

		// The current URL is on `admin.php?page=…` but the sub-item is a
		// standalone .php — not current.
		if ( $current_page !== null ) {
			return false;
		}

		// Case 2 — native .php pages: compare basename + post_type / taxonomy.
		$item_path    = basename( (string) wp_parse_url( $item['url'], PHP_URL_PATH ) );
		$current_path = basename( (string) wp_parse_url( $current_url, PHP_URL_PATH ) );
		if ( $item_path !== $current_path ) {
			return false;
		}

		parse_str( (string) wp_parse_url( $item['url'],    PHP_URL_QUERY ), $item_qs );
		parse_str( (string) wp_parse_url( $current_url,    PHP_URL_QUERY ), $current_qs );
		foreach ( [ 'post_type', 'taxonomy' ] as $key ) {
			$iv = isset( $item_qs[ $key ] )    ? (string) $item_qs[ $key ]    : '';
			$cv = isset( $current_qs[ $key ] ) ? (string) $current_qs[ $key ] : '';
			if ( $iv !== $cv ) {
				return false;
			}
		}
		return true;
	}

	private function extract_page_param( string $url ): ?string {
		$qs = wp_parse_url( $url, PHP_URL_QUERY );
		if ( ! is_string( $qs ) || '' === $qs ) {
			return null;
		}
		parse_str( $qs, $params );
		return isset( $params['page'] ) ? (string) $params['page'] : null;
	}
}
