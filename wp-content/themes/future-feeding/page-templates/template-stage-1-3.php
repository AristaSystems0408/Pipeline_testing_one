<?php
/**
 * Template Name: Stage 1-3 Years
 */
get_header();
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Feeding Milestones</a> / 1–3 Years</div>
				<span class="fe-pill-badge">1–3 Years</span>
				<h1 class="fe-page-hero__title">Toddler meals &amp; picky eating</h1>
				<p class="fe-page-hero__sub">Practical guidance on balanced meals, picky eating, and building healthy eating habits for your toddler.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( '1-3-years-hero-banner-1.webp' ); ?>" alt="1-3 Years toddler feeding" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--white">
	<div class="fe-container fe-container--narrow">
		<div class="fe-callout-card fe-callout-card--butter" style="text-align:center;">
			<span class="fe-pill-badge">Start with the essentials</span>
			<h2 class="fe-display" style="font-size:34px;margin:10px 0 12px;">New guides are on the way</h2>
			<p>Our experts are writing guides for this stage now. Check back soon.</p>
		</div>
		<div style="text-align:center;margin-top:44px;">
			<h3 class="fe-display" style="font-size:28px;margin-bottom:18px;">Explore another stage</h3>
			<div class="fe-filter-bar" style="justify-content:center;">
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/0-6-months/' ); ?>">0–6 Months</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">6–12 Months</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">3+ Years</a>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
