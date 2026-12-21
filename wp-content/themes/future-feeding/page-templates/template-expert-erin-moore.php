<?php
/**
 * Template Name: Expert Profile - Erin Moore
 */
get_header();
$erin_articles = array_values( array_filter( fe_get_articles(), fn( $a ) => $a['author'] === 'Erin Moore' ) );
?>
<section class="fe-page-hero">
	<div class="fe-container">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/our-expert-contributors/' ); ?>">Our Expert Contributors</a> / Erin Moore</div>
		<div class="fe-dahlia-row" style="margin-top:20px;">
			<div class="fe-dahlia__media" style="background:var(--fe-lavender);width:300px;">
				<img src="<?php echo fe_img( 'expert-erin-moore-1.webp' ); ?>" alt="Erin Moore" />
			</div>
			<div>
				<span class="fe-pill-badge">Pediatric Nurse Practitioner</span>
				<h1 class="fe-page-hero__title">Erin Moore</h1>
				<p style="font-size:18px;color:#414141;max-width:700px;">
					Erin Moore is a board-certified Pediatric Nurse Practitioner and the founder of Fed With Love Co., an evidence-based platform for families navigating infant feeding and early childhood. Drawing on her clinical experience and her perspective as a mother of two, she turns complex topics like breastfeeding, bottle feeding, and starting solids into practical, research-backed guidance.
				</p>
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<h2 class="fe-sec__title" style="text-align:left;font-size:32px;margin-bottom:24px;">Areas of expertise</h2>
		<div class="fe-milestones-grid">
			<div class="fe-callout-card" style="margin:0;text-align:center;">
				<img src="<?php echo fe_img( 'expertise-breastfeeding.svg' ); ?>" alt="Breastfeeding" style="width:52px;margin:0 auto 12px;" />
				<strong>Breastfeeding</strong>
			</div>
			<div class="fe-callout-card" style="margin:0;text-align:center;">
				<img src="<?php echo fe_img( 'expertise-formula-milk-feeding.svg' ); ?>" alt="Infant formula" style="width:52px;margin:0 auto 12px;" />
				<strong>Infant formula and bottle feeding</strong>
			</div>
			<div class="fe-callout-card" style="margin:0;text-align:center;">
				<img src="<?php echo fe_img( 'expertise-combo-feeding.svg' ); ?>" alt="Combofeeding" style="width:52px;margin:0 auto 12px;" />
				<strong>Combofeeding</strong>
			</div>
			<div class="fe-callout-card" style="margin:0;text-align:center;">
				<img src="<?php echo fe_img( '6-expertise-infant-feeding-early-nutrition.svg' ); ?>" alt="Infant nutrition" style="width:52px;margin:0 auto 12px;" />
				<strong>Infant nutrition</strong>
			</div>
		</div>

		<h2 class="fe-sec__title" style="text-align:left;font-size:32px;margin:56px 0 24px;">Erin&rsquo;s contributions</h2>
		<div class="fe-articles-grid">
			<?php foreach ( $erin_articles as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
