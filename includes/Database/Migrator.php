<?php
/**
 * Versioned custom tables.
 *
 * Each migration is a class in includes/Database/Migrations/ with a VERSION
 * constant and an up() method that returns CREATE TABLE SQL for dbDelta().
 * Migrations run once, in order, on activation and whenever the stored schema
 * version is behind. Nothing is registered yet; the first one will be the
 * donations table for the Stripe block.
 *
 * @package StudioKit
 */

namespace StudioKit\Database;

defined( 'ABSPATH' ) || exit;

final class Migrator {

	public const OPTION = 'studio_kit_db_version';

	/** @var array<int,class-string> Migration classes, oldest first. */
	private const MIGRATIONS = array(
		// Migrations\M001_Donations::class,
	);

	public static function register(): void {
		add_action( 'admin_init', array( self::class, 'migrate' ) );
	}

	public static function migrate(): void {
		/** @var array<int,class-string> $migrations */
		$migrations = apply_filters( 'studio_kit_migrations', self::MIGRATIONS );
		if ( ! $migrations ) {
			return;
		}

		$current = (int) get_option( self::OPTION, 0 );
		$pending = array_filter( $migrations, static fn( $m ) => (int) $m::VERSION > $current );
		if ( ! $pending ) {
			return;
		}

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		global $wpdb;
		$charset = $wpdb->get_charset_collate();

		foreach ( $pending as $migration ) {
			dbDelta( $migration::up( $wpdb->prefix, $charset ) );
			update_option( self::OPTION, (int) $migration::VERSION, false );
		}
	}
}
