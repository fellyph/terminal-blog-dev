<?php
/**
 * The article page: facts about the post, summary, code windows and sharing.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this request shows one blog post in full.
 *
 * @return bool True on the page of a post.
 */
function terminal_blog_dev_is_article() {
	return is_singular( 'post' ) && ! is_feed();
}

/** Let paragraphs of the templates show facts about the post. */
function terminal_blog_dev_register_article_facts() {
	register_block_bindings_source(
		'terminal-blog-dev/article',
		array(
			'label'              => __( 'Dados do artigo', 'terminal-blog-dev' ),
			'get_value_callback' => 'terminal_blog_dev_article_fact',
			'uses_context'       => array( 'postId' ),
		)
	);
}
add_action( 'init', 'terminal_blog_dev_register_article_facts' );

/**
 * Text of a bound paragraph. Empty paragraphs are hidden by the stylesheet.
 *
 * @param array    $args  Binding arguments; "key" names the fact.
 * @param WP_Block $block Block being rendered.
 * @return string|null Safe HTML, or null for an unknown fact.
 */
function terminal_blog_dev_article_fact( $args, $block ) {
	// Without an ID, get_post() would answer with whatever post is current.
	$post_id = (int) ( $block->context['postId'] ?? 0 );
	$post    = $post_id ? get_post( $post_id ) : null;
	if ( ! $post ) {
		return '';
	}
	$date = '<time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( 'j M Y', $post ) ) . '</time>';
	switch ( $args['key'] ?? '' ) {
		case 'trail':
			return terminal_blog_dev_article_trail( $post );
		case 'meta':
			/* translators: %d: Estimated reading time in minutes. */
			$time = sprintf( __( '%d min de leitura', 'terminal-blog-dev' ), terminal_blog_dev_reading_minutes( $post->post_content ) );
			return $date . ' · ' . esc_html( $time );
		case 'card':
			$category = terminal_blog_dev_main_category( $post );
			return $category ? esc_html( $category->name ) . ' · ' . $date : $date;
		case 'profiles':
			return terminal_blog_dev_profile_links();
	}
	return null;
}

/**
 * Minutes needed to read a text at about 200 words per minute.
 *
 * @param string $content Post content.
 * @return int At least one minute.
 */
function terminal_blog_dev_reading_minutes( $content ) {
	// The extra space keeps words of neighboring blocks apart.
	$text  = html_entity_decode( wp_strip_all_tags( str_replace( '<', ' <', strip_shortcodes( $content ) ) ), ENT_QUOTES, 'UTF-8' );
	$words = (int) preg_match_all( '/[\p{L}\p{N}]+(?:[\'’._-][\p{L}\p{N}]+)*/u', $text );
	return max( 1, (int) round( $words / 200 ) );
}

/**
 * The category chosen as primary in Yoast SEO, or the first one.
 *
 * @param WP_Post $post Post.
 * @return WP_Term|null Category, or null when the post has no subject yet.
 */
function terminal_blog_dev_main_category( $post ) {
	$primary = function_exists( 'yoast_get_primary_term_id' ) ? (int) yoast_get_primary_term_id( 'category', $post ) : 0;
	$first   = null;
	foreach ( get_the_category( $post->ID ) as $category ) {
		// The category WordPress installs for posts without one says nothing.
		if ( in_array( $category->slug, array( 'uncategorized', 'sem-categoria' ), true ) ) {
			continue;
		}
		if ( $primary === $category->term_id ) {
			return $category;
		}
		$first ??= $category;
	}
	return $first;
}

/**
 * Category, linked, and the tag that groups most articles.
 *
 * @param WP_Post $post Post.
 * @return string Trail such as "WordPress / temas de bloco".
 */
function terminal_blog_dev_article_trail( $post ) {
	$category = terminal_blog_dev_main_category( $post );
	$parts    = $category ? array( '<a href="' . esc_url( get_category_link( $category ) ) . '">' . esc_html( $category->name ) . '</a>' ) : array();
	$tags     = get_the_tags( $post->ID );
	$tags     = is_array( $tags ) ? $tags : array();
	usort( $tags, static fn( $a, $b ) => $b->count <=> $a->count );
	foreach ( $tags as $tag ) {
		// "WordPress / WordPress" would say nothing.
		if ( ! $category || remove_accents( strtolower( $tag->name ) ) !== remove_accents( strtolower( $category->name ) ) ) {
			$parts[] = esc_html( $tag->name );
			break;
		}
	}
	return implode( ' / ', $parts );
}

