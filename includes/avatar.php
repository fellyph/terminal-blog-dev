<?php
/**
 * The theme's own default avatar.
 *
 * @package Terminal_Blog_Dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Show a retro computer to people without a photo on Gravatar.
 *
 * Gravatar answers with a transparent image and the drawing, set as the CSS
 * background, shows through it. That needs no public address for the drawing,
 * so it also works on local sites, and it follows the selected palette. Only
 * the "Mystery Person" default is replaced: another choice in Settings,
 * Discussion stays as it is.
 *
 * @param array $args Avatar arguments, with the default already resolved.
 * @return array Arguments with the theme's default.
 */
function terminal_blog_dev_default_avatar( $args ) {
	if ( 'mm' !== ( $args['default'] ?? '' ) || is_admin() || is_feed() || wp_is_json_request() ) {
		return $args;
	}
	$args['default'] = 'blank';
	$args['class']   = array_merge( array_filter( (array) ( $args['class'] ?? array() ) ), array( 'terminal-avatar' ) );
	return $args;
}
add_filter( 'pre_get_avatar_data', 'terminal_blog_dev_default_avatar' );
