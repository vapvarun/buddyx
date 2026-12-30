<?php
/**
 * Title: Footer - Mega 5-column
 * Slug: buddyx/footer-mega
 * Categories: buddyx-footer, footer
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"surface-3","textColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-white-color has-surface-3-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">

	<!-- wp:column {"width":"30%"} -->
	<div class="wp-block-column" style="flex-basis:30%">
		<!-- wp:heading {"level":3,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|x-large","fontWeight":"700","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"white"} -->
		<h3 class="wp-block-heading has-newsreader-accent has-white-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--x-large);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.6"}},"textColor":"grey"} -->
		<p class="has-grey-color has-text-color" style="font-size:var(--wp--preset--font-size--medium);line-height:1.6"><?php esc_html_e( 'One sentence about your site, for people who scroll all the way down.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"grey"} -->
		<p class="has-grey-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Explore', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'home' ) ); ?>"><?php esc_html_e( 'Home', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'events' ) ); ?>"><?php esc_html_e( 'Events', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"grey"} -->
		<p class="has-grey-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Help', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'help' ) ); ?>"><?php esc_html_e( 'Help center', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"grey"} -->
		<p class="has-grey-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'About', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'about' ) ); ?>"><?php esc_html_e( 'About us', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'team' ) ); ?>"><?php esc_html_e( 'Our team', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"grey"} -->
		<p class="has-grey-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Legal', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'cookie-policy' ) ); ?>"><?php esc_html_e( 'Cookies', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Privacy', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'terms' ) ); ?>"><?php esc_html_e( 'Terms', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"grey"} -->
	<p class="has-text-align-center has-grey-color has-text-color" style="margin-bottom:0;font-size:var(--wp--preset--font-size--small)">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
