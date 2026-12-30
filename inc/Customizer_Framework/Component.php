<?php
/**
 * BuddyX\Buddyx\Customizer_Framework\Component class
 *
 * In-house Customizer framework — replaces Kirki dependency.
 * Designed to be portable across Wbcom themes (BuddyX, BuddyX Pro).
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx\Customizer_Framework;

defined( 'ABSPATH' ) || exit;

/**
 * Class Component
 *
 * Static-class API. Accumulates panels/sections/fields registered via
 * the static add()/register_*() methods, then on customize_register
 * iterates them and registers with WP_Customize_Manager.
 *
 * Public API:
 *   Component::boot( $config )                — initialize once per theme
 *   Component::register_panel( $id, $args )   — accumulate a panel
 *   Component::register_section( $id, $args ) — accumulate a section
 *   Component::register_field( $type, $args ) — accumulate a field
 *
 * Usage is via the Panel/Section/Field wrapper classes; consumers
 * generally don't call this class directly.
 */
class Component {

	/**
	 * Framework configuration.
	 *
	 * @var array
	 */
	protected static $config = array(
		'config_id'  => 'buddyx_customizer',
		'assets_url' => '',
	);

	/**
	 * Accumulated panels keyed by id.
	 *
	 * @var array<string, array>
	 */
	protected static $panels = array();

	/**
	 * Accumulated sections keyed by id.
	 *
	 * @var array<string, array>
	 */
	protected static $sections = array();

	/**
	 * Accumulated fields (numeric, order preserved).
	 *
	 * @var array<int, array>
	 */
	protected static $fields = array();

	/**
	 * Whether boot() has already run (idempotency guard).
	 *
	 * @var bool
	 */
	protected static $booted = false;

	/**
	 * Initialize the framework. No-op on second call.
	 *
	 * @param array $config Optional config overrides:
	 *                      - config_id  (string) Asset handle prefix.
	 *                      - assets_url (string) Base URL for framework assets (typically get_template_directory_uri()).
	 */
	public static function boot( array $config = array() ): void {
		if ( self::$booted ) {
			return;
		}
		self::$config = array_merge( self::$config, $config );
		self::$booted = true;

		add_action( 'customize_register', array( __CLASS__, 'register' ), 99 );
		add_action( 'customize_controls_enqueue_scripts', array( __CLASS__, 'enqueue_controls' ) );
		add_action( 'customize_preview_init', array( __CLASS__, 'enqueue_preview' ) );
		add_action( 'customize_preview_init', array( __CLASS__, 'preview_fonts_with_color' ) );
		add_action( 'customize_save_after', array( __CLASS__, 'save_fonts_with_color' ), 5 );
		add_action( 'wp_head', array( __CLASS__, 'output_inline_css' ), 100 );
	}

	/**
	 * Register a panel to be added on customize_register.
	 *
	 * @param string $id   Panel ID.
	 * @param array  $args Panel args passed to add_panel().
	 */
	public static function register_panel( string $id, array $args ): void {
		self::$panels[ $id ] = $args;
	}

	/**
	 * Register a section to be added on customize_register.
	 *
	 * @param string $id   Section ID.
	 * @param array  $args Section args passed to add_section().
	 */
	public static function register_section( string $id, array $args ): void {
		self::$sections[ $id ] = $args;
	}

	/**
	 * Register a field to be added on customize_register.
	 *
	 * @param string $type Field type (e.g. 'color', 'typography').
	 * @param array  $args Field args; must include 'settings' (setting id) and 'section'.
	 */
	public static function register_field( string $type, array $args ): void {
		self::$fields[] = array_merge( array( '_type' => $type ), $args );
	}

	/**
	 * Get all accumulated fields. Used by Output_Builder.
	 *
	 * @return array
	 */
	public static function get_fields(): array {
		return self::$fields;
	}

	/**
	 * Customize_register callback. Iterates accumulated panels/sections/fields
	 * and registers each with the customizer manager.
	 *
	 * @param \WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	public static function register( \WP_Customize_Manager $wp_customize ): void {
		foreach ( self::$panels as $id => $args ) {
			$wp_customize->add_panel( $id, $args );
		}
		foreach ( self::$sections as $id => $args ) {
			$wp_customize->add_section( $id, $args );
		}
		require_once __DIR__ . '/Field.php';
		foreach ( self::$fields as $field_args ) {
			Field::register_with_manager( $wp_customize, $field_args );
		}
	}

	/**
	 * Get a config value by key.
	 *
	 * @param string $key Config key.
	 */
	public static function get_config( string $key ): string {
		return self::$config[ $key ] ?? '';
	}

