<?php
/**
 * Reusable Article Card partial.
 * Expects $args['article'] array.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$article = $args['article'] ?? array();
if ( empty( $article ) ) {
	return;
}
?>
<article class="fe-article-card"
	data-stage="<?php echo esc_attr( $article['stage'] ); ?>"
	data-topic="<?php echo esc_attr( $article['topic'] ); ?>"
	data-type="<?php echo esc_attr( $article['type'] ); ?>">
	<div class="fe-article-card__img">
		<img src="<?php echo fe_img( $article['image'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>" loading="lazy" />
		<span class="fe-read-time"><?php echo esc_html( $article['read_time'] ); ?></span>
	</div>
	<div class="fe-article-card__body">
		<div class="fe-article-card__meta">
			<?php echo esc_html( $article['date'] ); ?> &bull; Written by: <?php echo esc_html( $article['author'] ); ?>
			<?php if ( ! empty( $article['reviewed'] ) ) : ?>
				| Reviewed by: <?php echo esc_html( $article['reviewed'] ); ?>
			<?php endif; ?>
		</div>
		<h3 class="fe-article-card__title"><?php echo esc_html( $article['title'] ); ?></h3>
		<p class="fe-article-card__excerpt"><?php echo esc_html( $article['excerpt'] ); ?></p>
		<a class="fe-article-card__more" href="<?php echo fe_url( '/articles-and-guides/' ); ?>">
			Read More
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
		</a>
	</div>
</article>
