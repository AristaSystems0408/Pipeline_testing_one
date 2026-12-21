<?php
/**
 * Homepage Template (Page 1 of 20).
 *
 * @package Future_Feeding
 */

get_header();

$articles = array_slice( fe_get_articles(), 0, 3 );
$experts  = array_slice( fe_get_experts(), 0, 4 );
?>

<!-- 1. HERO -->
<section id="fe-hero" class="fe-hero">
	<div class="fe-hero__media">
		<div class="fe-hero__poster">
			<img src="<?php echo fe_img( 'photo-a-little-girl-child-sits-on-a-high-chair-in-the-kitchen-and-eats-complementary-food-new.webp' ); ?>" alt="Child sitting in high chair eating complementary food" />
		</div>
	</div>
	<div class="fe-hero__content">
		<h1 class="fe-hero__title">Feeding your family comes with questions. We&rsquo;ve got answers.</h1>
		<p class="fe-hero__sub">Expert-led feeding guidance</p>
		<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Explore Feeding Guides</a>
	</div>
	<button type="button" class="fe-hero__play" data-video-src="https://www.futurefeeding.com/wp-content/uploads/2026/11/dahlia-intro-video.mp4" aria-label="Play intro video">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,4 20,12 6,20"/></svg>
	</button>
</section>

<!-- 2. EXPLORE BY FEEDING MILESTONE -->
<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Explore by feeding milestone</h2>
		</div>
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
		<div style="text-align:center;margin-top:36px;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Explore All Milestones</a>
		</div>
	</div>
</section>

<!-- 3. COMPARE WITH CONFIDENCE -->
<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Compare with confidence</h2>
		</div>
		<div class="fe-compare-grid">
			<div class="fe-compare-card fe-compare-card--formula">
				<div>
					<h3 class="fe-compare-card__title">Infant formulas</h3>
					<ul class="fe-compare-list">
						<li>Ingredients &amp; nutrition</li>
						<li>Certifications &amp; standards</li>
						<li>Testing &amp; transparency</li>
						<li>Price &amp; value</li>
					</ul>
					<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/formula-comparison/' ); ?>">Compare Formulas</a>
				</div>
				<div class="fe-compare-card__img">
					<img src="<?php echo fe_img( 'infant-formula-pic-1.webp' ); ?>" alt="Infant formula" />
				</div>
			</div>

			<div class="fe-compare-card fe-compare-card--food">
				<div>
					<h3 class="fe-compare-card__title">Baby foods</h3>
					<ul class="fe-compare-list">
						<li>Ingredients &amp; nutrition</li>
						<li>Certifications &amp; standards</li>
						<li>Testing &amp; transparency</li>
						<li>Textures &amp; stages</li>
					</ul>
					<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Compare Baby Foods</a>
				</div>
				<div class="fe-compare-card__img">
					<img src="<?php echo fe_img( 'baby-foods-pic-1.webp' ); ?>" alt="Baby food puree" />
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 4. BIG QUESTIONS, BITE-SIZED ANSWERS -->
<section class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Big questions, bite-sized answers.</h2>
			<p class="fe-sec__sub">Explore quick, expert-led videos on baby feeding, nutrition, and everyday parenting.</p>
		</div>
		<div class="fe-watch-grid">
			<?php
			$videos = array(
				array(
					'title'    => 'Baby led weaning foods',
					'duration' => '1:09',
					'thumb'    => 'baby-led-weaning-foods-thumbnail-alt-closer.webp',
					'src'      => 'https://www.futurefeeding.com/wp-content/uploads/2026/12/Little-Spoon-Reel-Edited-New.mp4',
				),
				array(
					'title'    => 'Selecting baby purees',
					'duration' => '0:54',
					'thumb'    => 'selecting-baby-purees-thumbnail.webp',
					'src'      => 'https://www.futurefeeding.com/wp-content/uploads/2026/12/Future-Feeding-Oct-Brief-4.mp4',
				),
				array(
					'title'    => 'Closest to breast milk formulas',
					'duration' => '0:55',
					'thumb'    => 'closest-to-breast-milk-formulas-thumbnail.webp',
					'src'      => 'https://www.futurefeeding.com/wp-content/uploads/2026/12/Little-Spoon-Formula-Closest-To-Breast-Milk-Reel-With-Cc.mp4',
				),
				array(
					'title'    => 'Baby food cups vs. pouches',
					'duration' => '1:05',
					'thumb'    => 'baby-food-cups-vs-pouches-thumbnail.webp',
					'src'      => 'https://www.futurefeeding.com/wp-content/uploads/2026/12/Future-Feeding-Oct-Brief-6.mp4',
				),
			);
			foreach ( $videos as $vid ) :
				?>
				<button type="button" class="fe-video-card" data-video-src="<?php echo esc_url( $vid['src'] ); ?>">
					<div class="fe-video-card__thumb">
						<img src="<?php echo fe_img( $vid['thumb'] ); ?>" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy" />
						<span class="fe-video-card__play" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,4 20,12 6,20"/></svg>
						</span>
						<span class="fe-video-card__duration"><?php echo esc_html( $vid['duration'] ); ?></span>
					</div>
					<h3 class="fe-video-card__title"><?php echo esc_html( $vid['title'] ); ?></h3>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. YOUR COMPLETE GUIDE -->
