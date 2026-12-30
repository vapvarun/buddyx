<?php
/**
 * WordPress Abilities API: lets an AI agent read the site design and Customizer settings, pick a color palette, set a
 * page layout, the fonts, the logo and site icon, the footer copyright text, the menu locations and other Customizer
 * settings, and add the theme's patterns to a page.
 *
 * Every ability reads and writes the settings the Customizer and the page's Template box already use, so an agent's
 * change looks exactly like the owner's own. The hooks only fire on WordPress 6.9+, so the file is inert on older sites.
 *
 * @package buddyx
 * @since   5.3.3
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_abilities_api_categories_init', 'buddyx_register_ability_category' );
add_action( 'wp_abilities_api_init', 'buddyx_register_abilities' );

/**
 * Tell plugins that build pages (Wbcom Essential's compose-page) which ability sets a page layout.
 *
 * @return void
 */
function buddyx_ability_page_layout_support() {
	add_theme_support( 'wbcom-page-layout', array( 'apply' => 'buddyx/apply-page-layout' ) );
}
add_action( 'after_setup_theme', 'buddyx_ability_page_layout_support' );

/**
 * Layouts an agent may give one page or post: the theme's own choices in the editor's Template box.
 *
 * @param string $post_type Post type; only pages and posts have layouts.
 * @return array<string, string> Preset => template file, "default" for the site default.
 */
function buddyx_ability_page_layouts( $post_type = 'page' ) {
	if ( 'post' === $post_type ) {
		return array(
			'default'           => 'default',
			'landing'           => 'post-templates/post-full-large.php',
			'full_width'        => 'post-templates/post-full-large.php',
			'full_width_narrow' => 'post-templates/post-full-small.php',
			'right_sidebar'     => 'post-templates/post-right-sidebar.php',
			'left_sidebar'      => 'post-templates/post-left-sidebar.php',
			'both_sidebar'      => 'post-templates/post-both-sidebar.php',
		);
	}
	if ( 'page' !== $post_type ) {
		return array();
	}
	return array(
		'default'       => 'default',
		'landing'       => 'page-templates/full-width.php', // "Page Full Screen": edge to edge, no title bar.
		'full_width'    => 'page-templates/full-width-container.php',
		'right_sidebar' => 'page-templates/page-right-sidebar.php',
		'left_sidebar'  => 'page-templates/page-left-sidebar.php',
		'both_sidebar'  => 'page-templates/page-both-sidebar.php',
	);
}

/**
 * Register the ability category.
 *
 * @return void
 */
function buddyx_register_ability_category() {
	wp_register_ability_category(
		'buddyx',
		array(
			'label'       => __( 'BuddyX', 'buddyx' ),
			'description' => __( 'Read the BuddyX site design and settings, set its color palette, page layouts, fonts, logo, site icon, footer copyright text, menu locations and other Customizer settings, and add BuddyX patterns to pages.', 'buddyx' ),
		)
	);
}

/**
 * Meta shared by the abilities: visible in REST and to MCP clients, with all four annotations set (Wbcom Abilities
 * Standard). No BuddyX ability calls the network or an LLM, so open_world is always false. A write that overwrites a
 * setting with no undo in WordPress is destructive; the ability returns the old value so an agent can put it back.
 *
 * @param bool $read_only   Whether the ability only reads.
 * @param bool $destructive Whether it overwrites or removes a saved setting.
 * @param bool $idempotent  Whether the same input always leaves the same state.
 * @return array<string, mixed>
 */
function buddyx_ability_meta( $read_only, $destructive = false, $idempotent = true ) {
	return array(
		'show_in_rest' => true,
		'public'       => true,
		'mcp'          => array( 'public' => true ),
		'annotations'  => array(
			'readonly'    => $read_only,
			'destructive' => $destructive,
			'idempotent'  => $idempotent,
			'open_world'  => false,
		),
	);
}

/**
 * Register one BuddyX ability, admin only (Wbcom Abilities Standard rule 20, owner 2026-12-23): abilities are the site
 * owner's setup and design surface, so every one needs edit_theme_options, the Customizer's capability. The ability's
 * own check (a page it edits, the site icon) runs after it. In the permission callback, not required_capabilities,
 * because WordPress before 7.2 ignores that key and BuddyX supports 6.6 and later.
 *
 * @param string               $name Ability name.
 * @param array<string, mixed> $args wp_register_ability() args.
 * @return void
 */
function buddyx_register_ability( $name, $args ) {
	$own                         = $args['permission_callback'] ?? '__return_true';
	$args['permission_callback'] = static function ( $input = null ) use ( $own ) {
		return current_user_can( 'edit_theme_options' ) && call_user_func( $own, $input );
	};
	wp_register_ability( $name, $args );
}

/**
 * Register the abilities.
 *
 * @return void
 */
