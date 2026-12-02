<?php
/**
 * BuddyX\Buddyx\Custom_Header\Component class
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx\Custom_Header;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

use BuddyX\Buddyx\Component_Interface;
use function add_action;
use function add_theme_support;
use function apply_filters;
use function get_header_textcolor;
use function get_theme_support;
use function display_header_text;
use function esc_attr;

/**
 * Class for adding custom header support.
 *
 * @link https://developer.wordpress.org/themes/functionality/custom-headers/
 */
class Component implements Component_Interface {

	/**
	 * Gets the unique identifier for the theme component.
	 *
	 * @return string Component slug.
	 */
	public function get_slug(): string {
		return 'custom_header';
	}

	/**
	 * Adds the action and filter hooks to integrate with WordPress.
	 */
	public function initialize() {
		add_action( 'after_setup_theme', array( $this, 'action_add_custom_header_support' ) );
		add_action( 'init', array( $this, 'move_header_text_color' ) );
		add_action( 'customize_register', array( $this, 'remove_header_text_color_control' ), 20 );
	}

	/**
	 * Adds support for the Custom Logo feature.
	 */
	public function action_add_custom_header_support() {
		add_theme_support(
			'custom-header',
			apply_filters(
				'buddyx_custom_header_args',
				array(
					'default-image'      => '',
					'default-text-color' => '000000',
					'width'              => 1600,
					'height'             => 250,
					'flex-height'        => true,
					'wp-head-callback'   => array( $this, 'wp_head_callback' ),
				)
			)
		);
	}

	/**
	 * Hides the site title and tagline when Display Site Title and Tagline is unticked. Their colour
	 * comes from the theme's own title colour settings, which have light and dark values.
	 */
	public function wp_head_callback() {
		if ( ! display_header_text() ) {
			echo '<style type="text/css">.site-title, .site-description { position: absolute; clip: rect(1px, 1px, 1px, 1px); }</style>';
		}
	}

	/**
	 * The Header Text Color picker is not offered: the theme's own title colours do that job and
	 * have a dark-mode value. The Display Site Title and Tagline checkbox stays, since it uses the
	 * same setting ('blank' = unticked).
	 *
	 * @param \WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function remove_header_text_color_control( $wp_customize ): void {
		$wp_customize->remove_control( 'header_textcolor' );
	}

	/**
	 * A colour saved in Header Text Color before 5.3.1 moves into the Site Title and Site Tagline colours once,
	 * unless the owner already set it, so the header looks the same after the update. 'blank' is the
	 * unticked checkbox and is left alone.
	 */
	public function move_header_text_color(): void {
		$mods = get_theme_mods();
		$old  = is_array( $mods ) ? (string) ( $mods['header_textcolor'] ?? '' ) : '';
		if ( '' === $old || 'blank' === $old ) {
			return;
		}
		if ( get_theme_support( 'custom-header', 'default-text-color' ) !== $old ) {
			$color = '#' . ltrim( $old, '#' );
			foreach ( array( 'site_title_typography_option', 'site_tagline_typography_option' ) as $key ) {
				$value = ( isset( $mods[ $key ] ) && is_array( $mods[ $key ] ) ) ? $mods[ $key ] : array();
				if ( empty( $value['color'] ) ) {
					$value['color'] = $color;
					set_theme_mod( $key, $value );
				}
			}
		}
		remove_theme_mod( 'header_textcolor' );
	}
}
