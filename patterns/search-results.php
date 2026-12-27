<?php
/**
 * Title: Resultados da busca
 * Slug: terminal-blog-dev/search-results
 * Categories: query, terminal-blog-dev
 * Keywords: busca, pesquisa, resultados, terminal
 * Description: Campo de busca em destaque no topo, total de resultados e lista de artigos com o termo marcado.
 * Template Types: search
 * Viewport Width: 1280
 */
?>
<!-- wp:image {"align":"full","sizeSlug":"full","linkDestination":"none","className":"terminal-search__art"} -->
<figure class="wp-block-image alignfull size-full terminal-search__art"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/search-archive.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"tagName":"section","align":"wide","className":"terminal-directory-listing terminal-archive terminal-search","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide terminal-directory-listing terminal-archive terminal-search">
	<!-- wp:search {"label":<?php echo wp_json_encode( __( 'Pesquisar no blog', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"showLabel":false,"placeholder":<?php echo wp_json_encode( __( 'Digite um assunto', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"buttonText":<?php echo wp_json_encode( __( '[BUSCAR]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"buttonPosition":"button-inside","className":"terminal-prompt"} /-->

	<!-- wp:query-title {"type":"search","className":"terminal-search__title","textColor":"primary"} /-->

	<!-- wp:group {"className":"terminal-search__start","layout":{"type":"default"}} -->
	<div class="wp-block-group terminal-search__start">
		<!-- wp:pattern {"slug":"terminal-blog-dev/search-topics"} /-->

		<!-- wp:heading {"className":"terminal-recent"} -->
		<h2 class="wp-block-heading terminal-recent"><?php esc_html_e( '// ARTIGOS_RECENTES', 'terminal-blog-dev' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":10,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"relevance","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"file-listing"} -->
	<div class="wp-block-query file-listing">
		<!-- wp:post-template {"layout":{"type":"default"}} -->
			<!-- wp:group {"className":"file-entry","layout":{"type":"default"}} -->
			<div class="wp-block-group file-entry">
				<!-- wp:post-date {"format":"d/m/Y","className":"file-date","fontFamily":"monospace","textColor":"foreground-muted","fontSize":"small"} /-->
				<!-- wp:group {"className":"file-info","layout":{"type":"default"}} -->
				<div class="wp-block-group file-info">
					<!-- wp:post-title {"level":2,"isLink":true,"className":"file-name","fontSize":"large"} /-->
					<!-- wp:post-excerpt {"excerptLength":30,"className":"file-excerpt","textColor":"foreground-muted","fontSize":"small"} /-->
					<!-- wp:post-terms {"term":"category","separator":" · ","className":"file-tags","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
				<!-- wp:read-more {"content":<?php echo wp_json_encode( __( '[LER_ARTIGO]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"className":"file-open","fontFamily":"monospace","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"className":"terminal-search__tip"} -->
			<p class="terminal-search__tip"><?php esc_html_e( 'Confira a grafia ou tente uma palavra mais curta. Você também pode começar por um assunto.', 'terminal-blog-dev' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:pattern {"slug":"terminal-blog-dev/search-topics"} /-->

			<!-- wp:pattern {"slug":"terminal-blog-dev/search-actions"} /-->
		<!-- /wp:query-no-results -->

		<!-- wp:query-pagination {"className":"terminal-archive__pagination","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"fontSize":"small"} -->
			<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( __( '[ANTERIOR]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( __( '[PRÓXIMA]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
		<!-- /wp:query-pagination -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
