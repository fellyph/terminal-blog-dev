<?php
/**
 * Title: Fim do artigo
 * Slug: terminal-blog-dev/article-end
 * Inserter: false
 * Description: Tags, compartilhar, autor e os artigos vizinhos, na mesma coluna do texto.
 */
?>
<!-- wp:group {"className":"terminal-article__end","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group terminal-article__end">
	<!-- wp:post-terms {"term":"post_tag","separator":"","className":"terminal-tags","fontSize":"label","fontFamily":"code"} /-->

	<!-- wp:buttons {"className":"terminal-article__share"} -->
	<div class="wp-block-buttons terminal-article__share">
		<!-- wp:button {"tagName":"button"} -->
		<div class="wp-block-button"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Compartilhar', 'terminal-blog-dev' ); ?></button></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"terminal-author","backgroundColor":"surface","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group terminal-author has-surface-background-color has-background">
	<!-- wp:avatar {"size":64,"style":{"border":{"radius":"50%"}}} /-->

	<!-- wp:group {"className":"terminal-author__text","layout":{"type":"default"}} -->
	<div class="wp-block-group terminal-author__text">
		<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"foreground","fontSize":"article-body"} /-->

		<!-- wp:post-author-biography {"textColor":"foreground-muted","fontSize":"medium"} /-->

		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"terminal-blog-dev/article","args":{"key":"profiles"}}}},"className":"terminal-author__links","fontSize":"small"} -->
		<p class="terminal-author__links has-small-font-size"></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"terminal-adjacent","layout":{"type":"default"}} -->
<div class="wp-block-group terminal-adjacent">
	<!-- wp:post-navigation-link {"type":"previous","label":<?php echo wp_json_encode( __( '← Anterior', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>,"showTitle":true,"linkLabel":true} /-->

	<!-- wp:post-navigation-link {"type":"next","label":<?php echo wp_json_encode( __( 'Próximo →', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?>,"showTitle":true,"linkLabel":true} /-->
</div>
<!-- /wp:group -->
