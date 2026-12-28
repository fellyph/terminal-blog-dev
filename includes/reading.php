<?php
/**
 * Reading experience: code examples, article metadata and listing links.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Give every code example of an article its own accessible name.
 *
 * The regions and their copy buttons would otherwise all be announced with the
 * same words. Numbering happens on the finished article, so excerpts rendered
 * earlier do not count.
 *
 * @param string $html Rendered post content.
 * @return string Content with numbered code examples.
 */
function terminal_blog_dev_name_code_examples( $html ) {
	$processor = new WP_HTML_Tag_Processor( $html );
	$number    = 0;
	while ( $processor->next_tag() ) {
		if ( 'BUTTON' === $processor->get_tag() && $processor->has_class( 'terminal-code__copy' ) ) {
			/* translators: %d: Position of the code example in the article. */
			$processor->set_attribute( 'aria-label', sprintf( __( 'Copiar exemplo de código %d', 'terminal-blog-dev' ), $number + 1 ) );
		}
		if ( 'PRE' !== $processor->get_tag() || ! $processor->has_class( 'wp-block-code' ) ) {
			continue;
		}
		++$number;
		$language = $processor->get_attribute( 'data-shcb-language-name' );
		if ( is_string( $language ) && '' !== $language ) {
			/* translators: 1: Position of the code example in the article. 2: Programming language. */
			$name = sprintf( __( 'Exemplo de código %1$d: %2$s', 'terminal-blog-dev' ), $number, $language );
		} else {
			/* translators: %d: Position of the code example in the article. */
			$name = sprintf( __( 'Exemplo de código %d', 'terminal-blog-dev' ), $number );
		}
		$processor->set_attribute( 'aria-label', $name );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/post-content', 'terminal_blog_dev_name_code_examples' );

/**
 * Let the keyboard reach tables that scroll sideways on narrow screens.
 *
 * A figure with a caption is already named by it and must keep its own role.
 *
 * @param string $html Rendered table block.
 * @return string Table that can receive focus.
 */
function terminal_blog_dev_scrollable_table( $html ) {
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( ! $processor->next_tag( 'FIGURE' ) || null !== $processor->get_attribute( 'tabindex' ) ) {
		return $html;
	}
	$processor->set_attribute( 'tabindex', '0' );
	if ( ! str_contains( $html, '<figcaption' ) ) {
		$processor->set_attribute( 'role', 'group' );
		$processor->set_attribute( 'aria-label', __( 'Tabela', 'terminal-blog-dev' ) );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/table', 'terminal_blog_dev_scrollable_table' );

/**
 * Show the author as text when Yoast SEO redirects author archives to the home
 * page, where the link would not lead to anything about the author.
 *
 * @param string $html Rendered author name block.
 * @return string Author name, linked only if it has a destination.
 */
function terminal_blog_dev_author_without_archive( $html ) {
	if ( ! class_exists( 'WPSEO_Options' ) || ! WPSEO_Options::get( 'disable-author' ) ) {
		return $html;
	}
	return preg_replace( '#</?a\b[^>]*>#i', '', $html ) ?? $html;
}
add_filter( 'render_block_core/post-author-name', 'terminal_blog_dev_author_without_archive' );

/**
 * Keep one keyboard and screen reader destination per listed article.
 *
 * In listings the title already links to the article. The image and the "read"
 * link repeat that address, so they stay available to pointers only.
 *
 * @param string $html Rendered featured image or read more block.
 * @return string Block whose repeated link is skipped by assistive technology.
 */
function terminal_blog_dev_skip_repeated_links( $html ) {
	if ( is_admin() || is_singular() ) {
		return $html;
	}
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'A' ) ) {
		$processor->set_attribute( 'tabindex', '-1' );
		$processor->set_attribute( 'aria-hidden', 'true' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'terminal_blog_dev_skip_repeated_links', 20 );
add_filter( 'render_block_core/read-more', 'terminal_blog_dev_skip_repeated_links', 20 );