<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-guide-row">
			<div class="fe-guide__media">
				<div class="fe-guide__img-main">
					<img src="<?php echo fe_img( '6-12-months-starting-solids.webp' ); ?>" alt="Starting solids" />
				</div>
				<div class="fe-guide__img-round">
					<img src="<?php echo fe_img( 'first-blw-plate-six-months.webp' ); ?>" alt="First BLW plate" />
				</div>
			</div>

			<div>
				<h2 class="fe-sec__title" style="text-align:left;">Starting solids, simplified.</h2>
				<div class="fe-guide__summary">Everything you need for 6–12 months—from first purees to finger foods.</div>
				<div style="margin-top:24px;">
					<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">Explore 6–12 Months</a>
				</div>
				<div class="fe-reviewer">
					<div class="fe-reviewer__img">
						<img src="<?php echo fe_img( 'dahlia-rimmon-photo.webp' ); ?>" alt="Dahlia Rimmon, MS, RDN" />
					</div>
					<div>
						<p style="margin:0;font-weight:700;">Reviewed by Dahlia Rimmon, MS, RDN</p>
						<p style="margin:0;font-size:15px;color:#6c6c6c;">Pediatric Dietitian &amp; Editor-in-Chief</p>
					</div>
				</div>
			</div>

			<div class="fe-guide__topics">
				<a class="fe-topic" href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">
					<span class="fe-topic__icon" aria-hidden="true">
						<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 3h5v5M4 20L21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/></svg>
					</span>
					<h3 class="fe-topic__title">Compare baby foods</h3>
					<p class="fe-topic__desc">Side-by-side label, testing, and price facts.</p>
					<span class="fe-topic__arrow" aria-hidden="true">&rarr;</span>
				</a>
				<a class="fe-topic" href="<?php echo fe_url( '/baby-food-comparison/choosing-baby-food/' ); ?>">
					<span class="fe-topic__icon" aria-hidden="true">
						<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 1 0 10 10H12V2z"/><path d="M12 2a10 10 0 0 1 10 10"/></svg>
					</span>
					<h3 class="fe-topic__title">Choosing baby food</h3>
					<p class="fe-topic__desc">Nutrients, labels, and heavy metals in context.</p>
					<span class="fe-topic__arrow" aria-hidden="true">&rarr;</span>
				</a>
				<a class="fe-topic" href="<?php echo fe_url( '/feeding-milestones/' ); ?>">
					<span class="fe-topic__icon" aria-hidden="true">
						<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
					</span>
					<h3 class="fe-topic__title">Feeding milestones</h3>
					<p class="fe-topic__desc">What to expect at every age and stage.</p>
					<span class="fe-topic__arrow" aria-hidden="true">&rarr;</span>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- 6. RECEIPTS & ZERO JUDGMENT -->
