<?php
/**
 * Title: Ações da busca sem resultados
 * Slug: terminal-blog-dev/search-actions
 * Inserter: false
 */

$about_url = terminal_blog_dev_about_url();
?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
	<?php if ( $about_url ) : ?>
	<!-- wp:button {"className":"is-style-outline"} -->
	<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( '[Sobre_Fellyph]', 'terminal-blog-dev' ); ?></a></div>
	<!-- /wp:button -->
	<?php endif; ?>

	<!-- wp:button {"textColor":"foreground-muted","className":"is-style-outline"} -->
	<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-foreground-muted-color has-text-color wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '[VOLTAR_AO_INÍCIO]', 'terminal-blog-dev' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
