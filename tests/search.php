<?php
/**
 * Search and 404 pages: totals, marked terms and words of a missing address.
 * Run with: studio wp eval-file /absolute/path/to/tests/search.php
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'terminal_blog_dev_search_heading' ) ) {
	fwrite( STDERR, "Run through studio wp eval-file with Terminal Blog Dev active.\n" );
	exit( 1 );
}

$GLOBALS['terminal_search_checks'] = 0;
function terminal_search_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	++$GLOBALS['terminal_search_checks'];
}

function terminal_search_as( $term, $total ) {
	$query = new WP_Query();
	$query->parse_query( array( 's' => $term ) );
	$query->set( 'search_terms', array_filter( explode( ' ', $term ) ) );
	$query->found_posts = $total;
	$GLOBALS['wp_query'] = $query;
	$GLOBALS['wp_the_query'] = $query;
}

$original = $GLOBALS['wp_query'];
$original_main = $GLOBALS['wp_the_query'];
$address = $_SERVER['REQUEST_URI'] ?? null;
$title = array( 'attrs' => array( 'type' => 'search', 'className' => 'terminal-search__title' ) );
$old_title = array( 'attrs' => array( 'type' => 'search' ) );
$html = '<h1 class="wp-block-query-title">Resultados</h1>';

try {
	terminal_search_as( 'php', 1 );
	terminal_search_check( '<h1 class="wp-block-query-title">1 resultado para “php”</h1>' === terminal_blog_dev_search_heading( $html, $title ), 'One result must be singular.' );
	terminal_search_check( $html === terminal_blog_dev_search_heading( $html, $old_title ), 'Saved templates must keep the title that fits their layout.' );
	terminal_search_as( 'a$1 <b>', 1234 );
	$printed = terminal_blog_dev_search_heading( $html, $title );
	terminal_search_check( str_contains( $printed, number_format_i18n( 1234 ) . ' resultados para “a$1 &lt;b&gt;”' ), 'Totals must be localized and the term escaped.' );
	terminal_search_as( 'zz', 0 );
	terminal_search_check( str_contains( terminal_blog_dev_search_heading( $html, $title ), 'Nada encontrado para “zz”' ), 'An empty result must be named in the title.' );
	terminal_search_as( '', 10 );
	terminal_search_check( str_contains( terminal_blog_dev_search_heading( $html, $old_title ), 'Buscar no blog' ), 'A search without a term must be named in every template.' );

	$field = '<form class="wp-block-search"><input name="s" value="" /></form>';
	terminal_search_check( str_contains( terminal_blog_dev_search_prompt( $field, array( 'attrs' => array( 'className' => 'terminal-prompt' ) ) ), 'autofocus' ) && $field === terminal_blog_dev_search_prompt( $field, array() ), 'Only the field at the top may take the focus of an empty search.' );

	$start = array( 'attrs' => array( 'className' => 'terminal-search__start' ) );
	terminal_search_check( 'x' === terminal_blog_dev_search_start( 'x', $start ), 'Topics must introduce an empty search.' );
	terminal_search_as( 'css', 3 );
	terminal_search_check( '' === terminal_blog_dev_search_start( 'x', $start ) && 'x' === terminal_blog_dev_search_start( 'x', array() ), 'Topics must leave once there is a term, and other groups must stay.' );

	terminal_search_check( '<a href="/css/" title="css"><mark>CSS</mark> puro</a>' === terminal_blog_dev_mark_search_terms( '<a href="/css/" title="css">CSS puro</a>' ), 'Only text may be marked, never attributes.' );
	terminal_search_as( 'amp', 3 );
	terminal_search_check( 'Q&amp;A e <mark>AMP</mark>' === terminal_blog_dev_mark_search_terms( 'Q&amp;A e AMP' ), 'Character references must stay intact.' );
	terminal_search_as( 'c++ (web', 3 );
	terminal_search_check( '<mark>C++</mark> <mark>(web</mark>)' === terminal_blog_dev_mark_search_terms( 'C++ (web)' ), 'Terms must not act as a pattern.' );

	$prompt = array( 'attrs' => array( 'className' => 'terminal-prompt' ) );
	$form = '<form class="wp-block-search"><input name="s" value="" /></form>';
	$missing = new WP_Query();
	$missing->set_404();
	$GLOBALS['wp_query'] = $missing;
	foreach ( array(
		'/desenvolvimento-web/impeccable-skill-antiga/' => 'impeccable skill antiga',
		'/2010/05/meu_post.html?ref=1' => 'meu post',
		'/automa%C3%A7%C3%A3o-com-ia' => 'automação com ia',
		'/x"><script>alert(1)</script>' => 'script',
		'/12345/' => '',
		'/%ff%fe/' => '',
		'/' => '',
	) as $uri => $words ) {
		$_SERVER['REQUEST_URI'] = $uri;
		terminal_search_check( $words === terminal_blog_dev_missing_address_words(), "Unexpected words for $uri: " . terminal_blog_dev_missing_address_words() );
	}
	$_SERVER['REQUEST_URI'] = '/' . str_repeat( 'palavra-', 20 );
	terminal_search_check( 60 >= mb_strlen( terminal_blog_dev_missing_address_words() ), 'Long addresses must be shortened.' );
	terminal_search_check( str_contains( terminal_blog_dev_search_prompt( $form, $prompt ), 'is-long' ), 'Long searches must use the smaller size.' );
	$_SERVER['REQUEST_URI'] = '/guia-css/';
	terminal_search_check( str_contains( terminal_blog_dev_search_prompt( $form, $prompt ), 'value="guia css"' ) && $form === terminal_blog_dev_search_prompt( $form, array() ), 'Only the large field may be filled from the address.' );
} finally {
	$GLOBALS['wp_query'] = $original;
	$GLOBALS['wp_the_query'] = $original_main;
	$_SERVER['REQUEST_URI'] = $address;
}

echo 'Passed ' . $GLOBALS['terminal_search_checks'] . " search checks.\n";