/**
 * Links to the profiles saved in the footer, the only place they are kept.
 *
 * @return string Links separated by spaces, or nothing without profiles.
 */
function terminal_blog_dev_profile_links() {
	$block = terminal_blog_dev_current_footer_block( 'core/social-links' );
	$names = array(
		'github'   => 'GitHub',
		'x'        => 'X',
		'twitter'  => 'X',
		'linkedin' => 'LinkedIn',
	);
	$links = array();
	foreach ( $block['innerBlocks'] ?? array() as $profile ) {
		$name = $names[ $profile['attrs']['service'] ?? '' ] ?? '';
		$url  = $profile['attrs']['url'] ?? '';
		if ( $name && $url ) {
			$links[] = '<a href="' . esc_url( $url ) . '" rel="me">' . $name . '</a>';
		}
	}
	return implode( ' ', $links );
}

/**
 * Show the summary under the title only when someone wrote one. The automatic
 * excerpt would repeat the first paragraph right above it.
 *
 * @param string   $html     Rendered excerpt.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block being rendered.
 * @return string The excerpt, or nothing.
 */
function terminal_blog_dev_article_lead( $html, $block, $instance ) {
	$is_lead = str_contains( $block['attrs']['className'] ?? '', 'terminal-article__lead' );
	return $is_lead && ! has_excerpt( $instance->context['postId'] ?? 0 ) ? '' : $html;
}
add_filter( 'render_block_core/post-excerpt', 'terminal_blog_dev_article_lead', 10, 3 );

/**
 * List the H2 headings of an article and give each one an address.
 *
 * @param string $html Rendered article.
 * @return array{0:string,1:array<string,string>} Article and heading texts by ID.
 */
function terminal_blog_dev_article_headings( $html ) {
	$reader = new WP_HTML_Tag_Processor( $html );
	$texts  = array();
	$inside = false;
	while ( $reader->next_token() ) {
		if ( 'H2' === $reader->get_tag() ) {
			$inside = ! $reader->is_tag_closer();
			if ( $inside ) {
				$texts[] = '';
			}
		} elseif ( $inside && '#text' === $reader->get_token_type() ) {
			$texts[ count( $texts ) - 1 ] .= $reader->get_modifiable_text();
		}
	}

	$headings = array();
	$writer   = new WP_HTML_Tag_Processor( $html );
	foreach ( $texts as $index => $text ) {
		if ( ! $writer->next_tag( 'H2' ) ) {
			break;
		}
		$text = trim( preg_replace( '/\s+/u', ' ', $text ) ?? '' );
		if ( '' === $text ) {
			continue;
		}
		$id = $writer->get_attribute( 'id' );
		if ( ! is_string( $id ) || '' === $id ) {
			// Text without Latin letters leaves percent signs or nothing.
			$slug = sanitize_title( $text );
			$base = '' === $slug || str_contains( $slug, '%' ) ? 'secao-' . ( $index + 1 ) : $slug;
			$id   = $base;
			for ( $copy = 2; isset( $headings[ $id ] ) || str_contains( $html, 'id="' . $id . '"' ); $copy++ ) {
				$id = $base . '-' . $copy;
			}
			$writer->set_attribute( 'id', $id );
		}
		$headings[ $id ] = $text;
	}
	return array( $writer->get_updated_html(), $headings );
}

/**
 * Print the summary before the article's column.
 *
 * @param string $html  Rendered group.
 * @param array  $block Parsed block.
 * @return string Group with the summary, when there is more than one section.
 */
function terminal_blog_dev_article_summary( $html, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'terminal-article__body' ) ) {
		return $html;
	}
	list( $html, $headings ) = terminal_blog_dev_article_headings( $html );
	if ( count( $headings ) < 2 ) {
		return $html;
	}
	$items = '';
	foreach ( $headings as $id => $text ) {
		// The script moves the mark while the reader scrolls.
		$items .= sprintf(
			'<li><a href="#%1$s"%2$s><span data-text="%3$s">%3$s</span></a></li>',
			esc_attr( $id ),
			'' === $items ? ' aria-current="true"' : '',
			esc_attr( $text )
		);
	}
	$summary = sprintf(
		'<nav class="terminal-toc" aria-label="%1$s"><p class="terminal-toc__label" aria-hidden="true">%2$s</p><ul>%3$s</ul></nav>',
		esc_attr__( 'Neste artigo', 'terminal-blog-dev' ),
		esc_html__( '// neste artigo', 'terminal-blog-dev' ),
		$items
	);
	$start = strpos( $html, '>' ) + 1;
	return substr( $html, 0, $start ) . $summary . substr( $html, $start );
}
add_filter( 'render_block_core/group', 'terminal_blog_dev_article_summary', 10, 2 );

