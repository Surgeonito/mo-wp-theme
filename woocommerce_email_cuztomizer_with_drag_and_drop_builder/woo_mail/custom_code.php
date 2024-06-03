<?php
/**
 * Custom code shortcode
 *
 * This template can be overridden by copying it to yourtheme/plugin-folder-name/woo_mail/custom_code.php.
 * @var $order WooCommerce order
 * @var $email_id WooCommerce email id (new_order, cancelled_order)
 * @var $sent_to_admin WooCommerce email send to admin
 * @var $plain_text WooCommerce email format
 * @var $email WooCommerce email object
 * @var $attr array custom code attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Example for the short code [woo_mb_custom_code type="pre-order-link"]
//if(isset($attr['type']) && $attr['type'] == 'pre-order-link'){
//    printf( __( "Your pre-order is now available, but requires payment. %sPlease pay for your pre-order now.%s", 'wc-pre-orders' ), '<a href="' . $order->get_checkout_payment_url() . '">', '</a>' );
//}

if(isset($attr['type']) && $attr['type'] == 'shipment-tracking-info'){
		$id = $order->get_id();
		$tracking_number = get_post_meta( $id, '_tracking_number', true );
		$selected_provider = get_post_meta( $id, '_tracking_provider', true );

		if($selected_provider == 'usps'){
			$tracking_number = "<a target='_blank' href='//tools.usps.com/go/TrackConfirmAction_input?strOrigTrackNum=".$tracking_number."'>".$tracking_number."</a>";
		}
		if($selected_provider == 'ups'){
			$tracking_number = "<a target='_blank' href='//wwwapps.ups.com/WebTracking/processInputRequest?TypeOfInquiryNumber=T&InquiryNumber1=".$tracking_number."'>".$tracking_number."</a>";
		}
		if($selected_provider == 'fedex'){
			$tracking_number = "<a target='_blank' href='//www.fedex.com/fedextrack/?tracknumbers=".$tracking_number."'>".$tracking_number."</a>";
		}


		if ( ! $selected_provider )
			$selected_provider = sanitize_title( apply_filters( 'woocommerce_shipment_tracking_default_provider', '' ) );

		$selected_provider = strtoupper($selected_provider);

		printf( __( "Your order has been shipped by %s. Please see the tracking number %s"), $selected_provider, $tracking_number );
}
