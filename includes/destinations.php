<?php
/**
 * Resolve public destinations for the theme's call-to-action patterns.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/** Prefer the Portuguese page, with support for the legacy About template. */
function terminal_blog_dev_about_url() {
	foreach ( array( 'sobre', 'about' ) as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, array( 'page' ) );
		if ( $page && is_post_publicly_viewable( $page ) ) {
			return get_permalink( $page );
		}
	}
	return '';
}

/** Use the blog's tutorial tag or a populated tutorials category. */
function terminal_blog_dev_tutorials_url() {
	foreach ( array( 'post_tag' => 'tutorial', 'category' => 'tutoriais' ) as $taxonomy => $slug ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( $term && $term->count ) {
			$url = get_term_link( $term );
			if ( ! is_wp_error( $url ) ) {
				return $url;
			}
		}
	}
	return '';
}
