<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**PARA ADJUNTAR EL ESTILO COMO TEMA HIJO********************************************************************************************************/
/**
 * Define Constants
 */
/* OJO: El número de versión ha de ser mayor que el del padre!! */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.1' );

/**
 * -- Enqueue styles
 */
add_action('wp_enqueue_scripts', function () {
  // Carga estilos del child después del parent
  wp_enqueue_style(
    'astra-child',
    get_stylesheet_uri(),
    ['astra-theme-css'],
    wp_get_theme()->get('Version')
  );
});
/**********************************************************************************************************/

/**  by LGR: para quitar la notificacion "producto incluido en la cesta" en cart ------------------------------------------------
* @snippet       Remove "added to your cart" message
* @how-to        Get CustomizeWoo.com FREE
* @author        Rodolfo Melogli
* @compatible    WooCommerce 5
* @community     https://businessbloomer.com/club/
*/
 
add_filter( 'wc_add_to_cart_message_html', '__return_null' );


/**  by LGR: para actualizar automáticamente cart al añadir o quitar productos en la cesta ------------------------------------------------
 <?php
/**
 * Update Cart Automatically on Quantity Change
 *
 * @author Misha Rudrastyh
 * @url https://rudrastyh.com/woocommerce/remove-update-cart-button.html
 */
add_action( 'wp_head', function() {

	?><style>
	.woocommerce button[name="update_cart"],
	.woocommerce input[name="update_cart"] {
		display: none !important;
	}</style><?php
	
} );

add_action( 'wp_footer', function() {
	
	?><script>
	jQuery( function( $ ) {
		let timeout;
		$('.woocommerce').on('change', 'input.qty', function(){
			if ( timeout !== undefined ) {
				clearTimeout( timeout );
			}
			timeout = setTimeout(function() {
				$("[name='update_cart']").trigger("click"); // trigger cart update
			}, 1000 ); // 1 second delay, half a second (500) seems comfortable too
		});
	} );
	</script><?php
	
} );
/**********************************************************************************************************/
/* AÑADE TEXTO ANTES DEL PRODUCTO https://wcsuccessacademy.com/woocommerce-visual-hook-guide-single-product-page/ */
//add_action( 'woocommerce_before_single_product' , 'show_custom_text', 5 );

//function show_custom_text() {
//  global $product;
//  echo '<div class="woocommerce-product-gallery">';
//  echo '<div style="text-align:center"><h1 id="lgr_thanks"><strong>THANKS FOR FOLLOWING!!</strong></h1></div>';	
//  echo '<div id="lgr_get1free" style="text-align:center"><h2><strong>Reserve 3 or more PHI-POTs now and <span style="color:#b65050 !important">get additional PHI-POTs for FREE!!</span></strong></h2>//</div>';
//	echo '<div id="lgr_producto_title" style="text-align:center"><h1><strong><u>Reservation of PHI-POT module</u></strong></h1></div>';
//  /*echo $product->description;*/
//  echo '</div>';
//}


/*********************************************************************************************/
/* AÑADE LA NOTA DE COMPRA DEL PRODUCTO EN EL CARRITO */
// fUENTES: 
// https://wcsuccessacademy.com/woocommerce-product-add-ons-without-a-plugin/
// 
// 
// Display on cart & checkout pages
function filter_woocommerce_get_item_data( $item_data, $cart_item ) {
    // Get an instance of the WC_Product object
    $product = $cart_item['data'];
    
    // Get purchase_note
    $purchase_note = $product->get_purchase_note();
    
    // Get the product attribute value (adjust if desired)
    $attribute = $product->get_attribute( 'color' );
	// $message = "HI!";
	//$message = $purchase_note;
	//$message = $attribute;
    //echo "<script type='text/javascript'>alert('$message');</script>";
    // When empty
    //if ( empty ( $attribute ) ) {
    //    $attribute = '';
   // }
    
    // NOT empty
  //  if ( ! empty( $purchase_note ) ) {
   //     $item_data[] = array(
  //          'key'     => __( 'Note', 'woocommerce' ),
  //          'value'   => $purchase_note . $attribute,
  //          'display' => $purchase_note . $attribute,
  //      );
  //  }


    //$message = $attribute;
    //echo "<script type='text/javascript'>alert('$message');</script>";
    
if( true )
        $item_data[] = array(
            'name'      => __( 'Cook Time', 'woocommerce' ),
            'value'     => 'hi',
            'display'   => 'hi',
        );

    return $item_data;
}
//add_filter( 'woocommerce_get_item_data', 'filter_woocommerce_get_item_data', 10, 2 );
//
//

