<?php
/**
 * WordPress Search Results Template.
 */
get_header();
$q = strtolower( trim( get_search_query() ) );
$articles = fe_get_articles();
$matches = array();
if ( $q !== '' ) {
	foreach ( $articles as $a ) {
		if ( str_contains( strtolower( $a['title'] . ' ' . $a['excerpt'] . ' ' . $a['topic'] ), $q ) ) {
			$matches[] = $a;
		}
	}
} else {
	$matches = $articles;
}
?>
<section class="fe-page-hero">
	<div class="fe-container">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Search</div>
		<h1 class="fe-page-hero__title">Search results<?php echo $q ? ': &ldquo;' . esc_html( get_search_query() ) . '&rdquo;' : ''; ?></h1>
		<p class="fe-page-hero__sub"><?php echo count( $matches ); ?> matching guides &amp; articles found.</p>
	</div>
</section>
<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<?php if ( ! empty( $matches ) ) : ?>
			<div class="fe-articles-grid">
				<?php foreach ( $matches as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
			</div>
		<?php else : ?>
			<div class="fe-callout-card">
				<p>No articles matched your search. Try searching for &ldquo;formula&rdquo;, &ldquo;purees&rdquo;, &ldquo;iron&rdquo;, or &ldquo;BLW&rdquo;.</p>
				<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/articles-and-guides/' ); ?>">Browse All Articles</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
