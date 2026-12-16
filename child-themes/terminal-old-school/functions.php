<?php
/**
 * Terminal Old School. The parent already enqueues the active stylesheet.
 *
 * @package terminal-old-school
 */

defined( 'ABSPATH' ) || exit;

// Resolve color preference and load the parent's deferred styles before interaction.
add_filter(
	'rocket_delay_js_exclusions',
	static function ( $patterns ) {
		$patterns[] = 'terminal-early-theme';
		$patterns[] = 'terminal-defer-styles';
		$patterns[] = 'terminal-blog-dev-theme-toggle-js';
		$patterns[] = 'terminal-workstation-js';
		return $patterns;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_home() ) {
			wp_enqueue_script(
				'terminal-workstation',
				get_stylesheet_directory_uri() . '/assets/workstation.js',
				array(),
				wp_get_theme()->get( 'Version' ),
				array( 'strategy' => 'defer' )
			);
		}
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'style.css' );
	},
	20
);

add_action(
	'init',
	static function () {
		register_block_style(
			'core/group',
			array(
				'name'  => 'terminal-entry',
				'label' => __( 'Artigo do terminal', 'terminal-old-school' ),
			)
		);
	}
);
