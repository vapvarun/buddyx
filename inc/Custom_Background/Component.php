<?php
/**
 * BuddyX\Buddyx\Custom_Background\Component class
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx\Custom_Background;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

use BuddyX\Buddyx\Component_Interface;
use function add_action;
use function add_theme_support;
use function apply_filters;

/**
 * Class for adding custom background support.
 */
class Component implements Component_Interface {

	/**
	 * Gets the unique identifier for the theme component.
	 *
	 * @return string Component slug.
	 */
	public function get_slug(): string {
		return 'custom_background';
	}

	/**
	 * Adds the action and filter hooks to integrate with WordPress.
	 */
	public function initialize() {
		add_action( 'after_setup_theme', array( $this, 'action_add_custom_background_support' ) );
		add_action( 'init', array( $this, 'move_core_background_color' ) );
		add_action( 'customize_register', array( $this, 'remove_core_background_color_control' ), 20 );
	}

	/**
	 * Adds support for the Custom Background feature.
	 */
	public function action_add_custom_background_support() {
		add_theme_support(
			'custom-background',
			apply_filters(
				'buddyx_custom_background_args',
				array(
					'default-color'    => 'ffffff',
					'default-image'    => '',
					'wp-head-callback' => array( $this, 'print_background_image_css' ),
				)
			)
		);
	}

	/**
	 * The page background colour is the theme's Body Background Color, which has a light and a dark
	 * value. WordPress's own Colors > Background Color has no dark value, so it is not offered
	 * (a light colour there left dark mode with light text on a light page).
	 *
	 * @param \WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function remove_core_background_color_control( $wp_customize ): void {
		$wp_customize->remove_control( 'background_color' );
	}

	/**
	 * A colour saved in WordPress's Background Color before 5.3.1 moves into Body Background Color
	 * once, unless the owner already set that, so the site looks the same after the update.
	 * Nothing is left to move after the first request, so this is two array reads from then on.
	 */
	public function move_core_background_color(): void {
		$mods = get_theme_mods();
		$old  = is_array( $mods ) ? (string) ( $mods['background_color'] ?? '' ) : '';
		if ( '' === $old ) {
			return;
		}
		if ( empty( $mods['body_background_color'] ) && get_theme_support( 'custom-background', 'default-color' ) !== $old ) {
			set_theme_mod( 'body_background_color', '#' . ltrim( $old, '#' ) );
		}
		remove_theme_mod( 'background_color' );
	}

	/**
	 * Prints WordPress's Background Image CSS for light mode only: a light image behind
	 * dark-mode text is unreadable, and dark mode uses the dark Body Background Color.
	 * The colour is not printed here; it comes from Body Background Color.
	 */
	public function print_background_image_css(): void {
		if ( ! get_background_image() && ! is_customize_preview() ) {
			return;
		}
		ob_start();
		_custom_background_cb(); // Core's own output, so image position, size and repeat behave as in WordPress.
		$css = (string) ob_get_clean();
		echo str_replace( 'body.custom-background', ':root:not([data-bx-mode="dark"]) body.custom-background', $css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by _custom_background_cb().
	}
}
