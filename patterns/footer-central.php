<?php
/**
 * Title: Footer - Central CTA
 * Slug: buddyx/footer-central
 * Categories: buddyx-footer, footer
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","gradient":"warm-glow","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"880px"}} -->
<div class="wp-block-group alignfull has-warm-glow-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.18em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"accent"} -->
	<p class="has-text-align-center has-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php echo wp_kses_post( __( 'Let\'s build something', 'buddyx' ) ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":2,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|40"}}},"textColor":"black"} -->
	<h2 class="wp-block-heading has-text-align-center has-newsreader-accent has-black-color has-text-color" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--x-large);font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php echo wp_kses_post( __( 'Tell us what you <em>have</em> in mind.', 'buddyx' ) ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
	<!-- wp:button {"backgroundColor":"contrast","textColor":"base","style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"radius":"999px"}}} -->
	<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-contrast-background-color has-text-color has-background wp-element-button" style="border-radius:999px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--40)" href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact us', 'buddyx' ); ?></a></div>
	<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:separator {"className":"is-style-dotted","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-dotted" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"black"} -->
	<p class="has-text-align-center has-black-color has-text-color" style="margin-bottom:0;font-size:var(--wp--preset--font-size--small);opacity:.7"><a href="<?php echo esc_url( buddyx_pattern_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'buddyx' ); ?></a> · <a href="<?php echo esc_url( buddyx_pattern_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'buddyx' ); ?></a> · <a href="<?php echo esc_url( buddyx_pattern_url( 'faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'buddyx' ); ?></a> · <a href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'buddyx' ); ?></a> · © <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
