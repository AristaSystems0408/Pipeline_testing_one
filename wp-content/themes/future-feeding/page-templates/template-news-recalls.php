<?php
/**
 * Template Name: News & Recalls
 */
get_header();
$recalls = fe_get_recalls();
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / News &amp; Recalls</div>
				<h1 class="fe-page-hero__title">The latest on baby food, formula, and feeding</h1>
				<p class="fe-page-hero__sub">Stay informed about product recalls, safety updates, and key news for babies and young children.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( 'recalls-img.webp' ); ?>" alt="Baby food and formula safety updates" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Recall &amp; safety alerts</h2>
			<p class="fe-sec__sub">Stay informed about feeding product recalls, including affected products, reported concerns, and recall dates.</p>
		</div>
		<div class="fe-pillars">
			<?php foreach ( $recalls as $rec ) : ?>
				<article class="fe-pillar" style="display:flex;flex-direction:column;">
					<span class="fe-pill-badge" style="background:var(--fe-peach);align-self:flex-start;"><?php echo esc_html( $rec['date'] ); ?></span>
					<h3 class="fe-pillar__title" style="font-size:21px;margin-top:8px;"><?php echo esc_html( $rec['title'] ); ?></h3>
					<p class="fe-pillar__desc" style="flex:1;margin-bottom:18px;"><strong>Reason:</strong> <?php echo esc_html( $rec['reason'] ); ?></p>
					<a class="fe-btn fe-btn--outline" href="<?php echo esc_url( $rec['verify_url'] ); ?>" target="_blank" rel="noopener noreferrer">Click here to verify</a>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="fe-callout-card" style="margin-top:56px;text-align:center;">
			<h2 class="fe-display" style="font-size:30px;margin-bottom:10px;">Latest news</h2>
			<p style="margin:0;color:#6c6c6c;">No news yet. Check back soon.</p>
		</div>
	</div>
</section>
<?php get_footer(); ?>
