<?php
/**
 * Title: Dica ou aviso
 * Slug: terminal-blog-dev/callout
 * Categories: text, terminal-blog-dev
 * Keywords: dica, aviso, nota, destaque
 * Description: Caixa com ícone para uma dica ou um aviso no meio do texto. Troque o rótulo em negrito.
 * Viewport Width: 720
 */
?>
<!-- wp:group {"className":"is-style-callout","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout">
	<!-- wp:paragraph -->
	<p><strong><?php esc_html_e( 'Dica:', 'terminal-blog-dev' ); ?></strong> <?php esc_html_e( 'escreva aqui o que ajuda o leitor a seguir em frente.', 'terminal-blog-dev' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
