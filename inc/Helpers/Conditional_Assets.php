<?php
/**
 * Conditional Assets Helper Functions
 *
 * Single source of truth for "does the current request actually need this
 * integration's CSS", used by the enqueue gates in inc/Styles/Component.php.
 * Plugin-active (class_exists()/function_exists()) is not a sufficient gate
 * on its own: integration plugins are typically activated site-wide, so
 * gating purely on plugin-active loads the stylesheet on every front-end
 * request even when no related content is on the page. Each helper below
 * adds a real page-content check on top of the existing plugin-active check.
 *
 * Ported from buddyx-pro's inc/Helpers/Conditional_Assets.php so both themes
 * share the same gating logic for the integrations they have in common.
 *
 * @package buddyx
 * @subpackage Helpers
 * @since 5.1.7
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'buddyx_needs_event_calendar_assets' ) ) {
	/**
	 * Whether the current request needs The Events Calendar integration CSS
	 * (buddyx-eventscalendar).
	 *
	 * @return bool
	 */
	function buddyx_needs_event_calendar_assets(): bool {
		if ( ! class_exists( 'Tribe__Events__Main' ) ) {
			return false;
		}

		// Official TEC template tags: archive/list/month/day views, singular
		// event/venue/organizer, and event category/tag archives.
		if ( function_exists( 'tribe_is_event_query' ) && tribe_is_event_query() ) {
			return true;
		}
		if ( function_exists( 'tribe_is_event' ) && tribe_is_event() ) {
			return true;
		}
		if ( function_exists( 'tribe_is_venue' ) && tribe_is_venue() ) {
			return true;
		}
		if ( function_exists( 'tribe_is_organizer' ) && tribe_is_organizer() ) {
			return true;
		}
		if ( function_exists( 'tribe_is_event_category' ) && tribe_is_event_category() ) {
			return true;
		}

		$post = get_post();
		if ( $post instanceof WP_Post ) {
			// [tribe_events] shortcode or a tribe/* block embedded in content.
			if ( has_shortcode( $post->post_content, 'tribe_events' ) ) {
				return true;
			}
			if ( false !== strpos( $post->post_content, '<!-- wp:tribe/' ) ) {
				return true;
			}
		}

		// Events List widget rendered in an active sidebar.
		if ( is_active_widget( false, false, 'tribe-events-list-widget', true ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs Events Calendar assets,
		 * for cases this content sniff can't see (custom templates, PHP-only
		 * shortcode calls, third-party page builders, etc.).
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_event_calendar_assets', false );
	}
}

