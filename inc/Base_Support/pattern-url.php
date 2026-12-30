<?php
/**
 * Addresses for the buttons and links in the ready-made sections.
 *
 * Section files run outside a namespace, so this is a plain function.
 *
 * @package buddyx
 */

defined( 'ABSPATH' ) || exit;

/**
 * Finds the page of this site that a button in a ready-made section should open.
 *
 * @param string $page What the button is about: home, register, shop, blog, rss, privacy, members, groups,
 *                     activity, or the slug of a page such as about or contact.
 * @return string The address, or the home page when the site has no such page.
 */
function buddyx_pattern_url( string $page ): string {
	$url = '';

	switch ( $page ) {
		case 'home':
			break;
		case 'register':
			$url = get_option( 'users_can_register' ) ? wp_registration_url() : '';
			break;
		case 'shop':
			$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop', '' ) : '';
			break;
		case 'blog':
			$url = get_post_type_archive_link( 'post' );
			break;
		case 'rss':
			$url = get_feed_link();
			break;
		case 'privacy':
			$url = get_privacy_policy_url();
			break;
		case 'members':
			$url = function_exists( 'bp_get_members_directory_permalink' ) ? bp_get_members_directory_permalink() : '';
			break;
		case 'groups':
			$url = function_exists( 'bp_get_groups_directory_url' ) ? bp_get_groups_directory_url() : '';
			break;
		case 'activity':
			$url = function_exists( 'bp_get_activity_directory_permalink' ) ? bp_get_activity_directory_permalink() : '';
			break;
		default:
			$found = get_page_by_path( $page );
			$url   = $found && 'publish' === $found->post_status ? get_permalink( $found ) : '';
	}

	return $url ? $url : home_url( '/' );
}