<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Feeding advice should come with receipts—and zero judgment.</h2>
		</div>
		<div class="fe-pillars">
			<div class="fe-pillar">
				<div class="fe-pillar__icon">
					<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
				</div>
				<h3 class="fe-pillar__title">Expert-reviewed</h3>
				<p class="fe-pillar__desc">Educational content reviewed by trusted pediatric experts.</p>
			</div>
			<div class="fe-pillar">
				<div class="fe-pillar__icon">
					<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
				</div>
				<h3 class="fe-pillar__title">No judging, ever</h3>
				<p class="fe-pillar__desc">Every baby is different, and so is every family. We share evidence-based facts to help you make informed decisions, without guilt or judgment.</p>
			</div>
			<div class="fe-pillar">
				<div class="fe-pillar__icon">
					<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
				</div>
				<h3 class="fe-pillar__title">Transparent always</h3>
				<p class="fe-pillar__desc">Little Spoon powers this site, and we clearly disclose affiliate relationships.</p>
			</div>
		</div>
		<div style="text-align:center;margin-top:36px;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/our-editorial-standards/' ); ?>">How our editorial process works</a>
		</div>
	</div>
</section>

<!-- 7. LATEST ARTICLES -->
<section class="fe-sec fe-sec--sand">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Latest articles</h2>
		</div>
		<div class="fe-articles-grid">
			<?php
			foreach ( $articles as $art ) {
				get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) );
			}
			?>
		</div>
		<div style="text-align:center;margin-top:36px;">
			<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/articles-and-guides/' ); ?>">View All Articles</a>
		</div>
	</div>
</section>

<!-- 8. HI, I'M DAHLIA -->
<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-dahlia-row">
			<div class="fe-dahlia__media">
				<img src="<?php echo fe_img( 'dahlia-rimmon-photo.webp' ); ?>" alt="Dahlia Rimmon, MS, RDN" />
			</div>
			<div>
				<h2 class="fe-sec__title" style="text-align:left;">Hi, I&rsquo;m Dahlia Rimmon, MS, RDN</h2>
				<p style="font-weight:700;font-size:20px;margin:0 0 12px;">Pediatric Dietitian + Editor-in-Chief</p>
				<p style="color:#414141;margin:0 0 24px;max-width:720px;">
					I&rsquo;m a registered dietitian and mom of four, so I know feeding kids comes with a lot of questions (and chaos!). I lead our editorial content, set our standards, and team up with trusted clinical experts to bring you evidence-based advice that&rsquo;s practical, relatable, and refreshingly judgment-free.
				</p>
				<button type="button" class="fe-btn fe-btn--outline fe-dahlia__btn" data-video-src="https://www.futurefeeding.com/wp-content/uploads/2026/11/dahlia-intro-video.mp4">
					Play 30-Second Intro
					<span class="fe-dahlia__btn-icon" aria-hidden="true">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6,4 20,12 6,20"/></svg>
					</span>
				</button>
			</div>
		</div>
	</div>
</section>

<!-- 9. MEET OUR EXPERT CONTRIBUTORS -->
<section class="fe-sec fe-sec--white">
	<div class="fe-container">
		<div class="fe-sec__head">
			<p style="font-weight:700;text-transform:uppercase;letter-spacing:0.08em;font-size:13px;color:#6c6c6c;margin:0 0 8px;">Experts</p>
			<h2 class="fe-sec__title">Meet our expert contributors.</h2>
		</div>
		<div class="fe-experts-grid">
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
		<div style="text-align:center;margin-top:36px;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/our-expert-contributors/' ); ?>">Meet All Experts</a>
		</div>
	</div>
</section>

