<?php
/**
 * Title: Ações da página inicial
 * Slug: terminal-blog-dev/home-actions
 * Inserter: false
 */

$tutorials_url = terminal_blog_dev_tutorials_url();
$about_url     = terminal_blog_dev_about_url();
?>
<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button {"backgroundColor":"primary","textColor":"background"} -->
	<div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $tutorials_url ?: '#artigos-recentes' ); ?>"><?php echo $tutorials_url ? esc_html__( '[ENTER_tutoriais]', 'terminal-blog-dev' ) : esc_html__( '[VER_ARTIGOS]', 'terminal-blog-dev' ); ?></a></div>
	<!-- /wp:button -->

	<?php if ( $about_url ) : ?>
	<!-- wp:button {"className":"is-style-outline"} -->
	<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( '[SOBRE.SH]', 'terminal-blog-dev' ); ?></a></div>
	<!-- /wp:button -->
	<?php endif; ?>
</div>
<!-- /wp:buttons -->
