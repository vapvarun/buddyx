<?php
/**
 * BuddyX\Buddyx\Fonts\Component class
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx\Fonts;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

use WP_Error;
use BuddyX\Buddyx\Component_Interface;
use BuddyX\Buddyx\Templating_Component_Interface;

require_once __DIR__ . '/Google_Fonts_Catalog.php';
require_once __DIR__ . '/Custom_Fonts_Repository.php';

/**
 * Class for adding basic theme support, most of which is mandatory to be implemented by all themes.
 *
 * Exposes template tags:
 * * `buddyx()->get_version()`
 * * `buddyx()->get_asset_version( string $filepath )`
 */
class Component implements Component_Interface, Templating_Component_Interface {

	/**
	 * Associative array of Google Fonts collected from saved typography theme_mods, as $font_name => $font_variants pairs.
	 *
	 * Do not access this property directly, instead use the `get_google_fonts()` method.
	 *
	 * @var array|null
	 */
	protected $google_fonts;

	/**
	 * Typography setting IDs whose saved value may carry a font-family.
	 * Hardcoded because Customizer_Framework fields are only registered in
	 * the customizer context, not on front-end requests where we need to
	 * scan saved values.
	 *
	 * Keep in sync with the typography fields registered in
	 * inc/Customizer_Settings/Fields/Typography_Fields.php and Sub_Header_Fields.php.
	 *
	 * @var array<int, string>
	 */
	protected static $typography_settings = array(
		'site_title_typography_option',
		'site_tagline_typography_option',
		'site_sub_header_typography',
		'h1_typography_option',
		'h2_typography_option',
		'h3_typography_option',
		'h4_typography_option',
		'h5_typography_option',
		'h6_typography_option',
		'menu_typography_option',
		'sub_menu_typography_option',
		'typography_option',
	);

	/**
	 * Gets the unique identifier for the theme component.
	 *
	 * @return string Component slug.
	 */
	public function get_slug(): string {
		return 'fonts';
	}