	/**
	 * Enqueue customizer-controls.js + .css on the customizer admin page.
	 */
	public static function enqueue_controls(): void {
		$base   = trailingslashit( self::get_config( 'assets_url' ) );
		$handle = self::get_config( 'config_id' ) . '-controls';
		wp_enqueue_script(
			$handle,
			$base . 'inc/Customizer_Framework/assets/customizer-controls.js',
			array( 'customize-controls', 'wp-color-picker', 'jquery-ui-sortable' ),
			\BuddyX\Buddyx\buddyx()->get_asset_version( get_template_directory() . '/inc/Customizer_Framework/assets/customizer-controls.js' ),
			true
		);
		wp_enqueue_style(
			$handle,
			$base . 'inc/Customizer_Framework/assets/customizer-controls.css',
			array( 'wp-color-picker' ),
			\BuddyX\Buddyx\buddyx()->get_asset_version( get_template_directory() . '/inc/Customizer_Framework/assets/customizer-controls.css' )
		);

		wp_localize_script(
			$handle,
			'buddyxCustomizerText',
			array(
				'selectImage' => __( 'Select Background Image', 'buddyx' ),
				'drag'        => __( 'Drag to reorder', 'buddyx' ),
				'remove'      => __( 'Remove', 'buddyx' ),
			)
		);

		// Export array-form active_callback conditions so customizer-controls.js
		// can re-evaluate a control's `active` state live when a dependency
		// setting changes. Without this the PHP active_callback only runs on
		// initial load, so toggles like "Set Custom Colors?" had no live effect.
		$active_callbacks = array();
		foreach ( self::$fields as $f ) {
			if ( empty( $f['settings'] ) || empty( $f['active_callback'] ) || ! is_array( $f['active_callback'] ) ) {
				continue;
			}
			$active_callbacks[ $f['settings'] ] = array_values( $f['active_callback'] );
		}
		wp_add_inline_script(
			$handle,
			'window.buddyxCustomizerActiveCallbacks = ' . wp_json_encode( $active_callbacks ) . ';',
			'before'
		);

		// Tooltip popover map intentionally emitted empty.
		//
		// The `tooltip` arg on each field is now rendered as the control's
		// inline description (see Field::build_control_args). The standalone
		// click-to-open popover variant overlaid adjacent toggle/switch
		// controls and blocked clicks on the next setting in the section -
		// reported as making the customizer almost unusable on 5.1.0. The
		// empty map keeps customizer-controls.js's existing
		// renderTooltipTriggers() loop safe (no entries -> no icons drawn)
		// without removing the JS routine, which lets us re-enable popovers
		// later with anchored positioning if we choose.
		wp_add_inline_script(
			$handle,
			'window.buddyxCustomizerTooltips = {};',
			'before'
		);

		// Export style-variation -> per-control colour defaults. When the
		// customer picks a Style preset, the per-control reset button
		// reverts to the picked palette's value rather than the theme's
		// hard-coded default. Map shape: { variation_slug: { setting_id:
		// hex } }. Built by reading styles/<slug>.json and routing each
		// palette swatch (accent/base/contrast/...) to the per-control
		// colour settings the Skin section exposes.
		$variation_defaults = self::collect_style_variation_defaults();
		wp_add_inline_script(
			$handle,
			'window.buddyxStyleVariationDefaults = ' . wp_json_encode( $variation_defaults ) . ';',
			'before'
		);

		// Authoritative "theme baseline" defaults sourced from each
		// preset-managed field's PHP `default` arg. Used by the JS to
		// restore the reset target when the customer reverts to the
		// empty Default preset (avoids racing the customizer's async
		// control-registration timing to snapshot defaults client-side).
		$original_defaults = array();
		foreach ( self::$variation_setting_targets as $palette_slug => $setting_ids ) {
			foreach ( $setting_ids as $setting_id ) {
				foreach ( self::$fields as $f ) {
					if ( ( $f['settings'] ?? '' ) === $setting_id && isset( $f['default'] ) ) {
						$original_defaults[ $setting_id ] = (string) $f['default'];
						break;
					}
				}
			}
		}
		wp_add_inline_script(
			$handle,
			'window.buddyxOriginalColorDefaults = ' . wp_json_encode( $original_defaults ) . ';',
			'before'
		);
	}

