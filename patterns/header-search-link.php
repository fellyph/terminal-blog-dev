<?php
/**
 * Title: Link de busca do cabeçalho
 * Slug: terminal-blog-dev/header-search-link
 * Inserter: false
 * Description: Leva à página de busca, com o campo pronto para digitar.
 */
?>
<!-- wp:paragraph {"className":"terminal-header__search-link","fontSize":"small"} -->
<p class="terminal-header__search-link has-small-font-size"><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( '[BUSCAR]', 'terminal-blog-dev' ); ?></a></p>
<!-- /wp:paragraph -->
