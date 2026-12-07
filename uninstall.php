<?php
/**
 * MochiTree 卸载清理。
 *
 * @package MochiTree
 */

defined( 'ABSPATH' ) || exit;
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$mochi_tree_option_name = 'mochi_tree_settings';

if ( is_multisite() ) {
	$mochi_tree_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $mochi_tree_sites as $mochi_tree_site_id ) {
		switch_to_blog( $mochi_tree_site_id );
		delete_option( $mochi_tree_option_name );
		restore_current_blog();
	}
} else {
	delete_option( $mochi_tree_option_name );
}