/* FIN. AÑADE LA NOTA DE COMPRA DEL PRODUCTO EN EL CARRITO */




/* AÑADE LA NOTA EN LA CABECERA DEL CARRITO si hay algún artículo https://www.tychesoftwares.com/how-to-add-custom-text-on-a-cart-page-in-woocommerce/ */ 
// https://stackoverflow.com/questions/61811835/woocommerce-cart-hook-woocommerce-cart-contents-displaying-content-in-the-wron
add_action('woocommerce_after_cart_table', 'ts_cart_before_page_custom');
function ts_cart_before_page_custom() {
if( ! WC()->cart->is_empty() ){
?>

		<p id="nota_orden_reserva" style="text-align:justify; font-size:0.7rem;"><strong>Note:</strong> A Stabilization Base is strongly recommended for the PHI-POT system when using four or more modules. For configurations exceeding eight Phi-Pot modules or for outdoor applications, Base L is highly advised.</p>



<?php
	}
}



/**
 * =================================================================
 * DESACTIVAR CHINADIVISION PARA PEDIDOS A ESPAÑA
 * Evita que el plugin de Chinadivision sincronice pedidos
 * cuyo destino sea España.
 * =================================================================
 */
add_action( 'woocommerce_new_order', 'stop_chinadivision_for_spain', 5, 2 );
add_action( 'woocommerce_update_order', 'stop_chinadivision_for_spain', 5, 2 );

function stop_chinadivision_for_spain( $order_id, $order = null ) {
    // Si no tenemos ID de pedido, salimos.
    if ( ! $order_id ) {
        return;
    }

    // Si la función fue llamada por un hook que no pasa el objeto $order, lo obtenemos.
    if ( ! $order instanceof WC_Order ) {
        $order = wc_get_order( $order_id );
    }

    // Si no podemos obtener el pedido, salimos.
    if ( ! $order ) {
        return;
    }

    // Obtenemos el país de envío del pedido
    $shipping_country = $order->get_shipping_country();

    // --- Información del plugin de Chinadivision ---
    $chinadivision_function = ['ChinaDivision_Rest_Controller', 'hook_order'];
    $chinadivision_priority = 10;
    
    // --- Lógica ---
    if ( 'ES' === $shipping_country ) {
        // El destino es ESPAÑA. Desactivamos los hooks de Chinadivision para este pedido.
        remove_action( 'woocommerce_new_order',    $chinadivision_function, $chinadivision_priority );
        remove_action( 'woocommerce_update_order', $chinadivision_function, $chinadivision_priority );
    }
    // Si el país no es España, no hacemos nada y dejamos que Chinadivision actúe.
}

/**
 * =================================================================
 * OBLIGAR A ACEPTAR LA POLÍTICA DE PRIVACIDAD EN EL CHECKOUT
 * Añade un checkbox obligatorio para aceptar la política de privacidad
 * =================================================================
 */

// Añadir el checkbox en el checkout
add_action( 'woocommerce_review_order_before_submit', 'phipot_add_privacy_policy_checkbox' );
function phipot_add_privacy_policy_checkbox() {
    ?>
    <p class="form-row terms wc-terms-and-conditions">
        <label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
            <input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="phipot_privacy_policy" id="phipot_privacy_policy" />
            <span class="woocommerce-terms-and-conditions-checkbox-text">
                <?php echo sprintf( 
                    __('He leído y acepto la %s', 'phipot'), 
                    '<a href="' . get_privacy_policy_url() . '" class="woocommerce-privacy-policy-link" target="_blank">' . __('política de privacidad', 'phipot') . '</a>' 
                ); ?>
            </span>
            <span class="required">*</span>
        </label>
    </p>
    <?php
}

// Validar que el checkbox esté marcado
add_action( 'woocommerce_checkout_process', 'phipot_validate_privacy_policy_checkbox' );
function phipot_validate_privacy_policy_checkbox() {
    if ( ! isset( $_POST['phipot_privacy_policy'] ) ) {
        wc_add_notice( __('Debe aceptar la política de privacidad para continuar.', 'phipot'), 'error' );
    }
}