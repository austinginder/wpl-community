<?php
/**
 * Plugin Name: WPL Community
 * Description: Powers the WordPress Lancaster site — meetup topics, WordCamp history, community settings, and next-meetup scheduling.
 * Version: 1.1.0
 * Author: Austin Ginder
 * License: MIT
 */

defined( 'ABSPATH' ) || exit;

define( 'WPL_COMMUNITY_VERSION', '1.1.0' );

require_once __DIR__ . '/includes/post-types.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/seed.php';
require_once __DIR__ . '/includes/updater.php';

register_activation_hook( __FILE__, 'wpl_community_activate' );

function wpl_community_activate() {
	wpl_register_post_types();
	wpl_seed_default_content();
	flush_rewrite_rules();
}
