<?php
/**
 * Title: Link de busca do cabeçalho
 * Slug: terminal-blog-dev/header-search-link
 * Inserter: false
 * Description: Ícone que leva à página de busca, com o campo pronto para digitar.
 */
?>
<!-- wp:paragraph {"className":"terminal-header__search-link"} -->
<p class="terminal-header__search-link"><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="<?php esc_attr_e( 'Buscar no blog', 'terminal-blog-dev' ); ?>"><?php esc_html_e( 'Buscar no blog', 'terminal-blog-dev' ); ?></a></p>
<!-- /wp:paragraph -->
