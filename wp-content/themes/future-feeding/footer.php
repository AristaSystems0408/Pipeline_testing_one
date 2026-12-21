<?php
/**
 * Footer template for Future Feeding theme.
 *
 * @package Future_Feeding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer id="fe-footer" class="fe-footer">
	<div class="fe-container">
		<div class="fe-footer__grid">
			<div class="fe-footer__brand">
				<div class="fe-footer__logo">
					<a href="<?php echo fe_url( '/' ); ?>" aria-label="Future Feeding Home">
						<img src="<?php echo fe_img( 'future-feeding-logo-footer.webp' ); ?>" alt="Future Feeding" />
					</a>
				</div>
				<p class="fe-footer__about">
					Future Feeding is an educational platform created and supported by Little Spoon. All content is created and reviewed by qualified pediatric experts following our <a href="<?php echo fe_url( '/our-editorial-standards/' ); ?>">editorial standards</a> and <a href="<?php echo fe_url( '/our-transparency-policy/' ); ?>">transparency policy</a>.
				</p>
			</div>

			<div class="fe-footer-acc">
				<button type="button" class="fe-footer-acc__head" style="background:none;border:0;padding:0;width:100%;text-align:left;">
					<h3 class="fe-footer__heading">Explore</h3>
				</button>
				<ul class="fe-footer__links">
					<li><a href="<?php echo fe_url( '/feeding-milestones/' ); ?>">Feeding Milestones</a></li>
					<li><a href="<?php echo fe_url( '/formula-comparison/' ); ?>">Formula Comparison</a></li>
					<li><a href="<?php echo fe_url( '/baby-food-comparison/' ); ?>">Baby Food Comparison</a></li>
					<li><a href="<?php echo fe_url( '/articles-and-guides/' ); ?>">Articles &amp; Guides</a></li>
					<li><a href="<?php echo fe_url( '/news-and-recalls/' ); ?>">News &amp; Recalls</a></li>
				</ul>
			</div>

			<div class="fe-footer-acc">
				<button type="button" class="fe-footer-acc__head" style="background:none;border:0;padding:0;width:100%;text-align:left;">
					<h3 class="fe-footer__heading">About</h3>
				</button>
				<ul class="fe-footer__links">
					<li><a href="<?php echo fe_url( '/our-expert-contributors/' ); ?>">Our Expert Contributors</a></li>
					<li><a href="<?php echo fe_url( '/our-editorial-standards/' ); ?>">Our Editorial Standards</a></li>
					<li><a href="<?php echo fe_url( '/our-transparency-policy/' ); ?>">Our Transparency Policy</a></li>
				</ul>
			</div>

			<div class="fe-footer-acc fe-footer__col--legal">
				<button type="button" class="fe-footer-acc__head" style="background:none;border:0;padding:0;width:100%;text-align:left;">
					<h3 class="fe-footer__heading">Legal</h3>
				</button>
				<ul class="fe-footer__links">
					<li><a href="<?php echo fe_url( '/privacy-policy/' ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo fe_url( '/terms/' ); ?>">Terms</a></li>
				</ul>
			</div>

			<div class="fe-footer__col--stay">
				<h3 class="fe-footer__heading">Stay connected</h3>
				<a class="fe-footer__social-btn" href="https://www.instagram.com/futurefeeding/" target="_blank" rel="noopener noreferrer">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					Instagram
				</a>
				<p style="font-size:14px;color:#6c6c6c;margin-top:16px;">
					Affiliate inquiries: <a href="mailto:affiliate@littlespoon.com" style="text-decoration:underline;">affiliate@littlespoon.com</a>
				</p>
			</div>
		</div>

		<div class="fe-footer__copy">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Future Feeding. Educational content is not a substitute for professional medical advice.</p>
		</div>
	</div>
</footer>

<!-- Video Overlay Modal -->
<div id="fe101-video-overlay" class="fe101-video-overlay" role="dialog" aria-modal="true" aria-label="Video player">
	<div class="fe101-video-overlay__inner">
		<button type="button" class="fe101-video-overlay__close" aria-label="Close video">&times;</button>
		<video id="fe101-video-player" controls playsinline></video>
	</div>
</div>

<!-- Back-to-top Floating Button -->
<button id="fe-btt" type="button" class="fe-btt" aria-label="Back to top">
	<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
		<path d="M12 19V5"/>
		<path d="m5.5 11.5 6.5-6.5 6.5 6.5"/>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
