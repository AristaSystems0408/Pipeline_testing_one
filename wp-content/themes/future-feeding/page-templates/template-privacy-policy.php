<?php
/**
 * Template Name: Privacy Policy
 */
get_header();
$legal    = fe_load_json( 'legal.json' );
$sections = $legal['privacy'] ?? array();
?>
<section class="fe-page-hero">
	<div class="fe-container fe-container--narrow">
		<div class="fe-breadcrumb"><a href="<?php echo fe_url( '/' ); ?>">Home</a> / Privacy Policy</div>
		<h1 class="fe-page-hero__title">Privacy policy</h1>
	</div>
</section>

<section class="fe-prose">
	<div class="fe-container fe-container--narrow">
		<?php foreach ( $sections as $sec ) : ?>
			<h2><?php echo esc_html( $sec['heading'] ); ?></h2>
			<?php foreach ( $sec['blocks'] as $b ) : ?>
				<?php if ( 'subheading' === $b['type'] ) : ?>
					<h3><?php echo esc_html( $b['text'] ); ?></h3>
				<?php elseif ( 'bullet' === $b['type'] ) : ?>
					<ul><li><?php echo esc_html( $b['text'] ); ?></li></ul>
				<?php else : ?>
					<p><?php echo esc_html( $b['text'] ); ?></p>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div>
</section>
<?php get_footer(); ?>
