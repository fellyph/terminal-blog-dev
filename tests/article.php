<?php
/**
 * Article page: summary, reading time, code windows and facts about the post.
 * Run with: studio wp eval-file /absolute/path/to/tests/article.php
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'terminal_blog_dev_article_summary' ) ) {
	fwrite( STDERR, "Run through studio wp eval-file with Terminal Blog Dev active.\n" );
	exit( 1 );
}

$GLOBALS['terminal_article_checks'] = 0;
function terminal_article_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	++$GLOBALS['terminal_article_checks'];
}

function terminal_article_code( $code, $attrs = '', $name = '' ) {
	$block = parse_blocks( "<!-- wp:code $attrs --><pre class=\"wp-block-code\"><code>$code</code></pre><!-- /wp:code -->" )[0];
	return terminal_blog_dev_code_window( '<pre class="wp-block-code" aria-describedby="shcb-1" data-shcb-language-name="' . esc_attr( $name ) . '"><code>' . $code . '</code></pre><small class="shcb-language" id="shcb-1"><span>Code language:</span> ' . $name . '</small>', $block );
}

// Reading time.
terminal_article_check( 1 === terminal_blog_dev_reading_minutes( '' ), 'An empty article must still take a minute.' );
terminal_article_check( 5 === terminal_blog_dev_reading_minutes( str_repeat( 'ação ', 1000 ) ), 'A thousand words, accents included, must take five minutes.' );
terminal_article_check( 2 === terminal_blog_dev_reading_minutes( str_repeat( '<li>um</li><li>dois</li>', 200 ) . '<!-- wp:html /-->' ), 'Neighboring tags must not join words, and comments are not words.' );

// Headings and summary.
list( $html, $headings ) = terminal_blog_dev_article_headings( '<h2>Olá &amp; <em>tchau</em></h2><h2 id="meu">Dois</h2><h2>Olá &amp; tchau</h2><h2> </h2><h2>日本</h2><h3>Fora</h3>' );
terminal_article_check( array( 'ola-tchau', 'meu', 'ola-tchau-2', 'secao-5' ) === array_keys( $headings ), 'Section addresses must be unique, readable and keep the ones already set.' );
terminal_article_check( 'Olá & tchau' === $headings['ola-tchau'] && str_contains( $html, '<h2 id="ola-tchau-2">' ), 'The summary must use the text of the heading, without its markup.' );
$group   = array( 'attrs' => array( 'className' => 'terminal-article__body' ) );
$summary = terminal_blog_dev_article_summary( '<div class="b"><h2>A &lt;b&gt;</h2><h2>B</h2></div>', $group );
terminal_article_check( str_starts_with( $summary, '<div class="b"><nav class="terminal-toc" aria-label="Neste artigo">' ), 'The summary must come first, as a named landmark.' );
terminal_article_check( 2 === substr_count( $summary, '<li>' ) && 1 === substr_count( $summary, 'aria-current="true"' ) && str_contains( $summary, '>A &lt;b&gt;</span>' ), 'Every section must be listed once, escaped, with the first one marked.' );
terminal_article_check( ! str_contains( terminal_blog_dev_article_summary( '<div><h2>Só uma</h2></div>', $group ), '<nav' ), 'One section needs no summary.' );
$other = '<div><h2>A</h2><h2>B</h2></div>';
terminal_article_check( $other === terminal_blog_dev_article_summary( $other, array( 'attrs' => array() ) ), 'Other groups must stay as they are.' );

// Names of code examples.
foreach ( array(
	array( "npm install x\nnpm run dev", 'JavaScript', 'Terminal' ),
	array( "# instala o pacote\nstudio wp plugin list", 'CSS', 'Terminal' ),
	array( '<?php echo 1;', 'HTML, XML', 'PHP' ),
	array( "/**\n * Plugin Name: Demo\n */", 'JSON', 'PHP' ),
	array( '{"a":[1]}', 'CSS', 'JSON' ),
	array( "CREATE TABLE a (\n id INT\n);", 'JavaScript', 'SQL' ),
	array( "<img\n  src=\"a.png\"\n/>", 'HTML, XML', 'HTML' ),
	array( ".card {\n  h1 {\n  }\n}", 'JavaScript', 'CSS' ),
	array( "const a = {\n  b: 1,\n};", 'JavaScript', 'JavaScript' ),
	array( 'Crie um cartaz com o título em negrito.', 'CSS', 'Texto' ),
	array( 'const node = 1;', '', 'Texto' ),
) as list( $code, $guess, $expected ) ) {
	$label = terminal_blog_dev_code_label( $code, $guess, false );
	terminal_article_check( $expected === $label, "Expected $expected, got $label: $code" );
}
terminal_article_check( 'Bash' === terminal_blog_dev_code_label( 'Um texto', 'Bash', true ), 'A language selected by the author must win.' );

