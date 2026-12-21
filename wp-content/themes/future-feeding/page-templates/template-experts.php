<?php
/**
 * Template Name: Our Expert Contributors
 */
get_header();
$experts  = fe_get_experts();
$articles = array_slice( fe_get_articles(), 0, 3 );
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Our Expert Contributors</div>
				<h1 class="fe-page-hero__title">Meet our expert contributors.</h1>
				<p class="fe-page-hero__sub">Evidence-based feeding guidance from pediatricians, dietitians, and other child health experts who are passionate about helping families feel confident at every stage.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( 'expert-hero-banner.webp' ); ?>" alt="Meet our expert contributors" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-dahlia-row">
			<div class="fe-dahlia__media">
				<img src="<?php echo fe_img( 'dahlia-rimmon-photo.webp' ); ?>" alt="Dahlia Rimmon, MS, RDN" />
			</div>
			<div>
				<span class="fe-pill-badge">Meet our editor-in-chief</span>
				<h2 class="fe-sec__title" style="text-align:left;margin-top:8px;">Dahlia Rimmon, MS, RDN</h2>
				<p style="color:#414141;max-width:740px;">
					I&rsquo;m a pediatric registered dietitian, mom of four, and Editor-in-Chief of Future Feeding. We created this resource to help parents feel more confident about feeding their kids, without all the confusion, pressure, or guilt that can come with it.
				</p>
				<p style="font-weight:700;">Connect with Dahlia: <a href="mailto:dahlia.rimmon@littlespoon.com" style="text-decoration:underline;">dahlia.rimmon@littlespoon.com</a></p>
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Our expert contributors</h2>
			<p class="fe-sec__sub">Every resource we share combines the latest research with practical insights for everyday parenting.</p>
		</div>
		<div class="fe-experts-grid" style="grid-template-columns:repeat(3,1fr);">
			<?php foreach ( $experts as $exp ) : ?>
				<a class="fe-expert-card" href="<?php echo fe_url( $exp['url'] ); ?>">
					<div class="fe-expert-card__img">
						<img src="<?php echo fe_img( $exp['image'] ); ?>" alt="<?php echo esc_attr( $exp['name'] ); ?>" loading="lazy" />
					</div>
					<h3 class="fe-expert-card__name"><?php echo esc_html( $exp['name'] ); ?></h3>
					<p class="fe-expert-card__role"><?php echo esc_html( $exp['role'] ); ?></p>
					<p class="fe-expert-card__topics"><?php echo esc_html( $exp['topics'] ); ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<span class="fe-pill-badge">Our commitment</span>
			<h2 class="fe-sec__title">High editorial standards. Trusted expertise.</h2>
			<p class="fe-sec__sub">All content on Future Feeding is created and reviewed by qualified experts and follows a rigorous editorial process.</p>
		</div>
		<div style="text-align:center;">
			<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/our-editorial-standards/' ); ?>">Our Editorial Standards &rarr;</a>
		</div>
		<div class="fe-articles-grid" style="margin-top:48px;">
			<?php foreach ( $articles as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
