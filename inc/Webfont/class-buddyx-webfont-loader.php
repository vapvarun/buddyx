<?php
/**
 * Download webfonts locally.
 *
 * @package WPTT/webfont-loader
 * @license https://opensource.org/licenses/MIT
 *
 * @since 4.3.9
 */

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

/**
 * Download webfonts locally.
 */
class Buddyx_WebFont_Loader {

	/**
	 * The font-format.
	 *
	 * Use "woff" or "woff2".
	 * This will change the user-agent user to make the request.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $font_format = 'woff2';

	/**
	 * The remote URL.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $remote_url;

	/**
	 * Base path.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $base_path;

	/**
	 * Base URL.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $base_url;

	/**
	 * Subfolder name.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $subfolder_name;

	/**
	 * The fonts folder.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $fonts_folder;

	/**
	 * The local stylesheet's path.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $local_stylesheet_path;

	/**
	 * The local stylesheet's URL.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $local_stylesheet_url;

	/**
	 * The remote CSS.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $remote_styles;

	/**
	 * The final CSS.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @var string
	 */
	protected $css;

	/**
	 * Cleanup routine frequency.
	 */
	const CLEANUP_FREQUENCY = 'weekly';

	/**
	 * Constructor.
	 *
	 * Get a new instance of the object for a new URL.
	 *
	 * @access public
	 * @since 4.3.9
	 * @param string $url The remote URL.
	 */
	public function __construct( $url = '' ) {
		$this->remote_url = $url;

		// Add a cleanup routine.
		$this->schedule_cleanup();
	}

	/**
	 * Get the local URL which contains the styles.
	 *
	 * Fallback to the remote URL if we were unable to write the file locally.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_url() {

		// Check if the local stylesheet exists.
		if ( $this->local_file_exists() ) {

			// Attempt to update the stylesheet. Return the local URL on success.
			if ( $this->write_stylesheet() ) {
				return $this->get_local_stylesheet_url();
			}
		}

		$google_font_url = file_exists( $this->get_local_stylesheet_path() ) ? $this->get_local_stylesheet_url() : $this->remote_url;

		// Caching is owned by buddyx_get_webfont_url(), which stores the
		// resolved URL keyed to the current font selection so a typography
		// change invalidates it. Writing an unkeyed option here is what made
		// the front end keep serving a stale local stylesheet after the fonts
		// changed.
		return $google_font_url;
	}

	/**
	 * Get the local stylesheet URL.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_local_stylesheet_url() {
		if ( ! $this->local_stylesheet_url ) {
			$this->local_stylesheet_url = str_replace(
				$this->get_base_path(),
				$this->get_base_url(),
				$this->get_local_stylesheet_path()
			);
		}
		return $this->local_stylesheet_url;
	}

	/**
	 * Get styles with fonts downloaded locally.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_styles() {

		// If we already have the local file, return its contents.
		$local_stylesheet_contents = $this->get_local_stylesheet_contents();
		if ( $local_stylesheet_contents ) {
			return $local_stylesheet_contents;
		}

		// Get the remote URL contents. Nothing to write when the fetch failed.
		$this->remote_styles = $this->get_remote_url_contents();
		if ( '' === trim( (string) $this->remote_styles ) ) {
			return '';
		}

		// Get an array of locally-hosted files.
		$files = $this->get_local_files_from_css();

		// Convert paths to URLs.
		foreach ( $files as $remote => $local ) {
			$files[ $remote ] = str_replace(
				$this->get_base_path(),
				$this->get_base_url(),
				$local
			);
		}

		$this->css = str_replace(
			array_keys( $files ),
			array_values( $files ),
			$this->remote_styles
		);

		$this->write_stylesheet();

		return $this->css;
	}

	/**
	 * Get local stylesheet contents.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string|false Returns the remote URL contents.
	 */
	public function get_local_stylesheet_contents() {
		// Read only: get_styles() builds the file when it is missing. Read as text, never include()d as PHP.
		$local_path = $this->get_local_stylesheet_path();
		if ( ! file_exists( $local_path ) ) {
			return false;
		}
		return $this->get_filesystem()->get_contents( $local_path );
	}

