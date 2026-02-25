(function($) {
	'use strict';

	$(document).ready(function() {
		var frame;

		// Upload button
		$(document).on('click', '.tti-term-icon-upload', function(e) {
			e.preventDefault();
			var $wrap = $(this).closest('.tti-term-icon-wrap');

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: 'Select Topic Icon',
				button: { text: 'Use as Icon' },
				multiple: false,
				library: { type: 'image' }
			});

			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				var url = attachment.sizes && attachment.sizes.thumbnail
					? attachment.sizes.thumbnail.url
					: attachment.url;

				$wrap.find('.tti-term-icon-id').val(attachment.id);
				$wrap.find('.tti-term-icon-preview').html(
					'<img src="' + url + '" style="max-width:60px;height:auto;" />'
				);
				$wrap.find('.tti-term-icon-upload').text('Change Icon');
				$wrap.find('.tti-term-icon-remove').show();
			});

			frame.open();
		});

		// Remove button
		$(document).on('click', '.tti-term-icon-remove', function(e) {
			e.preventDefault();
			var $wrap = $(this).closest('.tti-term-icon-wrap');
			$wrap.find('.tti-term-icon-id').val('');
			$wrap.find('.tti-term-icon-preview').html('');
			$wrap.find('.tti-term-icon-upload').text('Upload Icon');
			$(this).hide();
		});

		// Reset form fields after adding a new term (AJAX response)
		$(document).ajaxSuccess(function(event, xhr, settings) {
			if (settings.data && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
				var $form = $('#addtag');
				$form.find('.tti-term-icon-id').val('');
				$form.find('.tti-term-icon-preview').html('');
				$form.find('.tti-term-icon-upload').text('Upload Icon');
				$form.find('.tti-term-icon-remove').hide();
			}
		});
	});
})(jQuery);
