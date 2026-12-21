<?php
/**
 * Template Name: How We Built Baby Food Comparison
 */
get_header();
?>
<section class="fe-page-hero">
	<div class="fe-container fe-container--narrow">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Baby Food Comparison</a> / How we built this</div>
		<span class="fe-pill-badge">Editorial standards</span>
		<h1 class="fe-page-hero__title">How we built the baby food comparison</h1>
		<p class="fe-page-hero__sub">What the baby food comparison covers, where each fact comes from, and what we have not verified yet.</p>
	</div>
</section>

<section class="fe-prose">
	<div class="fe-container fe-container--narrow">
		<div class="fe-callout-card fe-callout-card--butter">
			<strong>Data as of October 16, 2026.</strong> Future Feeding is supported by Little Spoon, one of the 11 brands in this comparison.
		</div>

		<h3>What this is</h3>
		<p>A side-by-side of 11 brands on what is on the label, what it costs, and what each brand shows about its testing. Each brand is represented by the product closest to a Stage 1 pear pur&eacute;e, so flavors differ.</p>

		<h3>Why there is no overall score</h3>
		<p>A score would blend facts that answer different questions. The one that matters most, how much lead or arsenic is in the product you hold, can only come from that lot&rsquo;s test results. So we show facts and let you sort by what matters to you.</p>

		<h3>What it can&rsquo;t tell you</h3>
		<p>How much of any metal is in a given package, how it tastes, whether your baby will accept it, or what your pediatrician would advise. This is general information, not medical advice.</p>

		<h2>Where each fact comes from</h2>
		<ul>
			<li><strong>Labels and ingredients:</strong> product labels as shown on brand pages and retailer listings, October 15 and 16, 2026.</li>
			<li><strong>Prices:</strong> one retailer listing per brand on October 15, 2026. Prices vary by store, plan and pack size.</li>
			<li><strong>Testing facts:</strong> each brand&rsquo;s own standards pages and results lookups, read in October 2026, plus FDA and published records where noted.</li>
			<li><strong>Recalls:</strong> FDA notices and press coverage of them.</li>
		</ul>

		<h2>Terms</h2>
		<ul>
			<li><strong>California AB 899:</strong> Requires baby food sold in California, for children under 2 and not including infant formula, to be tested monthly for arsenic, cadmium, lead and mercury and the results published from January 1, 2025.</li>
			<li><strong>Own limits versus benchmarks:</strong> A brand&rsquo;s own limit is a number it sets. Many brands instead show FDA, EU or California benchmark tables, which we do not count as their own limits.</li>
			<li><strong>Clean Label Project Purity Award:</strong> A certification for products in the top third of the products Clean Label Project tested in their category.</li>
		</ul>

		<div class="fe-callout-card fe-callout-card--mint" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
			<div>
				<h3 style="margin:0 0 6px;">Baby food brands, side by side</h3>
				<p style="margin:0;">Compare 11 brands on the label, price and what each shows about its testing.</p>
			</div>
			<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Open the comparison</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