	/**
	 * Map of palette swatch slugs (as they appear in styles/<slug>.json
	 * `settings.color.palette[*].slug`) to the per-control customizer
	 * colour setting IDs they should populate when the customer picks a
	 * variation. Same routing buddyx_get_style_variation_swatch_choices
	 * implies for the swatch preview.
	 *
	 * @var array<string, array<int, string>>
	 */
	protected static array $variation_setting_targets = array(
		'accent'     => array(
			'site_primary_color',
		),
		'base'       => array(
			'body_background_color',
			'content_background_color',
			'site_header_bg_color',
			'site_copyright_background_color',
		),
		'base-2'     => array(
			'secondary_background_color',
			'box_background_color',
		),
		'contrast'   => array(
			'typography_option[color]',
			'h1_typography_option[color]',
			'h2_typography_option[color]',
			'h3_typography_option[color]',
			'h4_typography_option[color]',
			'h5_typography_option[color]',
			'h6_typography_option[color]',
			'site_title_typography_option[color]',
			'site_tagline_typography_option[color]',
			'menu_typography_option[color]',
			'site_sub_header_typography[color]',
			'site_footer_title_color',
			'site_footer_links_color',
			'site_copyright_links_color',
		),
		'contrast-2' => array(
			'site_footer_content_color',
			'site_copyright_content_color',
		),
	);

	/**
	 * Brand-derived settings a variation clears when picked.
	 *
	 * A variation seeds the Theme Color and the surfaces only. These fields stay
	 * empty so they follow the Theme Color (links take the variation's accent by
	 * reference), and a Theme Color picked later recolours them too.
	 *
	 * @var string[]
	 */
	protected static array $variation_follow_settings = array(
		'site_links_color',
		'site_links_focus_hover_color',
		'site_buttons_background_color',
		'site_buttons_background_hover_color',
		'site_buttons_border_color',
		'site_buttons_border_hover_color',
		'menu_hover_color',
		'menu_active_color',
		'site_title_hover_color',
		'site_footer_links_hover_color',
		'site_copyright_links_hover_color',
	);

	/**
	 * Public accessor for the variation -> per-control colour defaults map.
	 * Consumed by Tokens\Component::purge_preset_equal_saves() to decide
	 * whether a saved colour is a real personalisation or just the preset's
	 * own value persisted by a customizer publish.
	 *
	 * @return array<string, array<string, string>> variation slug => { setting_id => hex }.
	 */
	public static function get_style_variation_defaults(): array {
		return self::collect_style_variation_defaults();
	}