	/**
	 * Get remote file contents.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string Returns the remote URL contents.
	 */
	public function get_remote_url_contents() {

		/**
		 * The user-agent we want to use.
		 *
		 * The default user-agent is the only one compatible with woff (not woff2)
		 * which also supports unicode ranges.
		 */
		$user_agent = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_10_5) AppleWebKit/603.3.8 (KHTML, like Gecko) Version/10.1.2 Safari/603.3.8';

		// Switch to a user-agent supporting woff2 if we don't need to support IE.
		if ( 'woff2' === $this->font_format ) {
			$user_agent = 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:73.0) Gecko/20100101 Firefox/73.0';
		}

		// Get the response.
		$response = wp_remote_get( $this->remote_url, array( 'user-agent' => $user_agent ) );

		// Early exit if there was an error.
		if ( is_wp_error( $response ) ) {
			return '';
		}

		// Get the CSS from our response.
		$contents = wp_remote_retrieve_body( $response );

		return $contents;
	}

	/**
	 * Option key holding the registry of downloaded font files.
	 */
	const DOWNLOADED_FILES_OPTION = 'buddyx_downloaded_font_files';

	/**
	 * Download files mentioned in our CSS locally.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return array Returns an array of remote URLs and their local counterparts.
	 */
	public function get_local_files_from_css() {
		$font_files = $this->get_remote_files_from_css();
		$stored     = get_site_option( self::DOWNLOADED_FILES_OPTION, array() );
		$change     = false; // If in the end this is true, we need to update the cache option.

		if ( ! defined( 'FS_CHMOD_DIR' ) ) {
			define( 'FS_CHMOD_DIR', ( 0755 & ~ umask() ) );
		}

		// If the fonts folder don't exist, create it.
		if ( ! file_exists( $this->get_fonts_folder() ) ) {
			$this->get_filesystem()->mkdir( $this->get_fonts_folder(), FS_CHMOD_DIR );
		}

		foreach ( $font_files as $font_family => $files ) {

			// The folder path for this font-family.
			$folder_path = $this->get_fonts_folder() . '/' . $font_family;

			// If the folder doesn't exist, create it.
			if ( ! file_exists( $folder_path ) ) {
				$this->get_filesystem()->mkdir( $folder_path, FS_CHMOD_DIR );
			}

			foreach ( $files as $url ) {

				// Get the filename.
				$filename  = basename( wp_parse_url( $url, PHP_URL_PATH ) );
				$font_path = $folder_path . '/' . $filename;

				// Check if the file already exists.
				if ( file_exists( $font_path ) ) {

					// Skip if already cached.
					if ( isset( $stored[ $url ] ) ) {
						continue;
					}

					// Add file to the cache and change the $changed var to indicate we need to update the option.
					$stored[ $url ] = $font_path;
					$change         = true;

					// Since the file exists we don't need to proceed with downloading it.
					continue;
				}

				/**
				 * If we got this far, we need to download the file.
				 */
				// require file.php if the download_url function doesn't exist.
				if ( ! function_exists( 'download_url' ) ) {
					require_once wp_normalize_path( ABSPATH . '/wp-admin/includes/file.php' ); // PHPCS:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
				}

				// Download file to temporary location.
				$tmp_path = download_url( $url );

				// Make sure there were no errors.
				if ( is_wp_error( $tmp_path ) ) {
					continue;
				}

				// Move temp file to final destination.
				$success = $this->get_filesystem()->move( $tmp_path, $font_path, true );
				if ( $success ) {
					$stored[ $url ] = $font_path;
					$change         = true;
				}
			}
		}

		// If there were changes, update the option.
		if ( $change ) {

			// Cleanup the option and then save it.
			foreach ( $stored as $url => $path ) {
				if ( ! file_exists( $path ) ) {
					unset( $stored[ $url ] );
				}
			}

			update_site_option( self::DOWNLOADED_FILES_OPTION, $stored );
		}

		return $stored;
	}

	/**
	 * Get the font files and preload them.
	 *
	 * @access public
	 */
	public function preload_local_fonts() {
		// Make sure variables are set.
		// Get the remote URL contents.
		$styles = $this->get_styles();

		// Get an array of locally-hosted files.
		$local_font = array();
		$font_files = $this->get_remote_files_from_css( $styles );

		foreach ( $font_files as $font_family => $files ) {
			if ( is_array( $files ) ) {
				$local_font[] = end( $files );
			}
		}

		// Cache the preload list keyed to the current font selection so it is
		// invalidated when the typography URL changes (see
		// buddyx_load_preload_local_fonts()).
		update_site_option(
			'buddyx_local_font_files',
			array(
				'key'   => md5( (string) $this->remote_url . $this->font_format ),
				'files' => $local_font,
			)
		);

		foreach ( $local_font as $key => $local_font ) {
			if ( $local_font ) {
				echo '<link rel="preload" href="' . esc_url( $local_font ) . '" as="font" type="font/' . esc_attr( $this->font_format ) . '" crossorigin>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every value in the tag is escaped.
			}
		}
	}

	/**
	 * Get font files from the CSS.
	 *
	 * @access public
	 * @since 4.3.9
	 * @param string $remote_styles Remote stylesheet data.
	 *
	 * @return array Returns an array of font-families and the font-files used.
	 */
	public function get_remote_files_from_css( $remote_styles = '' ) {

		if ( '' === $remote_styles ) {
			$remote_styles = $this->remote_styles;
		}

		$font_faces = explode( '@font-face', $remote_styles );

		$result = array();

		// Loop all our font-face declarations.
		foreach ( $font_faces as $font_face ) {

			// Make sure we only process styles inside this declaration.
			$style = explode( '}', $font_face );
			$style = isset( $style[0] ) ? $style[0] : '';

			// Sanity check.
			if ( false === strpos( $style, 'font-family' ) ) {
				continue;
			}

			// Get an array of our font-families.
			preg_match_all( '/font-family.*?\;/', $style, $matched_font_families );

			// Get an array of our font-files.
			preg_match_all( '/url\(.*?\)/i', $style, $matched_font_files );

			// Get the font-family name.
			$font_family = 'unknown';
			if ( isset( $matched_font_families[0] ) && isset( $matched_font_families[0][0] ) ) {
				$font_family = rtrim( ltrim( $matched_font_families[0][0], 'font-family:' ), ';' );
				$font_family = trim( str_replace( array( "'", ';' ), '', $font_family ) );
				$font_family = sanitize_key( strtolower( str_replace( ' ', '-', $font_family ) ) );
			}

			// Make sure the font-family is set in our array.
			if ( ! isset( $result[ $font_family ] ) ) {
				$result[ $font_family ] = array();
			}

			// Get files for this font-family and add them to the array.
			foreach ( $matched_font_files as $match ) {

				// Sanity check.
				if ( ! isset( $match[0] ) ) {
					continue;
				}

				// Add the file URL.
				$result[ $font_family ][] = rtrim( ltrim( $match[0], 'url(' ), ')' );
			}

			// Make sure we have unique items.
			// We're using array_flip here instead of array_unique for improved performance.
			$result[ $font_family ] = array_flip( array_flip( $result[ $font_family ] ) );
		}

		return $result;
	}

	/**
	 * Write the CSS to the filesystem.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @return string|false Returns the absolute path of the file on success, or false on fail.
	 */
	protected function write_stylesheet() {
		$file_path  = $this->get_local_stylesheet_path();
		$filesystem = $this->get_filesystem();

		if ( ! defined( 'FS_CHMOD_DIR' ) ) {
			define( 'FS_CHMOD_DIR', ( 0755 & ~ umask() ) );
		}

		// If the folder doesn't exist, create it.
		if ( ! file_exists( $this->get_fonts_folder() ) ) {
			$this->get_filesystem()->mkdir( $this->get_fonts_folder(), FS_CHMOD_DIR );
		}

		// Get the CSS first: get_styles() writes the file itself once it has CSS, and returns
		// nothing when the fetch failed, so no empty file is left and the two never loop.
		if ( ! $this->css ) {
			$this->get_styles();
		}
		if ( '' === (string) $this->css ) {
			return false;
		}

		// Put the contents in the file. Return false if that fails.
		if ( ! $filesystem->put_contents( $file_path, $this->css ) ) {
			return false;
		}

		return $file_path;
	}

	/**
	 * Get the stylesheet path.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_local_stylesheet_path() {
		if ( ! $this->local_stylesheet_path ) {
			$this->local_stylesheet_path = $this->get_fonts_folder() . '/' . $this->get_local_stylesheet_filename() . '.css';
		}
		return $this->local_stylesheet_path;
	}

	/**
	 * Get the local stylesheet filename.
	 *
	 * This is a hash, generated from the site-URL, the wp-content path and the URL.
	 * This way we can avoid issues with sites changing their URL, or the wp-content path etc.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_local_stylesheet_filename() {
		// Key the filename to the requested font URL (plus site URL + content
		// path, per this method's original design) so a change in the
		// typography selection produces a different file that regenerates on
		// the next front-end request. A constant name froze the local
		// stylesheet to whatever fonts were first cached: the new selection
		// rendered in the customizer preview (always remote) but never reached
		// the front end. See buddyx_get_webfont_url().
		$hash = substr( md5( (string) $this->remote_url . get_site_url() . WP_CONTENT_DIR ), 0, 12 );
		/**
		 * Filters the filename used when caching Google Fonts locally.
		 *
		 * @param string $name       File name.
		 * @param string $remote_url Remote stylesheet URL.
		 */
		return apply_filters( 'buddyx_local_font_file_name', 'buddyx-local-fonts-' . $hash, $this->remote_url );
	}

	/**
	 * Set the font-format to be used.
	 *
	 * @access public
	 * @since 4.3.9
	 * @param string $format The format to be used. Use "woff" or "woff2".
	 * @return void
	 */
	public function set_font_format( $format = 'woff2' ) {
		/**
		 * Filters the font format for locally cached fonts (default woff2).
		 *
		 * @param string $format Format.
		 */
		$this->font_format = apply_filters( 'buddyx_local_google_fonts_format', $format );
	}

	/**
	 * Check if the local stylesheet exists.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return bool
	 */
	public function local_file_exists() {
		return ( ! file_exists( $this->get_local_stylesheet_path() ) );
	}

	/**
	 * Get the base path.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_base_path() {
		if ( ! $this->base_path ) {
			/**
			 * Filters the filesystem path for cached local fonts.
			 *
			 * @param string $base_path Base path.
			 */
			$this->base_path = apply_filters( 'buddyx_local_fonts_base_path', $this->get_filesystem()->wp_content_dir() . '/uploads/' );
		}
		return $this->base_path;
	}

	/**
	 * Get the base URL.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_base_url() {
		if ( ! $this->base_url ) {
			/**
			 * Filters the URL for cached local fonts.
			 *
			 * @param string $url Url.
			 */
			$this->base_url = apply_filters( 'buddyx_local_fonts_base_url', content_url() . '/uploads' );
		}
		return $this->base_url;
	}

	/**
	 * Get the subfolder name.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return string
	 */
	public function get_subfolder_name() {
		if ( ! $this->subfolder_name ) {
			/**
			 * Filters the directory name (under wp-content/uploads/) for cached fonts.
			 *
			 * @param string $name Name.
			 */
			$this->subfolder_name = apply_filters( 'buddyx_local_fonts_directory_name', 'buddyx-local-fonts' );
		}
		return $this->subfolder_name;
	}

	/**
	 * Get the folder for fonts.
	 *
	 * @access public
	 * @return string
	 */
	public function get_fonts_folder() {
		if ( ! $this->fonts_folder ) {
			$this->fonts_folder = $this->get_base_path();
			if ( $this->get_subfolder_name() ) {
				$this->fonts_folder .= '/' . $this->get_subfolder_name();
			}
		}
		return $this->fonts_folder;
	}

	/**
	 * Schedule a cleanup.
	 *
	 * Deletes the fonts files on a regular basis.
	 * This way font files will get updated regularly,
	 * and we avoid edge cases where unused files remain in the server.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return void
	 */
	public function schedule_cleanup() {
		if ( ! is_multisite() || ( is_multisite() && is_main_site() ) ) {
			if ( ! wp_next_scheduled( 'buddyx_delete_fonts_folder' ) && ! wp_installing() ) {
				wp_schedule_event( time(), self::CLEANUP_FREQUENCY, 'buddyx_delete_fonts_folder' );  // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.cron_functionality_wp_schedule_event -- Clears the local Google Fonts cache; scheduled once, on the main site.
			}
		}
	}

	/**
	 * Delete the fonts folder.
	 *
	 * This runs as part of a cleanup routine.
	 *
	 * @access public
	 * @since 4.3.9
	 * @return bool
	 */
	public function buddyx_delete_fonts_folder() {
		// Delete previously created supportive options.
		delete_option( 'buddyx_font_url' );
		delete_site_option( 'buddyx_local_font_files' );
		delete_site_option( self::DOWNLOADED_FILES_OPTION );
		return $this->get_filesystem()->delete( $this->get_fonts_folder(), true );
	}

	/**
	 * Get the filesystem.
	 *
	 * @access protected
	 * @since 4.3.9
	 * @return \WP_Filesystem_Base
	 */
	protected function get_filesystem() {
		global $wp_filesystem;

		// If the filesystem has not been instantiated yet, do it here.
		if ( ! $wp_filesystem ) {
			if ( ! function_exists( 'WP_Filesystem' ) ) {
				require_once wp_normalize_path( ABSPATH . '/wp-admin/includes/file.php' );  // PHPCS:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
			}
			WP_Filesystem();
		}
		return $wp_filesystem;
	}
}

