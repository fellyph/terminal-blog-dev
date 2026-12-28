<?php
/**
 * Title: Continue lendo
 * Slug: terminal-blog-dev/related-posts
 * Inserter: false
 * Description: Três artigos da mesma categoria, com capa, assunto, data e título.
 */
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"terminal-related","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide terminal-related">
	<!-- wp:paragraph {"className":"terminal-related__label","textColor":"foreground-muted","fontSize":"label","fontFamily":"code"} -->
	<p class="terminal-related__label has-foreground-muted-color has-text-color has-code-font-family has-label-font-size"><?php esc_html_e( '// leituras relacionadas', 'terminal-blog-dev' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textColor":"foreground","fontSize":"article-heading"} -->
	<h2 class="wp-block-heading has-foreground-color has-text-color has-article-heading-font-size"><?php esc_html_e( 'Continue lendo', 'terminal-blog-dev' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"terminalRelated":true},"className":"terminal-related-posts"} -->
	<div class="wp-block-query terminal-related-posts">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"terminal-card","layout":{"type":"default"}} -->
			<div class="wp-block-group terminal-card">
				<!-- wp:post-featured-image {"aspectRatio":"16/9","className":"terminal-card__cover","style":{"border":{"radius":"12px"}}} /-->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"terminal-blog-dev/article","args":{"key":"card"}}}},"className":"terminal-card__meta","textColor":"foreground-muted","fontSize":"label"} -->
				<p class="terminal-card__meta has-foreground-muted-color has-text-color has-label-font-size"></p>
				<!-- /wp:paragraph -->

				<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"article-body"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"foreground-muted"} -->
			<p class="has-foreground-muted-color has-text-color"><?php esc_html_e( 'Ainda não há outras leituras relacionadas a este artigo.', 'terminal-blog-dev' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:pattern {"slug":"terminal-blog-dev/recent-posts-link"} /-->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
