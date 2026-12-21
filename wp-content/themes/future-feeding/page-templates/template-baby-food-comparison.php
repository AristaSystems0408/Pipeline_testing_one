<?php
/**
 * Template Name: Baby Food Comparison
 */
get_header();
$data = fe_load_json( 'baby-food-comparison.json' );
$glossary = $data['glossary'] ?? array();
?>
<section class="fe-page-hero" style="background:var(--fe-aqua);">
	<div class="fe-container">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Comparison Guides / Baby Food Comparison</div>
		<h1 class="fe-page-hero__title">Compare baby foods side by side</h1>
		<p class="fe-page-hero__sub">Compare 11 baby food brands on what is on the label, what it costs, and what each brand shows about its testing.</p>
		<div class="fe-filter-bar" style="margin-top:24px;margin-bottom:0;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/baby-food-comparison/choosing-baby-food/' ); ?>">Choosing Baby Food</a>
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/baby-food-comparison/how-we-built-the-baby-food-comparison/' ); ?>">How We Built This</a>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div id="fe-comparison-root">
			<div class="fe-comp-controls">
				<div class="fe-comp-row">
					<div id="fe-comp-filters" class="fe-comp-tabs" aria-label="Filter attributes"></div>
					<input id="fe-comp-search" class="fe-comp-search" type="search" placeholder="Search brand or puree..." aria-label="Search baby foods" />
				</div>
				<div class="fe-comp-row">
					<div id="fe-comp-count" style="font-weight:700;font-size:15px;"></div>
				</div>
			</div>
			<div id="fe-comp-table-wrap" class="fe-comp-table-wrap"></div>
		</div>

		<?php if ( ! empty( $glossary ) ) : ?>
			<div style="margin-top:64px;">
				<h2 class="fe-sec__title" style="text-align:left;font-size:32px;">Baby food testing &amp; label glossary</h2>
				<div class="fe-comp-glossary">
					<?php foreach ( array_slice( $glossary, 0, 12 ) as $term ) : ?>
						<div class="fe-comp-glossary-card">
							<h4><?php echo esc_html( $term['term'] ?? $term['title'] ?? '' ); ?></h4>
							<p><?php echo esc_html( $term['definition'] ?? $term['description'] ?? '' ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<script id="fe-comparison-json" type="application/json"><?php echo wp_json_encode( $data ); ?></script>
<?php get_footer(); ?>
