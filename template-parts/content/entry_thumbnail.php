<?php
/**
 * Template part for displaying a post's featured image
 *
 * @package buddyx
 */

namespace BuddyX\Buddyx;

// Audio or video attachments can have featured images, so they need to be specifically checked.
$support_slug = get_post_type();
if ( 'attachment' === $support_slug ) {
	if ( wp_attachment_is( 'audio' ) ) {
		$support_slug .= ':audio';
	} elseif ( wp_attachment_is( 'video' ) ) {
		$support_slug .= ':video';
	}
}

if ( post_password_required() || ! post_type_supports( $support_slug, 'thumbnail' ) ) {
	return;
}

// Cards only: a gallery post without a featured image shows its first gallery image.
$gallery_cover_id = 0;
if ( ! has_post_thumbnail() ) {
	if ( ! is_singular( get_post_type() ) && has_post_format( 'gallery' ) ) {
		$gallery_ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), '_buddyx_image_gallery', true ) ) ), 'wp_attachment_is_image' );
		if ( $gallery_ids ) {
			$gallery_cover_id = (int) reset( $gallery_ids );
		}
	}
	if ( ! $gallery_cover_id ) {
		return;
	}
}

if ( is_singular( get_post_type() ) ) {
	?>
	<div class="post-thumbnail">
		<?php the_post_thumbnail( 'buddyx-large', array( 'class' => 'skip-lazy' ) ); ?>
	</div><!-- .post-thumbnail -->
	<?php
} else {

	$post_layout = get_theme_mod( 'blog_layout_option', buddyx_defaults( 'blog-layout-option' ) );

	if ( 'grid-layout' === $post_layout ) {
		$blog_grid_columns = get_theme_mod( 'blog_grid_columns', buddyx_defaults( 'blog-grid-columns' ) );
		if ( 'two-column' === $blog_grid_columns ) {
			$thumbnail_size = 'buddyx-col-two';
		} else {
			$thumbnail_size = 'buddyx-featured';
		}
	} elseif ( 'masonry-layout' === $post_layout ) {
		$post_per_row = get_theme_mod( 'post_per_row', buddyx_defaults( 'post-per-row' ) );

		if ( 'buddyx-masonry-2' === $post_per_row ) {
			$thumbnail_size = 'buddyx-col-two';
		} else {
			$thumbnail_size = 'buddyx-col-three';
		}
	} elseif ( 'list-layout' === $post_layout ) {
		$thumbnail_size = 'buddyx-list';
	} else {
		$thumbnail_size = 'buddyx-large';
	}

	?>
	<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php
		global $wp_query;
		$image_attrs = array( 'alt' => the_title_attribute( array( 'echo' => false ) ) );
		if ( 0 === $wp_query->current_post ) {
			$image_attrs['class'] = 'skip-lazy';
		}
		if ( $gallery_cover_id ) {
			echo wp_kses_post( wp_get_attachment_image( $gallery_cover_id, $thumbnail_size, false, $image_attrs ) );
		} else {
			the_post_thumbnail( $thumbnail_size, $image_attrs );
		}
		?>
	</a><!-- .post-thumbnail -->
	<?php
}
