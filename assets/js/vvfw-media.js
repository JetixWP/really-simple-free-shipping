/**
 * File fsfw-media.js.
 *
 * Plugin media script.
 *
 * @package FSFW
 */

(function($, FSFW ){
	$(
		function() {
			// Selecting audio.
			$( 'body' ).on(
				'click',
				'.fsfw-upload-video-btn',
				function (e) {
					e.preventDefault();
					var button     = $( this ),
					customUploader = wp.media(
						{
							title: FSFW.uploader_title,
							library: {
								type: 'video'
							},
							button: {
								text: FSFW.uploader_btn_text // button label text.
							},
							multiple: false // for multiple image selection set to true.
						}
					).on(
						'select',
						function () { // it also has "open" and "close" events.
							var attachment = customUploader.state().get( 'selection' ).first().toJSON();
							$( button ).removeClass( 'button' ).html( '<video controls="" src="' + attachment.url + '"></video>' ).next().val( attachment.id ).next().show();
						}
					)
					.open();
				}
			);

			// Removing audio.
			$( 'body' ).on(
				'click',
				'.remove-video',
				function () {
					$( this ).hide().prev().val( '' ).prev().addClass( 'button' ).html( 'Upload Video' );
					return false;
				}
			);

			// Toggles video input source.
			function toggleVideoInput( val, type, self, embed ) {
				if ( 'self' === val ) {
					$( self ).show();
					$( embed ).hide();
				} else {
					$( embed ).show();
					$( self ).hide();
				}
			}

			const fsfwTypes = [ '.fsfw-variations' ];

			fsfwTypes.forEach(
				function ( type ) {
					toggleVideoInput( $( `${type} > input[type=radio][name^=rsfv_source]:checked` ).val(), type, `${type} .fsfw-self`, `${type} .fsfw-embed` );

					$( `${type} > input[type=radio][name^=rsfv_source]` ).on(
						'change',
						function() {
							toggleVideoInput( $( this ).val(), type, $( this ).parent().find( '.fsfw-self' ), $( this ).parent().find( '.fsfw-embed' ) );
						}
					);

					const variationsContainer = document.querySelector('.woocommerce_variations');
					const observer = new MutationObserver(function(mutations) {
						const variations = $(`${type} > input[type=radio][name^=rsfv_source]:checked`);

						console.log( variations );
						if (variations.length > 0) {
							for (let i = 0; i < variations.length; i++) {
								toggleVideoInput(
									$(variations[i]).val(),
									type,
									$(variations[i]).parent().find('.fsfw-self'),
									$(variations[i]).parent().find('.fsfw-embed')
								);
							}
						}
					});

					observer.observe(variationsContainer, {
						childList: true,  // Watch for changes in direct children
						subtree: true     // Watch for changes in descendants
					});

					$( '.woocommerce_variations' ).on(
						'change',
						`${type} > input[type=radio][name^=rsfv_source]`,
						function() {
							toggleVideoInput( $( this ).val(), type, $( this ).parent().find( '.fsfw-self' ), $( this ).parent().find( '.fsfw-embed' ) );
						}
					);
				}
			);

		}
	);
}( jQuery, FSFW ) );