// Facts about real posts.
$posts = get_posts( array( 'numberposts' => 20 ) );
foreach ( $posts as $post ) {
	$block = (object) array( 'context' => array( 'postId' => $post->ID ) );
	$meta  = terminal_blog_dev_article_fact( array( 'key' => 'meta' ), $block );
	terminal_article_check( 1 === preg_match( '#^<time datetime="[^"]+">\d{1,2} \S+ \d{4}</time> · \d+ min de leitura$#u', $meta ), "The date and the reading time must be readable: $meta" );
	$trail    = terminal_blog_dev_article_fact( array( 'key' => 'trail' ), $block );
	$category = terminal_blog_dev_main_category( $post );
	terminal_article_check( ! $category || str_contains( $trail, 'href="' . esc_url( get_category_link( $category ) ) . '"' ), 'The trail must link the category.' );
	$subjects = array_diff( wp_list_pluck( get_the_category( $post->ID ), 'slug' ), array( 'uncategorized', 'sem-categoria' ) );
	terminal_article_check( $subjects ? in_array( $category->slug ?? '', $subjects, true ) : null === $category, 'The trail must name a subject of the post, and never the lack of one.' );
}
$context = (object) array( 'context' => array( 'postId' => $posts[0]->ID ) );
terminal_article_check( null === terminal_blog_dev_article_fact( array( 'key' => 'x' ), $context ), 'An unknown fact must keep the text of the block.' );
terminal_article_check( '' === terminal_blog_dev_article_fact( array( 'key' => 'meta' ), (object) array( 'context' => array() ) ), 'Without a post there is nothing to say.' );
$lead = array( 'attrs' => array( 'className' => 'terminal-article__lead' ) );
foreach ( $posts as $post ) {
	$context = (object) array( 'context' => array( 'postId' => $post->ID ) );
	terminal_article_check( ( has_excerpt( $post ) ? 'x' : '' ) === terminal_blog_dev_article_lead( 'x', $lead, $context ), 'Only a written summary may appear under the title.' );
	terminal_article_check( 'x' === terminal_blog_dev_article_lead( 'x', array( 'attrs' => array() ), $context ), 'Other excerpts must stay.' );
}

$original_query = array( $GLOBALS['wp_query'], $GLOBALS['wp_the_query'] );
try {
	terminal_article_check( ! str_contains( terminal_article_code( 'ls' ), 'terminal-code' ), 'Outside an article, code must keep the markup of its block.' );

	$GLOBALS['wp_query'] = new WP_Query( array( 'p' => $posts[0]->ID ) );
	terminal_article_check( terminal_blog_dev_is_article(), 'The page of a post must be recognized.' );
	$window = terminal_article_code( 'a &lt;b&gt;', '', 'Plain text' );
	terminal_article_check( ! str_contains( $window, 'Code language' ) && ! str_contains( $window, 'aria-describedby' ), 'The highlighter label and the reference to it must go together.' );
	terminal_article_check( str_contains( $window, '<span aria-hidden="true">Texto</span>' ) && str_contains( $window, '<code>a &lt;b&gt;</code>' ), 'The bar must name the example and keep its code escaped.' );
	terminal_article_check( str_contains( $window, 'class="terminal-code__copy" hidden>' ), 'Without scripts there must be no dead button.' );
	$file = terminal_blog_dev_name_code_examples( terminal_article_code( 'x', '{"metadata":{"name":"a\u003cb.php"}}' ) . terminal_article_code( 'ls' ) );
	terminal_article_check( str_contains( $file, '>a&lt;b.php</span>' ), 'The name given to the block must be shown, escaped.' );
	terminal_article_check( str_contains( $file, 'aria-label="Copiar exemplo de código 1"' ) && str_contains( $file, 'aria-label="Copiar exemplo de código 2"' ), 'Each copy button must say which example it copies.' );

	// An index inside the text repeats the summary of the page.
	$index  = array( 'blockName' => 'core/table-of-contents', 'innerBlocks' => array() );
	$titled = array( 'blockName' => 'core/group', 'innerBlocks' => array( array( 'blockName' => 'core/heading' ), $index ) );
	$mixed  = array( 'blockName' => 'core/group', 'innerBlocks' => array( array( 'blockName' => 'core/paragraph' ), $index ) );
	$post   = clone get_queried_object();
	$GLOBALS['wp_query']->queried_object = $post;
	$post->post_content = '<h2>A</h2><h2 class="x">B</h2>';
	terminal_article_check( '' === terminal_blog_dev_skip_repeated_index( 'x', $index ) && '' === terminal_blog_dev_skip_repeated_index( 'x', $titled ), 'A repeated index must go with its own heading.' );
	terminal_article_check( 'x' === terminal_blog_dev_skip_repeated_index( 'x', $mixed ), 'A group with other content must stay.' );
	$post->post_content = '<h2>A</h2><h3>B</h3>';
	terminal_article_check( 'x' === terminal_blog_dev_skip_repeated_index( 'x', $index ), 'Without a summary, the index of the text must stay.' );
} finally {
	list( $GLOBALS['wp_query'], $GLOBALS['wp_the_query'] ) = $original_query;
}

// Images.
$card = array( 'attrs' => array( 'className' => 'terminal-card__cover' ) );
terminal_article_check( str_contains( terminal_blog_dev_article_images( '', $card ), 'terminal-card__cover--empty' ), 'A card without an image must keep its place in the grid.' );
$image = terminal_blog_dev_article_images( '<figure><img alt="Capa" srcset="a 1x" src="a"></figure>', $card );
terminal_article_check( str_contains( $image, 'alt=""' ) && str_contains( $image, 'sizes="' ), 'A cover next to its title must be decorative and correctly sized.' );
terminal_article_check( '' === terminal_blog_dev_article_images( '', array( 'attrs' => array( 'className' => 'terminal-article__cover' ) ) ), 'An article without an image must have no empty frame.' );

// The block styles of the theme, which WordPress registers when it reads theme.json.
WP_Theme_JSON_Resolver::get_theme_data();
foreach ( array( 'core/post-content' => 'article', 'core/group' => 'callout' ) as $type => $style ) {
	terminal_article_check( WP_Block_Styles_Registry::get_instance()->is_registered( $type, $style ), "The $style style must be offered for $type." );
}

echo 'Passed ' . $GLOBALS['terminal_article_checks'] . " article checks.\n";
