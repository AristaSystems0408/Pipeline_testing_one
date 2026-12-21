<?php
/**
 * Template Name: How We Built Formula Comparison
 */
get_header();
?>
<section class="fe-page-hero">
	<div class="fe-container fe-container--narrow">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/formula-comparison/' ); ?>">Formula Comparison</a> / How we built this</div>
		<span class="fe-pill-badge">Editorial standards</span>
		<h1 class="fe-page-hero__title">How we built this</h1>
		<p class="fe-page-hero__sub">What the infant formula comparison covers, where each fact comes from, and what we have not verified yet.</p>
	</div>
</section>

<section class="fe-prose">
	<div class="fe-container fe-container--narrow">
		<div class="fe-callout-card fe-callout-card--butter">
			<strong>Data as of October 16, 2026.</strong> Future Feeding is supported by Little Spoon, one of the formulas in this comparison. Little Spoon&rsquo;s testing facts come from its own pages and were not independently audited.
		</div>

		<h3>What this is</h3>
		<p>A side-by-side of infant formulas on price, confirmed label amounts, and what each brand shows about its testing. Products are compared only within a type.</p>

		<h3>Why there is no overall score</h3>
		<p>A score would rank formulas on details we have not fully verified and on features parents weigh differently, and parents could mistake it for medical advice. We show facts instead.</p>

		<h3>What it can&rsquo;t tell you</h3>
		<p>Which formula is right for your baby, how your baby will tolerate it, or how much of any contaminant is in the can you hold. Your pediatrician can advise on the first two; only that batch&rsquo;s results speak to the third.</p>

		<h2>Where each fact comes from</h2>
		<ul>
			<li><strong>Prices:</strong> the latest price we found across the retail sources where each product can be bought, October 2026. Prices are subject to change and vary by store, can size and subscription.</li>
			<li><strong>Label amounts and ingredients:</strong> each product&rsquo;s nutrition panel, nutrient table and ingredient list, October 2026. We show amounts per 100 kcal.</li>
			<li><strong>Testing facts:</strong> each brand&rsquo;s own pages and the sources listed under every fact.</li>
			<li><strong>Recalls:</strong> FDA recall and outbreak notices and news coverage, searched October 16, 2026.</li>
		</ul>

		<h2>The four testing facts</h2>
		<ul>
			<li><strong>Results you can look up by batch:</strong> Whether the brand&rsquo;s page lets you look up test results for a specific batch or lot.</li>
			<li><strong>Shows measured amounts:</strong> Reports the measured amount of each metal in ppb, not just pass or fail.</li>
			<li><strong>Publishes its own safety limits:</strong> Maximum levels the brand sets itself, with numbers.</li>
			<li><strong>Independent certification:</strong> A contaminant certification from an outside group, as the brand states it.</li>
		</ul>

		<div class="fe-callout-card fe-callout-card--mint" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
			<div>
				<h3 style="margin:0 0 6px;">Infant formula, side by side</h3>
				<p style="margin:0;">Compare formulas on price, label amounts and what each brand shows about its testing.</p>
			</div>
			<a class="fe-btn fe-btn--primary" href="<?php echo fe_url( '/formula-comparison/' ); ?>">Open the comparison</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
