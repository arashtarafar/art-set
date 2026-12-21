<?php
/**
 * Removes the plugin's options. Custom tables are kept on purpose: they may hold
 * records (for example donations) that must outlive the plugin.
 *
 * @package StudioKit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'studio_kit_org' );
