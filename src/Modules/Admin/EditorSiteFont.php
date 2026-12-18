<?php declare(strict_types=1);
namespace DoubleYoupi\Modules\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * EditorSiteFont — the site's text font in the admin's text editors.
 *
 * A `wp_editor()` field (ACF WYSIWYG, the classic editor) writes in TinyMCE's
 * own canvas, a serif font, while the site reads in its own. With Bricks, the
 * text font is known: the theme style's body typography, often a global
 * variable, and its @font-face rules (hosted fonts, global custom CSS). It is
 * detected and handed to every TinyMCE canvas, so what you type looks roughly
 * like the page. No setting (RAD 1.3.3, Sainte-Foy). Without Bricks, nothing:
 * a classic theme brings its editor style, which WordPress already loads.
 */
final class EditorSiteFont {

	/** Upper bound of the inline style handed to TinyMCE. */
	private const MAX_CSS = 20000;

	public function boot(): void {
		add_filter( 'tiny_mce_before_init', [ self::class, 'add_style' ] );
	}

	/**
	 * @param array<string,mixed> $init TinyMCE settings.
	 * @return array<string,mixed>
	 */
	public static function add_style( $init ): array {
		$init = is_array( $init ) ? $init : [];
		if ( ! is_admin() ) {
			return $init;
		}
		$css = self::css();
		if ( '' !== $css ) {
			$init['content_style'] = trim( ( isset( $init['content_style'] ) ? (string) $init['content_style'] . ' ' : '' ) . $css );
		}
		return $init;
	}

	/** The style for the editor canvas, or '' when no font is known. */
	public static function css(): string {
		$stack = self::bricks_body_font();
		if ( '' === $stack ) {
			return '';
		}
		$faces = self::for_init( self::font_faces( self::families( $stack ) ) );
		if ( strlen( $faces ) > self::MAX_CSS ) {
			$faces = ''; // the family still applies if the font is installed
		}
		return trim( $faces . ' ' . self::for_init( 'body#tinymce,body.mce-content-body{font-family:' . $stack . ';}' ) );
	}

	/**
	 * Body font stack of the Bricks theme style, variables resolved. A style
	 * applied to the whole site wins over the others.
	 */
	public static function bricks_body_font(): string {
		if ( ! defined( 'BRICKS_DB_THEME_STYLES' ) ) {
			return '';
		}
		$styles = get_option( (string) constant( 'BRICKS_DB_THEME_STYLES' ), [] );
		$found  = '';
		foreach ( is_array( $styles ) ? $styles : [] as $style ) {
			$family = $style['settings']['typography']['typographyBody']['font-family'] ?? '';
			if ( ! is_string( $family ) || '' === trim( $family ) ) {
				continue;
			}
			$whole = false;
			foreach ( (array) ( $style['settings']['conditions']['conditions'] ?? [] ) as $condition ) {
				if ( is_array( $condition ) && 'any' === ( $condition['main'] ?? '' ) ) {
					$whole = true;
				}
			}
			if ( '' === $found || $whole ) {
				$found = $family;
			}
			if ( $whole ) {
				break;
			}
		}
		return self::clean_stack( self::resolve_variables( self::custom_font_name( $found ) ) );
	}

	/** Bricks names a hosted font `custom_font_<id>`: the family is its title. */
	private static function custom_font_name( string $family ): string {
		if ( preg_match( '/^custom_font_(\d+)$/', trim( $family ), $m ) ) {
			return "'" . get_the_title( (int) $m[1] ) . "'";
		}
		return $family;
	}

	/** Replaces `var(--name)` by the Bricks global variable, a few levels deep. */
	private static function resolve_variables( string $value ): string {
		if ( ! str_contains( $value, 'var(' ) || ! defined( 'BRICKS_DB_GLOBAL_VARIABLES' ) ) {
			return $value;
		}
		$vars = [];
		foreach ( (array) get_option( (string) constant( 'BRICKS_DB_GLOBAL_VARIABLES' ), [] ) as $var ) {
			if ( is_array( $var ) && isset( $var['name'], $var['value'] ) ) {
				$vars[ ltrim( (string) $var['name'], '-' ) ] = (string) $var['value'];
			}
		}
		for ( $i = 0; $i < 6 && str_contains( $value, 'var(' ); $i++ ) {
			$value = (string) preg_replace_callback(
				'/var\(\s*--([A-Za-z0-9_-]+)\s*(?:,\s*([^()]*))?\)/',
				static fn( array $m ): string => $vars[ $m[1] ] ?? ( $m[2] ?? '' ),
				$value
			);
		}
		return $value;
	}

	/** A font stack only: names, quotes, commas. Anything else, nothing. */
	public static function clean_stack( string $stack ): string {
		$stack = trim( str_replace( '"', "'", $stack ) );
		if ( '' === $stack || str_contains( $stack, 'var(' ) || ! preg_match( "/^[\\p{L}\\p{N} ,'._-]+$/u", $stack ) ) {
			return '';
		}
		return $stack;
	}

	/** @return string[] Family names of a stack, lower case, unquoted. */
	public static function families( string $stack ): array {
		$out = [];
		foreach ( explode( ',', $stack ) as $name ) {
			$name = strtolower( trim( $name, " '\"" ) );
			if ( '' !== $name ) {
				$out[] = $name;
			}
		}
		return $out;
	}

	/**
	 * @font-face rules Bricks knows for these families: its hosted fonts and
	 * the global custom CSS.
	 *
	 * @param string[] $families
	 */
	private static function font_faces( array $families ): string {
		$sources = [];
		if ( class_exists( '\\Bricks\\Custom_Fonts' ) && method_exists( '\\Bricks\\Custom_Fonts', 'get_custom_fonts' ) ) {
			\Bricks\Custom_Fonts::get_custom_fonts();
			if ( property_exists( '\\Bricks\\Custom_Fonts', 'font_face_rules' ) ) {
				$sources[] = (string) \Bricks\Custom_Fonts::$font_face_rules;
			}
		}
		if ( defined( 'BRICKS_DB_GLOBAL_SETTINGS' ) ) {
			$settings  = get_option( (string) constant( 'BRICKS_DB_GLOBAL_SETTINGS' ), [] );
			// Bricks stores its custom CSS slashed (\' for every quote).
			$sources[] = is_array( $settings ) ? wp_unslash( (string) ( $settings['customCss'] ?? '' ) ) : '';
		}
		return self::faces_for( implode( "\n", $sources ), $families );
	}

	/**
	 * The @font-face blocks of $css whose family is one of $families.
	 *
	 * @param string[] $families
	 */
	public static function faces_for( string $css, array $families ): string {
		if ( ! $families || ! preg_match_all( '/@font-face\s*\{[^{}]*\}/i', $css, $blocks ) ) {
			return '';
		}
		$out = '';
		foreach ( $blocks[0] as $block ) {
			if ( preg_match( '/font-family\s*:\s*([^;}]+)/i', $block, $m )
				&& in_array( strtolower( trim( $m[1], " '\"\\" ) ), $families, true ) ) {
				$out .= $block;
			}
		}
		return $out;
	}

	/**
	 * WordPress prints TinyMCE settings as "key":"value" without escaping the
	 * value (_WP_Editors::_parse_init): no double quote, backslash or newline.
	 */
	public static function for_init( string $css ): string {
		$css = str_replace( [ "\r", "\n", "\t" ], ' ', $css );
		$css = str_replace( [ '"', '\\', '</' ], [ "'", '', '' ], $css );
		$css = (string) preg_replace( '/\s{2,}/', ' ', $css );
		return trim( $css );
	}
}