/**
 * Create instance of Buddyx_WebFont_Loader class.
 *
 * @param string $font_url Google font URL to set data.
 * @return object
 * @since 4.3.9
 */
function buddyx_webfont_loader_instance( $font_url = '' ) { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Public helper functions shipped with the loader class since 4.3.9; child themes call them.
	return new Buddyx_WebFont_Loader( $font_url );
}




/**
 * Get the file preloads.
 *
 * @param string $url    The URL of the remote webfont.
 * @param string $format The font-format. If you need to support IE, change this to "woff".
 */
function buddyx_load_preload_local_fonts( $url, $format = 'woff2' ) {

	// Serve the cached preload list only when it matches the current font
	// selection (same key scheme as buddyx_get_webfont_url). A stale list would
	// preload font files for the previous selection. Legacy flat-array caches
	// lack the 'key' entry and are treated as a miss.
	$cache_key               = md5( (string) $url . $format );
	$buddyx_local_font_files = get_site_option( 'buddyx_local_font_files', false );

	if ( is_array( $buddyx_local_font_files ) && isset( $buddyx_local_font_files['key'], $buddyx_local_font_files['files'] ) && $buddyx_local_font_files['key'] === $cache_key && is_array( $buddyx_local_font_files['files'] ) ) {
		/** This filter is documented in inc/Webfont/class-buddyx-webfont-loader.php */
		$font_format = apply_filters( 'buddyx_local_google_fonts_format', $format );
		foreach ( $buddyx_local_font_files['files'] as $local_font ) {
			if ( $local_font ) {
				echo '<link rel="preload" href="' . esc_url( $local_font ) . '" as="font" type="font/' . esc_attr( $font_format ) . '" crossorigin>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every value in the tag is escaped.
			}
		}
		return;
	}

	// No list for this selection yet: buddyx_build_local_webfont() writes it in the background.
}


