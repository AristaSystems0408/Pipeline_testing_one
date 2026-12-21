<?php
/**
 * Template Name: Feeding Milestones Hub
 */
get_header();
$all_articles = fe_get_articles();
$six_twelve   = array_values( array_filter( $all_articles, fn( $a ) => $a['stage'] === '6-12 Months' ) );
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Feeding Milestones</div>
				<h1 class="fe-page-hero__title">Feeding guidance for every stage</h1>
				<p class="fe-page-hero__sub">From milk feeds to family meals, find practical, expert-reviewed guidance for your child&rsquo;s feeding journey.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( 'feeding-page-hero.webp' ); ?>" alt="Feeding guidance for every stage" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-milestones-grid">
			<a class="fe-milestone-card" href="<?php echo fe_url( '/feeding-milestones/0-6-months/' ); ?>">
				<div class="fe-milestone-card__img"><img src="<?php echo fe_img( '0-6-months-feed.webp' ); ?>" alt="0-6 Months" /></div>
				<div class="fe-milestone-card__body">
					<h3 class="fe-milestone-card__title">0–6 Months</h3>
					<p class="fe-milestone-card__desc">Milk feeding &amp; early nutrition</p>
					<span class="fe-milestone-card__meta">5 guides</span>
				</div>
			</a>
			<a class="fe-milestone-card" href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">
				<div class="fe-milestone-card__img"><img src="<?php echo fe_img( '6-12-months-starting-solids.webp' ); ?>" alt="6-12 Months" /></div>
				<div class="fe-milestone-card__body">
					<h3 class="fe-milestone-card__title">6–12 Months</h3>
					<p class="fe-milestone-card__desc">Starting solids &amp; new textures</p>
					<span class="fe-milestone-card__meta">8 guides</span>
				</div>
			</a>
			<a class="fe-milestone-card" href="<?php echo fe_url( '/feeding-milestones/1-3-years/' ); ?>">
				<div class="fe-milestone-card__img"><img src="<?php echo fe_img( '1-3-years-picky-eating.webp' ); ?>" alt="1-3 Years" /></div>
				<div class="fe-milestone-card__body">
					<h3 class="fe-milestone-card__title">1–3 Years</h3>
					<p class="fe-milestone-card__desc">Toddler meals &amp; picky eating</p>
					<span class="fe-milestone-card__meta">Coming soon</span>
				</div>
			</a>
			<a class="fe-milestone-card" href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">
				<div class="fe-milestone-card__img"><img src="<?php echo fe_img( '3-plus-years-growing-kids.webp' ); ?>" alt="3+ Years" /></div>
				<div class="fe-milestone-card__body">
					<h3 class="fe-milestone-card__title">3+ Years</h3>
					<p class="fe-milestone-card__desc">Growing kids &amp; healthy food habits</p>
					<span class="fe-milestone-card__meta">Coming soon</span>
				</div>
			</a>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Articles for 6–12 months</h2>
			<p class="fe-sec__sub">Explore expert guidance on starting solids, baby food options, and building a variety of textures and flavors.</p>
		</div>
		<div class="fe-articles-grid">
			<?php foreach ( array_slice( $six_twelve, 0, 3 ) as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
		<div style="text-align:center;margin-top:32px;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">Explore 6–12 Months</a>
		</div>
	</div>
</section>

<section id="feeding-latest" class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Latest feeding articles</h2>
			<p class="fe-sec__sub">Explore expert-reviewed guidance on feeding, nutrition and mealtime for every age and stage.</p>
		</div>
		<div class="fe-filter-bar" style="justify-content:center;">
			<button type="button" class="fe-chip is-active" data-filter-group="topic" data-filter-val="all">All topics</button>
			<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Formula">Formula</button>
			<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Purees">Purees</button>
			<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Finger Foods">Finger Foods</button>
			<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Allergens">Allergens</button>
		</div>
		<div id="fe-articles-grid" class="fe-articles-grid">
			<?php foreach ( array_slice( $all_articles, 0, 6 ) as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head"><h2 class="fe-sec__title">Feeding FAQs</h2></div>
		<?php
		get_template_part(
			'template-parts/faq-section',
			null,
			array(
				'tabs' => array(
					array(
						'id' => 'ms-formula', 'label' => 'Formula',
						'items' => array(
							array( 'q' => 'Are seed oils in infant formula safe for babies?', 'a' => 'Yes. Seed oils such as sunflower, safflower, soybean, and rapeseed oil are used in infant formula to provide essential fats. Manufacturers often combine different oils to create a balanced fatty acid profile that supports healthy growth and development.' ),
							array( 'q' => 'Is palm-oil-free formula better for my baby?', 'a' => 'Not necessarily. Palm oil is used as a fat source in some infant formulas, and formulas without it aren’t automatically more nutritious. Some brands leave it out because palm oil may be associated with firmer stools in some babies, or because of environmental sustainability concerns.' ),
							array( 'q' => 'What is DHA, and why is it added to infant formula?', 'a' => 'DHA is an omega-3 fatty acid that supports brain and eye development. It is naturally found in breast milk and is often added to infant formula from marine microalgae oil.' ),
						),
					),
					array(
						'id' => 'ms-purees', 'label' => 'Purees',
						'items' => array(
							array( 'q' => 'Are baby food cups better than pouches?', 'a' => 'Neither format is automatically better. Puree cups offer opportunities for spoon-feeding, self-feeding, and exploring food with different senses. Pouches are convenient for travel and busy days, and their contents can also be squeezed onto a spoon or into a bowl.' ),
							array( 'q' => 'What is the difference between Stage 1 and Stage 2 baby purees?', 'a' => 'Stage 1 purees are typically smooth and made with minimal ingredients, while Stage 2 purees often introduce combinations of ingredients and different textures. However, baby food stages are not standardized across brands.' ),
							array( 'q' => 'Does USDA Organic certification mean baby food is free from heavy metals?', 'a' => 'No. USDA Organic certification addresses how ingredients are grown and processed, not whether a product is free from heavy metals. Heavy metals naturally occur in soil and water.' ),
						),
					),
					array(
						'id' => 'ms-finger', 'label' => 'Finger Foods',
						'items' => array(
							array( 'q' => 'What is baby-led weaning, and how does it work?', 'a' => 'Baby-led weaning (BLW) is an approach to starting solids where babies feed themselves soft, age-appropriate finger foods instead of relying only on spoon-fed purees.' ),
							array( 'q' => 'What are some safe first finger foods for babies?', 'a' => 'Start with soft foods that can easily be squished between your fingers, such as steamed sweet potato wedges, avocado spears, soft-cooked broccoli, omelet strips, and tofu strips.' ),
						),
					),
				),
			)
		);
		?>
	</div>
</section>
<?php get_footer(); ?>
