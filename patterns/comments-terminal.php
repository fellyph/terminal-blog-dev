<?php
/**
 * Title: Comentários
 * Slug: terminal-blog-dev/comments-terminal
 * Categories: terminal-blog-dev
 * Keywords: comentários, conversa, respostas
 * Description: Comentários com foto, data e respostas, e o formulário no fim.
 * Viewport Width: 800
 */
?>
<!-- wp:comments {"className":"terminal-comments"} -->
<div class="wp-block-comments terminal-comments">
	<!-- wp:heading {"textColor":"foreground","fontSize":"article-heading"} -->
	<h2 class="wp-block-heading has-foreground-color has-text-color has-article-heading-font-size"><?php esc_html_e( 'Comentários', 'terminal-blog-dev' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:comment-template -->
		<!-- wp:group {"className":"terminal-comment","layout":{"type":"default"}} -->
		<div class="wp-block-group terminal-comment">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:avatar {"size":48} /-->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:comment-author-name {"style":{"typography":{"fontWeight":"700"}},"textColor":"foreground","fontSize":"medium"} /-->

					<!-- wp:comment-date {"format":"j M Y, H:i","style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-muted","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:comment-content {"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"lineHeight":"1.7"}},"textColor":"foreground"} /-->

			<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group" style="margin-top:0">
				<!-- wp:comment-reply-link {"fontSize":"small"} /-->

				<!-- wp:comment-edit-link {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:comment-template -->

	<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"},"fontSize":"small"} -->
		<!-- wp:comments-pagination-previous {"label":<?php echo wp_json_encode( __( 'Comentários anteriores', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
		<!-- wp:comments-pagination-numbers /-->
		<!-- wp:comments-pagination-next {"label":<?php echo wp_json_encode( __( 'Próximos comentários', 'terminal-blog-dev' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>} /-->
	<!-- /wp:comments-pagination -->

	<!-- wp:post-comments-form /-->
</div>
<!-- /wp:comments -->
