<?php
/**
 * Title: Seletor de cores
 * Slug: terminal-blog-dev/theme-toggle
 * Categories: terminal-blog-dev
 * Keywords: tema, cores, claro, escuro
 * Description: Botão com ícone para alternar entre as cores claras e escuras.
 * Viewport Width: 400
 */
?>
<!-- wp:buttons {"className":"theme-toggle-wrapper","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons theme-toggle-wrapper">
	<!-- wp:button {"tagName":"button","className":"terminal-theme-toggle"} -->
	<div class="wp-block-button terminal-theme-toggle"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Alternar tema de cores', 'terminal-blog-dev' ); ?></button></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
