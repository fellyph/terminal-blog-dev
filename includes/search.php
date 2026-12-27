<?php
/**
 * Search and 404 pages: heading, search field, marked terms and SEO titles.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/** Whether the visitor opened the search page and has not searched yet. */
function terminal_blog_dev_is_empty_search() {
	return is_search() && '' === trim( get_search_query( false ) );
}

/**
 * Say how many articles were found, or name the page when nothing was typed.
 *
 * Older saved templates repeat this block inside a command line, so the total
 * is only added to the title of the current search page.
 *
 * @param string $html  Rendered query title.
 * @param array  $block Parsed block.
 * @return string Query title.
 */
function terminal_blog_dev_search_heading( $html, $block ) {
	if ( 'search' !== ( $block['attrs']['type'] ?? '' ) || ! is_search() ) {
		return $html;
	}
	$term = trim( get_search_query( false ) );
	if ( '' === $term ) {
		$title = __( 'Buscar no blog', 'terminal-blog-dev' );
	} elseif ( ! str_contains( $block['attrs']['className'] ?? '', 'terminal-search__title' ) ) {
		return $html;
	} else {
		$total = (int) $GLOBALS['wp_query']->found_posts;
		if ( $total ) {
			/* translators: 1: Number of articles found. 2: Searched words. */
			$title = sprintf( _n( '%1$s resultado para “%2$s”', '%1$s resultados para “%2$s”', $total, 'terminal-blog-dev' ), number_format_i18n( $total ), $term );
		} else {
			/* translators: %s: Searched words. */
			$title = sprintf( __( 'Nada encontrado para “%s”', 'terminal-blog-dev' ), $term );
		}
	}
	$title = esc_html( $title );
	return preg_replace_callback( '#^(\s*<(\w+)[^>]*>).*(</\2>\s*)$#s', static fn( $match ) => $match[1] . $title . $match[3], $html ) ?? $html;
}
add_filter( 'render_block_core/query-title', 'terminal_blog_dev_search_heading', 10, 2 );

/**
 * Topics and recent articles introduce the search page only before a search.
 *
 * @param string $html  Rendered group block.
 * @param array  $block Parsed block.
 * @return string The group, or nothing once there is a term.
 */
function terminal_blog_dev_search_start( $html, $block ) {
	$classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
	return in_array( 'terminal-search__start', $classes, true ) && ! terminal_blog_dev_is_empty_search() ? '' : $html;
}
add_filter( 'render_block_core/group', 'terminal_blog_dev_search_start', 10, 2 );

/**
 * Words of the address that was not found, to start a search from them.
 *
 * @return string Up to 60 characters, or nothing when the address has no words.
 */
function terminal_blog_dev_missing_address_words() {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Reduced to letters and digits below.
	$path  = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	$parts = array_filter( explode( '/', rawurldecode( $path ) ) );
	$slug  = preg_replace( '/\.[a-z0-9]{2,5}$/i', '', (string) end( $parts ) );
	$words = trim( (string) preg_replace( '/[^\p{L}\p{N}]+/u', ' ', $slug ) );
	return preg_match( '/\p{L}{3}/u', $words ) ? trim( mb_substr( $words, 0, 60 ) ) : '';
}

/**
 * Prepare the large search field: ready to type on an empty search, filled with
 * the words of the address on the 404 page, and smaller for long searches.
 *
 * @param string $html  Rendered search block.
 * @param array  $block Parsed block.
 * @return string Search block.
 */
function terminal_blog_dev_search_prompt( $html, $block ) {
	$is_prompt = str_contains( $block['attrs']['className'] ?? '', 'terminal-prompt' );
	$words     = $is_prompt && is_404() ? terminal_blog_dev_missing_address_words() : '';
	$focus     = $is_prompt && terminal_blog_dev_is_empty_search();
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( ! $processor->next_tag( 'FORM' ) ) {
		return $html;
	}
	if ( $is_prompt && mb_strlen( $words ? $words : get_search_query( false ) ) > 22 ) {
		$processor->add_class( 'is-long' );
	}
	while ( $processor->next_tag( 'INPUT' ) ) {
		if ( 's' !== $processor->get_attribute( 'name' ) ) {
			continue;
		}
		if ( $focus ) {
			$processor->set_attribute( 'autofocus', true );
		}
		if ( '' !== $words ) {
			$processor->set_attribute( 'value', $words );
		}
		break;
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/search', 'terminal_blog_dev_search_prompt', 10, 2 );

/**
 * Mark the searched words in the titles and excerpts of the results.
 *
 * @param string $html Rendered title or excerpt.
 * @return string The same text with the matches marked.
 */
function terminal_blog_dev_mark_search_terms( $html ) {
	if ( ! is_search() || terminal_blog_dev_is_empty_search() ) {
		return $html;
	}
	$words = array_filter( (array) get_query_var( 'search_terms' ), static fn( $word ) => mb_strlen( $word ) > 1 );
	if ( ! $words ) {
		return $html;
	}
	usort( $words, static fn( $first, $second ) => mb_strlen( $second ) <=> mb_strlen( $first ) );
	$words = implode( '|', array_map( static fn( $word ) => preg_quote( esc_html( $word ), '/' ), $words ) );
	$parts = wp_html_split( $html );
	foreach ( $parts as &$part ) {
		// Tags stay as they are, and so do character references such as &amp;.
		if ( '' !== $part && '<' !== $part[0] ) {
			$part = preg_replace( '/&(?:#\w+|\w+);(*SKIP)(*FAIL)|' . $words . '/iu', '<mark>$0</mark>', $part ) ?? $part;
		}
	}
	return implode( '', $parts );
}
add_filter( 'render_block_core/post-title', 'terminal_blog_dev_mark_search_terms' );
add_filter( 'render_block_core/post-excerpt', 'terminal_blog_dev_mark_search_terms' );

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
