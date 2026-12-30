<?php
/**
 * Title: FAQ - Editorial
 * Slug: buddyx/general-faq
 * Categories: buddyx-pricing-faq, text
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:columns {"align":"wide","verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|80"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-top">

	<!-- wp:column {"verticalAlignment":"top","width":"40%"} -->
	<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:40%">

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"500"}},"textColor":"contrast-3"} -->
		<p class="has-contrast-3-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:500;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Frequently asked', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"var:preset|font-size|xx-large","fontWeight":"700","lineHeight":"1.05","letterSpacing":"-0.025em"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30"}}}} -->
		<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--xx-large);font-weight:700;line-height:1.05;letter-spacing:-0.025em"><?php echo wp_kses_post( __( 'The questions you\'re <em style="font-family:var(--wp--preset--font-family--newsreader);font-weight:400;font-style:italic">actually</em> asking.', 'buddyx' ) ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|large","lineHeight":"1.5"}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="font-size:var(--wp--preset--font-size--large);line-height:1.5"><?php esc_html_e( 'Short answers to what people ask most often.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:button {"className":"is-style-link-arrow"} -->
		<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Still curious? Talk to us', 'buddyx' ); ?></a></div>
		<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"top","width":"60%","className":"buddyx-faq-stack"} -->
	<div class="wp-block-column is-vertically-aligned-top buddyx-faq-stack" style="flex-basis:60%">

		<!-- wp:details -->
		<details class="wp-block-details"><summary><?php esc_html_e( 'What do you offer?', 'buddyx' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Answer in two or three sentences. Name what people get and who it is for.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary><?php esc_html_e( 'How do I get started?', 'buddyx' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'List the first steps in the order a new visitor would take them.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary><?php esc_html_e( 'What does it cost?', 'buddyx' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Give a clear answer, or link to the page with your prices.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary><?php esc_html_e( 'Can I change my mind later?', 'buddyx' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Explain how people can cancel or change something, and whom they can ask.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary><?php esc_html_e( 'How can I reach you?', 'buddyx' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Say how to contact you and when you usually answer.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

	</div>
	<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