/**
 * Leave out the index some articles carry in their text, now that the page
 * prints one. An index inside a group goes with its own heading.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string The block, or nothing when it only repeats the summary.
 */
function terminal_blog_dev_skip_repeated_index( $html, $block ) {
	$indexes = array( 'core/table-of-contents', 'rank-math/toc-block' );
	$name    = $block['blockName'] ?? '';
	if ( '' === $html || ! terminal_blog_dev_is_article() ) {
		return $html;
	}
	if ( 'core/group' === $name ) {
		$inner  = array_column( $block['innerBlocks'], 'blockName' );
		$repeat = array_intersect( $indexes, $inner ) && ! array_diff( $inner, $indexes, array( 'core/heading' ) );
	} else {
		$repeat = in_array( $name, $indexes, true );
	}
	// Without a second section the page has no summary to replace the index.
	return $repeat && preg_match_all( '/<h2[\s>]/i', get_queried_object()->post_content ) > 1 ? '' : $html;
}
add_filter( 'render_block', 'terminal_blog_dev_skip_repeated_index', 10, 2 );

/**
 * Name a code example for people.
 *
 * Most examples have no language selected and the highlighter guesses one from
 * their words, which calls shell commands "JavaScript" and prompts "CSS". The
 * guess is used only for text that looks like code.
 *
 * @param string $code     Plain code.
 * @param string $language Name given by the highlighter.
 * @param bool   $chosen   Whether the author selected the language.
 * @return string Label of the code window.
 */
function terminal_blog_dev_code_label( $code, $language, $chosen ) {
	$short = array(
		'JSON / JSON with Comments' => 'JSON',
		'HTML, XML'                 => 'HTML',
		'Plain text'                => __( 'Texto', 'terminal-blog-dev' ),
		'plaintext'                 => __( 'Texto', 'terminal-blog-dev' ),
	);
	$name  = $short[ $language ] ?? $language;
	if ( $chosen && '' !== $name ) {
		return $name;
	}
	$code = trim( $code );
	// Skip comments such as "# instala o pacote" that open many examples.
	$first    = preg_match( '/^(?!\s*#(?!!))\s*\S.*$/m', $code, $match ) ? trim( $match[0] ) : '';
	$commands = 'npm|npx|pnpm|yarn|bun|node|deno|git|gh|wp|studio|agy|workbox|curl|wget|composer|php|docker|brew|apt|apt-get|pip3?|python3?|uvx?|cd|mkdir|ls|cat|echo|source|chmod|cp|mv|rm|touch|ssh|scp|rsync|claude|codex|gemini|ollama|ffmpeg|sf';
	$patterns = array(
		'Terminal' => '/^(?:[$%] |#!|export \w+=|(?:sudo )?(?:' . $commands . ')(?: [^\s=({:;]|$))/',
		'PHP'      => '/^<\?(?:php|=)/',
		'SQL'      => '/^(?:CREATE|ALTER|DROP) (?:TABLE|INDEX|DATABASE)|^(?:SELECT|INSERT INTO|UPDATE|DELETE FROM) /',
		'HTML'     => '/^<(?:!DOCTYPE|!--|[a-z][\w-]*(?:[\s>]|$))/i',
		'CSS'      => '/^(?:@(?:media|supports|container|layer|font-face|keyframes)\b|[.\#][\w-]+[^;=()]*\{)/',
	);
	foreach ( $patterns as $label => $pattern ) {
		if ( preg_match( $pattern, $first ) ) {
			return $label;
		}
	}
	if ( preg_match( '/^[{\[]/', $code ) && null !== json_decode( $code ) ) {
		return 'JSON';
	}
	if ( preg_match( '/^\s*\* (?:Plugin|Template) Name:|^\s*\$\w+ = |\$\w+->|\b(?:add_action|add_filter|get_template_part|in_category)\s*\(/m', $code ) ) {
		return 'PHP';
	}
	$lines  = max( 1, (int) preg_match_all( '/^.*\S.*$/m', $code ) );
	$marked = (int) preg_match_all( '#^\s*(?:/?\*|//).*$|^.*(?:[{};,(\[>]|\)|=>)\s*$#m', $code );
	return '' !== $name && $marked / $lines >= 0.3 ? $name : __( 'Texto', 'terminal-blog-dev' );
}