function buddyx_register_abilities() {
	$link     = array(
		'type'        => 'string',
		'description' => __( 'Where the site owner sees or changes this in wp-admin.', 'buddyx' ),
	);
	$page_out = array(
		'edit_url' => array(
			'type'        => 'string',
			'description' => __( 'Opens the page in the editor.', 'buddyx' ),
		),
		'view_url' => array(
			'type'        => 'string',
			'description' => __( 'The page on the site (a preview link for drafts).', 'buddyx' ),
		),
	);
	$palettes = array_keys( buddyx_ability_palettes() );
	$undo     = array(
		'type'        => 'object',
		'description' => __( 'Send this to buddyx/update-settings to put everything back as it was.', 'buddyx' ),
		'properties'  => array(
			'settings' => array( 'type' => 'object' ),
			'reset'    => array(
				'type'  => 'array',
				'items' => array( 'type' => 'string' ),
			),
		),
		'required'    => array( 'settings', 'reset' ),
	);

	$strings = array(
		'type'                 => 'object',
		'additionalProperties' => array( 'type' => 'string' ),
	);
	buddyx_register_ability(
		'buddyx/get-design',
		array(
			'label'               => __( 'Get the site design', 'buddyx' ),
			'description'         => __( 'Returns a summary of how the whole site looks: the color palette and the main colors, the body and heading fonts, corner rounding, light or dark mode, site and content width, and the default page and post sidebars. Read this first to describe the current design to the site owner. An empty font means the theme default font, and an empty color follows the theme color. For any other design setting, search with buddyx/get-settings.', 'buddyx' ),
			'category'            => 'buddyx',
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'palette'          => array( 'type' => 'string' ),
					'palettes'         => $strings,
					'colors'           => $strings,
					'color_mode'       => array( 'type' => 'string' ),
					'fonts'            => $strings,
					'radius'           => $strings,
					'site_layout'      => array( 'type' => 'string' ),
					'container_width'  => array( 'type' => 'string' ),
					'page_sidebar'     => array( 'type' => 'string' ),
					'post_sidebar'     => array( 'type' => 'string' ),
					'page_layout_list' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'string' ),
					),
				),
				'required'   => array( 'palette', 'palettes', 'colors', 'color_mode', 'fonts', 'radius', 'site_layout', 'container_width', 'page_sidebar', 'post_sidebar', 'page_layout_list' ),
			),
			'execute_callback'    => 'buddyx_ability_get_design',
			'meta'                => buddyx_ability_meta( true ),
		)
	);

	buddyx_register_ability(
		'buddyx/apply-color-scheme',
		array(
			'label'               => __( 'Switch the color palette', 'buddyx' ),
			'description'         => __( 'Gives the whole site another ready-made color palette, as Style Preset in the Customizer does. It replaces the colors set in the Customizer, also those the site owner chose by hand, so tell them first; the reply holds what is needed to undo it. Not for one color, such as the theme color, the header or the buttons: find that with buddyx/get-settings.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'palette' => array(
						'type'        => 'string',
						'enum'        => $palettes,
						'description' => __( 'Palette slug, as listed under palettes by buddyx/get-design.', 'buddyx' ),
					),
				),
				'required'             => array( 'palette' ),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'old'  => array( 'type' => 'string' ),
					'new'  => array( 'type' => 'string' ),
					'undo' => $undo,
					'link' => $link,
				),
				'required'   => array( 'old', 'new', 'undo', 'link' ),
			),
			'execute_callback'    => 'buddyx_ability_apply_color_scheme',
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	buddyx_register_ability(
		'buddyx/apply-page-layout',
		array(
			'label'               => __( 'Set a page layout', 'buddyx' ),
			'description'         => __( 'Sets the layout (sidebars and width) of one page or post, as the Template box in its editor does. "landing" is edge to edge with no sidebar and no title bar; "full_width" has no sidebar and keeps the content width; "default" follows the site default. "full_width_narrow" is for posts only. The reply\'s old layout undoes it. Not for the default sidebar of all pages: find that with buddyx/get-settings.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'post_id' => array(
						'type'    => 'integer',
						'minimum' => 1,
					),
					'preset'  => array(
						'type' => 'string',
						'enum' => array_keys( buddyx_ability_page_layouts( 'post' ) ),
					),
				),
				'required'             => array( 'post_id', 'preset' ),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'post_id' => array( 'type' => 'integer' ),
					'old'     => array(
						'type'        => 'string',
						'description' => __( 'The layout before the change, or the template file when it was one from a plugin or child theme.', 'buddyx' ),
					),
					'new'     => array( 'type' => 'string' ),
				) + $page_out,
				'required'   => array( 'post_id', 'old', 'new', 'edit_url', 'view_url' ),
			),
			'execute_callback'    => 'buddyx_ability_apply_page_layout',
			'permission_callback' => static function ( $input = null ) {
				return buddyx_ability_can_edit_post( $input );
			},
			'meta'                => buddyx_ability_meta( false ),
		)
	);

	$font = array(
		'type'        => 'string',
		'description' => __( 'A font family name, a theme font slug, or an empty string for the theme default.', 'buddyx' ),
	);
	buddyx_register_ability(
		'buddyx/set-typography',
		array(
			'label'               => __( 'Set the site fonts', 'buddyx' ),
			'description'         => __( 'Changes the font families of the whole site, as Typography in the Customizer does. Body also sets the tagline and the menus; heading sets the site title and headings 1 to 6. Sizes, weights and colors are kept. Give only the fonts to change; an empty font brings back the theme default. For text sizes, search with buddyx/get-settings.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'body'    => $font,
					'heading' => $font,
				),
				'minProperties'        => 1,
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'old'  => $strings,
					'new'  => $strings,
					'undo' => $undo,
					'link' => $link,
				),
				'required'   => array( 'old', 'new', 'undo', 'link' ),
			),
			'execute_callback'    => 'buddyx_ability_set_typography',
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	$identity_out = array(
		'type'       => 'object',
		'properties' => array(
			'logo'      => array( 'type' => 'integer' ),
			'site_icon' => array( 'type' => 'integer' ),
		),
		'required'   => array( 'logo', 'site_icon' ),
	);
	$attachment   = array(
		'type'        => 'integer',
		'minimum'     => 0,
		'description' => __( 'Image attachment ID from the Media Library; 0 removes it.', 'buddyx' ),
	);
	buddyx_register_ability(
		'buddyx/set-site-identity',
		array(
			'label'               => __( 'Set the logo and site icon', 'buddyx' ),
			'description'         => __( 'Sets or removes the logo and the site icon (favicon, the small image in the browser tab) from Media Library images, as Customize > Site Identity does. 0 removes one. Give only the ones to change; the reply\'s old IDs undo it.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'logo'      => $attachment,
					'site_icon' => $attachment,
				),
				'minProperties'        => 1,
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'old'  => $identity_out,
					'new'  => $identity_out,
					'link' => $link,
				),
				'required'   => array( 'old', 'new', 'link' ),
			),
			'execute_callback'    => 'buddyx_ability_set_site_identity',
			'permission_callback' => static function ( $input = null ) {
				// The Customizer saves the site icon only for users who can manage options.
				$icon = is_array( $input ) && array_key_exists( 'site_icon', $input );
				return current_user_can( 'edit_theme_options' ) && ( ! $icon || current_user_can( 'manage_options' ) );
			},
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	buddyx_register_ability(
		'buddyx/set-footer-copyright',
		array(
			'label'               => __( 'Set the footer copyright text', 'buddyx' ),
			'description'         => __( 'Changes the copyright text at the very bottom of every page, as the Copyright setting in the Customizer does. Plain text: HTML is removed. The tags [current_year], [site_title] and [theme_author] are allowed. An empty text brings back the default. Not for footer widgets or other footer settings: find those with buddyx/get-settings.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'text' => array(
						'type'      => 'string',
						'maxLength' => 2000,
					),
				),
				'required'             => array( 'text' ),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'old'  => array(
						'type'        => 'string',
						'description' => __( 'The saved text before the change; empty means the default text.', 'buddyx' ),
					),
					'new'  => array( 'type' => 'string' ),
					'link' => $link,
				),
				'required'   => array( 'old', 'new', 'link' ),
			),
			'execute_callback'    => 'buddyx_ability_set_footer_copyright',
			'permission_callback' => static function () {
				return current_user_can( 'edit_theme_options' );
			},
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	buddyx_register_ability(
		'buddyx/set-menu-location',
		array(
			'label'               => __( 'Assign a menu to a location', 'buddyx' ),
			'description'         => __( 'Chooses which existing menu shows in one place of the theme (header, mobile panel, footer and so on), as Appearance > Menus > Manage Locations does. A menu of 0 empties the place; the reply\'s old menu undoes it. It does not create menus or change their links.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'location' => array(
						'type' => 'string',
						'enum' => array_keys( get_registered_nav_menus() ),
					),
					'menu'     => array(
						'type'        => 'integer',
						'minimum'     => 0,
						'description' => __( 'Navigation menu ID; 0 empties the location.', 'buddyx' ),
					),
				),
				'required'             => array( 'location', 'menu' ),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'location' => array( 'type' => 'string' ),
					'old'      => array( 'type' => 'integer' ),
					'new'      => array( 'type' => 'integer' ),
					'link'     => $link,
				),
				'required'   => array( 'location', 'old', 'new', 'link' ),
			),
			'execute_callback'    => 'buddyx_ability_set_menu_location',
			'permission_callback' => static function () {
				return current_user_can( 'edit_theme_options' );
			},
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	$any_value = array( 'type' => array( 'string', 'number', 'integer', 'boolean', 'array', 'object', 'null' ) );
	$change    = array(
		'type'       => 'object',
		'properties' => array(
			'id'    => array( 'type' => 'string' ),
			'label' => array( 'type' => 'string' ),
			'where' => array( 'type' => 'string' ),
			'old'   => $any_value,
			'new'   => $any_value,
		),
		'required'   => array( 'id', 'label', 'where', 'old', 'new' ),
	);

	buddyx_register_ability(
		'buddyx/get-settings',
		array(
			'label'               => __( 'Get the theme settings', 'buddyx' ),
			'description'         => __( 'Finds any setting in the Customizer: BuddyX\'s design settings (header, footer, layout, sidebars, colors of parts, buttons, text sizes, blog pages, login screen and more) and WordPress\'s own (site title and tagline, homepage, background, Additional CSS, menu locations), and returns each one with its label, what it does, where it is in the Customizer, its saved value, its default and its allowed values. Use search with the site owner\'s own words, for example "sticky header" or "rounded buttons", to find the right setting before changing it with buddyx/update-settings. Not for one page\'s layout (buddyx/apply-page-layout), the color palette (buddyx/apply-color-scheme), font families (buddyx/set-typography), the logo and site icon (buddyx/set-site-identity) or page content (the Wbcom Essential abilities). Custom Code and Additional CSS are listed only for accounts that may add scripts.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'default'              => array(),
				'properties'           => array(
					'search'  => array(
						'type'        => 'string',
						'maxLength'   => 200,
						'description' => __( 'Plain words describing what to change, for example "sticky header". Returns the best matching settings first, at most 20.', 'buddyx' ),
					),
					'section' => array(
						'type'        => 'string',
						'description' => __( 'Only this Customizer section, for example site_header_section.', 'buddyx' ),
					),
				),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'sections' => array(
						'type'  => 'array',
						'items' => array(
							'type'       => 'object',
							'properties' => array(
								'id'       => array( 'type' => 'string' ),
								'title'    => array( 'type' => 'string' ),
								'panel'    => array( 'type' => 'string' ),
								'where'    => array(
									'type'        => 'string',
									'description' => __( 'Where the site owner finds this section, for example "Customize > Header > Header Layout".', 'buddyx' ),
								),
								'link'     => array(
									'type'        => 'string',
									'description' => __( 'Opens this section in the Customizer.', 'buddyx' ),
								),
								'settings' => array(
									'type'  => 'array',
									'items' => array(
										'type'       => 'object',
										'properties' => array(
											'id'          => array( 'type' => 'string' ),
											'label'       => array( 'type' => 'string' ),
											'description' => array( 'type' => 'string' ),
											'type'        => array( 'type' => 'string' ),
											'value'       => $any_value,
											'default'     => $any_value,
											'choices'     => array(
												'type'  => 'array',
												'description' => __( 'The allowed values, for settings that take one of a list: save the value, show the site owner the label.', 'buddyx' ),
												'items' => array(
													'type' => 'object',
													'properties' => array(
														'value' => array( 'type' => 'string' ),
														'label' => array( 'type' => 'string' ),
													),
													'required' => array( 'value', 'label' ),
												),
											),
										),
										'required'   => array( 'id', 'label', 'description', 'type', 'value', 'default' ),
									),
								),
							),
							'required'   => array( 'id', 'title', 'panel', 'where', 'link', 'settings' ),
						),
					),
					'see_also' => array(
						'type'        => 'array',
						'description' => __( 'Other abilities that change what the search words describe, when that is not a setting here.', 'buddyx' ),
						'items'       => array(
							'type'       => 'object',
							'properties' => array(
								'ability' => array( 'type' => 'string' ),
								'for'     => array( 'type' => 'string' ),
							),
							'required'   => array( 'ability', 'for' ),
						),
					),
				),
				'required'   => array( 'sections', 'see_also' ),
			),
			'execute_callback'    => 'buddyx_ability_get_settings',
			'permission_callback' => static function () {
				return current_user_can( 'edit_theme_options' );
			},
			'meta'                => buddyx_ability_meta( true ),
		)
	);

	buddyx_register_ability(
		'buddyx/update-settings',
		array(
			'label'               => __( 'Change theme settings', 'buddyx' ),
			'description'         => __( 'Changes any Customizer setting by ID, as found with buddyx/get-settings, cleaned and saved as a Customizer save does it. An image setting takes an image ID from the Media Library or its URL. A setting made of parts (typography, background) takes only the parts to change. Settings listed in reset go back to their default. Every value is checked first: if any is refused, nothing is saved and the reply says why and which values are allowed. With dry_run, nothing is saved and the reply shows what would change. Returns the old and new value of each setting, where the site owner sees it, and what to send to undo it. Not for one page\'s layout, the logo or menus, which have abilities of their own.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'settings' => array(
						'type'                 => 'object',
						'maxProperties'        => 200,
						'additionalProperties' => $any_value,
						'description'          => __( 'Setting ID => new value.', 'buddyx' ),
					),
					'reset'    => array(
						'type'        => 'array',
						'maxItems'    => 200,
						'items'       => array( 'type' => 'string' ),
						'description' => __( 'Setting IDs to bring back to their default value. An ID that also has a list of parts in settings is saved with only those parts.', 'buddyx' ),
					),
					'dry_run'  => array(
						'type'    => 'boolean',
						'default' => false,
					),
				),
				'minProperties'        => 1,
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'dry_run' => array( 'type' => 'boolean' ),
					'changes' => array(
						'type'  => 'array',
						'items' => $change,
					),
					'undo'    => $undo,
				),
				'required'   => array( 'dry_run', 'changes', 'undo' ),
			),
			'execute_callback'    => 'buddyx_ability_update_settings',
			'meta'                => buddyx_ability_meta( false, true ),
		)
	);

	buddyx_register_ability(
		'buddyx/list-patterns',
		array(
			'label'               => __( 'List the BuddyX patterns', 'buddyx' ),
			'description'         => __( 'Lists the ready-made page sections BuddyX ships as block patterns (heroes, features, pricing, testimonials, contact, calls to action and more), with what each is for, so one can be added to a page with buddyx/insert-pattern. Wbcom Essential blocks and patterns are listed by wbcom-essential/list-components.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'default'              => array(),
				'properties'           => array(
					'category' => array(
						'type'        => 'string',
						'description' => __( 'Only patterns in this pattern category, for example buddyx-cta.', 'buddyx' ),
					),
				),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'patterns' => array(
						'type'  => 'array',
						'items' => array(
							'type'       => 'object',
							'properties' => array(
								'name'        => array( 'type' => 'string' ),
								'title'       => array( 'type' => 'string' ),
								'description' => array( 'type' => 'string' ),
								'categories'  => array(
									'type'  => 'array',
									'items' => array( 'type' => 'string' ),
								),
							),
							'required'   => array( 'name', 'title', 'description', 'categories' ),
						),
					),
				),
				'required'   => array( 'patterns' ),
			),
			'execute_callback'    => 'buddyx_ability_list_patterns',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'meta'                => buddyx_ability_meta( true ),
		)
	);

	buddyx_register_ability(
		'buddyx/insert-pattern',
		array(
			'label'               => __( 'Add a BuddyX pattern to a page', 'buddyx' ),
			'description'         => __( 'Adds one ready-made BuddyX section (a block pattern from buddyx/list-patterns) at the start or the end of a page or post built in the block editor. The page is saved as a revision first, so Revisions in the editor undoes it. Refused while someone else is editing the page. To place a section next to a block, or to remove or move one, use the Wbcom Essential block abilities.', 'buddyx' ),
			'category'            => 'buddyx',
			'input_schema'        => array(
				'type'                 => 'object',
				'properties'           => array(
					'post_id'  => array(
						'type'    => 'integer',
						'minimum' => 1,
					),
					'pattern'  => array(
						'type'        => 'string',
						'pattern'     => '^buddyx(-pro)?/',
						'description' => __( 'Pattern name from buddyx/list-patterns.', 'buddyx' ),
					),
					'position' => array(
						'type'    => 'string',
						'enum'    => array( 'start', 'end' ),
						'default' => 'end',
					),
				),
				'required'             => array( 'post_id', 'pattern' ),
				'additionalProperties' => false,
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'post_id'     => array( 'type' => 'integer' ),
					'pattern'     => array( 'type' => 'string' ),
					'position'    => array( 'type' => 'string' ),
					'revision_id' => array(
						'type'        => 'integer',
						'description' => __( 'The revision holding the page as it was before; 0 when revisions are off.', 'buddyx' ),
					),
				) + $page_out,
				'required'   => array( 'post_id', 'pattern', 'position', 'revision_id', 'edit_url', 'view_url' ),
			),
			'execute_callback'    => 'buddyx_ability_insert_pattern',
			'permission_callback' => static function ( $input = array() ) {
				return buddyx_ability_can_edit_post( $input );
			},
			'meta'                => buddyx_ability_meta( false, false, false ), // Each run adds the pattern again.
		)
	);
}

