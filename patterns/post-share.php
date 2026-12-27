<?php
/**
 * Title: Compartilhar no fim do texto
 * Slug: terminal-blog-dev/post-share
 * Inserter: false
 * Description: Botão do Super Web Share dentro da página, para telas em que o botão flutuante cobriria o texto.
 */

// The plugin's own script answers clicks on "superwebshare_prompt".
if ( ! shortcode_exists( 'super_web_share' ) && ! function_exists( 'super_web_share_shortcode' ) ) {
	return;
}
?>
<!-- wp:buttons {"className":"terminal-share","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons terminal-share" style="margin-top:var(--wp--preset--spacing--50)">
	<!-- wp:button {"tagName":"button","className":"is-style-outline superwebshare_prompt"} -->
	<div class="wp-block-button is-style-outline superwebshare_prompt"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( '[COMPARTILHAR]', 'terminal-blog-dev' ); ?></button></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
