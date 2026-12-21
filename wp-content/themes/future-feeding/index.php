<?php
/**
 * Main fallback template file (required by WordPress).
 *
 * @package Future_Feeding
 */

get_header();
?>
<section class="fe-page-hero">
	<div class="fe-container">
		<h1 class="fe-page-hero__title"><?php echo is_home() ? esc_html__( 'Latest Articles & Guides', 'future-feeding' ) : esc_html( get_the_title() ); ?></h1>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<?php if ( have_posts() ) : ?>
			<div class="fe-articles-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="fe-article-card">
						<div class="fe-article-card__body">
							<h2 class="fe-article-card__title"><?php the_title(); ?></h2>
							<div class="fe-article-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="fe-article-card__more" href="<?php the_permalink(); ?>">Read More &rarr;</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="fe-callout-card">
				<p><?php esc_html_e( 'No posts found.', 'future-feeding' ); ?></p>
				<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/' ); ?>"><?php esc_html_e( 'Back to Home', 'future-feeding' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
