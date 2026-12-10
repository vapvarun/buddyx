/* global jQuery */
/**
 * Post Format Settings meta box: shows the fields for the chosen post format
 * and manages the gallery images (add, reorder, remove).
 *
 * @param {jQuery} $    jQuery.
 * @param {Object} l10n Translated strings from buddyxPostFormatMetaBox.
 */
(function ($, l10n) {
	'use strict';
	const formats = ['video', 'audio', 'quote', 'link', 'gallery'];

	$('#buddyx_postformat_settings').hide();

	// Show the settings for one format and hide the rest.
	function showFormat(format) {
		$(
			'.buddyx_video_format_setting, .buddyx_audio_format_setting, .buddyx_quote_format_setting, .buddyx_link_format_setting, .buddyx_gallery_format_setting'
		).hide();
		if (formats.includes(format)) {
			$('#buddyx_postformat_settings').show();
			$('.buddyx_' + format + '_format_setting').show();
		} else {
			$('#buddyx_postformat_settings').hide();
		}
	}

	$(document).ready(function () {
		let postFormat = $('input[name=post_format]:checked').val();
		if (typeof postFormat === 'undefined') {
			postFormat = $('#buddyx_post_format').val();
		}
		showFormat(postFormat);

		// Classic editor: the Format radio buttons.
		$(document).on('change', 'input[name=post_format]', function () {
			showFormat($(this).val());
		});

		// Block editor: follow the post's format in the editor store, whatever control changed it.
		const wpData = window.wp && window.wp.data;
		if (wpData && wpData.select('core/editor')) {
			let current = wpData
				.select('core/editor')
				.getEditedPostAttribute('format');
			wpData.subscribe(function () {
				const format = wpData
					.select('core/editor')
					.getEditedPostAttribute('format');
				if (format !== current) {
					current = format;
					showFormat(format);
				}
			});
		}

		/* Uploading files */
		let imageGalleryFrame;
		const $imageGalleryIds = $('#buddyx_image_gallery');
		const $imagesGallery = $('#images_gallery_container ul.images_gallery');

		// Rebuild the hidden field from the gallery items, in their current order.
		function syncGalleryIds() {
			let attachmentIds = '';
			$('#images_gallery_container ul li.image')
				.css('cursor', 'default')
				.each(function () {
					attachmentIds += $(this).attr('data-attachment_id') + ',';
				});
			$imageGalleryIds.val(attachmentIds);
		}

		$('.add_buddyx_images').on('click', 'a', function (event) {
			event.preventDefault();
			/* If the media frame already exists, reopen it. */
			if (imageGalleryFrame) {
				imageGalleryFrame.open();
				return;
			}
			let attachmentIds = $imageGalleryIds.val();
			/* Create the media frame. */
			imageGalleryFrame = window.wp.media.frames.downloadable_file =
				window.wp.media({
					title: l10n.addGalleryTitle,
					button: {
						text: l10n.addGalleryButton,
					},
					multiple: true,
				});
			/* When an image is selected, run a callback. */
			imageGalleryFrame.on('select', function () {
				const selection = imageGalleryFrame.state().get('selection');
				selection.each(function (model) {
					const attachment = model.toJSON();
					if (!attachment.id) {
						return;
					}
					attachmentIds = attachmentIds
						? attachmentIds + ',' + attachment.id
						: attachment.id;
					const $item = $(
						'<li class="image">' +
							'<div class="attachment-preview type-image"><div class="thumbnail"><div class="centered"></div></div></div>' +
							'<div class="actions"><a href="#" class="delete"><i class="dashicons dashicons-no"></i></a></div>' +
							'</li>'
					);
					$item.attr('data-attachment_id', attachment.id);
					$item.find('a.delete').attr('title', l10n.deleteImage);
					// Alt text is user input: set it as an attribute, never concatenate it into HTML.
					$item.find('.centered').append(
						$('<img>').attr({
							src: attachment.url,
							alt: attachment.alt || '',
						})
					);
					$imagesGallery.append($item);
				});
				$imageGalleryIds.val(attachmentIds);
			});
			/* Finally, open the modal. */
			imageGalleryFrame.open();
		});

		/* Image ordering */
		$imagesGallery.sortable({
			items: 'li.image',
			cursor: 'move',
			scrollSensitivity: 40,
			forcePlaceholderSize: true,
			forceHelperSize: false,
			helper: 'clone',
			opacity: 0.65,
			placeholder: 'wc-metabox-sortable-placeholder',
			start(event, ui) {
				ui.item.css('background-color', '#f6f6f6');
			},
			stop(event, ui) {
				ui.item.removeAttr('style');
			},
			update: syncGalleryIds,
		});

		/* Remove images */
		$('#images_gallery_container').on('click', 'a.delete', function () {
			$(this).closest('li.image').remove();
			syncGalleryIds();
			return false;
		});

		$('.buddyx_upload_media').on('click', function (event) {
			event.preventDefault();
			/* If the media frame already exists, reopen it. */
			if (imageGalleryFrame) {
				imageGalleryFrame.open();
				return;
			}
			const mediaId = $(this).data('id');
			/* Create the media frame. */
			imageGalleryFrame = window.wp.media.frames.downloadable_file =
				window.wp.media({
					title: l10n.addMediaTitle,
					button: {
						text: l10n.addMediaButton,
					},
					multiple: true,
				});
			/* When an image is selected, run a callback. */
			imageGalleryFrame.on('select', function () {
				const selection = imageGalleryFrame.state().get('selection');
				selection.each(function (model) {
					const attachment = model.toJSON();
					if (attachment.id) {
						$('#' + mediaId).val(attachment.url);
					}
				});
			});
			/* Finally, open the modal. */
			imageGalleryFrame.open();
		});
	});
})(jQuery, window.buddyxPostFormatMetaBox);
