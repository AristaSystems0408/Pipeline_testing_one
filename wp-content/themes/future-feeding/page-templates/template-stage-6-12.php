<?php
/**
 * Template Name: Stage 6-12 Months
 */
get_header();
$articles = array_values( array_filter( fe_get_articles(), fn( $a ) => $a['stage'] === '6-12 Months' ) );
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Feeding Milestones</a> / 6–12 Months</div>
				<span class="fe-pill-badge">6–12 Months</span>
				<h1 class="fe-page-hero__title">Starting solids &amp; new textures</h1>
				<p class="fe-page-hero__sub">Practical guidance on first foods, introducing new textures, and building healthy eating habits as your baby grows.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( '6-12-months-hero.webp' ); ?>" alt="6-12 Months starting solids" />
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
				<h3>What to look for in your baby&rsquo;s first purees</h3>
				<p>When your baby is ready, and what matters in first foods.</p>
				<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/baby-food-comparison/choosing-baby-food/' ); ?>">Choosing Baby Food</a>
			</div>
			<div class="fe-callout-card fe-callout-card--mint" style="margin:0;">
				<span class="fe-pill-badge">2</span>
				<h3>Choosing baby&rsquo;s first purees: Cups vs. pouches</h3>
				<p>How cups and pouches compare on texture, testing, and price.</p>
				<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Compare Baby Foods</a>
			</div>
		</div>
	</div>
</section>

<section id="stage-articles" class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Articles for 6–12 months</h2>
			<p class="fe-sec__sub">Explore expert guidance on starting solids, baby food options, and building a variety of textures and flavors.</p>
		</div>
		<div class="fe-articles-grid">
			<?php foreach ( $articles as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head"><h2 class="fe-sec__title">6–12 Months FAQs</h2></div>
		<?php
		get_template_part(
			'template-parts/faq-section',
			null,
			array(
				'tabs' => array(
					array(
						'id' => '6-12', 'label' => '6–12 Months',
						'items' => array(
							array( 'q' => 'How should I introduce new textures as my baby gets older?', 'a' => 'Start with textures your baby can manage comfortably, such as smooth purees, and gradually introduce thicker purees, mashed foods, and soft, age-appropriate finger foods as their skills develop.' ),
							array( 'q' => 'When can I move from single-ingredient purees to blended foods?', 'a' => 'There is no exact timeline. As your baby becomes more comfortable eating and exploring different flavors and textures, you can begin offering blended purees with two or more ingredients.' ),
							array( 'q' => 'Can I offer purees and finger foods during the same meal?', 'a' => 'Yes. Purees and age-appropriate finger foods can be served together, allowing your baby to experience different textures and practice self-feeding.' ),
							array( 'q' => 'Are homemade purees better than store-bought baby food?', 'a' => 'Both homemade and store-bought purees can be part of a healthy feeding routine. Homemade lets you control ingredients and textures, while prepared purees offer convenience.' ),
						),
					),
				),
			)
		);
		?>
		<div style="text-align:center;margin-top:44px;">
			<h3 class="fe-display" style="font-size:28px;margin-bottom:18px;">Explore another stage</h3>
			<div class="fe-filter-bar" style="justify-content:center;">
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/0-6-months/' ); ?>">0–6 Months</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/1-3-years/' ); ?>">1–3 Years</a>
				<a class="fe-chip" href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">3+ Years</a>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
