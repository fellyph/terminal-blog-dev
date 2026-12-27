<?php
/**
 * Reading, search and social image behavior against real WordPress rendering.
 * Run with: studio wp eval-file /absolute/path/to/tests/reading.php
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'terminal_blog_dev_name_code_examples' ) ) {
	fwrite( STDERR, "Run through studio wp eval-file with Terminal Blog Dev active.\n" );
	exit( 1 );
}

$GLOBALS['terminal_reading_checks'] = 0;
function terminal_reading_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	++$GLOBALS['terminal_reading_checks'];
}

/** Stand-in for Yoast's image container, limited to what the theme calls. */
class Terminal_Reading_Images {
	public $images = array();
	public function __construct( $images = array() ) {
		$this->images = $images;
	}
	public function has_images() {
		return (bool) $this->images;
	}
	public function add_image( $image ) {
		$this->images[] = $image;
	}
	public function add_image_by_id( $id ) {
		if ( wp_attachment_is_image( $id ) ) {
			$this->images[] = array( 'id' => $id );
		}
	}
}

// Code examples.
$code  = '<pre class="wp-block-code" aria-label="Antigo"><code>a</code></pre><pre class="wp-block-code" data-shcb-language-name="C &amp; C++"><code>b</code></pre><pre class="other">c</pre>';
$named = terminal_blog_dev_name_code_examples( $code );
terminal_reading_check( str_contains( $named, 'aria-label="Exemplo de código 1"' ), 'An example without a language must be named by its position.' );
terminal_reading_check( str_contains( $named, 'aria-label="Exemplo de código 2: C &amp; C++"' ), 'The language must be part of the name and stay escaped.' );
terminal_reading_check( ! str_contains( $named, 'Antigo' ) && str_contains( $named, '<pre class="other">c</pre>' ), 'Only code blocks may be renamed.' );
terminal_reading_check( $named === terminal_blog_dev_name_code_examples( $named ), 'Naming twice must not change the numbers.' );
$rendered = render_block( parse_blocks( '<!-- wp:code --><pre class="wp-block-code"><code>ls</code></pre><!-- /wp:code -->' )[0] );
terminal_reading_check( str_contains( $rendered, 'tabindex="0"' ) && str_contains( $rendered, 'role="region"' ), 'Code blocks must stay reachable by keyboard.' );

// Tables.
$table = render_block( parse_blocks( '<!-- wp:table --><figure class="wp-block-table"><table><tbody><tr><td>1</td></tr></tbody></table></figure><!-- /wp:table -->' )[0] );
terminal_reading_check( str_contains( $table, 'tabindex="0"' ) && str_contains( $table, 'aria-label="Tabela"' ), 'A scrollable table must be focusable and named.' );
$caption = terminal_blog_dev_scrollable_table( '<figure class="wp-block-table"><table></table><figcaption>Preços</figcaption></figure>' );
terminal_reading_check( str_contains( $caption, 'tabindex="0"' ) && ! str_contains( $caption, 'role=' ), 'A captioned figure must keep its native role and name.' );

// Updated date.
$group = array( 'attrs' => array( 'className' => 'entry-updated' ) );
terminal_reading_check( '' === terminal_blog_dev_hide_empty_updated_date( '<div><p>ATUALIZADO:</p></div>', $group ), 'A label without a date must not be printed.' );
$dated = '<div><p>ATUALIZADO:</p><time datetime="2026-01-01">01/01/2026</time></div>';
terminal_reading_check( $dated === terminal_blog_dev_hide_empty_updated_date( $dated, $group ), 'An update date must be kept.' );
terminal_reading_check( '<div></div>' === terminal_blog_dev_hide_empty_updated_date( '<div></div>', array( 'attrs' => array() ) ), 'Other groups must not be affected.' );

// Pattern for sharing depends on the plugin.
ob_start();
include get_template_directory() . '/patterns/post-share.php';
$share = ob_get_clean();
terminal_reading_check( function_exists( 'super_web_share_shortcode' ) === str_contains( $share, 'superwebshare_prompt' ), 'The share button must exist only with its plugin.' );