/**
 * Palette slug => name, from the Customizer's Style Preset picker. The theme's own colors are "default".
 *
 * @return array<string, string>
 */
function buddyx_ability_palettes() {
	$names = wp_list_pluck( buddyx_get_style_variation_swatch_choices(), 'label' );
	$out   = array();
	foreach ( $names as $slug => $name ) {
		$out[ '' === (string) $slug ? 'default' : (string) $slug ] = buddyx_ability_plain( $name );
	}
	return $out;
}

/**
 * The palette in use, as a slug the abilities take.
 *
 * @return string
 */
function buddyx_ability_palette() {
	$slug = (string) get_theme_mod( 'site_style_variation', '' );
	return '' !== $slug && isset( buddyx_ability_palettes()[ $slug ] ) ? $slug : 'default';
}

/**
 * Every setting the Customizer fills in when a Style Preset is picked (customizer-controls.js), beside the picker.
 *
 * @param string $slug Saved preset value; '' for the theme's own colors.
 * @return array<string, string> Setting ID => value.
 */
function buddyx_ability_palette_values( $slug ) {
	$map = \BuddyX\Buddyx\Customizer_Framework\Component::get_style_variation_defaults();
	if ( '' !== $slug ) {
		return $map[ $slug ] ?? array();
	}
	$defaults = array_column( \BuddyX\Buddyx\Customizer_Framework\Component::get_fields(), 'default', 'settings' );
	$values   = array();
	foreach ( array_keys( array_filter( $map ? reset( $map ) : array() ) ) as $id ) {
		if ( isset( $defaults[ $id ] ) ) {
			$values[ $id ] = (string) $defaults[ $id ];
		}
	}
	return $values;
}

/**
 * Execute buddyx/get-design.
 *
 * @return array<string, mixed>
 */
function buddyx_ability_get_design() {
	$fields = buddyx_ability_settings_fields();
	$read   = static function ( $id ) use ( $fields ) {
		$value = isset( $fields[ $id ] ) ? buddyx_ability_setting_value( $id, $fields[ $id ] ) : '';
		return is_array( $value ) ? (string) ( $value['font-family'] ?? '' ) : (string) $value;
	};
	return array(
		'palette'          => buddyx_ability_palette(),
		'palettes'         => buddyx_ability_palettes(),
		'colors'           => array_map(
			$read,
			array(
				'theme'      => 'site_primary_color',
				'background' => 'body_background_color',
				'content'    => 'content_background_color',
				'header'     => 'site_header_bg_color',
				'links'      => 'site_links_color',
				'buttons'    => 'site_buttons_background_color',
			)
		),
		'color_mode'       => $read( 'site_color_mode' ),
		'fonts'            => array(
			'body'    => $read( 'typography_option' ),
			'heading' => $read( 'h1_typography_option' ),
		),
		'radius'           => array(
			'box'    => $read( 'site_global_border_radius' ),
			'button' => $read( 'site_button_border_radius' ),
			'form'   => $read( 'site_form_border_radius' ),
		),
		'site_layout'      => $read( 'site_layout' ),
		'container_width'  => $read( 'site_container_width' ),
		'page_sidebar'     => $read( 'sidebar_option' ),
		'post_sidebar'     => $read( 'single_post_sidebar_option' ),
		'page_layout_list' => array_keys( buddyx_ability_page_layouts() ),
	);
}

