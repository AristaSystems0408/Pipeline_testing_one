<?php
/**
 * Data helpers & local asset URLs for Future Feeding theme.
 *
 * @package Future_Feeding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fe_img( $filename ) {
	return esc_url( FE_THEME_URI . '/assets/images/' . ltrim( $filename, '/' ) );
}

function fe_url( $path = '/' ) {
	return esc_url( home_url( $path ) );
}

function fe_load_json( $filename ) {
	$path = FE_THEME_DIR . '/assets/data/' . ltrim( $filename, '/' );
	if ( ! file_exists( $path ) ) {
		return array();
	}
	$raw = file_get_contents( $path );
	$decoded = json_decode( $raw, true );
	return is_array( $decoded ) ? $decoded : array();
}

function fe_get_articles() {
	return array(
		array(
			'slug'      => 'baby-puree-stages-feeding-skills',
			'title'     => 'Which baby food stage is right for my baby?',
			'excerpt'   => "What baby food stages really mean, how to match them to your baby's readiness and feeding skills, and how Little Spoon, Gerber, and Serenity Kids label their purees.",
			'image'     => 'baby-puree-stages-feeding-skills.webp',
			'read_time' => '7 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Purees',
			'type'      => 'Articles',
		),
		array(
			'slug'      => 'starting-solids-mistakes-what-to-do-instead',
			'title'     => '8 starting solids mistakes (and what to do instead)',
			'excerpt'   => 'Eight common starting solids mistakes, from choosing between purees and BLW to giving up after a yuck face, and what a pediatric dietitian suggests doing instead.',
			'image'     => 'starting-solids-mistakes.webp',
			'read_time' => '9 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Finger Foods',
			'type'      => 'Articles',
		),
		array(
			'slug'      => 'milk-feeds-first-solids-routine',
			'title'     => '6-month-old feeding schedule: How to balance solid food with milk feeds',
			'excerpt'   => 'How much babies eat at 6 months, how many solid meals to offer, and three sample schedules showing how to fit solid food around milk feeds and naps.',
			'image'     => 'milk-feeds-first-solids-routine.webp',
			'read_time' => '9 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Purees',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'first-blw-plate-six-months',
			'title'     => 'A parent’s guide to baby-led weaning at 6 months',
			'excerpt'   => 'What baby-led weaning is, when to start, safe textures and shapes for 6-month-olds, the best first finger foods, and how to build a simple BLW plate, purees included.',
			'image'     => 'first-blw-plate-six-months.webp',
			'read_time' => '10 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Finger Foods',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'iron-rich-first-finger-foods',
			'title'     => 'Iron-rich foods for babies: foods, serving tips, and prepared options',
			'excerpt'   => 'Why iron matters when your baby starts solids, how much they need, iron-rich finger foods by age, and how Little Spoon Biteables and Nurture Life Finger Foods compare.',
			'image'     => 'iron-rich-first-finger-foods.webp',
			'read_time' => '12 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Finger Foods',
			'type'      => 'Articles',
		),
		array(
			'slug'      => 'baby-finger-foods-palm-pincer-grasp',
			'title'     => 'From palmar to pincer grasp: How to serve finger foods to your baby',
			'excerpt'   => "How to match finger foods to your baby's grasp, from long strips for the palmar grasp to bite-sized pieces for the pincer grasp, plus choking hazards and what to look for.",
			'image'     => '1-baby-finger-foods-pincer-grasp.webp',
			'read_time' => '8 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '6-12 Months',
			'topic'     => 'Finger Foods',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'powder-vs-ready-to-feed-supplementing',
			'title'     => 'Powder formula vs. ready-to-feed formula: What’s the difference?',
			'excerpt'   => 'Powder or ready-to-feed? A pediatric dietitian compares nutrition, preparation, storage, cost, and safety, plus how Little Spoon, Bobbie, and Similac 360 Total Care stack up.',
			'image'     => 'powdered-vs-ready-to-feed-infant-formula.jpg',
			'read_time' => '11 min read',
			'date'      => 'December 4, 2026',
			'author'    => 'Linzy Ziegelbaum, MS, RD, CDN',
			'reviewed'  => 'Dahlia Rimmon, MS, RDN',
			'stage'     => '0-6 Months',
			'topic'     => 'Formula',
			'type'      => 'Articles',
		),
		array(
			'slug'      => 'formula-closest-to-breast-milk-comparison',
			'title'     => 'What formula “closest to breast milk” really means',
			'excerpt'   => 'What "closest to breast milk" really means on a formula label, six ingredients a pediatric dietitian looks for, and how Little Spoon, Kendamil, and Similac 360 Total Care compare.',
			'image'     => '1-featured-image-baby-bottle-feeding-3x2-1.webp',
			'read_time' => '10 min read',
			'date'      => 'November 30, 2026',
			'author'    => 'Sarah Gold Anzlovar, MS, RDN, LDN',
			'reviewed'  => 'Dahlia Rimmon, MS, RDN',
			'stage'     => '0-6 Months',
			'topic'     => 'Formula',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'organic-formula-palm-oil-seed-oils-dha-guide',
			'title'     => 'Infant formula ingredients explained: Seed oils, palm oil, and DHA',
			'excerpt'   => "Confused by claims about oils in formula? A pediatric dietitian explains the science behind seed oils, palm oil, and DHA, and why fat matters for your baby's growth.",
			'image'     => '1-featured-image-7.jpg',
			'read_time' => '8 min read',
			'date'      => 'November 12, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '0-6 Months',
			'topic'     => 'Formula',
			'type'      => 'Articles',
		),
		array(
			'slug'      => 'infant-formula-testing-transparency-guide',
			'title'     => 'Infant formula testing transparency, explained: What parents should look for',
			'excerpt'   => 'How infant formula is regulated, five things to look for in testing transparency, and how Little Spoon, Bobbie, and Kendamil share their heavy metal testing.',
			'image'     => '1-featured-image-1.jpg',
			'read_time' => '10 min read',
			'date'      => 'November 12, 2026',
			'author'    => 'Dahlia Rimmon, MS, RDN',
			'reviewed'  => '',
			'stage'     => '0-6 Months',
			'topic'     => 'Formula',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'best-organic-formula-combo-feeding',
			'title'     => 'How to choose the best organic formula for combo-feeding: Little Spoon vs. Bobbie vs. Kendamil',
			'excerpt'   => 'What to look for in an organic formula when combo-feeding, from protein and fat to DHA and testing, with Little Spoon, Bobbie, and Kendamil compared.',
			'image'     => '1-featured-image.jpg',
			'read_time' => '15 min read',
			'date'      => 'November 12, 2026',
			'author'    => 'Erin Moore',
			'reviewed'  => 'Dahlia Rimmon, MS, RDN',
			'stage'     => '0-6 Months',
			'topic'     => 'Formula',
			'type'      => 'Guides',
		),
		array(
			'slug'      => 'introducing-allergens-baby-foods',
			'title'     => 'Introducing common allergens to your baby safely and confidently',
			'excerpt'   => 'When to introduce top allergens, how to prepare age-appropriate textures like thinned peanut butter and mashed egg, and how to keep allergens in rotation.',
			'image'     => '2-little-spoon-babyblends-stages-1-to-5.webp',
			'read_time' => '9 min read',
			'date'      => 'November 10, 2026',
			'author'    => 'Danielle Zold, RD, LDN',
			'reviewed'  => 'Dahlia Rimmon, MS, RDN',
			'stage'     => '6-12 Months',
			'topic'     => 'Allergens',
			'type'      => 'Articles',
		),
	);
}

function fe_get_experts() {
	return array(
		array(
			'name'      => 'Danielle Zold, RD, LDN',
			'role'      => 'Pediatric Dietitian',
			'topics'    => 'Picky eating · Feeding difficulties · Digestive health · Growth',
			'image'     => 'DanielleZold.webp',
			'url'       => '/our-expert-contributors/',
		),
		array(
			'name'      => 'Lauren Mahesri, RDN',
			'role'      => 'Pediatric Dietitian',
			'topics'    => 'Starting solids · Picky eating · Metabolic conditions',
			'image'     => 'Lauren-Mahesri.webp',
			'url'       => '/our-expert-contributors/',
		),
		array(
			'name'      => 'Erin Moore',
			'role'      => 'Pediatric Nurse Practitioner',
			'topics'    => 'Breastfeeding · Bottle feeding · Starting solids',
			'image'     => 'expert-erin-moore-1.webp',
			'url'       => '/our-expert-contributors/erin-moore/',
		),
		array(
			'name'      => 'Linzy Ziegelbaum, MS, RD, CDN',
			'role'      => 'Pediatric Dietitian',
			'topics'    => 'Picky eating · Youth sports nutrition · Healthy habits',
			'image'     => 'Linzy-Ziegelbaum-scaled.webp',
			'url'       => '/our-expert-contributors/',
		),
		array(
			'name'      => 'Sarah Gold Anzlovar, MS, RDN, LDN',
			'role'      => 'Registered Dietitian',
			'topics'    => 'Picky eating · Sweets & treats · Intuitive eating',
			'image'     => 'expert-sarah-anzlovar.webp',
			'url'       => '/our-expert-contributors/',
		),
		array(
			'name'      => 'Stephanie Middleberg, MS, RD, CDN',
			'role'      => 'Registered Dietitian',
			'topics'    => 'Starting solids · Toddler nutrition · Family meals',
			'image'     => 'StephanieMiddleberg_1.webp',
			'url'       => '/our-expert-contributors/',
		),
	);
}

function fe_get_recalls() {
	return array(
		array(
			'short_date' => 'Nov 24, 2026',
			'date'       => 'November 24, 2026',
			'title'      => 'Kendamil Costco Canada Classic First Infant Milk 1049 g, batches 897274 and 888632 (Canada only)',
			'reason'     => 'Voluntary, precautionary withdrawal requested by Health Canada because of cereulide in the ARA oil. Canada only; the US market is not affected.',
			'verify_url' => 'https://ca.kendamil.com/pages/canada-product-availability-update',
		),
		array(
			'short_date' => 'Jun 13, 2026',
			'date'       => 'June 13, 2026',
			'title'      => 'Nara Organics Whole Milk Organic Powdered Infant Formula, all lots',
			'reason'     => '4 cases of botulism tied to Nara. CDC declared the outbreak over on August 27, 2026.',
			'verify_url' => 'https://fda.gov/safety/recalls-market-withdrawals-safety-alerts/nara-organics-recalls-all-lots-nara-infant-formula-because-possible-health-risk',
		),
		array(
			'short_date' => 'May 1, 2026',
			'date'       => 'May 1, 2026',
			'title'      => 'Once Upon a Farm Organic Plant-Rich Meal, Curried Carrots & Beans, frozen 3.5 oz pouch',
			'reason'     => 'Possible Listeria monocytogenes',
			'verify_url' => 'https://www.foodsafetynews.com/2024/06/baby-food-recalled-over-listeria-concerns/',
		),
	);
}
