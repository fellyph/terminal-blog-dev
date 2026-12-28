<?php
/**
 * Title: Agradecimento do rodapé
 * Slug: terminal-blog-dev/footer-brand
 * Inserter: false
 * Description: Uma linha de terminal que agradece a leitura.
 */
?>
<!-- wp:paragraph {"className":"terminal-footer__brand","textColor":"foreground","fontSize":"label","fontFamily":"code"} -->
<p class="terminal-footer__brand has-foreground-color has-text-color has-code-font-family has-label-font-size"><?php esc_html_e( 'fellyph@blog:~$ echo "obrigado por ler"', 'terminal-blog-dev' ); ?></p>
<!-- /wp:paragraph -->
