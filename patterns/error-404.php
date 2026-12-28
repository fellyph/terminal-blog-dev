<?php
/**
 * Title: Erro 404 — Página não encontrada
 * Slug: terminal-blog-dev/error-404
 * Categories: featured
 * Keywords: 404, erro, página não encontrada
 * Description: O número 404 em pixel art, com o computador do blog travado no lugar do zero, e a busca pronta para usar.
 * Template Types: 404
 * Viewport Width: 1400
 */

$terminal_tutorials = terminal_blog_dev_tutorials_url();
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"terminal-404","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide terminal-404">
	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"terminal-404__art"} -->
	<figure class="wp-block-image size-full terminal-404__art"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/error-404.svg' ); ?>" alt="<?php esc_attr_e( 'Erro 404: o zero é um computador em pixel art, travado.', 'terminal-blog-dev' ); ?>"/></figure>
	<!-- /wp:image -->

	<!-- wp:group {"className":"terminal-404__message","layout":{"type":"default"}} -->
	<div class="wp-block-group terminal-404__message">
		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading"><?php echo wp_kses( __( 'PÁGINA_NÃO_<wbr>ENCONTRADA', 'terminal-blog-dev' ), array( 'wbr' => array() ) ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'O conteúdo pode ter sido removido ou mudado de endereço. Procure pelo assunto ou volte ao início.', 'terminal-blog-dev' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:search {"label":<?php echo wp_json_encode( __( 'Pesquisar no site', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"showLabel":false,"placeholder":<?php echo wp_json_encode( __( 'Digite um assunto', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"buttonText":<?php echo wp_json_encode( __( '[BUSCAR]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"buttonPosition":"button-inside","className":"terminal-prompt"} /-->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '[VOLTAR_AO_INÍCIO]', 'terminal-blog-dev' ); ?></a></div>
		<!-- /wp:button -->

		<?php if ( $terminal_tutorials ) : ?>
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $terminal_tutorials ); ?>"><?php esc_html_e( '[VER_TUTORIAIS]', 'terminal-blog-dev' ); ?></a></div>
		<!-- /wp:button -->
		<?php endif; ?>
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
