<?php
/**
 * Template Name: Articles & Guides Hub
 */
get_header();
$articles = fe_get_articles();
?>
<section class="fe-page-hero fe-page-hero--split">
	<div class="fe-container">
		<div class="fe-page-hero__grid">
			<div>
				<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Articles &amp; Guides</div>
				<h1 class="fe-page-hero__title">Explore articles &amp; guides</h1>
				<p class="fe-page-hero__sub">Browse expert reviewed feeding content, from everyday tips to evidence based guidance, to support your family at every stage.</p>
			</div>
			<div class="fe-page-hero__img">
				<img src="<?php echo fe_img( 'article-hero-banner.webp' ); ?>" alt="Explore Articles & Guides" />
			</div>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;margin-bottom:24px;">
			<div>
				<h2 class="fe-sec__title" style="text-align:left;font-size:34px;margin-bottom:6px;">Find articles &amp; guides</h2>
				<p style="margin:0;color:#414141;">Find the most relevant content for your feeding journey</p>
			</div>
			<div id="fe-articles-count" style="font-weight:700;font-size:16px;"><?php echo count( $articles ); ?> Results</div>
		</div>

		<div class="fe-callout-card" style="padding:20px 24px;margin-top:0;margin-bottom:32px;">
			<div style="display:flex;flex-wrap:wrap;gap:18px;align-items:center;">
				<div>
					<strong style="display:block;font-size:13px;text-transform:uppercase;margin-bottom:8px;">Age / stage</strong>
					<div class="fe-filter-bar" style="margin:0;">
						<button type="button" class="fe-chip is-active" data-filter-group="stage" data-filter-val="all">All</button>
						<button type="button" class="fe-chip" data-filter-group="stage" data-filter-val="0-6 Months">0–6 Months</button>
						<button type="button" class="fe-chip" data-filter-group="stage" data-filter-val="6-12 Months">6–12 Months</button>
					</div>
				</div>
				<div>
					<strong style="display:block;font-size:13px;text-transform:uppercase;margin-bottom:8px;">Topic</strong>
					<div class="fe-filter-bar" style="margin:0;">
						<button type="button" class="fe-chip is-active" data-filter-group="topic" data-filter-val="all">All</button>
						<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Formula">Formula</button>
						<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Purees">Purees</button>
						<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Finger Foods">Finger Foods</button>
						<button type="button" class="fe-chip" data-filter-group="topic" data-filter-val="Allergens">Allergens</button>
					</div>
				</div>
				<div>
					<strong style="display:block;font-size:13px;text-transform:uppercase;margin-bottom:8px;">Type</strong>
					<div class="fe-filter-bar" style="margin:0;">
						<button type="button" class="fe-chip is-active" data-filter-group="type" data-filter-val="all">All</button>
						<button type="button" class="fe-chip" data-filter-group="type" data-filter-val="Articles">Articles</button>
						<button type="button" class="fe-chip" data-filter-group="type" data-filter-val="Guides">Guides</button>
					</div>
				</div>
			</div>
		</div>

		<div id="fe-articles-grid" class="fe-articles-grid">
			<?php foreach ( $articles as $art ) { get_template_part( 'template-parts/article-card', null, array( 'article' => $art ) ); } ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