	/**
	 * Build the variation -> per-control defaults map from the styles
	 * directory. Skips silently if the directory is missing or a file is
	 * unreadable - the customer just sees the theme's hard-coded default
	 * on the reset button instead of a variation-specific one.
	 *
	 * @return array<string, array<string, string>>
	 */
	protected static function collect_style_variation_defaults(): array {
		$style_dir = get_template_directory() . '/styles';
		if ( ! is_dir( $style_dir ) ) {
			return array();
		}

		$out   = array();
		$files = glob( $style_dir . '/*.json' );
		foreach ( $files ? $files : array() as $file ) {
			$slug = basename( $file, '.json' );
			$data = json_decode( (string) @file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPress.PHP.NoSilencedErrors.Discouraged -- Reads a bundled local theme style JSON file; a read failure is handled by the is_array() check below.
			if ( ! is_array( $data ) ) {
				continue;
			}
			$palette = $data['settings']['color']['palette'] ?? array();
			$by_slug = array();
			foreach ( (array) $palette as $entry ) {
				if ( isset( $entry['slug'], $entry['color'] ) ) {
					$by_slug[ $entry['slug'] ] = (string) $entry['color'];
				}
			}
			if ( array() === $by_slug ) {
				continue;
			}

			$defaults = array();
			foreach ( self::$variation_setting_targets as $palette_slug => $setting_ids ) {
				if ( ! isset( $by_slug[ $palette_slug ] ) ) {
					continue;
				}
				$colour = $by_slug[ $palette_slug ];
				foreach ( $setting_ids as $setting_id ) {
					$defaults[ $setting_id ] = $colour;
				}
			}

			if ( array() !== $defaults ) {
				$out[ $slug ] = $defaults + array_fill_keys( self::$variation_follow_settings, '' );
			}
		}
		return $out;
	}

	/**
	 * Changed font settings that hold a text color of their own, e.g. typography_option with typography_option[color],
	 * as they are once both are saved. WordPress previews and saves the two from separate copies of the old value, so
	 * the one that runs last would undo the other.
	 *
	 * @param \WP_Customize_Manager $manager Customizer manager.
	 * @return array<string, array<string, string>> Font setting ID => value.
	 */
	protected static function changed_fonts_with_color( $manager ): array {
		$out = array();
		foreach ( array_column( self::$fields, 'settings' ) as $id ) {
			$font  = str_ends_with( (string) $id, '[color]' ) ? $manager->get_setting( substr( $id, 0, -7 ) ) : null;
			$value = $font ? $font->post_value() : null;
			if ( ! is_array( $value ) ) {
				continue;
			}
			$color = $manager->get_setting( $id );
			$color = $color ? $color->post_value() : null;
			if ( null !== $color ) {
				$value['color'] = $color;
			}
			$out[ $font->id ] = $value;
		}
		return $out;
	}

	/**
	 * Show unpublished fonts and text colors together in the preview.
	 *
	 * @param \WP_Customize_Manager $manager Customizer manager.
	 */
	public static function preview_fonts_with_color( $manager ): void {
		foreach ( self::changed_fonts_with_color( $manager ) as $id => $value ) {
			add_filter( "theme_mod_{$id}", static fn() => $value, 20 );
		}
	}

	/**
	 * Keep both a font and its text color when they are published together.
	 *
	 * @param \WP_Customize_Manager $manager Customizer manager.
	 */
	public static function save_fonts_with_color( $manager ): void {
		foreach ( self::changed_fonts_with_color( $manager ) as $id => $value ) {
			set_theme_mod( $id, $value );
		}
	}

	/**
	 * Enqueue customizer-preview.js (live preview engine) and inject the
	 * output-rules payload so the JS can update inline CSS without a full refresh.
	 */
	public static function enqueue_preview(): void {
		$base = trailingslashit( self::get_config( 'assets_url' ) );
		wp_enqueue_script(
			self::get_config( 'config_id' ) . '-preview',
			$base . 'inc/Customizer_Framework/assets/customizer-preview.js',
			array( 'customize-preview', 'jquery' ),
			\BuddyX\Buddyx\buddyx()->get_asset_version( get_template_directory() . '/inc/Customizer_Framework/assets/customizer-preview.js' ),
			true
		);

		$payload = array();
		foreach ( self::$fields as $f ) {
			if ( empty( $f['output'] ) || empty( $f['settings'] ) ) {
				continue;
			}
			$type                      = $f['_type'] ?? '';
			$payload[ $f['settings'] ] = array(
				'_type' => $type,
				'rules' => array_map(
					static function ( $r ) {
						return array(
							'element'  => $r['element'] ?? '',
							'property' => $r['property'] ?? '',
							'units'    => $r['units'] ?? '',
							// Mirrors Output_Builder's 'exclude' so the live-preview
							// JS drops the same sub-keys (e.g. 'color') the PHP side
							// does - otherwise dragging a color picker with dark mode
							// on would flash the old, non-dark-aware literal color
							// until the next refresh.
							'exclude'  => array_values( (array) ( $r['exclude'] ?? array() ) ),
							// Single sub-value rules (e.g. line-height into --global-font-line-height).
							'choice'   => $r['choice'] ?? '',
						);
					},
					(array) $f['output']
				),
			);
		}
		wp_add_inline_script(
			self::get_config( 'config_id' ) . '-preview',
			'window.buddyxCustomizerOutputs = ' . wp_json_encode( $payload ) . ';',
			'before'
		);
	}

	/**
	 * Emit accumulated inline CSS into <head> based on each field's output rules.
	 */
	public static function output_inline_css(): void {
		require_once __DIR__ . '/Output_Builder.php';
		$css = Output_Builder::collect( self::$fields );
		if ( '' === $css ) {
			return;
		}
		// Defense in depth: the builder already cleans each value, but strip `<`
		// again on the assembled payload so no concatenation path can emit a tag
		// that closes the <style> element. Keep `>`: it is the CSS child
		// combinator, used in output selectors (ul#primary-menu>li).
		$css = str_replace( '<', '', $css );
		printf(
			"<style id=\"%s-css\">%s</style>\n",
			esc_attr( self::get_config( 'config_id' ) ),
			$css // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated CSS; `<` stripped above, esc_html would corrupt selectors.
		);
	}
}
