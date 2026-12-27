<?php
/**
 * Image for social networks when Yoast SEO has none for the page.
 *
 * @package Terminal_Blog_Dev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fall back to the featured image and then to the theme's social card.
 *
 * Yoast runs this after the image chosen for the page. A default image set in
 * Yoast's own settings still wins over the theme's card.
 *
 * @param Yoast\WP\SEO\Values\Open_Graph\Images $images Images found so far.
 * @return Yoast\WP\SEO\Values\Open_Graph\Images The same container.
 */
function terminal_blog_dev_social_image( $images ) {
	if ( $images->has_images() ) {
		return $images;
	}
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$images->add_image_by_id( get_post_thumbnail_id( get_queried_object_id() ) );
	}
	if ( ! $images->has_images() && ! WPSEO_Options::get( 'og_default_image' ) ) {
		$images->add_image(
			array(
				'url'    => get_template_directory_uri() . '/assets/images/social-card.png',
				'width'  => 1200,
				'height' => 630,
				'type'   => 'image/png',
				'alt'    => get_bloginfo( 'name' ),
			)
		);
	}
	return $images;
}
add_filter( 'wpseo_add_opengraph_additional_images', 'terminal_blog_dev_social_image' );
