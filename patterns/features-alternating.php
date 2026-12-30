<?php
/**
 * Title: Features - Alternating Rows
 * Slug: buddyx/features-alternating
 * Categories: buddyx-features, featured
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|70"}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
		<!-- wp:group {"style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"75%"}}},"backgroundColor":"surface-1","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-surface-1-background-color has-background" style="border-radius:20px;padding-top:75%"></div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( '01 - First feature', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":2,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30"}}}} -->
		<h2 class="wp-block-heading has-newsreader-accent" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--x-large);font-weight:700;line-height:1.1;letter-spacing:-0.02em"><?php echo wp_kses_post( __( 'Your <em>first</em> strong point.', 'buddyx' ) ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|large","lineHeight":"1.55"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--large);line-height:1.55"><?php esc_html_e( 'Describe one thing that sets you apart. Keep it to two or three sentences and name the benefit for the visitor.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-link-arrow"} -->
		<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( buddyx_pattern_url( 'about' ) ); ?>"><?php esc_html_e( 'Learn more', 'buddyx' ); ?></a></div>
		<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.14em","textTransform":"uppercase","fontWeight":"600"}},"textColor":"accent"} -->
		<p class="has-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><?php esc_html_e( '02 - Second feature', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":2,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30"}}}} -->
		<h2 class="wp-block-heading has-newsreader-accent" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--x-large);font-weight:700;line-height:1.1;letter-spacing:-0.02em"><?php echo wp_kses_post( __( 'Your <em>second</em> strong point.', 'buddyx' ) ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|large","lineHeight":"1.55"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--large);line-height:1.55"><?php esc_html_e( 'Describe the next thing people should know. A picture next to the text helps them see what you mean.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-link-arrow"} -->
		<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( buddyx_pattern_url( 'about' ) ); ?>"><?php esc_html_e( 'See how it works', 'buddyx' ); ?></a></div>
		<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
		<!-- wp:group {"style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"75%"}}},"backgroundColor":"surface-2","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-surface-2-background-color has-background" style="border-radius:20px;padding-top:75%"></div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
