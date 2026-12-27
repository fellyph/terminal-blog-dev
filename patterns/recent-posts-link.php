<?php
/**
 * Title: Link para os artigos recentes
 * Slug: terminal-blog-dev/recent-posts-link
 * Inserter: false
 */
?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
	<!-- wp:button {"className":"is-style-outline"} -->
	<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) . '#artigos-recentes' ); ?>"><?php esc_html_e( '[VER_ARTIGOS_RECENTES]', 'terminal-blog-dev' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
