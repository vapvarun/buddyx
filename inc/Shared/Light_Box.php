<?php
/**
 * Keeps blocks with a fixed light background readable in dark mode.
 *
 * Master copy lives in BuddyX free; BuddyX Pro receives it through
 * bin/sync-shared.sh. The using class must also use Color_Math.
 *
 * @package buddyx
 */

namespace BuddyX\Shared;

defined( 'ABSPATH' ) || exit;

/**
 * A box keeps the light color its owner picked, so what is inside it keeps the light mode colors too.
 */
trait Light_Box {

	/**
	 * Marks blocks that have a fixed light background and no text color of their own.
	 *
	 * @param string $html  Rendered block.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	public static function mark_light_box( $html, $block ) {
		$name  = (string) ( $block['blockName'] ?? '' );
		$attrs = $block['attrs'] ?? array();
		if ( 0 !== strpos( $name, 'core/' ) || in_array( $name, array( 'core/button', 'core/search', 'core/separator' ), true ) ) {
			return $html;
		}
		if ( ! empty( $attrs['textColor'] ) || ! empty( $attrs['style']['color']['text'] ) ) {
			return $html;
		}

		$color = $attrs['style']['color']['background'] ?? '';
		if ( '' === $color && ! empty( $attrs['backgroundColor'] ) ) {
			$color = self::fixed_palette_colors()[ $attrs['backgroundColor'] ] ?? '';
		}
		$rgba = is_string( $color ) ? self::color_to_rgba_tuple( $color ) : null;
		// Above 0.3 the light mode text reads better on the color than the dark mode text.
		if ( null === $rgba || $rgba[3] < 0.8 || self::rgb_luminance( array_slice( $rgba, 0, 3 ) ) <= 0.3 ) {
			return $html;
		}

		$tags = new \WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( array( 'class_name' => 'has-background' ) ) ) {
			$tags->add_class( 'bx-light-box' );
		}
		return $tags->get_updated_html();
	}

	/**
	 * Palette colors by slug, all origins.
	 *
	 * @return array<string,string>
	 */
	private static function palette_colors(): array {
		return array_column( array_merge( ...array_values( (array) wp_get_global_settings( array( 'color', 'palette' ) ) ) ), 'color', 'slug' );
	}

	/**
	 * Palette colors that stay the same in dark mode.
	 *
	 * @return array<string,string>
	 */
	private static function fixed_palette_colors(): array {
		return array_diff_key( self::palette_colors(), array_flip( array( 'base', 'base-2', 'base-3', 'contrast', 'contrast-2', 'contrast-3', 'tertiary', 'neutral', 'primary', 'secondary', 'accent', 'accent-2', 'surface-1', 'surface-2', 'surface-3' ) ) );
	}

	/**
	 * CSS that gives a marked box the light mode colors. The WordPress picture window paints
	 * itself white, so it gets them too. WCFM Store Setup is always light: no dark mode button there.
	 *
	 * @param string $light Light mode declarations.
	 * @return string
	 */
	private static function light_box_css( string $light ): string {
		foreach ( self::palette_colors() as $slug => $color ) {
			$light .= '--wp--preset--color--' . sanitize_key( $slug ) . ':' . $color . ';';
		}
		return '[data-bx-mode="dark"] :is(.bx-light-box,.media-modal){color-scheme:light;' . $light . 'color:var(--bx-color-fg);}'
			. '.wcfm-store-setup .bx-color-mode-toggle{display:none;}'; // That page has one look, so a switch would do nothing.
	}
}
