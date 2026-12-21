<?php
/**
 * Template Name: Choosing Baby Food
 */
get_header();
?>
<section class="fe-page-hero">
	<div class="fe-container fe-container--narrow">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / <a href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Baby Food Comparison</a> / Choosing baby food</div>
		<span class="fe-pill-badge">Sources checked November 4, 2026</span>
		<h1 class="fe-page-hero__title">Choosing a baby food</h1>
		<p class="fe-page-hero__sub">Seven things to know before you compare baby food, each with its source.</p>
	</div>
</section>

<section class="fe-prose">
	<div class="fe-container fe-container--narrow">
		<p>This guide brings together what the CDC and FDA say about starting solids and choosing baby food. Your pediatrician can help with anything specific to your baby.</p>

		<h2>When to start solids</h2>
		<p>The Dietary Guidelines for Americans and the American Academy of Pediatrics recommend introducing foods other than breast milk or infant formula at about 6 months. Introducing foods before 4 months is not recommended.</p>
		<ul>
			<li>Sits up alone or with support.</li>
			<li>Can control their head and neck.</li>
			<li>Opens their mouth when you offer food.</li>
			<li>Swallows food rather than pushing it back out onto their chin.</li>
			<li>Brings objects to their mouth.</li>
		</ul>

		<h2>What to offer</h2>
		<p>By 7 or 8 months, children can eat a variety of foods from different food groups: vegetables, fruits, meat or other proteins, dairy without added sugars (like yogurt and cheese), and whole grains like infant cereals. Rotate fortified cereals such as oat, barley and multigrain instead of only rice cereal.</p>

		<h2>Introducing new foods</h2>
		<p>At first, try one single-ingredient food at a time, and wait 3 to 5 days between new foods. Introduce potentially allergenic foods such as eggs, shellfish, nut butters and wheat when you introduce other foods.</p>

		<h2>What to check on the label</h2>
		<h3>Added sugars</h3>
		<p>Infants and young children should not have added sugars. Check the Nutrition Facts label to find foods with no added sugars.</p>
		<h3>Sodium</h3>
		<p>Avoid feeding young children foods high in salt (sodium).</p>

		<h2>Foods and drinks to avoid</h2>
		<ul>
			<li><strong>Honey before 12 months.</strong> It may cause a severe food poisoning called botulism.</li>
			<li><strong>Cow&rsquo;s milk as a drink before 12 months.</strong></li>
			<li><strong>Juice before 12 months.</strong></li>
			<li><strong>Sugar-sweetened drinks.</strong></li>
			<li><strong>Unpasteurized foods and drinks.</strong></li>
			<li><strong>Fish high in mercury.</strong></li>
		</ul>

		<h2>Heavy metals, in context</h2>
		<p>In January 2025, the FDA issued final guidance setting action levels for lead in packaged foods intended for babies and young children under 2: 10 ppb for fruits, vegetables, mixtures, yogurts, and single-ingredient meats; 20 ppb for single-ingredient root vegetables and dry infant cereals.</p>

		<h2>Preventing choking</h2>
		<ul>
			<li>Prepare food in the right shape, size and texture for your child&rsquo;s development.</li>
			<li>Have your child sit up in a high chair while eating, and watch your child at all times.</li>
			<li>Cut round foods like grapes, cherries, berries and cherry tomatoes into small pieces.</li>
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