if ( ! function_exists( 'buddyx_needs_ideapush_assets' ) ) {
	/**
	 * Whether the current request needs IdeaPush dark-mode compat CSS
	 * (buddyx-ideapush): the `idea` post type or a page with [ideapush].
	 *
	 * @return bool
	 */
	function buddyx_needs_ideapush_assets(): bool {
		// IdeaPush registers its board shortcode callback and the `idea` post type.
		if ( ! function_exists( 'idea_push_board_shortcode' ) ) {
			return false;
		}

		if ( is_singular( 'idea' ) || is_post_type_archive( 'idea' ) ) {
			return true;
		}

		$post = get_post();
		if ( $post instanceof WP_Post && has_shortcode( $post->post_content, 'ideapush' ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs IdeaPush assets, for cases
		 * this content sniff can't see (custom templates, page builders, etc.).
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_ideapush_assets', false );
	}
}

if ( ! function_exists( 'buddyx_needs_learndash_assets' ) ) {
	/**
	 * Whether the current request needs LearnDash integration CSS
	 * (buddyx-learndash).
	 *
	 * @return bool
	 */
	function buddyx_needs_learndash_assets(): bool {
		if ( ! class_exists( 'SFWD_LMS' ) ) {
			return false;
		}

		$ld_post_types = function_exists( 'learndash_get_post_types' )
			? learndash_get_post_types()
			: array( 'sfwd-courses', 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz', 'sfwd-certificates', 'sfwd-assignment', 'sfwd-essays', 'groups' );

		if ( is_singular( $ld_post_types ) || is_post_type_archive( $ld_post_types ) ) {
			return true;
		}

		$post = get_post();
		if ( $post instanceof WP_Post ) {
			$content = $post->post_content;
			// LearnDash shortcodes are consistently ld_*/learndash_* prefixed,
			// plus a handful of legacy unprefixed tags (courseinfo, quizinfo,
			// groupinfo, course_content) still in wide use on older sites.
			if ( preg_match( '/\[(ld_|learndash_|courseinfo|course_content|quizinfo|groupinfo)/', $content )
				|| false !== strpos( $content, '<!-- wp:learndash/' ) ) {
				return true;
			}
		}

		// Core LearnDash widgets (id_base values from includes/widgets/*.php)
		// rendered in an active sidebar.
		$ld_widget_ids = array( 'sfwd-courses-widget', 'sfwd-lessons-widget', 'sfwd-quiz-widget', 'sfwd-certificates-widget', 'ldcourseinfo', 'lduserstatus', 'widget_ldcoursenavigation', 'ldcourseprogress' );
		foreach ( $ld_widget_ids as $widget_id_base ) {
			if ( is_active_widget( false, false, $widget_id_base, true ) ) {
				return true;
			}
		}

		/**
		 * Filters whether the current request needs LearnDash assets, for
		 * cases this content sniff can't see.
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_learndash_assets', false );
	}
}

if ( ! function_exists( 'buddyx_needs_bbpress_assets' ) ) {
	/**
	 * Whether the current request needs bbPress integration CSS
	 * (buddyx-bbpress).
	 *
	 * @return bool
	 */
	function buddyx_needs_bbpress_assets(): bool {
		// bbPress's own conditional tag: true on every bbPress query context
		// (forum/topic/reply archive + singular, tags, search, user profile
		// topics/replies tabs).
		if ( function_exists( 'is_bbpress' ) && is_bbpress() ) {
			return true;
		}

		// A BuddyPress group's "Forum" tab (and its topics) is not a bbPress
		// query context, so is_bbpress() is false there and the topic list
		// rendered with bbPress's white rows under dark-mode text. bbPress
		// registers that tab with the fixed slug 'forum'.
		if ( function_exists( 'bbp_is_group_forums_active' ) && bbp_is_group_forums_active()
			&& function_exists( 'bp_is_group' ) && bp_is_group() && bp_is_current_action( 'forum' ) ) {
			return true;
		}

		// BuddyBoss Platform bundles bbPress as its native forums UI and
		// surfaces it inside the group "Forum" tab, which isn't covered by
		// bbPress's own is_bbpress() query flags. Platform doesn't expose a
		// public conditional tag for that tab, so this branch is left broad
		// (pre-existing behaviour) rather than guessed at.
		if ( function_exists( 'buddypress' ) && isset( buddypress()->buddyboss ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs bbPress assets.
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_bbpress_assets', false );
	}
}

if ( ! function_exists( 'buddyx_needs_dokan_assets' ) ) {
	/**
	 * Whether the current request needs Dokan integration CSS
	 * (buddyx-dokan).
	 *
	 * @return bool
	 */
	function buddyx_needs_dokan_assets(): bool {
		if ( ! class_exists( 'WeDevs_Dokan' ) ) {
			return false;
		}

		// Dokan's own conditional tags cover the vendor store, seller
		// dashboard, store review, store listing directory, and the
		// frontend product-edit form.
		if ( function_exists( 'dokan_is_store_page' ) && dokan_is_store_page() ) {
			return true;
		}
		if ( function_exists( 'dokan_is_seller_dashboard' ) && dokan_is_seller_dashboard() ) {
			return true;
		}
		if ( function_exists( 'dokan_is_store_review_page' ) && dokan_is_store_review_page() ) {
			return true;
		}
		if ( function_exists( 'dokan_is_store_listing' ) && dokan_is_store_listing() ) {
			return true;
		}
		if ( function_exists( 'dokan_is_product_edit_page' ) && dokan_is_product_edit_page() ) {
			return true;
		}
		// The vendor sign-in and sign-up page.
		if ( is_singular() && has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'dokan-vendor-onboarding-registration' ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs Dokan assets.
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_dokan_assets', false );
	}
}

if ( ! function_exists( 'buddyx_widget_areas_contain' ) ) {
	/**
	 * Whether any active widget area holds a classic widget whose ID starts
	 * with $widget_prefix, or a block widget whose content holds $block_marker.
	 * Areas named in $own_areas render only on the plugin's own pages, which
	 * the caller's page check already covers, so they are skipped.
	 *
	 * @param string   $widget_prefix Classic widget id_base prefix, e.g. 'bp_'.
	 * @param string   $block_marker  Block comment marker, e.g. '<!-- wp:bp/'.
	 * @param string[] $own_areas     Widget area ID prefixes to skip.
	 * @return bool
	 */
	function buddyx_widget_areas_contain( string $widget_prefix, string $block_marker, array $own_areas = array() ): bool {
		static $block_widgets = null;
		foreach ( wp_get_sidebars_widgets() as $sidebar => $widget_ids ) {
			if ( 'wp_inactive_widgets' === $sidebar || ! is_array( $widget_ids ) ) {
				continue;
			}
			foreach ( $own_areas as $own_area ) {
				if ( str_starts_with( $sidebar, $own_area ) ) {
					continue 2;
				}
			}
			foreach ( $widget_ids as $widget_id ) {
				if ( str_starts_with( $widget_id, $widget_prefix ) ) {
					return true;
				}
				if ( str_starts_with( $widget_id, 'block-' ) ) {
					$block_widgets = $block_widgets ?? (array) get_option( 'widget_block', array() );
					$content       = $block_widgets[ (int) substr( $widget_id, 6 ) ]['content'] ?? '';
					if ( false !== strpos( (string) $content, $block_marker ) ) {
						return true;
					}
				}
			}
		}
		return false;
	}
}

if ( ! function_exists( 'buddyx_needs_buddypress_assets' ) ) {
	/**
	 * Whether the current request needs the BuddyPress integration CSS
	 * (buddyx-buddypress): BuddyPress pages, BuddyPress blocks in the content,
	 * and BuddyPress widgets (classic or block) in an active widget area.
	 *
	 * @return bool
	 */
	function buddyx_needs_buddypress_assets(): bool {
		if ( ! function_exists( 'buddypress' ) ) {
			return false;
		}
		if ( function_exists( 'is_buddypress' ) && is_buddypress() ) {
			return true;
		}

		$post = get_post();
		if ( $post instanceof WP_Post && false !== strpos( $post->post_content, '<!-- wp:bp/' ) ) {
			return true;
		}

		if ( buddyx_widget_areas_contain( 'bp_', '<!-- wp:bp/', array( 'buddypress-', 'single_member', 'single_group' ) ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs the BuddyPress CSS, for
		 * plugins that print BuddyPress markup outside BuddyPress pages.
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_buddypress_assets', false );
	}
}

if ( ! function_exists( 'buddyx_needs_woocommerce_assets' ) ) {
	/**
	 * Whether the current request needs the WooCommerce integration CSS
	 * (buddyx-woocommerce): shop, product, cart, checkout and account pages,
	 * vendor stores, WooCommerce blocks or shortcodes in the content, and
	 * WooCommerce widgets (classic or block) in an active widget area.
	 *
	 * @return bool
	 */
	function buddyx_needs_woocommerce_assets(): bool {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return false;
		}
		if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
			return true;
		}
		if ( ( function_exists( 'buddyx_needs_dokan_assets' ) && buddyx_needs_dokan_assets() )
			|| ( is_callable( array( 'WCV_Vendors', 'is_vendor_page' ) ) && call_user_func( array( 'WCV_Vendors', 'is_vendor_page' ) ) )
			|| ( function_exists( 'mvx_is_store_page' ) && mvx_is_store_page() ) ) {
			return true;
		}

		$post = get_post();
		if ( $post instanceof WP_Post ) {
			if ( false !== strpos( $post->post_content, '<!-- wp:woocommerce/' )
				|| preg_match( '/\[(woocommerce_|products?\b|product_|add_to_cart|recent_products|featured_products|sale_products|best_selling_products|top_rated_products|related_products|shop_messages)/', $post->post_content ) ) {
				return true;
			}
		}

		if ( buddyx_widget_areas_contain( 'woocommerce_', '<!-- wp:woocommerce/', array( 'woocommerce-' ) ) ) {
			return true;
		}

		/**
		 * Filters whether the current request needs the WooCommerce CSS, for
		 * plugins that print WooCommerce markup outside WooCommerce pages.
		 *
		 * @param bool $needs_assets
		 */
		return (bool) apply_filters( 'buddyx_needs_woocommerce_assets', false );
	}
}
