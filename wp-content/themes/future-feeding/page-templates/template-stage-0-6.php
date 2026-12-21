<?php
/**
 * Template Name: Stage 0-6 Months
 */
get_header();
$articles = array_values( array_filter( fe_get_articles(), fn( $a ) => $a['stage'] === '0-6 Months' ) );
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Feeding Milestones</a> / 0–6 Months</div>
				<span class="fe-pill-badge">0–6 Months</span>
				<h1 class="fe-page-hero__title">Milk feeding &amp; early nutrition</h1>
				<p class="fe-page-hero__sub">Practical guidance for your baby&rsquo;s first months, whether you&rsquo;re breastfeeding, formula feeding, or combining both.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( '0-6-month-hero.webp' ); ?>" alt="0-6 Months milk feeding" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Start with the essentials</h2>
		</div>
		<div class="fe-compare-grid">
			<div class="fe-callout-card fe-callout-card--butter" style="margin:0;">
				<span class="fe-pill-badge">1</span>
				<h3>What formula &ldquo;closest to breast milk&rdquo; really means</h3>
				<p>Six ingredients to look for, with Little Spoon, Kendamil, and Similac compared.</p>
				<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/formula-comparison/choosing-a-formula/' ); ?>">Read Formula Guide</a>
			</div>
			<div class="fe-callout-card fe-callout-card--mint" style="margin:0;">
				<span class="fe-pill-badge">2</span>
				<h3>Infant formula testing transparency, explained</h3>
				<p>What to look for in testing, and how brands share their heavy metal results.</p>
				<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/formula-comparison/' ); ?>">Compare Formulas</a>
			</div>
		</div>
	</div>
</section>

<section id="stage-articles" class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Articles for 0–6 months</h2>
			<p class="fe-sec__sub">Explore milk-feeding guidance for your baby&rsquo;s first stage.</p>
		</div>
		<div class="fe-articles-grid">
			<?php foreach ( $articles as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head"><h2 class="fe-sec__title">0–6 Months FAQs</h2></div>
		<?php
		get_template_part(
			'template-parts/faq-section',
			null,
			array(
				'tabs' => array(
					array(
						'id' => '0-6', 'label' => '0–6 Months',
						'items' => array(
							array( 'q' => 'How can I tell if my baby is hungry or full?', 'a' => 'Early hunger cues include rooting, bringing hands to the mouth, lip smacking, and turning toward you. Crying is often a later hunger cue. Signs of fullness include slowing down, turning away from the breast or bottle, closing their mouth, and relaxing their hands.' ),
							array( 'q' => 'What are some common reasons parents choose combination feeding?', 'a' => 'Families may choose combination feeding when returning to work, supplementing a low milk supply, sharing feeding responsibilities, or looking for more flexibility.' ),
							array( 'q' => 'How long can I use powdered infant formula after opening the can?', 'a' => 'Opened powdered infant formula should generally be stored with the lid tightly closed in a cool, dry place and used within one month of opening.' ),
							array( 'q' => 'When might ready-to-feed formula be preferred over powdered formula?', 'a' => 'Ready-to-feed formula is premixed and sterile before opening, while powdered formula is not sterile. Ready-to-feed may be preferred for babies younger than two months, babies born prematurely, or babies with weakened immune systems.' ),
						),
					),
				),
			)
		);
		?>
		<div style="text-align:center;margin-top:44px;">
			<h3 class="fe-display" style="font-size:28px;margin-bottom:18px;">Explore another stage</h3>
			<div class="fe-filter-bar" style="justify-content:center;">
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">6–12 Months</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/1-3-years/' ); ?>">1–3 Years</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">3+ Years</a>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
