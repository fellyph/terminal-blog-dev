<?php
/**
 * The theme's default avatar, for people without a photo on Gravatar.
 * Run with: studio wp eval-file /absolute/path/to/tests/avatar.php
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'terminal_blog_dev_default_avatar' ) ) {
	fwrite( STDERR, "Run through studio wp eval-file with Terminal Blog Dev active.\n" );
	exit( 1 );
}

$GLOBALS['terminal_avatar_checks'] = 0;
function terminal_avatar_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	++$GLOBALS['terminal_avatar_checks'];
}

function terminal_avatar_as( $default ) {
	add_filter( 'pre_option_avatar_default', $GLOBALS['terminal_avatar_option'] = static fn() => $default );
	$html = get_avatar( 'nobody@example.com', 48, '', '', array( 'class' => 'photo-of-author' ) );
	remove_filter( 'pre_option_avatar_default', $GLOBALS['terminal_avatar_option'] );
	$image = new WP_HTML_Tag_Processor( (string) $html );
	return $image->next_tag( 'IMG' ) ? $image : null;
}

add_filter( 'pre_option_show_avatars', '__return_true' );

$image = terminal_avatar_as( 'mystery' );
terminal_avatar_check( $image && $image->has_class( 'terminal-avatar' ), 'The standard default must receive the retro computer.' );
terminal_avatar_check( $image->has_class( 'photo-of-author' ) && $image->has_class( 'avatar-48' ), 'Classes from WordPress and from blocks must remain.' );
$arguments = terminal_blog_dev_default_avatar( array( 'default' => 'mm', 'class' => 'one two' ) );
terminal_avatar_check( 'blank' === $arguments['default'], 'Gravatar must answer with a transparent image, never with its own silhouette.' );
terminal_avatar_check( array( 'one two', 'terminal-avatar' ) === $arguments['class'], 'A class written as text must be kept.' );

foreach ( array( 'identicon', 'retro', 'blank' ) as $choice ) {
	$image = terminal_avatar_as( $choice );
	terminal_avatar_check( $image && ! $image->has_class( 'terminal-avatar' ), 'A default chosen in the settings must be respected: ' . $choice );
}

$screen = $GLOBALS['current_screen'] ?? null;
require_once ABSPATH . 'wp-admin/includes/class-wp-screen.php';
$GLOBALS['current_screen'] = WP_Screen::get( 'options-discussion' );
$untouched = array( 'default' => 'mm' );
$in_admin = terminal_blog_dev_default_avatar( $untouched );
$GLOBALS['current_screen'] = $screen;
terminal_avatar_check( $untouched === $in_admin, 'The previews on the settings screen must show what each option is.' );

$file = get_template_directory() . '/assets/images/avatar.svg';
$drawing = is_readable( $file ) ? file_get_contents( $file ) : '';
terminal_avatar_check( str_contains( $drawing, 'id="day"' ) && str_contains( $drawing, 'svg:target' ), 'The drawing must follow the light palette.' );
terminal_avatar_check( str_contains( file_get_contents( get_template_directory() . '/assets/css/old-school.css' ), 'images/avatar.svg#day' ), 'The stylesheet must use both palettes.' );

echo 'Passed ' . $GLOBALS['terminal_avatar_checks'] . " avatar checks.\n";
