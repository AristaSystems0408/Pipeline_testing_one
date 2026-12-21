<?php
/**
 * Header template for Future Feeding theme.
 *
 * @package Future_Feeding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" type="image/png" href="<?php echo fe_img( 'favicon-32x32-1.png' ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="fe-skip-link" href="#fe-main-content"><?php esc_html_e( 'Skip to content', 'future-feeding' ); ?></a>

<div class="fe-announce">
	Evidence-based feeding guidance, powered by Little Spoon.
	<a href="<?php echo fe_url( '/our-transparency-policy/' ); ?>">Read our transparency policy</a>.
</div>

<header id="fe-header" class="fe-header">
	<div class="fe-header__inner">
		<div class="fe-header__logo">
			<a href="<?php echo fe_url( '/' ); ?>" aria-label="Future Feeding Home">
				<img src="<?php echo fe_img( 'future-feeding-logo-header.webp' ); ?>" alt="Future Feeding" />
			</a>
		</div>

		<nav class="fe-header__nav" aria-label="Primary Navigation">
			<ul class="fe-header__nav-list">
				<li class="fe-header__nav-item <?php echo str_starts_with( $current_path, 'feeding-milestones' ) ? 'is-active' : ''; ?>">
					<a class="fe-header__nav-link" href="<?php echo fe_url( '/feeding-milestones/' ); ?>" data-emoji="👶">
						Feeding Milestones
						<span class="fe-sub-arrow" aria-hidden="true">
							<svg width="12" height="12" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
						</span>
					</a>
					<ul class="fe-dropdown">
						<li><a href="<?php echo fe_url( '/feeding-milestones/0-6-months/' ); ?>">0–6 Months</a></li>
						<li><a href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">6–12 Months</a></li>
						<li><a href="<?php echo fe_url( '/feeding-milestones/1-3-years/' ); ?>">1–3 Years</a></li>
						<li><a href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">3+ Years</a></li>
					</ul>
				</li>

				<li class="fe-header__nav-item <?php echo ( str_contains( $current_path, 'comparison' ) ) ? 'is-active' : ''; ?>">
					<a class="fe-header__nav-link" href="<?php echo fe_url( '/formula-comparison/' ); ?>" data-emoji="⚖️">
						Comparison Guides
						<span class="fe-sub-arrow" aria-hidden="true">
							<svg width="12" height="12" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
						</span>
					</a>
					<ul class="fe-dropdown">
						<li><a href="<?php echo fe_url( '/formula-comparison/' ); ?>">Formula Comparison</a></li>
						<li><a href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Baby Food Comparison</a></li>
					</ul>
				</li>

				<li class="fe-header__nav-item <?php echo str_starts_with( $current_path, 'articles-and-guides' ) ? 'is-active' : ''; ?>">
					<a class="fe-header__nav-link" href="<?php echo fe_url( '/articles-and-guides/' ); ?>" data-emoji="📖">
						Articles &amp; Guides
					</a>
				</li>

				<li class="fe-header__nav-item <?php echo str_starts_with( $current_path, 'news-and-recalls' ) ? 'is-active' : ''; ?>">
					<a class="fe-header__nav-link" href="<?php echo fe_url( '/news-and-recalls/' ); ?>" data-emoji="📰">
						News &amp; Recalls
					</a>
				</li>

				<li class="fe-header__nav-item <?php echo str_starts_with( $current_path, 'our-expert-contributors' ) ? 'is-active' : ''; ?>">
					<a class="fe-header__nav-link" href="<?php echo fe_url( '/our-expert-contributors/' ); ?>" data-emoji="🩺">
						Our Expert Contributors
					</a>
				</li>
			</ul>
		</nav>

		<div class="fe-search-desktop">
			<form role="search" method="get" class="fe-search-pill" action="<?php echo fe_url( '/' ); ?>">
				<input type="search" name="s" placeholder="Search guides &amp; products" value="<?php echo esc_attr( get_search_query() ); ?>" aria-label="Search guides and products" />
				<button type="submit" aria-label="Submit search">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="7"/><path d="M16 16l5 5"/></svg>
				</button>
			</form>
		</div>

		<div class="fe-header__mobile-controls">
			<button id="fe-mobile-search-toggle" type="button" class="fe-icon-btn" aria-label="Search">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="7"/><path d="M16 16l5 5"/></svg>
			</button>
			<button id="fe-mobile-menu-toggle" type="button" class="fe-icon-btn fe-menu-toggle" aria-label="Open menu" aria-expanded="false">
				<span class="fe-hamburger-lines"></span>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Slide-In Drawer -->
<div id="fe-mobile-drawer" class="fe-mobile-drawer" aria-label="Mobile Navigation">
	<ul class="fe-mobile-drawer__list">
		<li class="fe-mobile-drawer__item">
			<a class="fe-mobile-drawer__link" href="<?php echo fe_url( '/feeding-milestones/' ); ?>" data-emoji="👶">
				Feeding Milestones
				<button type="button" class="fe-mobile-sub-toggle" aria-label="Toggle Feeding Milestones submenu">
					<svg width="11" height="11" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="#000" stroke-width="1.8" stroke-linecap="round"/></svg>
				</button>
			</a>
			<ul class="fe-mobile-sub">
				<li><a href="<?php echo fe_url( '/feeding-milestones/0-6-months/' ); ?>">0–6 Months</a></li>
				<li><a href="<?php echo fe_url( '/feeding-milestones/6-12-months/' ); ?>">6–12 Months</a></li>
				<li><a href="<?php echo fe_url( '/feeding-milestones/1-3-years/' ); ?>">1–3 Years</a></li>
				<li><a href="<?php echo fe_url( '/feeding-milestones/3-years/' ); ?>">3+ Years</a></li>
			</ul>
		</li>
		<li class="fe-mobile-drawer__item">
			<a class="fe-mobile-drawer__link" href="<?php echo fe_url( '/formula-comparison/' ); ?>" data-emoji="⚖️">
				Comparison Guides
				<button type="button" class="fe-mobile-sub-toggle" aria-label="Toggle Comparison Guides submenu">
					<svg width="11" height="11" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="#000" stroke-width="1.8" stroke-linecap="round"/></svg>
				</button>
			</a>
			<ul class="fe-mobile-sub">
				<li><a href="<?php echo fe_url( '/formula-comparison/' ); ?>">Formula Comparison</a></li>
				<li><a href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Baby Food Comparison</a></li>
			</ul>
		</li>
		<li class="fe-mobile-drawer__item">
			<a class="fe-mobile-drawer__link" href="<?php echo fe_url( '/articles-and-guides/' ); ?>" data-emoji="📖">Articles &amp; Guides</a>
		</li>
		<li class="fe-mobile-drawer__item">
			<a class="fe-mobile-drawer__link" href="<?php echo fe_url( '/news-and-recalls/' ); ?>" data-emoji="📰">News &amp; Recalls</a>
		</li>
		<li class="fe-mobile-drawer__item">
			<a class="fe-mobile-drawer__link" href="<?php echo fe_url( '/our-expert-contributors/' ); ?>" data-emoji="🩺">Our Expert Contributors</a>
		</li>
	</ul>
</div>

<!-- Mobile Full-Screen Search Modal -->
<div id="fe-search-modal" class="fe-search-modal" role="dialog" aria-modal="true" aria-label="Search Future Feeding">
	<button id="fe-search-modal-close" type="button" class="fe-search-modal__close" aria-label="Close search">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
	</button>
	<p class="fe-search-modal__title">What can we help you find?</p>
	<form role="search" method="get" class="fe-search-modal__form" action="<?php echo fe_url( '/' ); ?>">
		<input class="fe-search-modal__input" type="search" name="s" placeholder="Search guides &amp; products" value="<?php echo esc_attr( get_search_query() ); ?>" />
	</form>
	<p class="fe-search-modal__hint">Press Enter to search</p>
</div>

<main id="fe-main-content">
