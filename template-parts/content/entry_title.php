<?php
/**
 * Template part for displaying a post's title
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx;

?>

<div class="entry-header-title">
	<?php
	// The view's main title (singular, or the sub-header outside the loop, e.g. BuddyPress directories) is the H1; loop cards are H2.
	// WooCommerce endpoints (Order received, My Account > Orders, ...) title themselves only inside the loop;
	// the sub-header is outside it, so ask WooCommerce for the endpoint title here.
	$buddyx_endpoint_title = '';
	if ( ! in_the_loop() && function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() && is_page() ) {
		$buddyx_endpoint_title = WC()->query->get_endpoint_title( WC()->query->get_current_endpoint() );
	}
	if ( '' !== (string) $buddyx_endpoint_title ) {
		echo '<h1 class="entry-title">' . esc_html( $buddyx_endpoint_title ) . '</h1>';
	} elseif ( is_singular( get_post_type() ) || ! in_the_loop() ) {
		the_title( '<h1 class="entry-title">', '</h1>' );
	} else {
		the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
	}
	?>
</div><!-- .entry-header-title -->