/**
 * Execute buddyx/apply-color-scheme: the Style Preset setting and the colors that come with it.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_apply_color_scheme( $input ) {
	$new = (string) ( $input['palette'] ?? '' );
	if ( ! isset( buddyx_ability_palettes()[ $new ] ) ) {
		return new WP_Error( 'buddyx_unknown_palette', __( 'That color palette does not exist.', 'buddyx' ), array( 'status' => 400 ) );
	}
	$old  = buddyx_ability_palette();
	$done = buddyx_ability_update_settings( array( 'settings' => array( 'site_style_variation' => 'default' === $new ? '' : $new ) ) );
	return is_wp_error( $done ) ? $done : array(
		'old'  => $old,
		'new'  => $new,
		'undo' => $done['undo'],
		'link' => buddyx_ability_customize_link( 'site_skin_section' ),
	);
}

/**
 * Execute buddyx/apply-page-layout: the page's Template, as the editor saves it.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_apply_page_layout( $input ) {
	$post_id = absint( $input['post_id'] ?? 0 );
	$preset  = (string) ( $input['preset'] ?? '' );
	if ( ! get_post( $post_id ) ) {
		return new WP_Error( 'buddyx_no_post', __( 'That page does not exist.', 'buddyx' ), array( 'status' => 404 ) );
	}
	$layouts = buddyx_ability_page_layouts( (string) get_post_type( $post_id ) );
	if ( ! $layouts ) {
		return new WP_Error( 'buddyx_no_layout_box', __( 'Only pages and posts have a layout of their own.', 'buddyx' ), array( 'status' => 400 ) );
	}
	if ( ! isset( $layouts[ $preset ] ) ) {
		/* translators: %s: comma-separated layout names. */
		return new WP_Error( 'buddyx_unknown_layout', sprintf( __( 'This content has no such layout. Use one of: %s.', 'buddyx' ), implode( ', ', array_keys( $layouts ) ) ), array( 'status' => 400 ) );
	}
	$directories = function_exists( 'bp_core_get_directory_page_ids' ) ? array_map( 'intval', bp_core_get_directory_page_ids() ) : array();
	if ( in_array( $post_id, $directories, true ) || ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_for_posts' ) === $post_id ) ) {
		return new WP_Error( 'buddyx_layout_owned_elsewhere', __( 'This page shows a community directory or the blog, which have their own sidebar settings. Find them with buddyx/get-settings and the word "sidebar".', 'buddyx' ), array( 'status' => 400 ) );
	}
	$saved = (string) get_post_meta( $post_id, '_wp_page_template', true );
	$saved = '' === $saved ? 'default' : $saved;
	// For posts two names share one template; the last one, full_width, says what it is.
	$old = array_search( $saved, array_reverse( $layouts ), true );
	update_post_meta( $post_id, '_wp_page_template', $layouts[ $preset ] );
	clean_post_cache( $post_id ); // Page caches listen to this.
	return array(
		'post_id' => $post_id,
		'old'     => false === $old ? $saved : $old,
		'new'     => $preset,
	) + buddyx_ability_page_links( $post_id );
}

/**
 * Typography settings each font role writes.
 *
 * @return array<string, array<int, string>>
 */
function buddyx_ability_font_roles() {
	return array(
		'body'    => array( 'typography_option', 'site_tagline_typography_option', 'menu_typography_option', 'sub_menu_typography_option' ),
		'heading' => array( 'site_title_typography_option', 'h1_typography_option', 'h2_typography_option', 'h3_typography_option', 'h4_typography_option', 'h5_typography_option', 'h6_typography_option' ),
	);
}

/**
 * The saved value for a font family the Typography picker offers: a theme font (its slug), a Google font or a font
 * from the Font Library. Null when it is not offered.
 *
 * @param string $name Font name, theme font slug, or '' for the theme default.
 * @return string|null
 */
function buddyx_ability_font_family( $name ) {
	static $families = null;
	if ( null === $families ) {
		$families = array( '' => '' );
		$settings = wp_get_global_settings();
		foreach ( (array) ( $settings['typography']['fontFamilies']['theme'] ?? array() ) as $family ) {
			$families[ strtolower( (string) $family['slug'] ) ] = (string) $family['slug'];
			$families[ strtolower( (string) $family['name'] ) ] = (string) $family['slug'];
		}
		$named = array_merge( array_keys( \BuddyX\Buddyx\Fonts\Google_Fonts_Catalog::get_family_choices() ), array_keys( \BuddyX\Buddyx\Fonts\Custom_Fonts_Repository::get_families() ) );
		foreach ( $named as $font ) {
			$families[ strtolower( (string) $font ) ] = (string) $font;
		}
	}
	return $families[ strtolower( trim( $name ) ) ] ?? null;
}

/**
 * Execute buddyx/set-typography: only the font family of each typography setting changes.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_set_typography( $input ) {
	$settings = array();
	foreach ( buddyx_ability_font_roles() as $role => $ids ) {
		if ( ! isset( $input[ $role ] ) ) {
			continue;
		}
		$family = buddyx_ability_font_family( (string) $input[ $role ] );
		if ( null === $family ) {
			/* translators: %s: font family name. */
			return new WP_Error( 'buddyx_unknown_font', sprintf( __( 'The font "%s" is not offered in the Customizer\'s Typography settings.', 'buddyx' ), (string) $input[ $role ] ), array( 'status' => 400 ) );
		}
		$settings += array_fill_keys( $ids, array( 'font-family' => $family ) );
	}
	$old  = buddyx_ability_get_design()['fonts'];
	$done = buddyx_ability_update_settings( array( 'settings' => $settings ) );
	return is_wp_error( $done ) ? $done : array(
		'old'  => $old,
		'new'  => buddyx_ability_get_design()['fonts'],
		'undo' => $done['undo'],
		'link' => buddyx_ability_customize_link( 'body_typography_section' ),
	);
}

/**
 * Execute buddyx/set-site-identity: custom_logo theme mod and site_icon option, as the Customizer stores them.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_set_site_identity( $input ) {
	$input = (array) $input;
	foreach ( array( 'logo', 'site_icon' ) as $key ) {
		if ( isset( $input[ $key ] ) && 0 !== absint( $input[ $key ] ) && ! wp_attachment_is_image( absint( $input[ $key ] ) ) ) {
			return new WP_Error( 'buddyx_not_an_image', __( 'That attachment is not an image in the Media Library.', 'buddyx' ), array( 'status' => 400 ) );
		}
	}
	$current = static function () {
		return array(
			'logo'      => (int) get_theme_mod( 'custom_logo', 0 ),
			'site_icon' => (int) get_option( 'site_icon', 0 ),
		);
	};
	$old     = $current();
	if ( isset( $input['logo'] ) ) {
		set_theme_mod( 'custom_logo', absint( $input['logo'] ) );
	}
	if ( isset( $input['site_icon'] ) ) {
		update_option( 'site_icon', absint( $input['site_icon'] ) );
	}
	return array(
		'old'  => $old,
		'new'  => $current(),
		'link' => buddyx_ability_customize_link( 'title_tagline' ),
	);
}

/**
 * Execute buddyx/set-footer-copyright: the site_copyright_text setting; an empty text brings back the default.
 *
 * @param array $input Ability input.
 * @return array<string, string>|WP_Error
 */
function buddyx_ability_set_footer_copyright( $input ) {
	$text = trim( (string) ( $input['text'] ?? '' ) );
	$old  = (string) ( get_theme_mods()['site_copyright_text'] ?? '' );
	$done = buddyx_ability_update_settings( '' === $text ? array( 'reset' => array( 'site_copyright_text' ) ) : array( 'settings' => array( 'site_copyright_text' => $text ) ) );
	return is_wp_error( $done ) ? $done : array(
		'old'  => $old,
		'new'  => (string) ( get_theme_mods()['site_copyright_text'] ?? '' ),
		'link' => buddyx_ability_customize_link( 'site_copyright_section' ),
	);
}

/**
 * Execute buddyx/set-menu-location: the nav_menu_locations theme mod, as Manage Locations saves it.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_set_menu_location( $input ) {
	$location = isset( $input['location'] ) ? (string) $input['location'] : '';
	$menu     = isset( $input['menu'] ) ? absint( $input['menu'] ) : 0;
	if ( ! isset( get_registered_nav_menus()[ $location ] ) ) {
		return new WP_Error( 'buddyx_unknown_location', __( 'That menu location does not exist.', 'buddyx' ), array( 'status' => 400 ) );
	}
	if ( $menu && ! wp_get_nav_menu_object( $menu ) ) {
		return new WP_Error( 'buddyx_unknown_menu', __( 'That menu does not exist.', 'buddyx' ), array( 'status' => 400 ) );
	}
	$locations = get_nav_menu_locations();
	$old       = isset( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;
	if ( $menu ) {
		$locations[ $location ] = $menu;
	} else {
		unset( $locations[ $location ] );
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	return array(
		'location' => $location,
		'old'      => $old,
		'new'      => $menu,
		'link'     => admin_url( 'nav-menus.php?action=locations' ),
	);
}

/**
 * Settings buddyx/get-settings and buddyx/update-settings may touch, keyed by ID: the theme's own, from the Customizer
 * framework's field registry, then every other setting with a control in the Customizer. A setting that needs more
 * than edit_theme_options is left out for users without it.
 *
 * @return array<string, array<string, mixed>> Setting ID => field args.
 */
function buddyx_ability_settings_fields() {
	$fields = array();
	$owned  = array();
	foreach ( \BuddyX\Buddyx\Customizer_Framework\Component::get_fields() as $field ) {
		$id           = (string) ( $field['settings'] ?? '' );
		$owned[ $id ] = true;
		if ( '' === $id || isset( $fields[ $id ] ) || 'custom' === $field['_type'] || ! current_user_can( (string) ( $field['capability'] ?? 'edit_theme_options' ) ) ) {
			continue;
		}
		$field['description']                       = $field['description'] ?? ( $field['tooltip'] ?? '' ); // As the control shows it.
		$fields[ buddyx_ability_setting_id( $id ) ] = $field;
	}
	// WordPress core (site title, homepage, header image, Additional CSS) and plugins: read and saved through the
	// Customizer itself.
	foreach ( buddyx_ability_customizer()->controls() as $control ) {
		$setting = $control->settings['default'] ?? null; // A control's main setting.
		if ( ! $setting instanceof WP_Customize_Setting || isset( $owned[ $setting->id ] ) || isset( $fields[ $setting->id ] ) || ! $setting->check_capabilities()
			|| in_array( $setting->type, array( 'nav_menu', 'nav_menu_item' ), true ) || 'theme' === $control->type ) {
			continue;
		}
		$id            = buddyx_ability_setting_id( $setting->id );
		$fields[ $id ] = array(
			'settings'    => $id,
			'_setting'    => $setting->id,
			'label'       => $control->label,
			'description' => $control->description,
			'section'     => $control->section,
			'_type'       => (string) $control->type,
			'choices'     => $control->choices,
			'default'     => $setting->default,
			'_core'       => true,
		);
	}
	return $fields;
}

