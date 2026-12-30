<?php
/**
 * Title: Footer - Default Mega
 * Slug: buddyx/footer-default-mega
 * Categories: buddyx-footer, footer
 * Viewport Width: 1440
 *
 * @package buddyx
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"contrast","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide">

	<!-- wp:column {"width":"34%"} -->
	<div class="wp-block-column" style="flex-basis:34%">
		<!-- wp:heading {"level":3,"className":"has-newsreader-accent","style":{"typography":{"fontSize":"var:preset|font-size|large","fontWeight":"700","lineHeight":"1.2","letterSpacing":"-0.015em"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"base"} -->
		<h3 class="wp-block-heading has-newsreader-accent has-base-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-size:var(--wp--preset--font-size--large);font-weight:700;line-height:1.2;letter-spacing:-0.015em"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"1.6"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"base-3"} -->
		<p class="has-base-3-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--medium);line-height:1.6"><?php esc_html_e( 'One sentence about your site, for people who scroll all the way down.', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:social-links {"iconColor":"base","iconColorValue":"#ffffff","openInNewTab":true,"size":"has-small-icon-size"} -->
		<ul class="wp-block-social-links has-small-icon-size has-icon-color">
		<!-- wp:social-link {"service":"twitter"} /-->
		<!-- wp:social-link {"service":"github"} /-->
		<!-- wp:social-link {"service":"mastodon"} /-->
		<!-- wp:social-link {"service":"rss"} /-->
		</ul>
		<!-- /wp:social-links -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"22%"} -->
	<div class="wp-block-column" style="flex-basis:22%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"base-3"} -->
		<p class="has-base-3-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Explore', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'home' ) ); ?>"><?php esc_html_e( 'Home', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'events' ) ); ?>"><?php esc_html_e( 'Events', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"22%"} -->
	<div class="wp-block-column" style="flex-basis:22%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"base-3"} -->
		<p class="has-base-3-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'About', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'about' ) ); ?>"><?php esc_html_e( 'About us', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'team' ) ); ?>"><?php esc_html_e( 'Our team', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'blog' ) ); ?>"><?php esc_html_e( 'News', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"22%"} -->
	<div class="wp-block-column" style="flex-basis:22%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|30"}}},"textColor":"base-3"} -->
		<p class="has-base-3-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--30);font-size:var(--wp--preset--font-size--small);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Legal', 'buddyx' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"className":"is-style-stacked-links","style":{"typography":{"fontSize":"var:preset|font-size|medium","lineHeight":"2"}}} -->
		<ul class="wp-block-list is-style-stacked-links" style="font-size:var(--wp--preset--font-size--medium);line-height:2">
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'cookie-policy' ) ); ?>"><?php esc_html_e( 'Cookies', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'privacy' ) ); ?>"><?php esc_html_e( 'Privacy', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'terms' ) ); ?>"><?php esc_html_e( 'Terms', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		<!-- wp:list-item --><li><a href="<?php echo esc_url( buddyx_pattern_url( 'imprint' ) ); ?>"><?php esc_html_e( 'Imprint', 'buddyx' ); ?></a></li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"className":"is-style-gradient","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-gradient" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","width":"66%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"base-3"} -->
		<p class="has-base-3-color has-text-color" style="margin-bottom:0;font-size:var(--wp--preset--font-size--small)">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%">
		<!-- wp:paragraph {"align":"right","style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"base-3"} -->
		<p class="has-text-align-right has-base-3-color has-text-color" style="margin-bottom:0;font-size:var(--wp--preset--font-size--small)"><a href="<?php echo esc_url( buddyx_pattern_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'buddyx' ); ?></a> · <a href="<?php echo esc_url( buddyx_pattern_url( 'rss' ) ); ?>"><?php esc_html_e( 'RSS', 'buddyx' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
