<?php
/**
 * Uninstall BanglaBlocks: remove plugin settings.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'banglablocks_settings' );
