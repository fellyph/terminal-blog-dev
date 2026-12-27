<?php
/**
 * Search page opened without a term, and titles of the search and 404 pages.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/** Whether the visitor opened the search page and has not searched yet. */
function terminal_blog_dev_is_empty_search() {
	return is_search() && '' === trim( get_search_query( false ) );
}

/**
 * Name the page instead of announcing results for an empty term.
 *
 * @param string $html  Rendered query title.
 * @param array  $block Parsed block.
 * @return string Query title.
 */
function terminal_blog_dev_empty_search_heading( $html, $block ) {
	if ( 'search' !== ( $block['attrs']['type'] ?? '' ) || ! terminal_blog_dev_is_empty_search() ) {
		return $html;
	}
	$title = esc_html__( 'Buscar no blog', 'terminal-blog-dev' );
	return preg_replace_callback( '#^(\s*<(\w+)[^>]*>).*(</\2>\s*)$#s', static fn( $match ) => $match[1] . $title . $match[3], $html ) ?? $html;
}
add_filter( 'render_block_core/query-title', 'terminal_blog_dev_empty_search_heading', 10, 2 );

/**
 * Start in the field when the page was opened to type a search.
 *
 * @param string $html Rendered search block.
 * @return string Search block.
 */
function terminal_blog_dev_empty_search_focus( $html ) {
	static $focused = false;
	if ( $focused || ! terminal_blog_dev_is_empty_search() ) {
		return $html;
	}
	$processor = new WP_HTML_Tag_Processor( $html );
	while ( $processor->next_tag( 'INPUT' ) ) {
		if ( 's' === $processor->get_attribute( 'name' ) ) {
			$processor->set_attribute( 'autofocus', true );
			$focused = true;
			break;
		}
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/search', 'terminal_blog_dev_empty_search_focus' );

/**
 * Localize Yoast's English defaults for the search and 404 titles.
 *
 * The old search default also uses a variable that Yoast does not know, so the
 * searched term was missing. Custom titles are left as they are.
 *
 * @param string $title Generated document or social title.
 * @return string Localized title, or the original custom title.
 */
function terminal_blog_dev_search_seo_title( $title ) {
	if ( is_404() && str_starts_with( $title, 'Page not found' ) ) {
		return __( 'Página não encontrada', 'terminal-blog-dev' ) . substr( $title, strlen( 'Page not found' ) );
	}
	if ( ! is_search() || ! str_starts_with( $title, 'You searched for' ) ) {
		return $title;
	}
	$term = trim( get_search_query( false ) );
	$rest = ltrim( substr( $title, strlen( 'You searched for' ) ) );
	foreach ( array( $term, esc_html( $term ) ) as $printed ) {
		if ( '' !== $printed && str_starts_with( $rest, $printed ) ) {
			$rest = ltrim( substr( $rest, strlen( $printed ) ) );
			break;
		}
	}
	$heading = __( 'Buscar no blog', 'terminal-blog-dev' );
	if ( '' !== $term ) {
		/* translators: %s: Searched words. */
		$heading = sprintf( __( 'Busca por “%s”', 'terminal-blog-dev' ), $term );
	}
	return trim( $heading . ' ' . $rest );
}
add_filter( 'wpseo_title', 'terminal_blog_dev_search_seo_title' );
add_filter( 'wpseo_opengraph_title', 'terminal_blog_dev_search_seo_title' );
add_filter( 'wpseo_twitter_title', 'terminal_blog_dev_search_seo_title' );