	/**
	 * Adds the action and filter hooks to integrate with WordPress.
	 */
	public function initialize(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'action_enqueue_fonts' ) );
		add_action( 'customize_save_after', array( $this, 'queue_local_fonts_build' ), 20 );
		add_action( 'after_setup_theme', array( $this, 'action_add_editor_fonts' ) );
		add_action(
			'customize_preview_init',
			function () {
				$this->google_fonts = null; // Collected before the unpublished choices were known.
			}
		);
		add_action( 'init', array( $this, 'buddyx_register_fonts' ) );
		add_filter( 'wp_resource_hints', array( $this, 'filter_resource_hints' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'print_custom_fonts' ), 50 );
		add_filter( 'wp_preload_resources', array( $this, 'preload_body_font' ) );
		add_filter( 'wp_theme_json_data_user', array( $this, 'filter_saved_theme_fonts' ) );
	}

	/**
	 * Points saved theme fonts at the files this version ships.
	 *
	 * Saving fonts in the Site Editor stores a copy of the theme's font list
	 * with the site, and that copy wins over theme.json. When a theme update
	 * replaces a font file (Inter's four static weights became one variable
	 * file in 5.3.0), the saved copy keeps asking for the old files and every
	 * page logs 404s. For each saved theme font that names a file this theme no
	 * longer has, use the current theme.json faces for that font instead.
	 * Fonts the owner added (the "custom" list) are never touched, and nothing
	 * is written to the database.
	 *
	 * @param \WP_Theme_JSON_Data $theme_json Saved (user) global styles.
	 * @return \WP_Theme_JSON_Data
	 */
	public function filter_saved_theme_fonts( $theme_json ) {
		$data  = $theme_json->get_data();
		$saved = $data['settings']['typography']['fontFamilies']['theme'] ?? array();
		if ( empty( $saved ) || ! is_array( $saved ) ) {
			return $theme_json;
		}

		$current = array();
		$theme   = \WP_Theme_JSON_Resolver::get_theme_data()->get_data();
		foreach ( (array) ( $theme['settings']['typography']['fontFamilies'] ?? array() ) as $family ) {
			if ( ! empty( $family['slug'] ) ) {
				$current[ $family['slug'] ] = $family;
			}
		}

		$changed = false;
		foreach ( $saved as $i => $family ) {
			$slug = $family['slug'] ?? '';
			if ( '' === $slug || empty( $family['fontFace'] ) || ! isset( $current[ $slug ] ) || ! self::has_missing_theme_file( (array) $family['fontFace'] ) ) {
				continue;
			}
			$saved[ $i ]['fontFace'] = $current[ $slug ]['fontFace'] ?? array();
			$changed                 = true;
		}

		if ( ! $changed ) {
			return $theme_json;
		}
		$data['settings']['typography']['fontFamilies']['theme'] = $saved;
		return new \WP_Theme_JSON_Data( $data, 'custom' );
	}

	/**
	 * Whether any face names a theme file (file:./...) that is not on disk.
	 *
	 * @param array $faces fontFace entries.
	 */
	protected static function has_missing_theme_file( array $faces ): bool {
		foreach ( $faces as $face ) {
			foreach ( (array) ( $face['src'] ?? array() ) as $src ) {
				if ( is_string( $src ) && str_starts_with( $src, 'file:./' ) && ! file_exists( get_theme_file_path( substr( $src, 7 ) ) ) ) {
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * Gets template tags to expose as methods on the Template_Tags class instance, accessible through `buddyx()`.
	 *
	 * @return array Associative array of $method_name => $callback_info pairs. Each $callback_info must either be
	 *               a callable or an array with key 'callable'. This approach is used to reserve the possibility of
	 *               adding support for further arguments in the future.
	 */
	public function template_tags(): array {
		return array();
	}

	/**
	 * Gets the theme version.
	 *
	 * @return string Theme version number.
	 */
	public function get_version(): string {
		static $theme_version = null;

		if ( null === $theme_version ) {
			$theme_version = wp_get_theme( get_template() )->get( 'Version' );
		}

		return $theme_version;
	}

	/**
	 * Gets the version for a given asset.
	 *
	 * Returns filemtime when WP_DEBUG is true, otherwise the theme version.
	 *
	 * @param string $filepath Asset file path.
	 * @return string Asset version number.
	 */
	public function get_asset_version( string $filepath ): string {
		if ( WP_DEBUG ) {
			return (string) filemtime( $filepath );
		}

		return $this->get_version();
	}

	/**
	 * Registers font collections with WordPress if the wp_register_font_collection function exists.
	 */
	public function buddyx_register_fonts(): void {
		if ( function_exists( 'wp_register_font_collection' ) ) {
			wp_register_font_collection(
				'modern-stacks',
				array(
					'name'          => __( 'Modern Stacks', 'buddyx' ),
					'description'   => __( 'A collection of modern system fonts.', 'buddyx' ),
					'font_families' => array(
						array(
							'font_family_settings' => array(
								'fontFamily' => 'system-ui, sans-serif',
								'slug'       => 'system-ui',
								'name'       => __( 'System UI', 'buddyx' ),
							),
							'categories'           => array( 'sans-serif' ),
						),
						array(
							'font_family_settings' => array(
								'fontFamily' => "Charter, 'Bitstream Charter', 'Sitka Text', Cambria, serif",
								'slug'       => 'transitional',
								'name'       => __( 'Transitional', 'buddyx' ),
							),
							'categories'           => array( 'serif' ),
						),
						array(
							'font_family_settings' => array(
								'fontFamily' => "'Nimbus Mono PS', 'Courier New', monospace",
								'slug'       => 'monospace-slab-serif',
								'name'       => __( 'Monospace Slab Serif', 'buddyx' ),
							),
							'categories'           => array( 'monospace', 'serif' ),
						),
						array(
							'font_family_settings' => array(
								'fontFamily' => "'Segoe Print', 'Bradley Hand', Chilanka, TSCu_Comic, casual, cursive",
								'slug'       => 'handwritten',
								'name'       => __( 'Handwritten', 'buddyx' ),
							),
							'categories'           => array( 'handwriting' ),
						),
					),
					'categories'    => array(
						array(
							'name' => __( 'Handwriting', 'buddyx' ),
							'slug' => 'handwriting',
						),
						array(
							'name' => __( 'Monospace', 'buddyx' ),
							'slug' => 'monospace',
						),
						array(
							'name' => __( 'Sans Serif', 'buddyx' ),
							'slug' => 'sans-serif',
						),
						array(
							'name' => __( 'Serif', 'buddyx' ),
							'slug' => 'serif',
						),
					),
				)
			);

		}
	}

	/**
	 * After a Customizer save (which clears the local font copy), queue the build for the new selection.
	 *
	 * @since 5.3.2
	 */
	public function queue_local_fonts_build(): void {
		if ( buddyx_is_truthy( get_theme_mod( 'site_load_google_font_locally' ) ) ) {
			delete_transient( 'buddyx_webfont_retry' );
			buddyx_queue_local_webfont( $this->get_google_fonts_url() );
		}
	}

	/**
	 * Enqueues Google Fonts for the theme.
	 */
	public function action_enqueue_fonts(): void {
		// Enqueue Google Fonts.
		$google_fonts_url = $this->get_google_fonts_url();
		if ( ! empty( $google_fonts_url ) ) {
			// `buddyx_is_truthy()` covers pre-5.1.0 'on'/'off' string saves —
			// PHP's loose-truthiness on `'off'` would otherwise route requests
			// through the local-font branch even when disabled.
			if ( buddyx_is_truthy( get_theme_mod( 'site_load_google_font_locally' ) ) && ! is_customize_preview() && ! is_admin() ) {
				$local_url = buddyx_local_webfont_url( $google_fonts_url );
				if ( '' === $local_url ) {
					// Not built yet: system fonts for now, and nothing is requested from Google.
					buddyx_queue_local_webfont( $google_fonts_url );
					return;
				}
				if ( buddyx_is_truthy( get_theme_mod( 'site_preload_local_font' ) ) ) {
					buddyx_load_preload_local_fonts( $google_fonts_url );
				}
				wp_enqueue_style( 'buddyx-fonts', $local_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Font CSS URL; a ver arg would only split the browser cache.
			} else {
				wp_enqueue_style( 'buddyx-fonts', $google_fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL; a ver arg is meaningless for the remote stylesheet.
			}
		}
	}

	/**
	 * Enqueues the Google Fonts for the WordPress editor.
	 *
	 * Retrieves the URL for the Google Fonts and, if it is not empty,
	 * adds the editor styles to the WordPress editor.
	 */
	public function action_add_editor_fonts(): void {
		// Enqueue Google Fonts.
		$google_fonts_url = $this->get_google_fonts_url();
		if ( '' !== $google_fonts_url && '0' !== $google_fonts_url ) {
			add_editor_style( $this->get_google_fonts_url() );
		}
	}

	/**
	 * Adds preconnect resource hint for Google Fonts.
	 *
	 * @param array  $urls          URLs to print for resource hints.
	 * @param string $relation_type The relation type the URLs are printed.
	 * @return array URLs to print for resource hints.
	 */
	public function filter_resource_hints( array $urls, string $relation_type ): array {
		// Only when the font CSS really comes from Google: with "load locally"
		// on, the handle points at a file in uploads and nothing is fetched
		// from fonts.gstatic.com, so a preconnect would still contact Google.
		$fonts = wp_styles()->query( 'buddyx-fonts', 'registered' );
		if ( 'preconnect' === $relation_type && wp_style_is( 'buddyx-fonts', 'queue' ) && $fonts && str_contains( (string) $fonts->src, 'fonts.googleapis.com' ) ) {
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}

		return $urls;
	}

	/**
	 * Returns the Google Fonts in use, collected from saved typography theme_mods.
	 *
	 * Value-driven: whatever font-family a site has saved in its typography
	 * settings is loaded — whether or not it is in the bundled catalog — so
	 * selections made under the old Kirki picker keep rendering. Self-hosted
	 * theme fonts (Inter, Newsreader, System UI) and bare CSS generics are
	 * skipped; they need no Google request.
	 *
	 * @return array Associative array of $font_name => $font_variants pairs.
	 */
	protected function get_google_fonts(): array {
		if ( is_array( $this->google_fonts ) ) {
			return $this->google_fonts;
		}

		$collected = array();
		foreach ( self::$typography_settings as $setting_id ) {
			$value = get_theme_mod( $setting_id );
			if ( ! is_array( $value ) || empty( $value['font-family'] ) ) {
				continue;
			}
			$family = self::google_family( (string) $value['font-family'] );
			if ( '' === $family ) {
				continue;
			}
			$variant = '';
			if ( ! empty( $value['variant'] ) ) {
				$variant = (string) $value['variant'];
			} elseif ( ! empty( $value['font-weight'] ) ) {
				$variant = (string) $value['font-weight'];
			}
			if ( ! isset( $collected[ $family ] ) ) {
				$collected[ $family ] = array();
			}
			if ( '' !== $variant && ! in_array( $variant, $collected[ $family ], true ) ) {
				$collected[ $family ][] = $variant;
			}
		}

		/**
		 * Filters the Google Fonts BuddyX loads.
		 *
		 * @param array $collected Associative array of $font_name => $font_variants pairs.
		 */
		$this->google_fonts = (array) apply_filters( 'buddyx_google_fonts', $collected );

		return $this->google_fonts;
	}

	/**
	 * The Google family a saved font-family value asks for, or '' when Google
	 * must not be asked: self-hosted theme fonts, fonts uploaded through the
	 * Font Library, system and web-safe fonts, CSS generics, and any value that
	 * is not a plain family name (letters, digits, spaces, hyphens).
	 *
	 * @param string $stack Saved CSS font-family value, e.g. `"DM Sans", sans-serif`.
	 * @return string Google family name, or ''.
	 */
	protected static function google_family( string $stack ): string {
		$family = trim( trim( explode( ',', $stack )[0] ), '"\' ' );
		if ( ! preg_match( '/^[A-Za-z0-9][A-Za-z0-9 -]*$/', $family ) ) {
			return '';
		}
		$not_google = array( 'inter', 'newsreader', 'system', 'system-ui', 'sans-serif', 'serif', 'monospace', 'cursive', 'fantasy', 'ui-sans-serif', 'ui-serif', 'ui-monospace', 'arial', 'helvetica', 'helvetica neue', 'georgia', 'times', 'times new roman', 'verdana', 'tahoma', 'trebuchet ms', 'courier', 'courier new', 'palatino', 'garamond', 'impact', 'segoe ui' );
		$key        = strtolower( $family );
		if ( in_array( $key, $not_google, true ) || isset( self::custom_font_names()[ $key ] ) ) {
			return '';
		}
		return $family;
	}

	/**
	 * Returns the Google Fonts URL to use for enqueuing Google Fonts CSS.
	 *
	 * Uses `latin` subset by default. To use other subsets, add a `subset` key to $query_args and the desired value.
	 *
	 * @return string Google Fonts URL, or empty string if no Google Fonts should be used.
	 */
	protected function get_google_fonts_url(): string {
		$google_fonts = $this->get_google_fonts();

		if ( array() === $google_fonts ) {
			return '';
		}

		$font_families = array();

		foreach ( $google_fonts as $font_name => $font_variants ) {
			if ( ! empty( $font_variants ) ) {
				if ( ! is_array( $font_variants ) ) {
					$font_variants = explode( ',', str_replace( ' ', '', $font_variants ) );
				}

				$font_families[] = $font_name . ':' . implode( ',', $font_variants );
				continue;
			}

			$font_families[] = $font_name;
		}

		$query_args = array(
			'family'  => implode( '|', $font_families ),
			'display' => 'swap',
		);

		return add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
	}

	/**
	 * Map of lowercased custom-font family names (uploaded via WordPress's
	 * Font Library, Appearance → Fonts → Upload) → the canonical family
	 * name. Lets get_google_fonts() skip requesting a family from Google
	 * that a site owner has actually self-hosted, and lets
	 * get_custom_fonts_in_use() resolve a saved theme_mod value back to the
	 * exact name Custom_Fonts_Repository::get_faces() expects.
	 *
	 * @return array<string, string>
	 */
	protected static function custom_font_names(): array {
		static $cache = null;
		if ( null !== $cache ) {
			return $cache;
		}
		$cache = array();
		if ( ! class_exists( '\\BuddyX\\Buddyx\\Fonts\\Custom_Fonts_Repository' ) ) {
			return $cache;
		}
		foreach ( array_keys( Custom_Fonts_Repository::get_families() ) as $name ) {
			$cache[ strtolower( $name ) ] = $name;
		}
		return $cache;
	}

	/**
	 * Scan the same typography theme_mods as get_google_fonts(), but collect
	 * only families that were uploaded via WordPress's Font Library, each
	 * resolved to its @font-face definitions via Custom_Fonts_Repository.
	 *
	 * Returns [] when no custom family is selected — the common case for
	 * every existing site — so print_custom_fonts() has nothing to print.
	 *
	 * @return array<string, array<int, array<string, mixed>>>
	 */
	protected function get_custom_fonts_in_use(): array {
		if ( ! class_exists( '\\BuddyX\\Buddyx\\Fonts\\Custom_Fonts_Repository' ) ) {
			return array();
		}

		$custom_names = self::custom_font_names();
		if ( empty( $custom_names ) ) {
			return array();
		}

		$in_use = array();
		foreach ( self::$typography_settings as $setting_id ) {
			$value = get_theme_mod( $setting_id );
			if ( ! is_array( $value ) || empty( $value['font-family'] ) ) {
				continue;
			}
			$family = trim( (string) $value['font-family'] );
			$key    = strtolower( $family );
			if ( ! isset( $custom_names[ $key ] ) || isset( $in_use[ $custom_names[ $key ] ] ) ) {
				continue;
			}
			$in_use[ $custom_names[ $key ] ] = Custom_Fonts_Repository::get_faces( $custom_names[ $key ] );
		}

		return $in_use;
	}

	/**
	 * Print `@font-face` rules for every Font-Library-uploaded family
	 * currently selected in a typography theme_mod. Delegates the actual
	 * CSS generation to WordPress core's wp_print_font_faces() (the same
	 * function core hooks on `wp_head` for theme.json/style-variation
	 * fonts — core's own hook passes no args, so it's a no-op for us; we
	 * call it ourselves with the families actually in use).
	 *
	 * No-ops (zero queries beyond the cached name lookup, zero output) for
	 * every site that hasn't uploaded a custom font — which is every
	 * existing site today. Guarded with function_exists() since
	 * wp_print_font_faces() only exists on WP 6.5+.
	 */
	public function print_custom_fonts(): void {
		if ( ! function_exists( 'wp_print_font_faces' ) ) {
			return;
		}
		$fonts = $this->get_custom_fonts_in_use();
		if ( empty( $fonts ) ) {
			return;
		}
		wp_print_font_faces( $fonts );
	}

	/**
	 * Preloads the self-hosted Inter file when body text is set in Inter (the
	 * theme default), so the first paint does not wait for the stylesheet to
	 * discover the font. The Customizer body font wins over the active style.
	 *
	 * @param array $resources Resources to preload, from wp_preload_resources.
	 * @return array
	 */
	public function preload_body_font( array $resources ): array {
		$body   = get_theme_mod( 'typography_option' );
		$global = wp_get_global_styles( array( 'typography', 'fontFamily' ) ); // Returns all styles when the path is unset.
		$family = is_array( $body ) && ! empty( $body['font-family'] )
			? (string) $body['font-family']
			: ( is_string( $global ) ? $global : '' );
		if ( '' !== $family && ! preg_match( '/^\W*inter\b|font-family[-|]{1,2}inter\b/i', $family ) ) {
			return $resources;
		}
		$resources[] = array(
			'href'        => get_theme_file_uri( 'assets/fonts/inter/Inter-Variable.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
		return $resources;
	}

	/**
	 * Downloads Google Fonts found in the `get_google_fonts()` method.
	 *
	 * @param string $font_dir Relative directory within the active theme to store font files. Default 'assets/fonts'.
	 * @param string $css_dir Relative directory within the active theme to store the CSS file. Default 'assets/css/src'.
	 * @return string|\WP_Error URL of the saved CSS file on success, or WP_Error on failure.
	 */
	public function download_all_google_fonts( string $font_dir = 'assets/fonts', string $css_dir = 'assets/css/src' ) {
		// Get the list of Google Fonts.
		$google_fonts = $this->get_google_fonts();

		// Prepare an array for fonts to download.
		$fonts_to_download = array();

		foreach ( array_keys( $google_fonts ) as $font_name ) {
			// Skip if font already exists locally.
			if ( $this->get_local_font_path( $font_name ) ) {
				continue;
			}

			// Add font with all variants (just include full range for simplicity).
			$fonts_to_download[ $font_name ] = array( 'ital,wght@0,100..900' );
		}

		// Download and save all fonts locally in one go.
		if ( array() !== $fonts_to_download ) {
			return $this->download_google_fonts_to_local( $fonts_to_download, $font_dir, $css_dir );
		}

		return new \WP_Error( 'no_fonts_to_download', 'No Google Fonts were found to download.' );
	}

	/**
	 * Downloads Google Fonts and saves them locally in the specified directory.
	 *
	 * This function fetches Google Fonts CSS, extracts font file URLs, downloads
	 * font files, updates the CSS to use local URLs, and saves both the font files
	 * and the modified CSS file into the active theme's directory.
	 *
	 * @param array  $fonts An array where keys are font family names and values
	 *                          are arrays of font variants to be downloaded. If no
	 *                          valid fonts are provided, an error is returned.
	 * @param string $font_dir The relative directory path within the theme where
	 *                         font files will be stored (default is 'assets/fonts').
	 * @param string $css_dir The relative directory path within the theme where
	 *                        the CSS file will be stored (default is 'assets/css/src').
	 *
	 * @return string|\WP_Error The URL of the locally saved CSS file or a WP_Error
	 *                          object if the process fails.
	 */
	public function download_google_fonts_to_local( $fonts = array(), $font_dir = 'assets/fonts', $css_dir = 'assets/css/src' ): WP_Error|string {
		// Base URL for Google Fonts.
		$google_fonts_base_url = 'https://fonts.googleapis.com/css2?';
		$query_fonts           = array();

		// Loop through each font to build the query with a fixed variant range.
		foreach ( $fonts as $font_family => $font_variants ) {
			// Simply include the full range of italic and weight variants for each font family.
			$query_fonts[] = 'family=' . str_replace( ' ', '+', $font_family ) . ':ital,wght@0,100..900';
		}

		// If no fonts were added, return an error.
		if ( array() === $query_fonts ) {
			return new \WP_Error( 'invalid_fonts', 'No valid fonts were provided.' );
		}

		// Build the full Google Fonts URL.
		$google_fonts_url = $google_fonts_base_url . implode( '&', $query_fonts ) . '&display=swap';

		// Fetch the Google Fonts CSS.
		$response = wp_remote_get(
			$google_fonts_url,
			array(
				'headers' => array(
					// Use a modern User-Agent to ensure `.woff2` is returned.
					'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.5906.69 Safari/537.36',
				),
			)
		);

		// Check for request errors.
		if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
			return new \WP_Error( 'font_download_failed', 'Could not fetch Google Fonts CSS.' );
		}

		$css_content = wp_remote_retrieve_body( $response );

		// Extract font file URLs from CSS.
		preg_match_all(
			'/@font-face\s*\{[^}]*font-family\s*:\s*[\'"]?([^\'";}\n]+)[\'"]?[^}]*url\s*\(\s*[\'"]?(https:\/\/fonts\.gstatic\.com\/[^)"\']+\.woff2)[\'"]?\s*\)/i',
			$css_content,
			$matches,
			PREG_SET_ORDER
		);

		// Initialize an empty array to store fonts and their respective URLs.
		$fonts_with_urls = array();

		if ( empty( $matches ) ) {
			return new \WP_Error( 'font_parse_failed', 'No font files found in CSS.' );
		}

		// Loop through matches and structure the array.
		foreach ( $matches as $match ) {
			$font_name = trim( $match[1] ); // Extract `font-family` name.
			$font_url  = $match[2];       // Extract the `.woff2` file URL.

			// Group URLs by font-family.
			if ( ! isset( $fonts_with_urls[ $font_name ] ) ) {
				$fonts_with_urls[ $font_name ] = array();
			}
			$fonts_with_urls[ $font_name ][] = $font_url;
		}

		$theme_dir     = get_stylesheet_directory(); // Gets the current theme directory.
		$font_dir_path = trailingslashit( $theme_dir ) . $font_dir;
		if ( ! file_exists( $font_dir_path ) ) {
			wp_mkdir_p( $font_dir_path );
		}

		foreach ( $fonts_with_urls as $font_name => $font_urls ) {
			foreach ( $font_urls as $font_url ) {
				// Extract font file name and font name.
				$font_file_name = basename( $font_url );
				preg_match( '/family=([^&]+)/', $font_url, $font_name_match );
				$font_name_clean = sanitize_title_with_dashes( $font_name ); // Make it filesystem-safe.

				// Create font-specific folder.
				$font_family_dir = trailingslashit( $font_dir_path ) . $font_name_clean;
				if ( ! file_exists( $font_family_dir ) ) {
					wp_mkdir_p( $font_family_dir );
				}

				// Save font file to the directory.
				$local_font_path = trailingslashit( $font_family_dir ) . $font_file_name;

				if ( ! file_exists( $local_font_path ) ) {
					$font_response = wp_remote_get( $font_url );

					if ( is_wp_error( $font_response ) || wp_remote_retrieve_response_code( $font_response ) !== 200 ) {
						continue; // Skip if the font file couldn't be downloaded.
					}

					// Initialize WP_Filesystem.
					global $wp_filesystem;
					if ( ! $wp_filesystem ) {
						require_once ABSPATH . '/wp-admin/includes/file.php';
						WP_Filesystem();
					}
					$wp_filesystem->put_contents( $local_font_path, wp_remote_retrieve_body( $font_response ), FS_CHMOD_FILE );
				}

				// Calculate the relative path from CSS directory to font directory.
				$css_to_font_relative_path = $this->get_relative_path( $css_dir, $font_dir );

				// Build the relative path to the font file.
				$relative_font_path = trailingslashit( $css_to_font_relative_path ) .
					trailingslashit( $font_name_clean ) .
					$font_file_name;

				// Update the CSS content to point to the relative font path.
				$css_content = str_replace( $font_url, $relative_font_path, $css_content );
			}
		}

		// Save the CSS file in the specified CSS directory.
		$css_file_name = 'google-fonts.css';

		// Ensure the CSS directory exists.
		$css_dir_path = trailingslashit( $theme_dir ) . $css_dir;
		if ( ! file_exists( $css_dir_path ) ) {
			wp_mkdir_p( $css_dir_path );
		}

		$local_css_path = trailingslashit( $css_dir_path ) . $css_file_name;
		// Initialize WP_Filesystem if not already initialized.
		global $wp_filesystem;
		if ( ! $wp_filesystem ) {
			require_once ABSPATH . '/wp-admin/includes/file.php';
			WP_Filesystem();
		}
		$wp_filesystem->put_contents( $local_css_path, $css_content, FS_CHMOD_FILE );

		return trailingslashit( get_stylesheet_directory_uri() ) . $css_dir . '/' . $css_file_name;
	}

	/**
	 * Checks if the requested font is available locally.
	 *
	 * @param string $font_name The name of the font, e.g., 'Roboto'.
	 * @param string $variants Font weights or styles, e.g., '400;700'.
	 * @return string|false Path to the local font CSS, or false if not available.
	 */
	protected function get_local_font_path( string $font_name, string $variants = '400;700' ) {
		// Directory where fonts are stored.
		$upload_dir = wp_upload_dir();
		$font_dir   = trailingslashit( $upload_dir['basedir'] ) . 'fonts';

		// Check if the font CSS exists locally.
		$css_file_name  = strtolower( str_replace( ' ', '-', $font_name ) ) . '.css';
		$local_css_path = trailingslashit( $font_dir ) . $css_file_name;

		return file_exists( $local_css_path ) ? trailingslashit( $upload_dir['baseurl'] ) . 'fonts/' . $css_file_name : false;
	}

	/**
	 * Calculates the relative path from one directory to another.
	 *
	 * @param string $from Source directory path (relative to theme root).
	 * @param string $to Target directory path (relative to theme root).
	 * @return string The relative path from $from to $to.
	 */
	protected function get_relative_path( string $from, string $to ): string {
		// Convert paths to arrays.
		$from_parts = explode( '/', trim( $from, '/' ) );
		$to_parts   = explode( '/', trim( $to, '/' ) );

		// Find common path.
		$common_length = 0;
		$max           = min( count( $from_parts ), count( $to_parts ) );

		for ( $i = 0; $i < $max; $i++ ) {
			if ( $from_parts[ $i ] === $to_parts[ $i ] ) {
				++$common_length;
			} else {
				break;
			}
		}

		// Calculate number of directories to go up from source.
		$up_levels = count( $from_parts ) - $common_length;

		// Build the relative path.
		$relative_path = str_repeat( '../', $up_levels );

		// Add the path down to the target.
		if ( $common_length < count( $to_parts ) ) {
			$relative_path .= implode( '/', array_slice( $to_parts, $common_length ) );
		}

		return $relative_path;
	}
}