/**
 * Get a stylesheet URL for a webfont.
 *
 * @since 4.3.9
 *
 * @param string $url    The URL of the remote webfont.
 * @param string $format The font-format. If you need to support IE, change this to "woff".
 *
 * @return string Returns the CSS.
 */
function buddyx_get_webfont_url( $url, $format = 'woff2' ) {

	// Return the cached local stylesheet URL only when it was generated for
	// the SAME font selection. The cache is keyed on the requested Google
	// Fonts URL so any typography change (customizer save, a 5.0.x -> 5.1.0
	// upgrade default, a programmatic / WP-CLI theme_mod update, or a style
	// variation switch) misses the cache and regenerates instead of serving a
	// stale stylesheet. Legacy string-encoded caches decode to a non-array and
	// are treated as a miss, forcing one regeneration after upgrade.
	$cache_key = md5( (string) $url . $format );
	$cached    = json_decode( (string) get_option( 'buddyx_font_url', '' ), true );
	if ( is_array( $cached ) && isset( $cached['key'], $cached['url'] ) && $cached['key'] === $cache_key && '' !== $cached['url'] ) {
		return $cached['url'];
	}

	// Generate the local stylesheet for the current selection and cache it
	// against this selection's key.
	$font = buddyx_webfont_loader_instance( $url );
	$font->set_font_format( $format );
	$local_url = $font->get_url();

	update_option(
		'buddyx_font_url',
		wp_json_encode(
			array(
				'key' => $cache_key,
				'url' => $local_url,
			)
		)
	);

	return $local_url;
}

