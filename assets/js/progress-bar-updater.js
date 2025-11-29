/**
 * Progress bar updater.
 */
( function( $, data ) {
	$(
		function() {
			
			const container = '.rs_free_shipping-full-progress-bar-container';

			function refreshPB(){
				// Re-fetch our custom AJAX
				$.post( data.ajax_url, {
					action      : 'rs_free_shipping_get_progress_bar',
					_ajax_nonce : data.nonce
				})
				.done( function(html){
					// replace all matching containers
					$(container).replaceWith( html );
				})
				.fail( function(){
					console.error('Progress bar AJAX failed');
				});
			}

			// Build the cart-fragment URL if you ever need it
			let fragmentURL = '';
			if ( window.wc_cart_fragments_params ) {
				fragmentURL = wc_cart_fragments_params
					.wc_ajax_url
					.replace( '%%endpoint%%', 'get_refreshed_fragments' );
			}

			// Hook into every WC event that could change the cart
			$( document.body ).on(
				'added_to_cart '       +
				'wc-blocks_added_to_cart ' +
				'removed_from_cart '   +
				'wc-blocks_removed_from_cart ' +
				'wc_fragments_refreshed ' +
				'updated_wc_div '      +
				'updated_cart_totals',
				refreshPB
			);

			// Fallback for cart‐page quantity or remove clicks
			$( document.body )
				.on( 'click', '.woocommerce-cart-form button[name="update_cart"]', refreshPB )
				.on( 'click', '.wc-block-cart-item__quantity', function() {
					setTimeout( refreshPB, 1000 );
				} )
				.on( 'change', '.woocommerce-cart-form input.qty', refreshPB )
				.on( 'click', '.woocommerce-cart-form .remove', function(){
					setTimeout( refreshPB, 1000 );
				});

			// Last-ditch: watch for DOM changes on the cart form
			const cartForm = document.querySelector('.woocommerce-cart-form');
			if ( cartForm && window.MutationObserver ) {
				new MutationObserver( refreshPB )
					.observe( cartForm, { childList: true, subtree: true } );
			}

			// Optional: kick it off once on load
			refreshPB();
		}
	);
} )( jQuery, rs_free_shipping_pb);

