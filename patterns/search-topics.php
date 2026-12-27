<?php
/**
 * Title: Assuntos do blog
 * Slug: terminal-blog-dev/search-topics
 * Inserter: false
 * Description: Categorias com mais artigos, para quem ainda não sabe o que digitar.
 */

$terminal_topics = get_categories(
	array(
		'orderby' => 'count',
		'order'   => 'DESC',
		'number'  => 6,
		'exclude' => array( (int) get_option( 'default_category' ) ),
	)
);
if ( ! $terminal_topics ) {
	return;
}
?>
<!-- wp:heading {"className":"terminal-topics__title"} -->
<h2 class="wp-block-heading terminal-topics__title"><?php esc_html_e( 'Explore por assunto', 'terminal-blog-dev' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"terminal-topics"} -->
<ul class="wp-block-list terminal-topics">
<?php foreach ( $terminal_topics as $terminal_topic ) : ?>
	<!-- wp:list-item -->
	<li><a href="<?php echo esc_url( get_category_link( $terminal_topic ) ); ?>"><strong><?php echo esc_html( $terminal_topic->name ); ?></strong> <span>
	<?php
	/* translators: %s: Number of articles about the topic. */
	echo esc_html( sprintf( _n( '%s artigo', '%s artigos', $terminal_topic->count, 'terminal-blog-dev' ), number_format_i18n( $terminal_topic->count ) ) );
	?>
	</span></a></li>
	<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->
