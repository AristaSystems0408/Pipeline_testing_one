<?php
/**
 * Template Name: Formula Comparison
 */
get_header();
$data = fe_load_json( 'formula-comparison.json' );
$glossary = $data['glossary'] ?? array();
?>
<section class="fe-page-hero" style="background:var(--fe-lavender);">
	<div class="fe-container">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Comparison Guides / Formula Comparison</div>
		<h1 class="fe-page-hero__title">Compare infant formulas side by side</h1>
		<p class="fe-page-hero__sub">Compare 18 infant formulas on price, confirmed label amounts, and what each brand publishes about its testing.</p>
		<div class="fe-filter-bar" style="margin-top:24px;margin-bottom:0;">
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/formula-comparison/choosing-a-formula/' ); ?>">Choosing a Formula</a>
			<a class="fe-btn fe-btn--outline" href="<?php echo fe_url( '/formula-comparison/how-we-built-the-formula-comparison/' ); ?>">How We Built This</a>
		</div>
	</div>
</section>

<section class="fe-sec fe-sec--cream">
	<div class="fe-container">
		<div id="fe-comparison-root">
			<div class="fe-comp-controls">
				<div class="fe-comp-row">
					<div id="fe-comp-groups" class="fe-comp-tabs" aria-label="Formula types"></div>
					<input id="fe-comp-search" class="fe-comp-search" type="search" placeholder="Search brand or formula..." aria-label="Search formulas" />
				</div>
				<div class="fe-comp-row">
					<div id="fe-comp-filters" class="fe-comp-tabs" aria-label="Filter attributes"></div>
					<div id="fe-comp-count" style="font-weight:700;font-size:15px;"></div>
				</div>
			</div>
			<div id="fe-comp-table-wrap" class="fe-comp-table-wrap"></div>
		</div>

		<?php if ( ! empty( $glossary ) ) : ?>
			<div style="margin-top:64px;">
				<h2 class="fe-sec__title" style="text-align:left;font-size:32px;">Formula ingredient &amp; testing glossary</h2>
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
