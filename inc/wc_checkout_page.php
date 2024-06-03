<?php
/**
 * Checkout page Redesign
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}

function mo_override_checkout_fields( $checkout_fields ) {
    //remove fields from checkout form
    unset($checkout_fields['shipping']['shipping_company']);
    unset($checkout_fields['billing']['billing_company']);
    //unset($fields['billing']['billing_phone']);

    //add a new field to shipping fields – shipping_phone
    /*
    $fields['shipping']['shipping_phone'] = array(
        'label'     => __('Phone', 'woocommerce'),
        'placeholder'   => '',
        'required'  => true,
        'class'     => array('form-row-wide'),
        'clear'     => true
    );*/

  	$checkout_fields[ 'billing' ][ 'billing_email' ][ 'priority' ] = 5;
		$checkout_fields[ 'billing' ][ 'billing_phone' ][ 'priority' ] = 73;
    $checkout_fields[ 'billing' ][ 'billing_country' ][ 'priority' ] = 75;
    $checkout_fields[ 'shipping' ][ 'shipping_country' ][ 'priority' ] = 75;

    return $checkout_fields;
}
add_filter( 'woocommerce_checkout_fields' , 'mo_override_checkout_fields',30 );

function mo_override_address_placeholder( $fields ) {
    $fields['address_1']['placeholder'] = '';
    return $fields;
}
add_filter( 'woocommerce_default_address_fields', 'mo_override_address_placeholder' );


function change_default_checkout_country( $country ) {
    // If the user already exists, don't override country
    if ( WC()->customer->get_is_paying_customer() ) {
        return $country;
    }
    return 'US';
}
add_filter( 'default_checkout_billing_country', 'change_default_checkout_country', 10, 1 );
add_filter( 'default_checkout_shipping_country', 'change_default_checkout_country', 10, 1 );


remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
add_action('woocommerce_checkout_shipping', 'woocommerce_checkout_payment', 20);


add_action( 'woocommerce_review_order_before_payment', function() {
	echo '<h3>' . esc_html__( 'Payment details' ) . '<span class="credit-card-icons"><img title="Visa" src="/wp-content/themes/Avada-child/inc/images/visa.svg" class="card-icon"> <img title="Mastercard" src="/wp-content/themes/Avada-child/inc/images/mastercard.svg" class="card-icon"> <img title="American Express" src="/wp-content/themes/Avada-child/inc/images/amex.svg" class="card-icon"> <img title="Discover" src="/wp-content/themes/Avada-child/inc/images/discover.svg" class="card-icon"></span></h3>';
} );


function remove_avada_woocommerce_hooks() {
	global $avada_woocommerce;
	remove_action( 'woocommerce_before_checkout_form', array( $avada_woocommerce, 'checkout_coupon_form' ), 10);
  add_action( 'woocommerce_after_checkout_form', array( $avada_woocommerce, 'checkout_coupon_form' ), 10 );
}
add_action( 'wp', 'remove_avada_woocommerce_hooks', 100 );



/*START coupon*/
#https://stackoverflow.com/questions/65692133/move-coupon-form-before-payment-section-in-woocommerce-checkout/65696286#65696286


// Just hide default woocommerce coupon field

/*add_action( 'woocommerce_before_checkout_form', 'hide_checkout_coupon_form', 5 );
function hide_checkout_coupon_form() {
    echo '<style>.woocommerce-form-coupon-toggle, .checkout_coupon {display:none !important;}</style>';
}*/

// Add a custom coupon field before checkout payment section
/*
add_action( 'woocommerce_review_order_before_payment', 'woocommerce_checkout_coupon_form_custom' );
function woocommerce_checkout_coupon_form_custom() {
    echo '<div class="checkout-coupon-toggle"><div class="woocommerce-info">' . sprintf(
        __("Have a coupon? %s"), '<a href="#" class="show-coupon">' . __("Click here to enter your code") . '</a>'
    ) . '</div></div>';

    echo '<div class="coupon-form" style="margin-bottom:20px;" style="display:none !important;">
        <p>' . __("If you have a coupon code, please apply it below.") . '</p>
        <p class="form-row form-row-first woocommerce-validated">
            <input type="text" name="coupon_code" class="input-text" placeholder="' . __("Coupon code") . '" id="coupon_code" value="">
        </p>
        <p class="form-row form-row-last">
            <button type="button" class="button" name="apply_coupon" value="' . __("Apply coupon") . '">' . __("Apply coupon") . '</button>
        </p>
        <div class="clear"></div>
    </div>';
}

// jQuery code
add_action( 'wp_footer', 'custom_checkout_jquery_script' );
function custom_checkout_jquery_script() {
    if ( is_checkout() && ! is_wc_endpoint_url() ) :
    ?>
    <script type="text/javascript">
    jQuery( function($){
        $('.coupon-form').css("display", "none"); // Be sure coupon field is hidden

        // Show or Hide coupon field
        $('.checkout-coupon-toggle .show-coupon').on( 'click', function(e){
            $('.coupon-form').toggle(200);
            e.preventDefault();
        })

        // Copy the inputed coupon code to WooCommerce hidden default coupon field
        $('.coupon-form input[name="coupon_code"]').on( 'input change', function(){
            $('form.checkout_coupon input[name="coupon_code"]').val($(this).val());
            // console.log($(this).val()); // Uncomment for testing
        });

        // On button click, submit WooCommerce hidden default coupon form
        $('.coupon-form button[name="apply_coupon"]').on( 'click', function(){
            $('form.checkout_coupon').submit();
            // console.log('click: submit form'); // Uncomment for testing
        });
    });
    </script>
    <?php
    endif;
}
*/
/*END coupon*/

//remove_action( 'woocommerce_checkout_fields', 'kl_checkbox_custom_checkout_field', 11 );

/*
function custom_form_field_args( $args, $key, $value ) {
    $args['placeholder'] = $args['label'];
    return $args;
};
add_filter( 'woocommerce_form_field_args', 'custom_form_field_args',      10, 3 );
*/

/*
function woocommerce_shipping_method(  ) {
    if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) :

        do_action( 'woocommerce_review_order_before_shipping' );

        wc_cart_totals_shipping_html();

        do_action( 'woocommerce_review_order_after_shipping' );

    endif;
}

add_action('woocommerce_checkout_shipping', 'woocommerce_shipping_method', 50);
*/
/*
function woocommerce_shipping_next_payment(  ) {
    echo '<div class="payment_buttons_wrapper"><a class="next_payment button-xlarge" href="#">Continue to Payment Method</a></div>';
}
add_action('woocommerce_checkout_shipping', 'woocommerce_shipping_next_payment', 100);


function woocommerce_billing_next_payment(  ) {
    echo '<div class="payment_buttons_wrapper"><a class="next_placeorder button-xlarge" href="#">Continue to Review Order</a><a href="#" class="checkout_back_button back_to_shipping">&laquo back to shipping address</a></div>';
}
add_action('woocommerce_checkout_billing', 'woocommerce_billing_next_payment', 100);
*/