/**
 * Give each code example of an article a bar with its name and a copy button.
 *
 * The name is the one given to the block in the editor's list view, such as a
 * file name, or else the language.
 *
 * @param string $html  Rendered code block.
 * @param array  $block Parsed block.
 * @return string Code window.
 */
function terminal_blog_dev_code_window( $html, $block ) {
	if ( ! terminal_blog_dev_is_article() || ! str_contains( $html, '<pre' ) ) {
		return $html;
	}
	$html      = preg_replace( '#<small\b[^>]*\bshcb-language\b[^>]*>.*?</small>#s', '', $html ) ?? $html;
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( ! $processor->next_tag( 'PRE' ) ) {
		return $html;
	}
	$code     = html_entity_decode( wp_strip_all_tags( preg_replace( '#<br\s*/?>#', "\n", $block['innerHTML'] ?? '' ) ), ENT_QUOTES, 'UTF-8' );
	$label    = terminal_blog_dev_code_label( $code, (string) $processor->get_attribute( 'data-shcb-language-name' ), ! empty( $block['attrs']['language'] ) );
	$filename = $block['attrs']['metadata']['name'] ?? '';
	$processor->remove_attribute( 'aria-describedby' );
	// The accessible name of the example is built from this attribute.
	$processor->set_attribute( 'data-shcb-language-name', $filename ? $filename : $label );
	return sprintf(
		'<div class="terminal-code"><div class="terminal-code__bar"><span aria-hidden="true">%1$s</span><button type="button" class="terminal-code__copy" hidden>%2$s</button></div>%3$s</div>',
		esc_html( $filename ? $filename : $label ),
		esc_html__( 'Copiar', 'terminal-blog-dev' ),
		$processor->get_updated_html()
	);
}
add_filter( 'render_block_core/code', 'terminal_blog_dev_code_window', 20, 2 );

/**
 * Size article images for the widths they really occupy, and keep the grid of
 * related articles even when one of them has no picture.
 *
 * @param string $html  Rendered featured image.
 * @param array  $block Parsed block.
 * @return string Image with accurate sizes, or an empty frame.
 */
function terminal_blog_dev_article_images( $html, $block ) {
	$classes = $block['attrs']['className'] ?? '';
	$is_card = str_contains( $classes, 'terminal-card__cover' );
	if ( $is_card && '' === trim( $html ) ) {
		return '<div class="terminal-card__cover terminal-card__cover--empty" aria-hidden="true"></div>';
	}
	if ( ! $is_card && ! str_contains( $classes, 'terminal-article__cover' ) ) {
		return $html;
	}
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'IMG' ) ) {
		if ( $is_card ) {
			// The title right below names and links the article.
			$processor->set_attribute( 'alt', '' );
		}
		if ( $processor->get_attribute( 'srcset' ) ) {
			$processor->set_attribute( 'sizes', $is_card ? '(max-width: 781px) calc(100vw - 2rem), 330px' : '(max-width: 1120px) calc(100vw - 2rem), 1040px' );
		}
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'terminal_blog_dev_article_images', 10, 2 );

/**
 * Keep one share button on articles: the theme's own, at the end of the text.
 *
 * Super Web Share goes on working on pages, and in articles whose text calls
 * it through the plugin's class.
 */
function terminal_blog_dev_single_share_button() {
	if ( ! terminal_blog_dev_is_article() || str_contains( get_queried_object()->post_content, 'superwebshare_' ) ) {
		return;
	}
	remove_action( 'wp_footer', 'superwebshare_floating_button_code' );
	remove_action( 'wp_footer', 'superwebshare_frontend_inline_styles' );
	remove_action( 'wp_head', 'superwebshare_add_js_settings', 50 );
	remove_filter( 'the_content', 'superwebshare_inline_button_code' );
	add_action(
		'wp_enqueue_scripts',
		static function () {
			wp_dequeue_style( 'super-web-share' );
			wp_dequeue_script( 'super-web-share' );
		},
		99
	);
}
add_action( 'wp', 'terminal_blog_dev_single_share_button' );

/** Print the reading progress bar. It is decorative and driven by CSS alone. */
function terminal_blog_dev_reading_progress_bar() {
	if ( terminal_blog_dev_is_article() ) {
		echo '<div class="terminal-reading-progress" aria-hidden="true"></div>' . "\n";
	}
}
add_action( 'wp_body_open', 'terminal_blog_dev_reading_progress_bar' );
