<?php
/**
 * Default Page Template fallback.
 */
get_header();
?>
<section class="fe-page-hero">
	<div class="fe-container">
		<h1 class="fe-page-hero__title"><?php the_title(); ?></h1>
	</div>
</section>
<section class="fe-prose">
	<div class="fe-container fe-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>
<?php get_footer(); ?>
