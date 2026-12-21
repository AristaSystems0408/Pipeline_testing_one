<?php
/**
 * 404 Template.
 */
get_header();
?>
<section class="fe-sec fe-sec--cream" style="text-align:center;padding:100px 0;">
	<div class="fe-container fe-container--narrow">
		<span class="fe-pill-badge">404</span>
		<h1 class="fe-page-hero__title">Page not found</h1>
		<p class="fe-page-hero__sub" style="margin:0 auto 28px;">We couldn&rsquo;t find that feeding guide, but our experts have plenty more waiting for you.</p>
		<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/' ); ?>">Back to Home</a>
	</div>
</section>
<?php get_footer(); ?>
