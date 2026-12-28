<?php
/**
 * Files that depend on each other: patterns, template parts, CSS, images.
 * Run with: studio wp eval-file /absolute/path/to/tests/structure.php
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'terminal_blog_dev_enqueue_css' ) ) {
	fwrite( STDERR, "Run through studio wp eval-file with Terminal Blog Dev active.\n" );
	exit( 1 );
}

$GLOBALS['terminal_structure_checks'] = 0;
function terminal_structure_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	++$GLOBALS['terminal_structure_checks'];
}

/** Every block of a tree, at any depth. */
function terminal_structure_blocks( $blocks ) {
	foreach ( $blocks as $block ) {
		yield $block;
		yield from terminal_structure_blocks( $block['innerBlocks'] );
	}
}

$root     = get_template_directory();
$registry = WP_Block_Patterns_Registry::get_instance();
$types    = WP_Block_Type_Registry::get_instance();
$theme    = wp_get_theme( get_template() );
$settings = json_decode( file_get_contents( $root . '/theme.json' ), true );
$package  = json_decode( file_get_contents( $root . '/package.json' ), true );

terminal_structure_check( is_array( $settings ) && 3 === $settings['version'], 'theme.json must be valid JSON, version 3.' );
terminal_structure_check( $theme->get( 'Version' ) === $package['version'], 'style.css and package.json must have the same version.' );
foreach ( $settings['customTemplates'] ?? array() as $template ) {
	terminal_structure_check( is_file( "$root/templates/{$template['name']}.html" ), "theme.json names a missing template: {$template['name']}" );
}
foreach ( $settings['templateParts'] ?? array() as $part ) {
	terminal_structure_check( is_file( "$root/parts/{$part['name']}.html" ), "theme.json names a missing part: {$part['name']}" );
}

$sources = array();
foreach ( array_merge( glob( "$root/templates/*.html" ), glob( "$root/parts/*.html" ) ) as $file ) {
	$sources[ basename( dirname( $file ) ) . '/' . basename( $file ) ] = file_get_contents( $file );
}
foreach ( glob( "$root/patterns/*.php" ) as $file ) {
	$header = get_file_data( $file, array( 'slug' => 'Slug', 'title' => 'Title' ) );
	terminal_structure_check( $header['title'] && 'terminal-blog-dev/' . basename( $file, '.php' ) === $header['slug'], 'Pattern title and slug must match the file: ' . basename( $file ) );
	ob_start();
	include $file;
	$sources[ 'patterns/' . basename( $file ) ] = ob_get_clean();
}

foreach ( $sources as $name => $content ) {
	// Each opening comment needs its closing one, or blocks swallow the rest.
	preg_match_all( '/<!-- wp:[a-z][^>]*?(?<!\/)-->/s', preg_replace( '/<!-- wp:(?:(?!-->).)*\/-->/s', '', $content ), $opened );
	terminal_structure_check( count( $opened[0] ) === preg_match_all( '/<!-- \/wp:/', $content ), "Unbalanced block comments in $name." );
	foreach ( terminal_structure_blocks( parse_blocks( $content ) ) as $block ) {
		if ( null === $block['blockName'] ) {
			continue;
		}
		if ( str_starts_with( $block['blockName'], 'core/' ) ) {
			terminal_structure_check( $types->is_registered( $block['blockName'] ), "Unknown block in $name: {$block['blockName']}" );
		}
		$slug = $block['attrs']['slug'] ?? '';
		if ( 'core/pattern' === $block['blockName'] ) {
			terminal_structure_check( $registry->is_registered( $slug ), "Missing pattern in $name: $slug" );
		} elseif ( 'core/template-part' === $block['blockName'] ) {
			terminal_structure_check( is_file( "$root/parts/$slug.html" ), "Missing template part in $name: $slug" );
		}
	}
	preg_match_all( '#/themes/' . preg_quote( basename( $root ), '#' ) . '/(assets/[\w./-]+)#', $content, $assets );
	foreach ( array_unique( $assets[1] ) as $asset ) {
		terminal_structure_check( is_file( "$root/$asset" ), "Missing file in $name: $asset" );
	}
}

foreach ( glob( "$root/assets/css/*.css" ) as $file ) {
	preg_match_all( '/url\(\s*["\']?((?!data:|https?:|#)[^"\')#?]+)/', file_get_contents( $file ), $urls );
	foreach ( array_unique( $urls[1] ) as $url ) {
		terminal_structure_check( is_file( dirname( $file ) . '/' . trim( $url ) ), 'Missing file in ' . basename( $file ) . ": $url" );
	}
}

// Leftovers: styles, tokens and internal patterns that nothing uses anymore.
// WordPress itself adds the entry-content class.
$styles = '';
foreach ( glob( "$root/assets/css/*.css" ) as $file ) {
	$styles .= str_ends_with( $file, '.min.css' ) ? '' : preg_replace( '#/\*.*?\*/#s', '', file_get_contents( $file ) );
}
$code = file_get_contents( "$root/functions.php" );
foreach ( array( 'templates/*.html', 'parts/*.html', 'patterns/*.php', 'includes/*.php', 'assets/js/*.js' ) as $glob ) {
	foreach ( glob( "$root/$glob" ) as $file ) {
		$code .= file_get_contents( $file );
	}
}
preg_match_all( '/\.((?:terminal|file|entry-(?!content)|theme-toggle)[\w-]*)/', $styles, $classes );
foreach ( array_unique( $classes[1] ) as $class ) {
	terminal_structure_check( preg_match( '/(?<![\w-])' . preg_quote( $class, '/' ) . '(?![\w-])/', $code ), "Style without markup: .$class" );
}
preg_match_all( '/^\s*(--[a-z][\w-]*):/m', $styles, $tokens );
foreach ( array_unique( $tokens[1] ) as $token ) {
	terminal_structure_check( str_starts_with( $token, '--wp--' ) || preg_match( '/var\(\s*' . $token . '\s*[,)]/', $styles . $code ), "Token without use: $token" );
}
foreach ( glob( "$root/patterns/*.php" ) as $file ) {
	$slug     = 'terminal-blog-dev/' . basename( $file, '.php' );
	$internal = false === ( $registry->get_registered( $slug )['inserter'] ?? true );
	terminal_structure_check( ! $internal || str_contains( $code, '"slug":"' . $slug . '"' ), "Internal pattern without use: $slug" );
}

echo 'Passed ' . $GLOBALS['terminal_structure_checks'] . " structure checks.\n";