$original_query = $GLOBALS['wp_query'];
$sep            = ' - Blog';
try {
	$GLOBALS['wp_query'] = new WP_Query( 's=' );
	terminal_reading_check( terminal_blog_dev_is_empty_search(), 'An empty term must be recognized.' );
	$heading = terminal_blog_dev_empty_search_heading( '<h1 class="wp-block-query-title">Resultados: “”</h1>', array( 'attrs' => array( 'type' => 'search' ) ) );
	terminal_reading_check( '<h1 class="wp-block-query-title">Buscar no blog</h1>' === $heading, 'An empty search must be named after its purpose.' );
	terminal_reading_check( 'Buscar no blog - Blog' === terminal_blog_dev_search_seo_title( 'You searched for' . $sep ), 'The empty search title must not mention a term.' );
	$first  = terminal_blog_dev_empty_search_focus( '<form><input type="search" name="s"></form>' );
	$second = terminal_blog_dev_empty_search_focus( '<form><input type="search" name="s"></form>' );
	terminal_reading_check( str_contains( $first, 'autofocus' ) && ! str_contains( $second, 'autofocus' ), 'Only the first field may receive the initial focus.' );
	$link = terminal_blog_dev_skip_repeated_links( '<a class="wp-block-read-more" href="/a/">[LER_ARTIGO]</a>' );
	terminal_reading_check( str_contains( $link, 'tabindex="-1"' ) && str_contains( $link, 'aria-hidden="true"' ), 'Repeated links in listings must be skipped by the keyboard.' );

	$GLOBALS['wp_query'] = new WP_Query( array( 's' => 'a & b' ) );
	terminal_reading_check( ! terminal_blog_dev_is_empty_search(), 'A term must not be treated as an empty search.' );
	terminal_reading_check( 'Busca por “a & b” - Blog' === terminal_blog_dev_search_seo_title( 'You searched for' . $sep ), 'The missing term must be restored.' );
	terminal_reading_check( 'Busca por “a & b” Página 2 de 3 - Blog' === terminal_blog_dev_search_seo_title( 'You searched for a &amp; b Página 2 de 3' . $sep ), 'A printed term must not be repeated and the page must be kept.' );
	terminal_reading_check( 'Meu título' === terminal_blog_dev_search_seo_title( 'Meu título' ), 'A custom search title must be preserved.' );

	$GLOBALS['wp_query'] = new WP_Query();
	$GLOBALS['wp_query']->set_404();
	terminal_reading_check( 'Página não encontrada - Blog' === terminal_blog_dev_search_seo_title( 'Page not found' . $sep ), 'The default 404 title must be localized.' );

	if ( class_exists( 'WPSEO_Options' ) ) {
		$chosen = new Terminal_Reading_Images( array( array( 'url' => 'escolhida.png' ) ) );
		terminal_reading_check( 1 === count( terminal_blog_dev_social_image( $chosen )->images ), 'An image chosen for the page must win.' );
		$default = WPSEO_Options::get( 'og_default_image' );
		$empty   = terminal_blog_dev_social_image( new Terminal_Reading_Images() )->images;
		terminal_reading_check( $default ? array() === $empty : str_ends_with( $empty[0]['url'], '/assets/images/social-card.png' ), 'The theme card must be used only without a default image in Yoast.' );
		$size = getimagesize( get_template_directory() . '/assets/images/social-card.png' );
		terminal_reading_check( array( 1200, 630, 'image/png' ) === array( $size[0], $size[1], $size['mime'] ), 'The declared size and type must match the card.' );

		$with_image = get_posts( array( 'numberposts' => 1, 'meta_key' => '_thumbnail_id', 'suppress_filters' => true ) );
		if ( $with_image && wp_attachment_is_image( get_post_thumbnail_id( $with_image[0] ) ) ) {
			$GLOBALS['wp_query'] = new WP_Query( array( 'p' => $with_image[0]->ID ) );
			$found               = terminal_blog_dev_social_image( new Terminal_Reading_Images() )->images;
			terminal_reading_check( array( array( 'id' => get_post_thumbnail_id( $with_image[0] ) ) ) === $found, 'The featured image must come before the theme card.' );
			$html = '<a href="/a/">x</a>';
			terminal_reading_check( $html === terminal_blog_dev_skip_repeated_links( $html ), 'Links inside an article must stay in the keyboard order.' );
		}

		$author = '<div class="wp-block-post-author-name"><a href="/author/a/" class="x">Ana</a></div>';
		$result = terminal_blog_dev_author_without_archive( $author );
		terminal_reading_check( WPSEO_Options::get( 'disable-author' ) ? '<div class="wp-block-post-author-name">Ana</div>' === $result : $author === $result, 'The author must be linked only when the archive exists.' );
	}
} finally {
	$GLOBALS['wp_query'] = $original_query;
}

echo 'Passed ' . $GLOBALS['terminal_reading_checks'] . " reading checks.\n";
