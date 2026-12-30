<?php
/**
 * Title: Steps - Numbered Process
 * Slug: buddyx/steps
 * Categories: buddyx-features, featured
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:group {"layout":{"type":"constrained","contentSize":"720px"}} -->
	<div class="wp-block-group">
	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"contrast-3"} -->
	<p class="has-text-align-center has-contrast-3-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( 'How it works', 'buddyx' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","level":2,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-newsreader-accent" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:var(--wp--preset--spacing--60);font-size:var(--wp--preset--font-size--x-large);font-weight:700;line-height:1.1;letter-spacing:-0.02em"><?php echo wp_kses_post( __( 'From first contact to result in <em>four</em> steps.', 'buddyx' ) ); ?></h2>
	<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30)"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.1em","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.1em"><?php esc_html_e( '01 / TALK', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|large","fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.01em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
		<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--large);font-weight:600;line-height:1.3;letter-spacing:-0.01em"><?php esc_html_e( 'Tell us what you need', 'buddyx' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.55"}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="font-size:var(--wp--preset--font-size--medium);line-height:1.55"><?php esc_html_e( 'Say how people get in touch and what they should prepare.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30)"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.1em","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.1em"><?php esc_html_e( '02 / PLAN', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|large","fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.01em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
		<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--large);font-weight:600;line-height:1.3;letter-spacing:-0.01em"><?php esc_html_e( 'Agree on a plan', 'buddyx' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.55"}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="font-size:var(--wp--preset--font-size--medium);line-height:1.55"><?php esc_html_e( 'Describe what you decide together before the work starts.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30)"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.1em","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.1em"><?php esc_html_e( '03 / DO', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|large","fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.01em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
		<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--large);font-weight:600;line-height:1.3;letter-spacing:-0.01em"><?php esc_html_e( 'We do the work', 'buddyx' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.55"}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="font-size:var(--wp--preset--font-size--medium);line-height:1.55"><?php esc_html_e( 'Tell people what they see while you are working.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}}} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30)"/>
		<!-- /wp:separator -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.1em","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.1em"><?php esc_html_e( '04 / FINISH', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|large","fontWeight":"600","lineHeight":"1.3","letterSpacing":"-0.01em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
		<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--large);font-weight:600;line-height:1.3;letter-spacing:-0.01em"><?php esc_html_e( 'You get the result', 'buddyx' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.55"}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="font-size:var(--wp--preset--font-size--medium);line-height:1.55"><?php esc_html_e( 'Say what they receive at the end, and what comes next.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
