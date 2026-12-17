<?php
/**
 * Title: Perfil do autor
 * Slug: terminal-blog-dev/author-profile
 * Categories: featured
 * Keywords: autor, perfil, usuário, whoami
 * Description: Perfil do autor com a estética do comando whoami.
 * Template Types: author
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","right":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"foreground-muted","fontSize":"small"} -->
		<p class="has-foreground-muted-color has-text-color has-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( '// PERFIL_DO_AUTOR', 'terminal-blog-dev' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|30"}},"border":{"width":"1px","color":"var:preset|color|border","radius":"var:custom|border-radius|medium"}},"backgroundColor":"background-alt","layout":{"type":"default"}} -->
		<div class="wp-block-group has-border-color has-background-alt-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:var(--wp--custom--border-radius--medium);margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"fontFamily":"monospace","textColor":"primary","fontSize":"medium"} -->
			<p class="has-primary-color has-text-color has-medium-font-size has-monospace-font-family">&gt; whoami</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"terminal-author-profile","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide terminal-author-profile">
		<!-- wp:avatar {"size":120,"style":{"border":{"radius":"var:custom|border-radius|medium"}}} /-->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"style":{"typography":{"fontSize":"clamp(1.5rem, 4vw, 2.5rem)","textTransform":"uppercase","letterSpacing":"0.02em","fontStyle":"normal","fontWeight":"700"}}} /-->
			<!-- wp:post-author-biography {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"typography":{"lineHeight":"1.7"}},"textColor":"foreground-muted"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"border"} -->
	<hr class="wp-block-separator alignwide has-text-color has-border-color has-alpha-channel-opacity has-border-background-color has-background" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"/>
	<!-- /wp:separator -->

	<!-- wp:group {"align":"wide","className":"terminal-directory-listing terminal-archive","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide terminal-directory-listing terminal-archive">
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40"},"margin":{"bottom":"var:preset|spacing|40"}},"border":{"width":"1px","color":"var:preset|color|border","radius":"var:custom|border-radius|medium"}},"backgroundColor":"background-alt","layout":{"type":"default"}} -->
		<div class="wp-block-group has-border-color has-background-alt-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:var(--wp--custom--border-radius--medium);margin-bottom:var(--wp--preset--spacing--40);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"fontFamily":"monospace","textColor":"primary","fontSize":"medium"} -->
			<p class="has-primary-color has-text-color has-medium-font-size has-monospace-font-family"><?php esc_html_e( '> ls -la ~/artigos', 'terminal-blog-dev' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":20,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"file-listing"} -->
		<div class="wp-block-query file-listing">
			<!-- wp:post-template {"layout":{"type":"default"}} -->
				<!-- wp:group {"className":"file-entry","layout":{"type":"default"}} -->
				<div class="wp-block-group file-entry">
					<!-- wp:post-date {"format":"d/m/Y","className":"file-date","fontFamily":"monospace","textColor":"foreground-muted","fontSize":"small"} /-->
					<!-- wp:group {"className":"file-info","layout":{"type":"default"}} -->
					<div class="wp-block-group file-info">
						<!-- wp:post-title {"level":2,"isLink":true,"className":"file-name","fontSize":"large"} /-->
						<!-- wp:post-terms {"term":"category","separator":" · ","className":"file-tags","fontSize":"small"} /-->
					</div>
					<!-- /wp:group -->
					<!-- wp:read-more {"content":<?php echo wp_json_encode( __( '[LER_ARTIGO]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,"className":"file-open","fontFamily":"monospace","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-no-results -->
				<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase"}},"textColor":"foreground-muted"} -->
				<p class="has-foreground-muted-color has-text-color" style="text-transform:uppercase"><?php esc_html_e( 'Este autor ainda não tem artigos publicados.', 'terminal-blog-dev' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->

			<!-- wp:query-pagination {"className":"terminal-archive__pagination","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"fontSize":"small"} -->
				<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( __( '[ANTERIOR]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
				<!-- wp:query-pagination-numbers /-->
				<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( __( '[PRÓXIMA]', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
			<!-- /wp:query-pagination -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