/**
 * Reset font folder
 *
 * @access public
 * @return void
 *
 * @since 4.3.9
 */
function buddyx_regenerate_fonts_folder() {
	check_ajax_referer( 'buddyx_regenerate_fonts', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'invalid_permissions' );
	}

	if ( get_option( 'buddyx_font_url' ) ) {
		$local_font_loader = buddyx_webfont_loader_instance( '' );
		$flushed           = $local_font_loader->buddyx_delete_fonts_folder();

		if ( ! $flushed ) {
			wp_send_json_error( 'failed_to_flush' );
		}
		wp_send_json_success();
	}

	wp_send_json_error( 'no_font_loader' );
}
add_action( 'wp_ajax_buddyx_regenerate_fonts_folder', 'buddyx_regenerate_fonts_folder' );



/**
 *  Delete the cached partial configs.
 */
function buddyx_delete_cached_partials() {

	// Delete previously stored local fonts data, if exists.
	if ( get_option( 'buddyx_font_url' ) ) {
		$local_webfont_loader = buddyx_webfont_loader_instance( '' );
		$local_webfont_loader->buddyx_delete_fonts_folder();
	}
}
add_action( 'customize_save_after', 'buddyx_delete_cached_partials' );

/**
 * URL of the finished local stylesheet for a font selection, without fetching anything.
 *
 * Visitor requests only read: the files are fetched from Google by buddyx_build_local_webfont()
 * in a background job, so a page view never waits on (or contacts) Google.
 *
 * @since 5.3.2
 *
 * @param string $url    The Google Fonts URL.
 * @param string $format The font format.
 * @return string Local stylesheet URL, or '' when the local copy is not built yet.
 */