/**
 * The Customizer, with every section, control and setting registered, built once per request.
 *
 * @return WP_Customize_Manager
 */
function buddyx_ability_customizer() {
	static $manager = null;
	if ( null === $manager ) {
		require_once ABSPATH . 'wp-includes/class-wp-customize-manager.php';
		$manager = new WP_Customize_Manager();
		// In the Customizer, WordPress registers its own settings before the theme changes them (blogname and others).
		remove_action( 'customize_register', array( $manager, 'register_controls' ) );
		add_action( 'customize_register', array( $manager, 'register_controls' ), 0 );
		do_action( 'customize_register', $manager ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook.
	}
	return $manager;
}

/**
 * The allowed values of a list-type setting (select, radio, radio_image, radio_buttonset), or null.
 *
 * @param array<string, mixed> $field Field args.
 * @return string[]|null
 */
function buddyx_ability_setting_choices( $field ) {
	if ( ! in_array( $field['_type'], array( 'select', 'radio', 'radio_image', 'radio_buttonset' ), true ) || empty( $field['choices'] ) || ! is_array( $field['choices'] ) ) {
		return null;
	}
	return array_map( 'strval', array_keys( $field['choices'] ) );
}

/**
 * Whether the current user may run a page ability on the given post_id. A post that does not exist passes
 * for anyone who edits posts, so the ability answers 404 rather than a misleading "not allowed".
 *
 * @param mixed $input Ability input.
 * @return bool
 */
function buddyx_ability_can_edit_post( $input ) {
	$post_id = is_array( $input ) ? absint( $input['post_id'] ?? 0 ) : 0;
	return $post_id && get_post( $post_id ) ? current_user_can( 'edit_post', $post_id ) : current_user_can( 'edit_posts' );
}

/**
 * The ID an ability uses for a Customizer setting: custom_css[theme] is custom_css.theme, because brackets do not
 * survive a REST query string.
 *
 * @param string $id Customizer setting ID.
 * @return string
 */
function buddyx_ability_setting_id( $id ) {
	return str_replace( array( '[', ']' ), array( '.', '' ), $id );
}

/**
 * Where one of the theme's own settings is saved: "typography_option.color" is the color part of the typography_option theme mod.
 *
 * @param string $id Setting ID.
 * @return array{0: string, 1: string} Theme mod, and the part of it or ''.
 */
function buddyx_ability_mod_path( $id ) {
	return array_pad( explode( '.', $id, 2 ), 2, '' );
}

/**
 * The saved value of a setting: a theme mod for BuddyX's own, the Customizer setting's value for the rest.
 *
 * @param string               $id    Setting ID.
 * @param array<string, mixed> $field Field args.
 * @return mixed
 */
function buddyx_ability_setting_value( $id, $field ) {
	if ( empty( $field['_core'] ) ) {
		list( $root, $part ) = buddyx_ability_mod_path( $id );
		return '' === $part ? get_theme_mod( $id, $field['default'] ?? '' ) : ( ( (array) get_theme_mod( $root, array() ) )[ $part ] ?? $field['default'] ?? '' );
	}
	$value = buddyx_ability_customizer()->get_setting( $field['_setting'] )->value();
	// Saved as a color or "blank", shown as the checkbox it is.
	return 'header_textcolor' === $id && 'checkbox' === $field['_type'] ? 'blank' !== $value : $value;
}

/**
 * Customizer link that opens one section.
 *
 * @param string $section Section ID.
 * @return string
 */
function buddyx_ability_customize_link( $section ) {
	return add_query_arg( 'autofocus[section]', $section, admin_url( 'customize.php' ) );
}

/**
 * Edit and view links of a page or post.
 *
 * @param int $post_id Post ID.
 * @return array{edit_url: string, view_url: string}
 */
function buddyx_ability_page_links( $post_id ) {
	$post = get_post( $post_id );
	return array(
		'edit_url' => (string) get_edit_post_link( $post_id, 'raw' ),
		'view_url' => $post && 'publish' === $post->post_status ? (string) get_permalink( $post ) : (string) get_preview_post_link( $post ),
	);
}

/**
 * Plain text of a Customizer label or description.
 *
 * @param mixed $text Label, title or description.
 * @return string
 */
function buddyx_ability_plain( $text ) {
	return trim( wp_strip_all_tags( html_entity_decode( (string) $text, ENT_QUOTES ) ) ); // decode-ok: tags are stripped after it, and the text goes to JSON.
}

/**
 * Where a site owner finds a Customizer section, for example "Customize > Header > Header Layout".
 *
 * @param string $section Section ID.
 * @return string
 */
function buddyx_ability_section_where( $section ) {
	$manager = buddyx_ability_customizer();
	$object  = $manager->get_section( $section );
	$parts   = array( __( 'Customize', 'buddyx' ) );
	if ( $object && '' !== $object->panel && $manager->get_panel( $object->panel ) ) {
		$parts[] = buddyx_ability_plain( $manager->get_panel( $object->panel )->title );
	}
	$parts[] = buddyx_ability_plain( $object ? $object->title : ucwords( str_replace( array( 'buddyx_', '_' ), array( '', ' ' ), $section ) ) );
	return implode( ' > ', $parts );
}

/**
 * How well a setting matches the search words: label and section title count most.
 *
 * @param string[]             $words Lower-case search words.
 * @param array<string, mixed> $field Field args.
 * @return int 0 when a word is missing.
 */
function buddyx_ability_setting_score( $words, $field ) {
	$section = (string) ( $field['section'] ?? '' );
	$object  = buddyx_ability_customizer()->get_section( $section );
	$label   = strtolower( buddyx_ability_plain( $field['label'] ?? '' ) . ' ' . str_replace( '_', ' ', (string) $field['settings'] ) );
	$title   = strtolower( buddyx_ability_section_where( $section ) );
	$rest    = strtolower( buddyx_ability_plain( $field['description'] ?? '' ) . ' ' . buddyx_ability_plain( $object ? $object->description : '' ) . ' ' . ( is_array( $field['choices'] ?? null ) ? implode( ' ', array_map( 'buddyx_ability_choice_label', array_keys( $field['choices'] ), $field['choices'] ) ) : '' ) );
	// Words a site owner uses for what the theme calls something else.
	$aliases = array(
		'round'   => 'radius|corner',
		'curve'   => 'radius|corner',
		'favicon' => 'icon',
		'colour'  => 'color',
		'text'    => 'text|typography',
		'nav'     => 'menu',
		'top'     => 'top|header',
		'spinner' => 'loader',
	);
	$score   = 0;
	foreach ( $words as $word ) {
		$stem    = preg_replace( '/(ing|ed|es|s)$/', '', $word ); // Rounded, rounding and rounds all find "round".
		$stem    = strlen( $stem ) >= 3 ? $stem : $word;
		$pattern = '/\b(' . preg_quote( $stem, '/' ) . ( isset( $aliases[ $stem ] ) ? '|' . $aliases[ $stem ] : '' ) . ')/u';
		if ( preg_match( $pattern, $label ) ) {
			$score += 3;
		} elseif ( preg_match( $pattern, $title ) ) {
			$score += 2;
		} elseif ( preg_match( $pattern, $rest ) ) {
			++$score;
		} else {
			return 0;
		}
	}
	return $score;
}

/**
 * A readable label for one allowed value; image choices are named after their file.
 *
 * @param string|int $value Saved value.
 * @param mixed      $label Choice label or image URL.
 * @return string
 */
function buddyx_ability_choice_label( $value, $label ) {
	$label = is_array( $label ) ? ( $label['name'] ?? $label['label'] ?? $value ) : $label;
	$text  = (string) $label;
	if ( wp_http_validate_url( $text ) || preg_match( '/\.(svg|png|jpe?g|webp|gif)$/i', $text ) ) {
		$text = ucfirst( str_replace( array( '-', '_' ), ' ', pathinfo( (string) wp_parse_url( $text, PHP_URL_PATH ), PATHINFO_FILENAME ) ) );
	}
	return buddyx_ability_plain( $text );
}

/**
 * Abilities other than the settings that change what the search words describe.
 *
 * @param string[] $words Lower-case search words.
 * @return array<int, array{ability: string, for: string}>
 */
function buddyx_ability_see_also( $words ) {
	$topics = array(
		'buddyx/set-site-identity'    => array( '/^(logo|favicon|icon|site.?icon)/', __( 'The logo and the site icon (favicon).', 'buddyx' ) ),
		'buddyx/apply-color-scheme'   => array( '/^(palette|preset|scheme|skin)/', __( 'A ready-made color palette for the whole site.', 'buddyx' ) ),
		'buddyx/set-typography'       => array( '/^(font|typo|heading)/', __( 'The body and heading fonts.', 'buddyx' ) ),
		'buddyx/set-menu-location'    => array( '/^(menu|nav)/', __( 'Which menu shows in the header, footer or other places.', 'buddyx' ) ),
		'buddyx/set-footer-copyright' => array( '/^(copyright|footer.?text)/', __( 'The footer copyright text.', 'buddyx' ) ),
		'buddyx/apply-page-layout'    => array( '/^(sidebar|full.?width|layout|stretch)/', __( 'The layout of one page or post.', 'buddyx' ) ),
		'buddyx/insert-pattern'       => array( '/^(pattern|section)/', __( 'Adding a ready-made BuddyX section to a page.', 'buddyx' ) ),
	);
	$out    = array();
	foreach ( $topics as $ability => $topic ) {
		foreach ( $words as $word ) {
			if ( preg_match( $topic[0], $word ) ) {
				$out[] = array(
					'ability' => $ability,
					'for'     => $topic[1],
				);
				break;
			}
		}
	}
	return $out;
}

/**
 * Execute buddyx/get-settings.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_get_settings( $input = array() ) {
	$only   = (string) ( $input['section'] ?? '' );
	$words  = array_values( array_filter( preg_split( '/[^\p{L}\p{N}]+/u', strtolower( (string) ( $input['search'] ?? '' ) ) ), static fn( $w ) => strlen( $w ) > 2 || preg_match( '/^h[1-6]$/', $w ) ) );
	$fields = buddyx_ability_settings_fields();
	if ( '' !== $only ) {
		$fields = array_filter( $fields, static fn( $field ) => (string) ( $field['section'] ?? '' ) === $only );
	}
	if ( $words ) {
		$scores = array();
		foreach ( $fields as $id => $field ) {
			$score = buddyx_ability_setting_score( $words, $field );
			if ( $score ) {
				$scores[ $id ] = $score;
			}
		}
		arsort( $scores );
		$best = array();
		foreach ( array_keys( array_slice( $scores, 0, 20, true ) ) as $id ) {
			$best[ $id ] = $fields[ $id ]; // Best match first.
		}
		$fields = $best;
	}
	$manager = buddyx_ability_customizer();
	$out     = array();
	foreach ( $fields as $id => $field ) {
		$section = (string) ( $field['section'] ?? '' );
		$object  = $manager->get_section( $section );
		if ( ! isset( $out[ $section ] ) ) {
			$out[ $section ] = array(
				'id'       => $section,
				'title'    => buddyx_ability_plain( $object ? $object->title : $section ),
				'panel'    => $object ? (string) $object->panel : '',
				'where'    => buddyx_ability_section_where( $section ),
				'link'     => buddyx_ability_customize_link( $section ),
				'settings' => array(),
			);
		}
		$default = $field['default'] ?? '';
		$setting = array(
			'id'          => $id,
			'label'       => buddyx_ability_plain( $field['label'] ?? $id ),
			'description' => buddyx_ability_plain( $field['description'] ?? '' ),
			'type'        => (string) $field['_type'],
			'value'       => buddyx_ability_setting_value( $id, $field ),
			'default'     => $default,
		);
		if ( null !== buddyx_ability_setting_choices( $field ) ) {
			$setting['choices'] = array();
			foreach ( $field['choices'] as $value => $label ) {
				$setting['choices'][] = array(
					'value' => (string) $value,
					'label' => buddyx_ability_choice_label( $value, $label ),
				);
			}
		}
		$out[ $section ]['settings'][] = $setting;
	}
	if ( '' !== $only && ! $out && ! $words ) {
		return new WP_Error( 'buddyx_unknown_section', __( 'That Customizer section has no settings an agent may read.', 'buddyx' ), array( 'status' => 400 ) );
	}
	return array(
		'sections' => array_values( $out ),
		'see_also' => buddyx_ability_see_also( $words ),
	);
}

/**
 * Check and clean one value of the theme's own settings, as its Customizer control and sanitizer would save it. The
 * sanitizers alone are not enough: most turn a wrong value into an empty or "off" one without saying so.
 *
 * @param array<string, mixed> $field Field args.
 * @param mixed                $value New value.
 * @param mixed                $saved Value saved now, or null.
 * @param bool                 $whole Whether the parts not given are dropped instead of kept.
 * @return mixed|WP_Error Clean value.
 */
function buddyx_ability_clean_setting( $field, $value, $saved, $whole = false ) {
	$bad   = static fn( $message ) => new WP_Error( 'buddyx_invalid_value', $message );
	$type  = $field['_type'];
	$parts = in_array( $type, array( 'typography', 'background' ), true );
	$lists = in_array( $type, array( 'repeater', 'sortable' ), true );
	if ( null !== $saved && $value === $saved ) {
		return $value; // Already so: also a value an older version saved.
	}
	if ( ! $parts && ! $lists && ! is_scalar( $value ) ) {
		return $bad( __( 'This setting takes one value, not a list.', 'buddyx' ) );
	}
	switch ( $type ) {
		case 'switch':
		case 'checkbox':
			if ( ! is_bool( $value ) && ! in_array( strtolower( (string) $value ), array( '1', 'on', 'yes', 'true', 'enable', '0', 'off', 'no', 'false', 'disable', '' ), true ) ) {
				return $bad( __( 'Use true or false.', 'buddyx' ) );
			}
			break;
		case 'slider':
			$min  = (float) ( $field['choices']['min'] ?? 0 );
			$max  = (float) ( $field['choices']['max'] ?? 100 );
			$unit = (string) ( $field['choices']['unit'] ?? 'px' );
			if ( ! preg_match( '/^(-?\d+(?:\.\d+)?)\s*([a-z%]*)$/i', trim( (string) $value ), $m ) || ( '' !== $m[2] && strtolower( $m[2] ) !== $unit ) || (float) $m[1] < $min || (float) $m[1] > $max ) {
				/* translators: 1: lowest number, 2: highest number. */
				return $bad( sprintf( __( 'Use a number from %1$s to %2$s.', 'buddyx' ), $min, $max ) );
			}
			// Only CSS units are stored with the number, as the slider in customizer-controls.js does.
			$value = $m[1] . ( in_array( $unit, array( 'px', 'em', 'rem', '%', 'vh', 'vw', 'ch', 's', 'ms' ), true ) ? $unit : '' );
			break;
		case 'dimension':
			if ( is_numeric( $value ) ) {
				$value .= 'px'; // A bare number is not a CSS length.
			}
			break;
		case 'image':
		case 'upload':
			if ( is_numeric( $value ) && (int) $value ) {
				if ( ! wp_attachment_is_image( (int) $value ) ) {
					return $bad( __( 'That attachment is not an image in the Media Library.', 'buddyx' ) );
				}
				$value = (string) wp_get_attachment_url( (int) $value );
			} elseif ( is_numeric( $value ) ) {
				$value = '';
			}
			// Fall through: an address is checked the same way.
		case 'url':
			if ( '' !== (string) $value && ! preg_match( '#^(https?://[^\s/]|/)#i', (string) $value ) ) {
				return $bad( __( 'Use a full address starting with https://.', 'buddyx' ) );
			}
			break;
		case 'dropdown-pages':
			if ( ! is_numeric( $value ) && '' !== $value ) {
				return $bad( __( 'Use the ID of a published page, or 0 for none.', 'buddyx' ) );
			}
			break;
		case 'typography':
		case 'background':
			$known = 'typography' === $type
				? array( 'font-family', 'font-weight', 'variant', 'font-size', 'line-height', 'letter-spacing', 'text-transform', 'font-style', 'text-align', 'text-decoration', 'color' )
				: array( 'background-color', 'background-image', 'background-repeat', 'background-position', 'background-size', 'background-attachment' );
			if ( is_object( $value ) ) {
				$value = (array) $value;
			}
			if ( $whole && is_array( $value ) ) {
				$value = array_filter( $value, 'is_scalar' ); // Undo gives back what was saved, also a font no longer offered; the sanitizer keeps the known parts.
				break;
			}
			if ( ! is_array( $value ) || ! $value || array_diff( array_keys( $value ), $known ) || array_filter( $value, static fn( $part ) => ! is_scalar( $part ) ) ) {
				/* translators: %s: comma-separated part names, e.g. font-family, font-size. */
				return $bad( sprintf( __( 'Give one or more of these parts: %s.', 'buddyx' ), implode( ', ', $known ) ) );
			}
			if ( isset( $value['font-family'] ) ) {
				$value['font-family'] = buddyx_ability_font_family( (string) $value['font-family'] );
				if ( null === $value['font-family'] ) {
					return $bad( __( 'That font is not offered in the Customizer\'s Typography settings.', 'buddyx' ) );
				}
			}
			if ( is_numeric( $value['font-size'] ?? '' ) ) {
				$value['font-size'] .= 'px';
			}
			if ( '' !== (string) ( $value['font-size'] ?? '' ) && '' === \BuddyX\Buddyx\Customizer_Framework\Field::sanitize_dimension( $value['font-size'] ) ) {
				return $bad( __( 'Use a font size such as 18px or 1.2rem.', 'buddyx' ) );
			}
			foreach ( array( 'color', 'background-color' ) as $part ) {
				if ( '' !== (string) ( $value[ $part ] ?? '' ) && '' === \BuddyX\Buddyx\Customizer_Framework\Field::sanitize_color_alpha( $value[ $part ] ) ) {
					return $bad( __( 'Use a color such as #1a73e8.', 'buddyx' ) );
				}
			}
			// The Customizer always saves every part, so the ones not given keep their value.
			$value = array_merge( (array) ( $field['default'] ?? array() ), is_array( $saved ) ? $saved : array(), $value );
			break;
		case 'repeater':
		case 'sortable':
			$rows = is_string( $value ) ? json_decode( $value, true ) : json_decode( (string) wp_json_encode( $value ), true );
			if ( ! is_array( $rows ) || ( $rows && ! array_is_list( $rows ) ) ) {
				return $bad( __( 'This setting takes a list.', 'buddyx' ) );
			}
			$allowed = 'sortable' === $type ? array_map( 'strval', array_keys( (array) ( $field['choices'] ?? array() ) ) ) : array();
			if ( $allowed && array_diff( array_map( static fn( $row ) => is_scalar( $row ) ? (string) $row : '?', $rows ), $allowed ) ) {
				/* translators: %s: comma-separated allowed values. */
				return $bad( sprintf( __( 'Use a list of: %s.', 'buddyx' ), implode( ', ', $allowed ) ) );
			}
			$urls = array_keys( wp_list_filter( (array) ( $field['fields'] ?? array() ), array( 'type' => 'url' ) ) );
			foreach ( $rows as $row ) {
				foreach ( $urls as $part ) {
					$url = is_array( $row ) ? ( $row[ $part ] ?? '' ) : '';
					if ( ! is_string( $url ) || ( '' !== $url && '' === esc_url_raw( $url ) ) ) {
						return $bad( __( 'Use a full address starting with https://.', 'buddyx' ) );
					}
				}
			}
			$value = $rows;
			break;
	}
	$clean = call_user_func( \BuddyX\Buddyx\Customizer_Framework\Field::resolve_sanitize_callback( $type, $field ), $value );
	// A sanitizer returns null or '' for a value it rejects; '' given on purpose clears the setting.
	if ( null === $clean || ( '' === $clean && is_scalar( $value ) && '' !== trim( (string) $value ) ) ) {
		return $bad( 'color' === $type ? __( 'Use a color such as #1a73e8.', 'buddyx' ) : __( 'That value is not valid for this setting.', 'buddyx' ) );
	}
	return $clean;
}

/**
 * Settings the Customizer changes together: picking a Style Preset fills in the colors.
 * A setting given in the same call keeps the value given.
 *
 * @param array<string, mixed>                $values Setting ID => new value, null for its default.
 * @param array<string, array<string, mixed>> $fields Field args by setting ID.
 * @return array<string, mixed>
 */
function buddyx_ability_linked_settings( $values, $fields ) {
	$linked = array();
	if ( array_key_exists( 'site_style_variation', $values ) ) {
		$linked = buddyx_ability_palette_values( (string) $values['site_style_variation'] );
	}
	return $values + array_intersect_key( array_combine( array_map( 'buddyx_ability_setting_id', array_keys( $linked ) ), $linked ), $fields );
}

/**
 * Check a value for a setting of WordPress core or a plugin before its own Customizer setting cleans it: many of those
 * turn a wrong value into another one (a page as the logo, "maybe" into off) instead of refusing it.
 *
 * @param array<string, mixed> $field Field args.
 * @param mixed                $value New value.
 * @return mixed|WP_Error The value to hand to the Customizer setting.
 */
function buddyx_ability_check_core_value( $field, $value ) {
	$bad     = static fn( $message ) => new WP_Error( 'buddyx_invalid_value', $message );
	$setting = buddyx_ability_customizer()->get_setting( $field['_setting'] );
	if ( ! is_scalar( $value ) ) {
		return is_scalar( $setting->value() ) || null === $setting->value() ? $bad( __( 'This setting takes one value, not a list.', 'buddyx' ) ) : $value;
	}
	$numeric = is_numeric( $value );
	switch ( $field['_type'] ) {
		case 'checkbox':
			$bool = filter_var( $value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
			if ( 'header_textcolor' === $field['_setting'] ) {
				// "Display Site Title and Tagline" is saved as a color, or as "blank" when they are hidden.
				if ( null === $bool ) {
					return 'blank' === $value || sanitize_hex_color_no_hash( ltrim( (string) $value, '#' ) ) ? $value : $bad( __( 'Use true or false.', 'buddyx' ) );
				}
				$shown = 'blank' !== $setting->value() ? $setting->value() : ( 'blank' === $setting->default ? '' : $setting->default );
				return $bool ? $shown : 'blank';
			}
			return $bool ?? $bad( __( 'Use true or false.', 'buddyx' ) );
		case 'cropped_image':
		case 'site_icon':
			return '' === $value || ( $numeric && ( ! (int) $value || wp_attachment_is_image( (int) $value ) ) ) ? $value : $bad( __( 'Use the ID of an image in the Media Library, or 0 for none.', 'buddyx' ) );
		case 'image':
		case 'background':
			if ( $numeric ) {
				if ( (int) $value && ! wp_attachment_is_image( (int) $value ) ) {
					return $bad( __( 'That attachment is not an image in the Media Library.', 'buddyx' ) );
				}
				return (int) $value ? (string) wp_get_attachment_url( (int) $value ) : '';
			}
			return '' === $value || preg_match( '#^(https?://[^\s/]|/)#i', (string) $value ) ? $value : $bad( __( 'Use a full address starting with https://.', 'buddyx' ) );
	}
	return $value;
}

/**
 * Execute buddyx/update-settings: every value is checked and cleaned first, then all are saved, or none.
 * Settings in reset go back to their default.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_update_settings( $input ) {
	$fields  = buddyx_ability_settings_fields();
	$errors  = array();
	$changes = array();
	$undo    = array(
		'settings' => array(),
		'reset'    => array(),
	);
	$whole   = array();
	$values  = array();
	foreach ( (array) ( $input['settings'] ?? array() ) as $id => $value ) {
		$values[ buddyx_ability_setting_id( (string) $id ) ] = $value; // The Customizer's own ID works too.
	}
	foreach ( array_map( 'buddyx_ability_setting_id', array_map( 'strval', (array) ( $input['reset'] ?? array() ) ) ) as $id ) {
		if ( is_array( $values[ $id ] ?? null ) || is_object( $values[ $id ] ?? null ) ) {
			$whole[ $id ] = true; // Reset first, then given: the parts not given do not stay.
		} else {
			$values[ (string) $id ] = null; // Null marks a reset below.
		}
	}
	if ( ! $values ) {
		return new WP_Error( 'buddyx_nothing_to_change', __( 'Give settings to change or settings to reset.', 'buddyx' ), array( 'status' => 400 ) );
	}
	$mods = (array) get_theme_mods(); // As saved, before any filter.
	foreach ( $fields as $id => $field ) {
		list( $root, $part ) = buddyx_ability_mod_path( (string) $id );
		if ( empty( $field['_core'] ) && '' !== $part && isset( $mods[ $root ][ $part ] ) ) {
			$mods[ $id ] = $mods[ $root ][ $part ];
		}
	}
	$keep   = static function ( $id ) use ( &$undo, $mods ) {
		// Undo brings the setting back exactly as saved now.
		if ( array_key_exists( $id, $mods ) ) {
			$undo['settings'][ $id ] = $mods[ $id ];
		}
		if ( ! array_key_exists( $id, $mods ) || is_array( $mods[ $id ] ) ) {
			$undo['reset'][] = $id;
		}
	};
	$values = buddyx_ability_linked_settings( $values, $fields );
	uksort( $values, static fn( $a, $b ) => str_contains( (string) $a, '.' ) <=> str_contains( (string) $b, '.' ) ); // A text color after the font setting it is part of.
	foreach ( $values as $id => $value ) {
		$id = (string) $id;
		if ( ! isset( $fields[ $id ] ) ) {
			$errors[ $id ] = __( 'Not a setting an agent may change. Find the right one with buddyx/get-settings and a few words of what to change.', 'buddyx' );
			continue;
		}
		$field   = $fields[ $id ];
		$core    = ! empty( $field['_core'] );
		$default = $field['default'] ?? '';
		$choices = buddyx_ability_setting_choices( $field );
		if ( null === $value ) {
			$clean = $default;
		} elseif ( null !== $choices && ( ! is_scalar( $value ) || ! in_array( (string) $value, $choices, true ) ) && ( $mods[ $id ] ?? null ) !== $value ) {
			/* translators: %s: comma-separated allowed values. */
			$clean = new WP_Error( 'buddyx_invalid_value', sprintf( __( 'Use one of: %s.', 'buddyx' ), implode( ', ', array_map( static fn( $choice ) => '' === $choice ? '""' : $choice, $choices ) ) ) );
		} elseif ( $core ) {
			$setting = buddyx_ability_customizer()->get_setting( $field['_setting'] );
			$valid   = buddyx_ability_check_core_value( $field, $value );
			$value   = is_wp_error( $valid ) ? $value : $valid;
			$valid   = is_wp_error( $valid ) ? $valid : $setting->validate( $value );
			$clean   = is_wp_error( $valid ) ? $valid : $setting->sanitize( $value );
			if ( 'nav_menu_location' === $field['_type'] && $clean && ! wp_get_nav_menu_object( $clean ) ) {
				$clean = new WP_Error( 'buddyx_unknown_menu', __( 'That menu does not exist.', 'buddyx' ) ); // As buddyx/set-menu-location.
			}
		} else {
			$clean = buddyx_ability_clean_setting( $field, $value, $mods[ $id ] ?? null, isset( $whole[ $id ] ) );
		}
		// A page dropdown takes a published page, as the Customizer lists.
		if ( 'dropdown-pages' === $field['_type'] && null !== $value && $clean && ! is_wp_error( $clean ) && ( 'page' !== get_post_type( (int) $clean ) || 'publish' !== get_post_status( (int) $clean ) ) ) {
			$clean = new WP_Error( 'buddyx_invalid_value', __( 'Use the ID of a published page, or 0 for none.', 'buddyx' ) );
		}
		if ( is_wp_error( $clean ) || ( null === $clean && null !== $value ) ) {
			$errors[ $id ] = is_wp_error( $clean ) ? $clean->get_error_message() : __( 'That value is not valid for this setting.', 'buddyx' );
			continue;
		}
		$old   = buddyx_ability_setting_value( $id, $field );
		$raw   = $core ? buddyx_ability_customizer()->get_setting( $field['_setting'] )->value() : $old;
		$saved = $core || array_key_exists( $id, $mods );
		$root  = (string) strstr( $id, '.', true );
		$fresh = '' !== $root && ( isset( $whole[ $root ] ) || ( array_key_exists( $root, $values ) && null === $values[ $root ] ) ); // Its setting is reset in this call, so an equal value still has to be saved.
		if ( ! $fresh && ( $saved ? $raw === $clean && ( $core || null !== $value ) : null === $value ) ) {
			continue; // Changes nothing.
		}
		if ( $core ) {
			$undo['settings'][ $id ] = $raw;
		} else {
			$keep( $id );
		}
		$changes[] = array(
			'id'    => $id,
			'label' => buddyx_ability_plain( $field['label'] ?? $id ),
			'where' => buddyx_ability_section_where( (string) ( $field['section'] ?? '' ) ),
			'old'   => $old,
			'new'   => $clean,
			'reset' => null === $value,
		);
	}
	if ( $errors ) {
		return new WP_Error(
			'buddyx_invalid_settings',
			__( 'Some settings were refused, so nothing was saved.', 'buddyx' ),
			array(
				'status' => 400,
				'errors' => $errors,
			)
		);
	}
	// Putting an old preset back fills in its settings again, so undo lists each of them as it is saved now.
	foreach ( array_keys( buddyx_ability_linked_settings( $undo['settings'] + array_fill_keys( $undo['reset'], null ), $fields ) ) as $id ) {
		if ( array_key_exists( $id, $undo['settings'] ) || in_array( $id, $undo['reset'], true ) ) {
			continue;
		}
		$keep( $id );
	}
	$dry_run = rest_sanitize_boolean( $input['dry_run'] ?? false ); // WordPress 6.9 and 7.0 pass "false" from the address as text.
	foreach ( $changes as $i => $change ) {
		if ( ! $dry_run ) {
			if ( ! empty( $fields[ $change['id'] ]['_core'] ) ) {
				// Saved as a Customizer publish saves it, so core and plugin save hooks run.
				$manager = buddyx_ability_customizer();
				$setting = $fields[ $change['id'] ]['_setting'];
				$manager->set_post_value( $setting, $change['new'] );
				$manager->get_setting( $setting )->save();
			} else {
				list( $root, $part ) = buddyx_ability_mod_path( $change['id'] );
				$new                 = $change['reset'] ? null : $change['new'];
				if ( '' !== $part ) {
					$parts          = (array) ( get_theme_mods()[ $root ] ?? array() );
					$parts[ $part ] = $new;
					$new            = array_filter( $parts, static fn( $value ) => null !== $value ) ?: null; // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- An empty setting is removed.
				}
				if ( null === $new ) {
					remove_theme_mod( $root );
				} else {
					set_theme_mod( $root, $new );
				}
			}
		}
		if ( is_bool( $change['old'] ) && 'header_textcolor' === $change['id'] ) {
			$changes[ $i ]['new'] = 'blank' !== $change['new'];
		}
		unset( $changes[ $i ]['reset'] );
	}
	if ( ! $dry_run ) {
		/** This action is documented in wp-includes/class-wp-customize-manager.php */
		do_action( 'customize_save_after', buddyx_ability_customizer() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook: the theme cleans saved colors and fetches fonts on it, and caches clear.
		// That clean-up also drops saved font parts equal to the new style's own; undo puts those back too.
		$after = (array) get_theme_mods();
		foreach ( array_diff_key( array_intersect_key( $mods, $fields ), $undo['settings'], array_flip( $undo['reset'] ) ) as $id => $was ) {
			if ( ! str_contains( $id, '.' ) && ( $after[ $id ] ?? null ) !== $was ) { // A part is undone with its setting.
				$keep( $id );
			}
		}
	}
	$undo['settings'] = (object) $undo['settings'];
	return array(
		'dry_run' => $dry_run,
		'changes' => $changes,
		'undo'    => $undo,
	);
}

