<?php
/**
 * Title: Pricing - 3-tier Editorial
 * Slug: buddyx/general-pricing
 * Categories: buddyx-pricing-faq, featured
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
	<p class="has-text-align-center has-contrast-3-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( 'Pricing', 'buddyx' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","level":2,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|60"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-newsreader-accent" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:var(--wp--preset--spacing--60);font-size:var(--wp--preset--font-size--x-large);font-weight:700;line-height:1.1;letter-spacing:-0.02em"><?php echo wp_kses_post( __( 'Flexible pricing <em>for</em> everyone.', 'buddyx' ) ); ?></h2>
	<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"className":"is-style-bordered","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"24px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-bordered has-base-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"contrast-3"} -->
		<p class="has-contrast-3-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( 'Starter', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(2.5rem, 4vw + 1rem, 4rem)","fontWeight":"700","lineHeight":"1","letterSpacing":"-0.02em","fontFamily":"var:preset|font-family|newsreader"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|10"}}}} -->
		<p style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--10);font-family:var(--wp--preset--font-family--newsreader);font-size:clamp(2.5rem, 4vw + 1rem, 4rem);font-weight:700;line-height:1;letter-spacing:-0.02em">$00</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}},"textColor":"contrast-3"} -->
		<p class="has-contrast-3-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--small)"><?php esc_html_e( 'For individuals getting started', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.8"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
		<ul class="wp-block-list" style="margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--medium);line-height:1.8">
			<!-- wp:list-item --><li><?php esc_html_e( 'One member account', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Access to the community', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Monthly newsletter', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Email support', 'buddyx' ); ?></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"stretch"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline-accent","width":100} -->
			<div class="wp-block-button is-style-outline-accent has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( buddyx_pattern_url( 'register' ) ); ?>"><?php esc_html_e( 'Get started', 'buddyx' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"backgroundColor":"contrast","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"24px"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"base"} -->
		<p class="has-base-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( 'Pro · Most popular', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(2.5rem, 4vw + 1rem, 4rem)","fontWeight":"700","lineHeight":"1","letterSpacing":"-0.02em","fontFamily":"var:preset|font-family|newsreader"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|10"}}}} -->
		<p style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--10);font-family:var(--wp--preset--font-family--newsreader);font-size:clamp(2.5rem, 4vw + 1rem, 4rem);font-weight:700;line-height:1;letter-spacing:-0.02em">$00</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} -->
		<p style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--small)"><?php esc_html_e( 'For growing teams that need more', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.8"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
		<ul class="wp-block-list" style="margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--medium);line-height:1.8">
			<!-- wp:list-item --><li><?php esc_html_e( 'Everything in Starter', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'A feature for active members', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Private groups and events', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Member analytics', 'buddyx' ); ?></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"stretch"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"backgroundColor":"base","textColor":"contrast","style":{"border":{"radius":"999px"}},"width":100} -->
			<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="<?php echo esc_url( buddyx_pattern_url( 'register' ) ); ?>"><?php esc_html_e( 'Choose Pro', 'buddyx' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"className":"is-style-bordered","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"24px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-bordered has-base-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"contrast-3"} -->
		<p class="has-contrast-3-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( 'Team', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(2.5rem, 4vw + 1rem, 4rem)","fontWeight":"700","lineHeight":"1","letterSpacing":"-0.02em","fontFamily":"var:preset|font-family|newsreader"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|10"}}}} -->
		<p style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--10);font-family:var(--wp--preset--font-family--newsreader);font-size:clamp(2.5rem, 4vw + 1rem, 4rem);font-weight:700;line-height:1;letter-spacing:-0.02em">$00</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}},"textColor":"contrast-3"} -->
		<p class="has-contrast-3-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--small)"><?php esc_html_e( 'For organisations with bigger needs', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.8"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
		<ul class="wp-block-list" style="margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--medium);line-height:1.8">
			<!-- wp:list-item --><li><?php esc_html_e( 'Everything in Pro', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Accounts for your team', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Dedicated onboarding', 'buddyx' ); ?></li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><?php esc_html_e( 'Custom billing', 'buddyx' ); ?></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"stretch"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline-accent","width":100} -->
			<div class="wp-block-button is-style-outline-accent has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact sales', 'buddyx' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
