<?php
/**
 * Automatic Page Seeder for Future Feeding (all 20 replica pages).
 * Runs on theme activation and can also be triggered from Appearance -> Future Feeding Setup.
 *
 * @package Future_Feeding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fe_get_page_definitions() {
	return array(
		array(
			'title'    => 'Home',
			'slug'     => 'home',
			'parent'   => '',
			'template' => 'front-page.php',
			'is_front' => true,
		),
		array(
			'title'    => 'Feeding Milestones',
			'slug'     => 'feeding-milestones',
			'parent'   => '',
			'template' => 'page-templates/template-feeding-milestones.php',
		),
		array(
			'title'    => '0-6 Months',
			'slug'     => '0-6-months',
			'parent'   => 'feeding-milestones',
			'template' => 'page-templates/template-stage-0-6.php',
		),
		array(
			'title'    => '6-12 Months',
			'slug'     => '6-12-months',
			'parent'   => 'feeding-milestones',
			'template' => 'page-templates/template-stage-6-12.php',
		),
		array(
			'title'    => '1-3 Years',
			'slug'     => '1-3-years',
			'parent'   => 'feeding-milestones',
			'template' => 'page-templates/template-stage-1-3.php',
		),
		array(
			'title'    => '3+ Years',
			'slug'     => '3-years',
			'parent'   => 'feeding-milestones',
			'template' => 'page-templates/template-stage-3-plus.php',
		),
		array(
			'title'    => 'Formula Comparison',
			'slug'     => 'formula-comparison',
			'parent'   => '',
			'template' => 'page-templates/template-formula-comparison.php',
		),
		array(
			'title'    => 'How We Built the Formula Comparison',
			'slug'     => 'how-we-built-the-formula-comparison',
			'parent'   => 'formula-comparison',
			'template' => 'page-templates/template-how-we-built-formula.php',
		),
		array(
			'title'    => 'Choosing a Formula',
			'slug'     => 'choosing-a-formula',
			'parent'   => 'formula-comparison',
			'template' => 'page-templates/template-choosing-formula.php',
		),
		array(
			'title'    => 'Baby Food Comparison',
			'slug'     => 'baby-food-comparison',
			'parent'   => '',
			'template' => 'page-templates/template-baby-food-comparison.php',
		),
		array(
			'title'    => 'How We Built the Baby Food Comparison',
			'slug'     => 'how-we-built-the-baby-food-comparison',
			'parent'   => 'baby-food-comparison',
			'template' => 'page-templates/template-how-we-built-baby-food.php',
		),
		array(
			'title'    => 'Choosing Baby Food',
			'slug'     => 'choosing-baby-food',
			'parent'   => 'baby-food-comparison',
			'template' => 'page-templates/template-choosing-baby-food.php',
		),
		array(
			'title'    => 'Articles & Guides',
			'slug'     => 'articles-and-guides',
			'parent'   => '',
			'template' => 'page-templates/template-articles-guides.php',
		),
		array(
			'title'    => 'News & Recalls',
			'slug'     => 'news-and-recalls',
			'parent'   => '',
			'template' => 'page-templates/template-news-recalls.php',
		),
		array(
			'title'    => 'Our Expert Contributors',
			'slug'     => 'our-expert-contributors',
			'parent'   => '',
			'template' => 'page-templates/template-experts.php',
		),
		array(
			'title'    => 'Erin Moore',
			'slug'     => 'erin-moore',
			'parent'   => 'our-expert-contributors',
			'template' => 'page-templates/template-expert-erin-moore.php',
		),
		array(
			'title'    => 'Our Editorial Standards',
			'slug'     => 'our-editorial-standards',
			'parent'   => '',
			'template' => 'page-templates/template-editorial-standards.php',
		),
		array(
			'title'    => 'Our Transparency Policy',
			'slug'     => 'our-transparency-policy',
			'parent'   => '',
			'template' => 'page-templates/template-transparency-policy.php',
		),
		array(
			'title'    => 'Privacy Policy',
			'slug'     => 'privacy-policy',
			'parent'   => '',
			'template' => 'page-templates/template-privacy-policy.php',
		),
		array(
			'title'    => 'Terms of Use',
			'slug'     => 'terms',
			'parent'   => '',
			'template' => 'page-templates/template-terms.php',
		),
	);
}

function fe_seed_all_pages() {
	$defs     = fe_get_page_definitions();
	$slug_ids = array();

	foreach ( $defs as $def ) {
		$parent_id = 0;
		if ( ! empty( $def['parent'] ) && isset( $slug_ids[ $def['parent'] ] ) ) {
			$parent_id = $slug_ids[ $def['parent'] ];
		}

		$full_path = ! empty( $def['parent'] ) ? $def['parent'] . '/' . $def['slug'] : $def['slug'];
		$existing  = get_page_by_path( $full_path );

		if ( $existing ) {
			$page_id = $existing->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $def['title'],
					'post_name'    => $def['slug'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_parent'  => $parent_id,
					'post_content' => '',
				)
			);
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$slug_ids[ $def['slug'] ] = $page_id;
			if ( 'front-page.php' !== $def['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $def['template'] );
			}
			if ( ! empty( $def['is_front'] ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $page_id );
			}
		}
	}

	// Ensure pretty permalinks
	if ( get_option( 'permalink_structure' ) !== '/%postname%/' ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fe_seed_all_pages' );