<!-- 10. QUESTIONS? WE'VE GOT ANSWERS -->
<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div class="fe-sec__head">
			<h2 class="fe-sec__title">Questions? We&rsquo;ve got answers</h2>
		</div>
		<?php
		get_template_part(
			'template-parts/faq-section',
			null,
			array(
				'tabs' => array(
					array(
						'id'    => 'formula-faqs',
						'label' => 'Formula FAQs',
						'items' => array(
							array(
								'q' => 'Why does infant formula contain different oils?',
								'a' => "Infant formula combines different oils to provide the fats and essential fatty acids babies need for healthy growth and development. Each oil offers a different mix of fatty acids, so using several oils helps create a balanced fat profile similar to that found in breast milk. These fats provide energy and support brain, eye, and physical development. That's why it's important to consider the overall nutritional balance of a formula rather than judging it by one oil alone.",
							),
							array(
								'q' => 'Can I combine breastfeeding and formula feeding?',
								'a' => 'Yes, you can combine breastfeeding and formula feeding. This is known as combination feeding or mixed feeding. You can combine breastfeeding and formula feeding in several ways. Breastfeed first and offer formula if your baby is still hungry, alternate breast milk and formula between feeds, or use formula when you are away from your baby. If you replace a breastfeeding session with formula, consider expressing milk to help maintain your milk supply.',
							),
							array(
								'q' => 'Is organic infant formula better than regular formula?',
								'a' => "Not necessarily. Both organic and regular infant formulas must meet the same FDA safety and nutritional requirements to support a baby's growth and development. The main difference is that organic formulas follow specific farming standards, including restrictions on certain pesticides, synthetic fertilizers, and GMOs. However, they are not proven to be more nutritious than regular formulas. Choosing between them is a personal preference.",
							),
							array(
								'q' => 'How do I choose the right infant formula for my baby?',
								'a' => "Start with a standard, iron-fortified, cow's milk-based infant formula unless your pediatrician recommends a specialized option. All infant formulas sold in the U.S. must meet FDA safety and nutritional requirements, so name-brand and store-brand options provide the same basic nutrition. When comparing formulas, consider your baby's needs, tolerance, ingredients, price, and availability. Your pediatrician can help you find the right fit for your baby.",
							),
						),
					),
					array(
						'id'    => 'solids-faqs',
						'label' => 'Baby food FAQs',
						'items' => array(
							array(
								'q' => 'When should I introduce common food allergens to my baby?',
								'a' => "Most babies can try common food allergens when they start eating solids, usually around 6 months, once they show signs of readiness. Babies with severe eczema or an existing food allergy may need earlier introduction, around 4 to 6 months, with guidance from their pediatrician. Introduce one allergen at a time in small amounts and use age-appropriate textures, such as thinned peanut butter, well-cooked mashed egg, or plain yogurt. Once tolerated, keep these foods in your baby's regular diet.",
							),
							array(
								'q' => 'What nutrients should I focus on when starting solids?',
								'a' => "Focus on iron, zinc, healthy fats (including omega-3s), choline, and vitamins A, C, and D when introducing solids around 6 months. Iron is especially important as your baby's natural iron stores begin to decrease around this age. Offer nutrient-rich foods such as pureed meats, lentils, beans, and iron-fortified infant cereals. Include vitamin C-rich foods to help the body absorb iron, and provide a variety of foods to support healthy growth and development.",
							),
							array(
								'q' => 'Does my baby still need breast milk or formula after starting solids?',
								'a' => "Yes. Breast milk or infant formula should remain your baby's main source of nutrition until 12 months of age. Solid foods introduced around 6 months complement milk feeds rather than replace them. They provide additional nutrients, such as iron, while helping your baby explore new tastes, textures, and feeding skills.",
							),
							array(
								'q' => 'When should I start introducing solid foods to my baby?',
								'a' => "Most babies are ready to start solids around six months of age. Look for signs of readiness, including sitting with minimal support, steady head control, bringing objects to their mouth, and showing interest in food. Your baby's developmental readiness matters more than following an exact date.",
							),
						),
					),
				),
			)
		);
		?>
	</div>
</section>

<?php get_footer(); ?>