function buddyx_local_webfont_url( $url, $format = 'woff2' ) {
	$cached = json_decode( (string) get_option( 'buddyx_font_url', '' ), true );
	if ( ! is_array( $cached ) || ! isset( $cached['key'], $cached['url'] ) || md5( (string) $url . $format ) !== $cached['key'] ) {
		return '';
	}
	$font = buddyx_webfont_loader_instance( $url );
	$font->set_font_format( $format );
	$path = $font->get_local_stylesheet_path();
	return ( $cached['url'] === $font->get_local_stylesheet_url() && file_exists( $path ) && filesize( $path ) > 0 ) ? $cached['url'] : '';
}

/**
 * Queue one background build of the local font copy for a font selection.
 *
 * @since 5.3.2
 *
 * @param string $url The Google Fonts URL.
 * @return void
 */
function buddyx_queue_local_webfont( $url ) {
	// A failed fetch waits an hour before the next try, so an unreachable Google is not retried on every page view.
	if ( '' === (string) $url || get_transient( 'buddyx_webfont_retry' ) || wp_next_scheduled( 'buddyx_build_local_webfont', array( $url ) ) ) {
		return;
	}
	wp_schedule_single_event( time(), 'buddyx_build_local_webfont', array( $url ) ); // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.cron_functionality_wp_schedule_single_event -- Builds the local Google Fonts copy outside visitor requests.
}

/**
 * Background job: download the font CSS and files and write the local copy and preload list.
 *
 * @since 5.3.2
 *
 * @param string $url The Google Fonts URL.
 * @return void
 */
function buddyx_build_local_webfont( $url ) {
	$font = buddyx_webfont_loader_instance( $url );
	ob_start(); // preload_local_fonts() prints preload links, which have no page to go to here.
	buddyx_get_webfont_url( $url );
	$font->preload_local_fonts();
	ob_end_clean();

	if ( '' === buddyx_local_webfont_url( $url ) ) {
		delete_option( 'buddyx_font_url' );
		set_transient( 'buddyx_webfont_retry', 1, HOUR_IN_SECONDS );
	}
}
add_action( 'buddyx_build_local_webfont', 'buddyx_build_local_webfont' );

// Registered at load, not in the loader constructor, so the cleanup also runs in cron requests.
add_action(
	'buddyx_delete_fonts_folder',
	static function () {
		buddyx_webfont_loader_instance( '' )->buddyx_delete_fonts_folder();
	}
);