/**
 * Execute buddyx/list-patterns: the BuddyX patterns in the core pattern registry.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>
 */
function buddyx_ability_list_patterns( $input = array() ) {
	$category = (string) ( $input['category'] ?? '' );
	$patterns = array();
	foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
		$categories = array_values( (array) ( $pattern['categories'] ?? array() ) );
		if ( ! preg_match( '#^buddyx(-pro)?/#', $pattern['name'] ) || ( '' !== $category && ! in_array( $category, $categories, true ) ) ) {
			continue;
		}
		$patterns[] = array(
			'name'        => $pattern['name'],
			'title'       => (string) $pattern['title'],
			'description' => (string) ( $pattern['description'] ?? '' ),
			'categories'  => $categories,
		);
	}
	return array( 'patterns' => $patterns );
}

/**
 * Execute buddyx/insert-pattern.
 *
 * @param array $input Ability input.
 * @return array<string, mixed>|WP_Error
 */
function buddyx_ability_insert_pattern( $input ) {
	$post     = get_post( (int) $input['post_id'] );
	$name     = (string) $input['pattern'];
	$position = 'start' === ( $input['position'] ?? 'end' ) ? 'start' : 'end';
	$pattern  = WP_Block_Patterns_Registry::get_instance()->get_registered( $name );
	if ( ! $post ) {
		return new WP_Error( 'buddyx_no_post', __( 'That page does not exist.', 'buddyx' ), array( 'status' => 404 ) );
	}
	if ( ! $pattern || ! preg_match( '#^buddyx(-pro)?/#', $name ) ) {
		return new WP_Error( 'buddyx_unknown_pattern', __( 'No BuddyX pattern has that name. Use buddyx/list-patterns.', 'buddyx' ), array( 'status' => 400 ) );
	}
	if ( ! function_exists( 'wp_check_post_lock' ) ) {
		require_once ABSPATH . 'wp-admin/includes/post.php';
	}
	if ( ! use_block_editor_for_post( $post ) ) {
		return new WP_Error( 'buddyx_not_block_editor', __( 'This page is not edited in the block editor, so a pattern cannot be added to it.', 'buddyx' ), array( 'status' => 400 ) );
	}
	$editor = wp_check_post_lock( $post->ID );
	if ( $editor ) {
		$user = get_userdata( $editor );
		/* translators: %s: name of the person editing the page. */
		return new WP_Error( 'buddyx_post_locked', sprintf( __( '%s is editing this page right now. Try again when they are done.', 'buddyx' ), $user ? $user->display_name : __( 'Someone', 'buddyx' ) ), array( 'status' => 409 ) );
	}

	// Keep the page as it is now, so the change can be undone from the editor's revisions. WordPress skips a revision
	// that would match the latest one, which then already holds the page as it is.
	$revision = wp_save_post_revision( $post->ID );
	if ( is_wp_error( $revision ) ) {
		return $revision; // No saved copy, so no change that cannot be undone.
	}
	if ( ! $revision && wp_revisions_enabled( $post ) ) {
		$revision = (int) key( wp_get_post_revisions( $post->ID, array( 'posts_per_page' => 1 ) ) );
	}
	$content = 'start' === $position ? $pattern['content'] . "\n\n" . $post->post_content : $post->post_content . "\n\n" . $pattern['content'];
	$updated = wp_update_post(
		wp_slash(
			array(
				'ID'           => $post->ID,
				'post_content' => trim( $content ),
			)
		),
		true
	);
	if ( is_wp_error( $updated ) ) {
		return $updated;
	}
	return array(
		'post_id'     => $post->ID,
		'pattern'     => $name,
		'position'    => $position,
		'revision_id' => (int) $revision,
	) + buddyx_ability_page_links( $post->ID );
}
