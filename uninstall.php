<?php
/**
 * Uninstall handler — non-destructive by default. Purges options only if
 * the user has opted in (option `doubleyoupi_purge_on_uninstall` = 1).
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// The closure keeps its working variables out of the global scope. Its result
// does land there, so it carries the plugin prefix: WordPress.org requires
// four characters at least, and refused the short `dy` in June 2026.
( static function (): void {
	if ( ! (bool) get_option( 'doubleyoupi_purge_on_uninstall', 0 ) ) {
		return;
	}

	$options = array (
		0 => 'doubleyoupi_ml_folders',
		1 => 'doubleyoupi_ml_collections',
		2 => 'doubleyoupi_ml_auto_metadata',
		3 => 'doubleyoupi_ml_webp_upload',
		4 => 'doubleyoupi_ml_avif_upload',
		5 => 'doubleyoupi_ml_image_quality',
		6 => 'doubleyoupi_ml_duplicates',
		7 => 'doubleyoupi_admin_review_ask',
		8 => 'doubleyoupi_admin_native_screens',
		9 => 'doubleyoupi_hide_feedback',
		10 => 'doubleyoupi_settings_owner',
		11 => 'doubleyoupi_admin_per_user',
		12 => 'doubleyoupi_admin_logo_url',
		13 => 'doubleyoupi_admin_rail_flyout',
		14 => 'doubleyoupi_admin_logo_id',
		15 => 'doubleyoupi_admin_logo_light_url',
		16 => 'doubleyoupi_admin_logo_light_id',
		17 => 'doubleyoupi_admin_logo_dark_url',
		18 => 'doubleyoupi_admin_logo_dark_id',
		19 => 'doubleyoupi_admin_icon_light_url',
		20 => 'doubleyoupi_admin_icon_light_id',
		21 => 'doubleyoupi_admin_icon_dark_url',
		22 => 'doubleyoupi_admin_icon_dark_id',
		23 => 'doubleyoupi_toolkit_classic_editor',
		24 => 'doubleyoupi_toolkit_disable_comments',
		25 => 'doubleyoupi_toolkit_duplicate_posts',
		26 => 'doubleyoupi_toolkit_force_https',
		27 => 'doubleyoupi_toolkit_disable_update_emails',
		28 => 'doubleyoupi_toolkit_disable_email_verification',
		29 => 'doubleyoupi_toolkit_hide_login',
		30 => 'doubleyoupi_toolkit_local_avatars',
		31 => 'doubleyoupi_toolkit_safe_svg',
		32 => 'doubleyoupi_toolkit_safe_svg_rechecked',
		33 => 'doubleyoupi_toolkit_intuitive_save',
		34 => 'doubleyoupi_dashboard_dispositions',
		35 => 'doubleyoupi_dashboard_hidden_builtins',
		36 => 'doubleyoupi_dashboard_role_assignments',
		37 => 'doubleyoupi_dashboard_role_enforced',
		38 => 'doubleyoupi_admin_notices_managers_only',
		39 => 'doubleyoupi_admin_configurations',
		40 => 'doubleyoupi_admin_configuration_roles',
		41 => 'doubleyoupi_admin_default_theme',
		42 => 'doubleyoupi_refined_admin_dashboard_installed_version',
		43 => 'doubleyoupi_purge_on_uninstall',
);
	foreach ( $options as $option ) {
		delete_option( $option );
	}
	delete_transient( 'doubleyoupi_activated_notice' );
	delete_transient( 'doubleyoupi_ml_initial_hash_scan_needed' );
	// Ancien nom, servi jusqu'à la 0.3.1 : les sites installés le portent encore.
	delete_transient( 'dy_ml_initial_hash_scan_needed' );
} )();
