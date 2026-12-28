<?php
/**
 * Title: Marca do cabeçalho
 * Slug: terminal-blog-dev/header-brand
 * Inserter: false
 * Description: Logo do site e nome do blog como uma linha de terminal, com link para a página inicial.
 */
?>
<!-- wp:group {"className":"terminal-header__home","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group terminal-header__home">
	<!-- wp:site-logo {"width":44,"shouldSyncIcon":false} /-->
	<!-- wp:paragraph {"className":"terminal-header__brand","fontFamily":"code"} -->
	<p class="terminal-header__brand has-code-font-family"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'fellyph blog, página inicial', 'terminal-blog-dev' ); ?>"><span class="terminal-prompt">fellyph</span>:~$ blog<span class="terminal-prompt">_</span></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
