<?php
/**
 * Removes the plugin's options. Custom tables are kept on purpose: they may hold
 * records (for example donations) that must outlive the plugin.
 *
 * @package ArtSet
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'art_set_org' );
