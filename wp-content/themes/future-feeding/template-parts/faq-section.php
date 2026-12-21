<?php
/**
 * Reusable Tabbed FAQ Accordion partial (.fe101-faq).
 * Expects $args['tabs'] => array of [ 'id' => '', 'label' => '', 'items' => [ ['q' => '', 'a' => ''] ] ].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tabs = $args['tabs'] ?? array();
if ( empty( $tabs ) ) {
	return;
}
?>
<div class="fe101-faq">
	<?php if ( count( $tabs ) > 1 ) : ?>
		<div class="fe101-faq__tabs" role="tablist">
			<?php foreach ( $tabs as $idx => $tab ) : ?>
				<button type="button"
					class="fe101-faq__tab-btn <?php echo 0 === $idx ? 'fe101-faq__tab-btn--active' : ''; ?>"
					data-tab="<?php echo esc_attr( $tab['id'] ); ?>"
					role="tab">
					<?php echo esc_html( $tab['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php foreach ( $tabs as $t_idx => $tab ) : ?>
		<div class="fe101-faq__panel <?php echo 0 === $t_idx ? 'fe101-faq__panel--active' : ''; ?>" data-panel="<?php echo esc_attr( $tab['id'] ); ?>">
			<?php foreach ( $tab['items'] as $q_idx => $item ) : ?>
				<div class="fe101-faq__item <?php echo 0 === $q_idx ? 'fe101-faq__item--open' : ''; ?>">
					<button type="button" class="fe101-faq__item-question">
						<span><?php echo esc_html( $item['q'] ); ?></span>
						<span class="fe101-faq__item-icon"><?php echo 0 === $q_idx ? '−' : '+'; ?></span>
					</button>
					<div class="fe101-faq__item-answer">
						<p><?php echo esc_html( $item['a'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
