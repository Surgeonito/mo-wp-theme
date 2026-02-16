<?php
define('OLD_KLAVIYO', false);

use Klaviyo\Klaviyo as Klaviyo;
use Klaviyo\Model\EventModel as KlaviyoEvent;
if(OLD_KLAVIYO){
    /*START - Mansoor - Klaviyo custom metric trigger status of order changed*/
    include_once( dirname(__FILE__) . '/Klaviyo/Klaviyo.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/KlaviyoAPI.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/PublicAPI.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/Model/BaseModel.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/Model/EventModel.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/Model/ProfileModel.php' );
    include_once( dirname(__FILE__) . '/Klaviyo/Exception/KlaviyoException.php' );
}
require_once dirname( __FILE__ ) . '/pla/product-csv-func_newcode.php';
/*START optimization*/
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );

function dj_limit_postmeta( $string, $post ) {
    return array(null);
}
add_filter( 'postmeta_form_keys', 'dj_limit_postmeta', 10, 3 );

//define('WP_MEMORY_LIMIT', '2456M');

/*END optimization*/


include_once( dirname(__FILE__) . '/inc/wp-advance-setup.php' );

include_once( dirname(__FILE__) . '/inc/pages-widget.php' );
include_once( dirname(__FILE__) . '/inc/frame-dimensions.php' );
include_once( dirname(__FILE__) . '/inc/lens-type.php' );

include_once( dirname(__FILE__) . '/woocommerce_category_layout.php' );

//include_once( dirname(__FILE__) . '/inc/product-tm-options-csv.php' );

//Product Swatches
//include_once( dirname(__FILE__) . '/inc/wc-product-attribute-category-page.php' );

require_once( dirname(__FILE__) . '/inc/Mobile_Detect.php' );

include_once( dirname(__FILE__) . '/inc/wc_checkout_page.php' );

/*
add_action('admin_enqueue_scripts', 'importjs_plugin_jquery_admin_fix');
function importjs_plugin_jquery_admin_fix(){
    wp_enqueue_script('jquery-migrate');
}
*/

/*
add_action('wp_head', 'fix_memory_leak'); //runs on frontend
add_action('admin_enqueue_scripts', 'fix_memory_leak'); //runs on wp-admin

function fix_memory_leak(){
    //remove_action( 'wp_print_footer_scripts', 'print_script_block_data',1);
    remove_all_actions('wp_print_footer_scripts', 1);
    remove_all_actions('admin_print_footer_scripts', 1);
}
*/


add_action( 'wp_enqueue_scripts', 'add_avada_child_stylesheet' );
function add_avada_child_stylesheet() {


    $plugin_rel = 'woocommerce-tm-extra-product-options/tm-woo-extra-product-options.php';
    if ( ! function_exists('is_plugin_active') ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $plugin_file = WP_PLUGIN_DIR . '/' . $plugin_rel;
    if ( ! function_exists('get_plugin_data') ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $data    = get_plugin_data($plugin_file, false, false);
    $version = isset($data['Version']) ? $data['Version'] : '0';
    if ( version_compare($version, '4.9.6.1', '==') ) {
        $newtmo_suf = '';
    } elseif ( version_compare($version, '4.9.6.1', '>') ) {
        $newtmo_suf = '-new';
    }

    wp_enqueue_style('tm-options-custom', get_stylesheet_directory_uri() . '/inc/tm-options-custom'.$newtmo_suf.'.css');
    wp_enqueue_script('tm-options-custom', get_stylesheet_directory_uri() . '/inc/tm-options-custom'.$newtmo_suf.'.js', array('jquery'), '', true);



    $url= $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    if (strpos($url,'request-warranty') !== false || is_page('return-center')) {
        wp_enqueue_script( 'warranties_list', plugins_url( 'assets/js/list.js', WooCommerce_Warranty::$plugin_file ), array('jquery') );
        wp_localize_script( 'warranties_list', 'ajaxurl',  admin_url( 'admin-ajax.php' ) );

        wp_enqueue_style( 'warranty_admin_css', plugins_url( 'assets/css/admin.css', WooCommerce_Warranty::$plugin_file) );
    }


    wp_enqueue_style( 'avada-child-style', get_stylesheet_directory_uri() . '/style.css', false, '11.66', 'all' );

    if (!is_admin()){
        wp_deregister_script( 'jquery' );
        wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.js' ), false, NULL, false );
        wp_enqueue_script( 'jquery' );
        //wp_dequeue_script('jquery-migrate');
        //wp_enqueue_script('jquery-migrate', false, array(), false, true);
    }


    #Remove BeRocket label plugin => font-awesome
    //wp_dequeue_style( 'font-awesome' );
    //wp_deregister_style( 'font-awesome' );

    /*START Infinite scroll */
    //wp_dequeue_style( 'yith-wcwl-font-awesome' );
    //wp_deregister_style( 'yith-wcwl-font-awesome' );
    wp_dequeue_script( 'yith-infinitescroll' );
    wp_deregister_script( 'yith-infinitescroll' );
    wp_dequeue_style( 'yith-infs-style' );
    if(is_product_category()){
        wp_enqueue_style( 'yith-infs-style' );
        wp_register_script ( 'yith-infinitescroll', get_stylesheet_directory_uri() . '/yith-infinite-scrolling/assets/js/yith.infinitescroll.min.js', array('jquery'),'1.1.7', true );
        wp_enqueue_script ( 'yith-infinitescroll' );
    }
    /*END Infinite scroll */

    #Yith Social login box CSS
    wp_dequeue_style( 'ywsl_frontend' );
    if(is_page('my-account')){
        wp_enqueue_style( 'ywsl_frontend' );
    }

    #Yith Social login box CSS
    wp_dequeue_style( 'wc-block-style' );

    #woocommerce-colororimage-variation-select CSS and js
    wp_dequeue_style( 'wcva-shop-frontend' );
    wp_dequeue_script( 'wcva-shop-frontend' );
    if(is_product() || is_product_category() ){
        wp_enqueue_style( 'wcva-shop-frontend' );
        wp_enqueue_script( 'wcva-shop-frontend' );
    }

    #berocket_products_label_style CSS
    wp_dequeue_style( 'berocket_products_label_style' );
    if(is_product() || is_product_category() ){
        wp_enqueue_style( 'berocket_products_label_style' );
    }

    #berocket_products_label_style CSS
    wp_dequeue_style( 'jquery-selectBox' );
    if(is_product() || is_product_category() ){
        wp_enqueue_style( 'jquery-selectBox' );
    }

    #wc_additional_variation_images_script js
    wp_dequeue_script( 'wc_additional_variation_images_script' );
    if(is_product() || is_product_category() ){
        wp_enqueue_script( 'wc_additional_variation_images_script' );
    }

}


function register_scripts() {
    //wp_register_script ( 'child-script', get_stylesheet_directory_uri() . '/js/child-script.js', array( 'jquery-waypoints' ) );
    wp_register_script ( 'child-script', get_stylesheet_directory_uri() . '/js/child-script.js',array('jquery'),'6.5', true);
    wp_enqueue_script ( 'child-script' );
    wp_localize_script( 'child-script', 'ajaxurl',  admin_url( 'admin-ajax.php' ) );
}
add_action( 'wp_footer', 'register_scripts', 19 );
/*
function GTM_head_script_on_all_page() {
  if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
  } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  } else {
      $ip = $_SERVER['REMOTE_ADDR'];
  }
  if ( $ip != '73.206.212.25' ):
  ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-TR7SPTQ');</script>
  <!-- End Google Tag Manager -->
<?php
  endif;
}
add_action( 'wp_head', 'GTM_head_script_on_all_page' );
*/


function gtm_content_after_body_open_tag() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    if ( $ip != '73.206.212.25' ):
        ?>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TR7SPTQ"
                          height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    <?php
    endif;
}
add_action('avada_before_body_content', 'gtm_content_after_body_open_tag');



function GTM_head_script_on_confirmation_page() {
    $ecomm_pagetype = '';
    $prodid = '';
    $ecomm_category = '';
    $totalvalue = '';
    ?>

    <script>
        var dataLayer = window.dataLayer || [];
        <?php
        if(is_wc_endpoint_url( 'order-received' )){

        global $wp;

        $order_id  = absint( $wp->query_vars['order-received'] );

        if ( empty($order_id) || $order_id == 0 )
            return; // Exit;

        $order = wc_get_order( $order_id );
        $order_items = $order->get_items();
        $i=0;
        $order_totalvalue = $order->get_total();
        $ecomm_pagetype = 'purchase';
        $totalvalue = $order_totalvalue;
        ?>
        dataLayer.push({
            'transactionId': <?php echo $order_id; ?>,
            'transactionTotal': <?php echo $order_totalvalue; ?>,
            'transactionProducts': [<?php $prod_id_list = array();
                foreach ( $order_items as $key=>$item ):
                $product = $order->get_product_from_item( $item );
                $sku = $product->get_sku();
                $name = $product->get_name();
                $prod_id_list[] = '"'.$product->get_id().'"';
                $qty = $item['qty'];
                $price = $order->get_line_total( $item, true, true );
                $subtotal = $order->get_line_subtotal( $item, true, true );
                ?><?php if($i>0) echo ","; ?>{
                'sku': '<?php echo $sku;?>',
                'name': '<?php echo $name; ?>',
                'price': <?php echo $price; ?>,
                'quantity': <?php echo $qty; ?>
            }<?php $i++; endforeach; ?>]
        });
        <?php
        $prodid = implode( ",", $prod_id_list );
        $prodid = '[' .$prodid. ']';
        }else{

            if(is_front_page()){
                $ecomm_pagetype = 'home';
            }elseif(is_product()){
                $ecomm_pagetype = 'product';
                global $product;
                $prodid = '"'.$product->get_id().'"';
                $totalvalue = $product->get_price();
                $ecomm_category = get_product_primary_category();
            }elseif(is_cart()){
                $ecomm_pagetype = 'cart';
                $cart = WC()->cart->get_cart();
                $totalvalue = WC()->cart->get_cart_contents_total();
                $ecomm_category = '';
                $prod_id_list = array();
                foreach( $cart as $cart_item ){
                    //$product = wc_get_product( $cart_item['product_id'] );
                    $prod_id_list[] = '"'.$cart_item['product_id'].'"';
                }
                $prodid = implode( ",", $prod_id_list );
                $prodid = '[' .$prodid. ']';
            }elseif ( is_product_category() ) {
                $ecomm_pagetype = 'category';
                global $wp_query;
                $ecomm_category = $wp_query->get_queried_object()->name;
                $totalvalue = '';
                $prod_id_list = array();
                $args = array( 'post_type' => 'product', 'posts_per_page' => 3, 'product_cat' => $ecomm_category );
                $loop = new WP_Query( $args );
                while ( $loop->have_posts() ) : $loop->the_post(); global $product;
                    $prod_id_list[] = '"'.$loop->post->ID.'"';
                endwhile;
                wp_reset_query();
                $prodid = implode( ",", $prod_id_list );
                $prodid = '[' .$prodid. ']';
            }elseif ( is_search() ) {
                $ecomm_pagetype = 'searchresults';
            }elseif(!is_checkout()){
                $ecomm_pagetype = 'other';
            }
        }
        ?>
        <?php if(!empty($ecomm_pagetype)){ ?>
        dataLayer.push({
            'event': 'fireRemarketingTag',
            'google_tag_params': {
                'ecomm_pagetype': '<?php echo $ecomm_pagetype; ?>'<?php if(!empty($prodid)){ ?>,
                'ecomm_prodid': <?php echo $prodid; ?><?php } if(!empty($totalvalue)){?>,
                'ecomm_totalvalue': <?php echo $totalvalue; ?><?php } if(!empty($ecomm_category)){?>,
                'ecomm_category': '<?php echo addslashes($ecomm_category); ?>'<?php } ?>}
        });
        <?php } ?>
    </script>
    <?php
}
add_action( 'wp_head', 'GTM_head_script_on_confirmation_page' );



function date_current_year_func() {
    return date("Y");
}
add_shortcode( 'date_current_year', 'date_current_year_func' );


/*Remove Avada scripts*/
add_action( 'wp_enqueue_scripts', 'mo_theme_enqueue_styles' );
function mo_theme_enqueue_styles() {

    //Fusion_Dynamic_JS::deregister_script( 'bootstrap-modal' );
    Fusion_Dynamic_JS::deregister_script( 'bootstrap-tooltip' );
    Fusion_Dynamic_JS::deregister_script( 'jquery-easy-pie-chart' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-chartjs' );
    Fusion_Dynamic_JS::deregister_script( 'avada-rev-styles' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-google-map' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-ie9' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-count-down' );
    Fusion_Dynamic_JS::deregister_script( 'avada-elastic-slider' );
    //Fusion_Dynamic_JS::deregister_script( 'jquery-fitvids' );
    //Fusion_Dynamic_JS::deregister_script( 'froogaloop' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-counters-box' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-flip-boxes' );
    Fusion_Dynamic_JS::deregister_script( 'fusion-counters-circle' );
    Fusion_Dynamic_JS::deregister_script( 'jquery-count-to' );
    Fusion_Dynamic_JS::deregister_script( 'avada-portfolio' );


    /*if(!is_front_page() || !is_product() || !is_product_category()){
        Fusion_Dynamic_JS::deregister_script( 'jquery-mousewheel' );
        Fusion_Dynamic_JS::deregister_script( 'avada-faqs' );
        Fusion_Dynamic_JS::deregister_script( 'fusion-popover' );
        Fusion_Dynamic_JS::deregister_script( 'fusion-general-global' );
        Fusion_Dynamic_JS::deregister_script( 'avada-tabs-widget' );
        Fusion_Dynamic_JS::deregister_script( 'fusion-gallery' );
        Fusion_Dynamic_JS::deregister_script( 'fusion-sharing-box' );
        Fusion_Dynamic_JS::deregister_script( 'fusion-events' );
        Fusion_Dynamic_JS::deregister_script( 'jquery-hover-flow' );
        Fusion_Dynamic_JS::deregister_script( 'avada-scrollspy' );
        Fusion_Dynamic_JS::deregister_script( 'avada-general-footer' );
        Fusion_Dynamic_JS::deregister_script( 'avada-fade' );
        Fusion_Dynamic_JS::deregister_script( 'bootstrap-transition' );
    }*/

    //Fusion_Dynamic_JS::deregister_script( 'fusion-title' );
    //Fusion_Dynamic_JS::deregister_script( 'avada-to-top' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-alert' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-button' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-waypoints' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-video-bg' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-video-general' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-tabs' );
    //Fusion_Dynamic_JS::deregister_script( 'fusion-tooltip' );

}

//OVERRIDE yith social login template file on checkout page
add_filter( 'wc_get_template', 'mo_yith_social_login_checkout_template', 10, 5 );
function mo_yith_social_login_checkout_template( $located, $template_name, $args, $template_path, $default_path ) {
    if ( 'social-buttons-checkout.php' == $template_name ) {
        $located =  get_template_directory() . '/yith-woocommerce-social-login/social-buttons-checkout.php';
    }
    return $located;
}


function chat_module_shortcode_content() {
    $message = '<a href="javascript:void(0);" onclick="olark(\'api.box.expand\')">Connect with customer<br>service specialist</a>';
    return $message;
}
add_shortcode('chat_module_short', 'chat_module_shortcode_content');


function mo_avada_after_main_container_func(){
    if(!is_cart() && !is_checkout() && !is_page('contact')){
        ?>
        <div class="chat_button_all_pages"><a href="/contact/" target="_blank"><span class="icon_chat">
  		<svg id="Layer_1" x="0" y="0" style="max-width:25px; color:#ffffff;" viewBox="0 0 15 16" xml:space="preserve" aria-hidden="true"><path d="M1.3,16c-0.7,0-1.1-0.3-1.2-0.8c-0.3-0.8,0.5-1.3,0.8-1.5c0.6-0.4,0.9-0.7,1-1c0-0.2-0.1-0.4-0.3-0.7c0,0,0-0.1-0.1-0.1 C0.5,10.6,0,9,0,7.4C0,3.3,3.4,0,7.5,0C11.6,0,15,3.3,15,7.4s-3.4,7.4-7.5,7.4c-0.5,0-1-0.1-1.5-0.2C3.4,15.9,1.5,16,1.5,16 C1.4,16,1.4,16,1.3,16z M3.3,10.9c0.5,0.7,0.7,1.5,0.6,2.2c0,0.1-0.1,0.3-0.1,0.4c0.5-0.2,1-0.4,1.6-0.7c0.2-0.1,0.4-0.2,0.6-0.1 c0,0,0.1,0,0.1,0c0.4,0.1,0.9,0.2,1.4,0.2c3,0,5.5-2.4,5.5-5.4S10.5,2,7.5,2C4.5,2,2,4.4,2,7.4c0,1.2,0.4,2.4,1.2,3.3 C3.2,10.8,3.3,10.8,3.3,10.9z"></path></svg>
  	</span><span class="text_chat">Chat</span></a></div>
        <?php
    }
}
add_action( 'avada_after_main_container', 'mo_avada_after_main_container_func' );


/*START - WooCommerce*/
/*
add_filter( 'woocommerce_product_tabs', 'woo_remove_product_tabs', 98 );
function woo_remove_product_tabs( $tabs ) {
    //unset( $tabs['description'] );
    //unset( $tabs['reviews'] );
    unset( $tabs['additional_information'] );
    $tabs['description']['callback'] = 'embedd_description_and_additional_information';
    return $tabs;
}
function embedd_description_and_additional_information(){
    woocommerce_product_description_tab(); // This function calls  wc_get_template( 'single-product/tabs/description.php' );
	woocommerce_product_additional_information_tab(); // This function calls  wc_get_template( 'single-product/tabs/additional-information.php' );
}
add_action( 'woocommerce_single_product_summary', 'woocommerce_output_product_data_tabs', 60 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
*/

/*
function mo_variation_price_format( $price, $product ) {

    #https://www.templatemonster.com/help/woocommerce-how-to-remove-variable-products-available-price-range.html
    #https://businessbloomer.com/disable-variable-product-price-range-woocommerce/

    $min_var_reg_price = $product->get_variation_regular_price( 'min', true );
    $min_var_sale_price = $product->get_variation_sale_price( 'min', true );
    $max_var_reg_price = $product->get_variation_regular_price( 'max', true );
    $max_var_sale_price = $product->get_variation_sale_price( 'max', true );


    if ( ! ( $min_var_reg_price == $max_var_reg_price && $min_var_sale_price == $max_var_sale_price ) ) {
      if ( $min_var_sale_price < $min_var_reg_price ) {
         $price_2 = sprintf( __( '<span>From</span>: <del>%1$s</del><ins>%2$s</ins>', 'woocommerce' ), wc_price( $min_var_reg_price ), wc_price( $min_var_sale_price ) );
      } else {
         $price_2 = sprintf( __( '<span>From</span>: %1$s', 'woocommerce' ), wc_price( $min_var_reg_price ) );
      }
    }
    return $price_2;
}
add_filter( 'woocommerce_variable_sale_price_html', 'my_remove_variation_price', 10, 2 );
add_filter( 'woocommerce_variable_price_html', 'mo_variation_price_format', 10, 2 );
*/


//add_filter( 'woocommerce_show_variation_price', '__return_true' );

/*https://stackoverflow.com/questions/48789000/woocommerce-variation-price-in-single-product*/
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
add_action('woocommerce_before_single_product', 'check_if_variable_first');

function check_if_variable_first()
{
    if (is_product()) {
        global $post;
        $product = wc_get_product($post->ID);
        if ($product->is_type('variable') || $product->is_type('simple')) {
            // removing the price of variable products
            // Change location of
            add_action('woocommerce_single_product_summary', 'custom_wc_template_single_price', 20);
            function custom_wc_template_single_price()
            {
                global $product;
                // Variable product only
                if ($product->is_type('variable')):
                    // Main Price

                    $prices = array($product->get_variation_price('min', true), $product->get_variation_price('max', true));
                    $price = $prices[0] !== $prices[1] ? sprintf(__(' %1$s', 'woocommerce'), wc_price($prices[0])) : wc_price($prices[0]);

                    // Sale Price
                    $prices = array($product->get_variation_regular_price('min', true), $product->get_variation_regular_price('max', true));
                    sort($prices);
                    $saleprice = $prices[0] !== $prices[1] ? sprintf(__('%1$s', 'woocommerce'), wc_price($prices[0])) : wc_price($prices[0]);

                    if ($price !== $saleprice && $product->is_on_sale()) {
                        $price = '<del>' . $saleprice . $product->get_price_suffix() . '</del> <ins>' . $price . $product->get_price_suffix() . '</ins>';
                    }
                    ?>

                    <script>
                        jQuery(document).ready(function ($) {
                            /*$('select').blur(function () {
                                if ('' != $('input.variation_id').val()) {
                                    $('p.price').html($('div.woocommerce-variation-price > span.price').html());
                                    console.log('Event 1');
                                    //console.log($('input.variation_id').val());
                                } else {
                                    $('p.price').html($('div.hidden-variable-price').html());
                                    if ($('p.availability'))
                                        $('p.availability').remove();
                                    //console.log('NULL');
                                }
                            });*/
                            //https://stackoverflow.com/questions/43617537/move-woocommerce-variation-price
                            $('.variations_form').on('woocommerce_variation_has_changed', function () {
                                var variation_price = $('.woocommerce-variation-price .woocommerce-Price-amount').html();
                                //console.log(variation_price);
                                if(variation_price != undefined)
                                    $('p.price.price-under-title').html('<span class="woocommerce-Price-amount amount">'+variation_price+'</span>');
                            });
                        });
                    </script>
                    <?php
                    echo '<p class="price price-under-title">' . $price . '</p><div class="hidden-variable-price" >' . $price . '</div>';
                elseif($product->is_type('simple')):
                    $price = $product->get_price();
                    echo '<p class="price"><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>' . $price . '</span></p><div class="hidden-variable-price" ><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>' . $price . '</span></div>';
                endif;
            }
        }
    }
}


//START V2
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action('woocommerce_after_single_product_summary','woocommerce_output_product_data_tabs', 10 );
add_action( 'woocommerce_after_single_product_summary', 'get_product_tab_templates_displayed', 2 );

function get_product_tab_templates_displayed() {

    echo '<div class="product-summary-frame-dimensions">';
    getFrameDimensions();
    echo '</div>';

    echo '<div class="product-summary-additional-information">';
    echo '<div class="product-summary-additional-information-left-half">';
    woocommerce_product_additional_information_tab();
    echo '</div>';
    echo '<div class="product-summary-additional-information-right-half">';
    getLensType();
    echo '</div>';
    echo '</div>';

    echo '<div class="product-summary-post-content">';
    woocommerce_product_description_tab();
    echo '</div>';

    echo '<div class="product-summary-faqs-content product-summary-post-content">';
    woo_product_tab_faqs_content();
    echo '</div>';

    echo '<div class="product-summary-comments">';
    echo '<h3>Reviews</h3>';
    comments_template();
    echo '</div>';
}

/*END - WooCommerce*/

/* Increase Woocommerce Variation Threshold */
function wc_ajax_variation_threshold_modify( $threshold, $product ){
    $threshold = '111';
    return  $threshold;
}
add_filter( 'woocommerce_ajax_variation_threshold','wc_ajax_variation_threshold_modify', 10, 2 );



function restrict_upload_mimes() {
    //$current_user = wp_get_current_user();
    //$current_user->user_email;
    if (current_user_can( 'administrator') && !defined('ALLOW_UNFILTERED_UPLOADS')){
        define('ALLOW_UNFILTERED_UPLOADS', true);
    }
}
add_action( 'admin_init', 'restrict_upload_mimes', 1 );

function fix_svg_thumb_display() {
    echo '<style>.image-icon.media-icon img[src$=".svg"], img[src$=".svg"].attachment-post-thumbnail { width: 60px !important;  height: auto !important; }</style>';
}
add_action('admin_head', 'fix_svg_thumb_display');

/*
add_action( 'woocommerce_after_shop_loop_item', 'bbloomer_display_yith_wishlist_loop', 97 );
function bbloomer_display_yith_wishlist_loop() {
    echo do_shortcode( "[yith_wcwl_add_to_wishlist]" );
}
*/
/*
add_filter( 'woocommerce_billing_fields', 'wps_remove_filter_phone', 10, 1 );
function wps_remove_filter_phone( $address_fields ) {
  $address_fields['billing_phone']['required'] = false;
  return $address_fields;
}*/


/*
add_filter( 'woocommerce_single_product_carousel_options', 'ud_update_woo_flexslider_options' );

function ud_update_woo_flexslider_options( $options ) {

    $options['directionNav'] = true;

    return $options;
}
*/


function pcv_disable_dashboard_widgets() {
    remove_meta_box('dashboard_right_now', 'dashboard', 'normal');// Remove "At a Glance"
    //remove_meta_box('dashboard_activity', 'dashboard', 'normal');// Remove "Activity" which includes "Recent Comments"
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');// Remove Quick Draft
    remove_meta_box('dashboard_primary', 'dashboard', 'core');// Remove WordPress Events and News
    remove_meta_box( 'themefusion_news', 'dashboard', 'normal' ); // Remove Fusion theme News
}
add_action('admin_menu', 'pcv_disable_dashboard_widgets');


function pcv_empty_cart_page() {
    if ( is_cart() && WC()->cart->is_empty()) {
        echo '<div class="empty_cart_message_icon">';
        echo 'Your cart is empty!';
        echo '</div>';
        echo '<div class="empty_cart_buttons">';
        dynamic_sidebar( 'Empty Cart Buttons' );
        echo '</div>';
        echo '<style>p.cart-empty,p.return-to-shop{display:none;}</style>';
    }
}
add_action( 'woocommerce_cart_is_empty', 'pcv_empty_cart_page' );
//add_action( 'woocommerce_check_cart_items', 'pcv_empty_cart_page' );
//add_action( 'woocommerce_after_main_content', 'pcv_empty_cart_notice' );


function mo_checkout_wc_terms( $terms_is_checked ) {
    return true;
}
add_filter( 'woocommerce_terms_is_checked', 'mo_checkout_wc_terms', 10 );
add_filter( 'woocommerce_terms_is_checked_default', 'mo_checkout_wc_terms', 10 );


//remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
//add_action( 'woocommerce_after_checkout_billing_form', 'woocommerce_checkout_login_form' );

#https://businessbloomer.com/woocommerce-automatically-update-cart-quantity-change/
#https://gist.github.com/jartes/9767468
/*
function fanatic_add_update_cart_item( $product_quantity, $cart_item_key ) {
		global $woocommerce;
		$cart = $woocommerce->cart->get_cart();
		$product = $cart[ $cart_item_key ]['data'];
		if ( $product->is_sold_individually() === false ) {
			$product_quantity .= '<div class="update_qty_wrap"><input type="submit" class="update-qty" name="update_cart" value="'.__( 'Update Cart', 'woocommerce' ).'" /></div>';
		}
		return $product_quantity;
	}
add_filter( 'woocommerce_cart_item_quantity', 'fanatic_add_update_cart_item', 10, 2 );

function disable_shipping_calc_on_cart( $show_shipping ) {
    if( is_cart() ) {
        return false;
    }
    return $show_shipping;
}
add_filter( 'woocommerce_cart_ready_to_calc_shipping', 'disable_shipping_calc_on_cart', 99 );


function pcv_woocommerce_after_cart() {
	if ( is_cart()) {
        ?>
        <div class="cart-payment-buttons">
            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button button alt wc-forward">
                <?php esc_html_e( 'Checkout', 'woocommerce' ); ?>
            </a>
            <div class="separator-or-pay-with">Or</div>
            <!--
            <a href="#" class="paypal-button button alt wc-backward">
                Paypal
            </a>
            <a href="#" class="apple-pay-button button alt wc-backward">
                Apple Pay
            </a> -->
            <a href="<?php echo home_url('/shop/eyeglasses/prescription-eyeglasses/');?>" class="continue-shopping-button button alt wc-backward">
                <?php esc_html_e( 'Continue Shopping', 'woocommerce' ); ?>
            </a>
        </div>
        <?php
	}
}
add_action( 'woocommerce_after_cart', 'pcv_woocommerce_after_cart' );

function pcv_before_cart_table( $args ) {
    global $woocommerce;
    $cart_item = number_format_i18n($woocommerce->cart->get_cart_contents_count());

    ?>
    <div class="cart-page_cart-icon">
        <span class="cart-page_count-item"><?php echo $cart_item; ?></span>
    </div>
    <?php

}
add_action( 'woocommerce_before_cart_table', 'pcv_before_cart_table', 20 );
*/

function mo_hide_shipping_when_free_is_available( $rates ) {
    $free = array();
    foreach ( $rates as $rate_id => $rate ) {
        if ( 'free_shipping' === $rate->method_id ) {
            $free[ $rate_id ] = $rate;
            break;
        }
    }
    return ! empty( $free ) ? $free : $rates;
}
add_filter( 'woocommerce_package_rates', 'mo_hide_shipping_when_free_is_available', 101 );
function action_woocommerce_after_cart_totals(  ) {
    echo '<div class="sidebarPayCardWrap"><span><img class="sidebarPayIcons" src="/wp-content/themes/Avada-child/images/payment_sprite@2x.png"></span></div>';
    echo '<div class="message_box"><div class="with_prescription"></div><div class="without_prescription"></div></div>';
};
add_action( 'woocommerce_after_cart_totals', 'action_woocommerce_after_cart_totals', 10, 0 );

function MO_woocommerce_before_cart_content(  ) {
    echo '<div class="uspBlock"><ul class="usps"><li><img src="/wp-content/themes/Avada-child/images/price.png" alt=""> Lowest Price</li><li><img src="/wp-content/themes/Avada-child/images/save.png" alt=""> Save With HSA &amp; FSA</li><li><img src="/wp-content/themes/Avada-child/images/return.png" alt=""> 30 Day Returns</li></ul></div>';
};
add_action( 'woocommerce_before_cart', 'MO_woocommerce_before_cart_content', 10, 0 );




//add_action( 'woocommerce_after_cart_item_name', 'pcv_woocommerce_after_cart_item_name', 20 );

add_filter( 'woocommerce_order_number', 'mo_woocommerce_order_number' );

function mo_woocommerce_order_number( $order_id ) {
    $prefix = 'MO-';
    $new_order_id = $prefix . $order_id;
    return $new_order_id;
}



/**
 * Display shipping field value on the order edit page
 */
/*
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'mo_checkout_field_display_admin_order_meta', 10, 1 );

function mo_checkout_field_display_admin_order_meta($order){
    echo '<p><strong>'.__('Shipping Phone').':</strong> ' . get_post_meta( $order->get_id(), '_shipping_phone', true ) . '</p>';
}
*/



function pcv_min_password_strength( $strength ) {
    return 2;
}
add_filter( 'woocommerce_min_password_strength', 'pcv_min_password_strength', 10, 1 );
/*
function woocommerce_checkout_login_form_button() {

    if ( !is_user_logged_in() ) {
        echo '<div class="showlogin-wrapper">Already have an account? <a href="#" class="showlogin">Sign In</a><div class="create-account-message">If you would like to create an account, please add click on create account and enter password.</div></div>';
    }

}
add_action( 'woocommerce_checkout_shipping', 'woocommerce_checkout_login_form_button', 05 );
*/

function woocommerce_thankyou_order_received_text_func( $strength ) {
    return 'Thank you for your order!';
}
add_filter( 'woocommerce_thankyou_order_received_text', 'woocommerce_thankyou_order_received_text_func', 10 );

function klaviyo_triggers_for_tm_options($order_id,$event_trigger_name){
    $order = new WC_Order( $order_id );

    $email_identify = $order->get_billing_email();
    $first_name = $order->get_billing_first_name();
    $last_name = $order->get_billing_last_name();
    $order_address = $order->get_address();

    $x=0;
    foreach( $order->get_items() as $item_id => $item ) {
        $order_items_array[$x]=array(
            'product_id' => (int) $item->get_product_id(),
            'variation_id' => (int) $item->get_variation_id(),
            'name' => (string) addslashes($item->get_name()),
            'quantity' => (int) $item->get_quantity(),
        );
        $x++;
    }

    if(OLD_KLAVIYO){
        $client = new Klaviyo('pk_d253070c08274c1b4beff60b0f7eb648b3', 'KMjqE5');
        $event = new KlaviyoEvent(
            array(
                'event' => $event_trigger_name,
                'customer_properties' => array(
                    '$email'      =>  $email_identify,
                    '$first_name' =>  $first_name,
                    '$last_name'  =>  $last_name
                ),
                'properties' => array(
                    'order_id'        =>  $order_id,
                    'order_address'   =>  $order_address,
                    'order_items'     =>  $order_items_array,
                )
            )
        );
        $client->PublicAPI->track( $event );
    }else{
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://a.klaviyo.com/api/events/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                'data' => [
                    'type' => 'event',
                    'attributes' => [
                        'properties' => [
                            'order_id'        =>  $order_id,
                            'order_address'   =>  $order_address,
                            'order_items'     =>  $order_items_array,
                        ],
                        'metric' => [
                            'data' => [
                                'type' => 'metric',
                                'attributes' => [
                                    'name' => $event_trigger_name
                                ]
                            ]
                        ],
                        'profile' => [
                            'data' => [
                                'type' => 'profile',
                                'attributes' => [
                                    'properties' => [
                                        '$email' => $email_identify,
                                        '$first_name' =>  $first_name,
                                        '$last_name'  =>  $last_name
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: Klaviyo-API-Key pk_d253070c08274c1b4beff60b0f7eb648b3",
                "accept: application/json",
                "content-type: application/json",
                "revision: 2024-02-15"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            //echo "cURL Error #:" . $err;
        } else {
            //echo $response;
        }
    }
}
function MO_thanyou_section($order_id) {

    //logic to change the order status depending on what TM options were selected
    $order = wc_get_order( $order_id );
    $send_it_later = false;
    $send_pd_later = false;

    foreach( $order->get_items() as $item_id => $item ) {

        $arr_tm_epo = getTMoptionsValuesFromOrder($item_id, $item, $order );
        if(is_array($arr_tm_epo)){
            foreach ($arr_tm_epo as $key => $tm_epo_value) {
                if(strpos($tm_epo_value['value'], 'send It later') !== false){
                    $send_it_later = true;
                    $event_name = 'Send rx later';
                }
                if(strpos($tm_epo_value['value'], 'Send PD later') !== false){
                    $send_pd_later = true;
                    $event_name = 'Send pd later';
                }
            }
        }
    }
    if($send_pd_later == true){
        $order->update_status('awaiting-pd');
    }
    if($send_it_later == true){
        $order->update_status('awaiting-rx');
    }
    klaviyo_triggers_for_tm_options($order_id,$event_name);


    ?>
    <section class="avada-order-customer-detail woocommerce-content-box full-width">
        <?php $order = wc_get_order($order_id); ?>
        <div class="shipping_address">
            <h5>Shipping to</h5>
            <?php $shipping_address = $order->get_formatted_shipping_address(); ?>
            <?php print_r($shipping_address); ?>
        </div>
        <div class="payment_method">
            <h5>Payment Details</h5>
            <?php echo $order->get_payment_method_title(); ?>
        </div>

    </section>
    <?php
    $purchase = [
        'event'       => 'purchase',
        'order_value' => (float) $order->get_total(),                  // total order value
        'order_id'    => $order->get_order_number(),                   // human-friendly number
        'currency'    => $order->get_currency(),                       // helpful for tags
        'enhanced_conversion_data' => [
            'email'        => $order->get_billing_email(),
            // Strip non-digits for phone (Google recommends E.164; adjust if you store + prefix)
            'phone_number' => preg_replace('/\D+/', '', (string) $order->get_billing_phone()),
            'first_name'   => $order->get_billing_first_name(),
            'last_name'    => $order->get_billing_last_name(),
            'street'       => $order->get_billing_address_1(),
            'city'         => $order->get_billing_city(),
            'region'       => $order->get_billing_state(),
            'country'      => $order->get_billing_country(),
            'postal_code'  => $order->get_billing_postcode(),
        ],
    ];

    // Optionally avoid duplicate fires if page is revisited:
    // if ($order->get_meta('_purchase_push_sent')) return;
    // $order->update_meta_data('_purchase_push_sent', 1);
    // $order->save();

    // Output the script
    echo '<script>';
    echo 'window.dataLayer = window.dataLayer || [];';
    echo 'window.dataLayer.push(' . wp_json_encode($purchase, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ');';
    echo '</script>';
}
add_action('woocommerce_thankyou', 'MO_thanyou_section', 10, 1);
/*
function catalog_filter_func(){
    echo '<div class="catalog-filter">Filter by</div>';
}

add_action( 'woocommerce_before_shop_loop', 'catalog_filter_func' , 30 );

function wc_catalog_dividier_func(){
    echo '<div class="catalog-divider"></div>';
}

add_action( 'woocommerce_before_shop_loop', 'wc_catalog_dividier_func' , 40 );
*/
//flush_rewrite_rules();

function change_post_types_slug( $args, $post_type ) {

    /*item post type slug*/
    if ( 'avada_faq' === $post_type ) {
        $args['rewrite']['slug'] = 'faq';
    }

    return $args;
}
add_filter( 'register_post_type_args', 'change_post_types_slug', 10, 2 );



// START OVERRIDE LOGIN BOX FUNCTION TEXT ONLY
if ( ! function_exists( 'avada_add_login_box_to_nav' ) ) {
    /**
     * Add woocommerce cart to main navigation or top navigation.
     *
     * @param  string $items HTML for the main menu items.
     * @param  array  $args  Arguments for the WP menu.
     * @return string
     */
    function avada_add_login_box_to_nav( $items, $args ) {

        $ubermenu = ( function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) && ubermenu_get_menu_instance_by_theme_location( $args->theme_location ) ) ? true : false; // Disable woo cart on ubermenu navigations.

        if ( $ubermenu ) {
            return $items;
        }

        if ( in_array( $args->theme_location, array( 'main_navigation', 'top_navigation', 'sticky_navigation' ) ) ) {
            $is_enabled    = ( 'top_navigation' === $args->theme_location ) ? Avada()->settings->get( 'woocommerce_acc_link_top_nav' ) : Avada()->settings->get( 'woocommerce_acc_link_main_nav' );
            $header_layout = Avada()->settings->get( 'header_layout' );

            if ( class_exists( 'WooCommerce' ) && $is_enabled ) {
                $woo_account_page_link = wc_get_page_permalink( 'myaccount' );

                if ( $woo_account_page_link ) {
                    $active_classes = ( is_account_page() ) ? ' current-menu-item current_page_item' : '';

                    //START - if User is not logged in then display Sign in text
                    if(is_user_logged_in())
                        $my_account_link_contents = esc_html__( 'My Account', 'Avada' );
                    else
                        $my_account_link_contents = esc_html__( 'Sign In', 'Avada' );
                    //END - if User is not logged in then display Sign in text

                    $items .= '<li class="menu-item fusion-dropdown-menu menu-item-has-children fusion-custom-menu-item fusion-menu-login-box' . $active_classes . '">';

                    // If chosen in Theme Options, display the caret icon, as the my account item alyways has a dropdown.
                    $caret_icon = $caret_before = $caret_after = '';
                    if ( 'none' !== Avada()->settings->get( 'menu_display_dropdown_indicator' ) && 'v6' !== $header_layout ) {
                        $caret_icon = '<span class="fusion-caret"><i class="fusion-dropdown-indicator"></i></span>';
                    }

                    if ( 'Right' === Avada()->settings->get( 'header_position' ) && ! is_rtl() || 'Left' === Avada()->settings->get( 'header_position' ) && is_rtl() ) {
                        $caret_before = $caret_icon;
                    } else {
                        $caret_after = $caret_icon;
                    }
                    $menu_highlight_style     = Avada()->settings->get( 'menu_highlight_style' );

                    $items .= '<a href="' . $woo_account_page_link . '" aria-haspopup="true" class="fusion-' . $menu_highlight_style . '-highlight">' . $caret_before . '<span class="menu-text">' . $my_account_link_contents . '</span>' . $caret_after;

                    if ( 'main_navigation' === $args->theme_location && 'v6' !== $header_layout ) {
                        $items = apply_filters( 'avada_menu_arrow_hightlight', $items, true );
                    }

                    $items .= '</a>';

                    if ( 'v6' !== $header_layout ) {
                        if ( is_user_logged_in() ) {

                            $account_endpoints = wc_get_account_menu_items();
                            unset( $account_endpoints['dashboard'] );

                            $items .= '<ul role="menu" class="sub-menu">';
                            foreach ( $account_endpoints as $endpoint => $label ) {
                                $active_classes = ( is_wc_endpoint_url( $endpoint ) ) ? ' current-menu-item current_page_item' : '';

                                $items .= '<li class="menu-item fusion-dropdown-submenu' . $active_classes . '">';
                                $items .= '<a href="' . esc_url( wc_get_account_endpoint_url( $endpoint ) ) . '">' . esc_html( $label ) . '</a>';
                                $items .= '</li>';
                            }
                            $items .= '</ul>';
                        }
                    }
                    $items .= '</li>';

                    $items .= '<li class="menu-item fusion-dropdown-menu menu-item-has-children fusion-custom-menu-item fusion-menu-search-box-custom-98738127' . $active_classes . '">';
                    $items .= do_shortcode( '[isp_search_box width=14 height=2.3 text_size=1 inner_text="Search for products..."]' );
                    $items .= '</li>';
                }
            }
        }
        return $items;
    }
}
add_filter( 'wp_nav_menu_items', 'avada_add_login_box_to_nav', 10, 2 );
// END OVERRIDE LOGIN BOX FUNCTION TEXT ONLY

// START OVERRIDE AVADA FUNCTION TO DISPLAY DIFFERENT MOBILE MENU ON BLOG PAGE

if ( ! function_exists( 'avada_main_menu' ) ) {
    /**
     * The main menu.
     *
     * @param bool $flyout_menu Whether we want the flyout menu or not.
     */
    function avada_main_menu( $flyout_menu = false ) {

        $menu_class = 'fusion-menu';
        if ( 'v7' === Avada()->settings->get( 'header_layout' ) ) {
            $menu_class .= ' fusion-middle-logo-ul';
        }

        $main_menu_args = array(
            'theme_location' => 'main_navigation',
            'depth'          => 5,
            'menu_class'     => $menu_class,
            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'fallback_cb'    => 'Avada_Nav_Walker::fallback',
            'walker'         => new Avada_Nav_Walker(),
            'container'      => false,
            'item_spacing'   => 'discard',
            'echo'           => false,
        );

        if ( $flyout_menu ) {
            $flyout_menu_args = array(
                'depth'     => 1,
                'container' => false,
            );

            $main_menu_args = wp_parse_args( $flyout_menu_args, $main_menu_args );

            $main_menu = wp_nav_menu( $main_menu_args );

            if ( has_nav_menu( 'sticky_navigation' ) ) {
                $sticky_menu_args = array(
                    'theme_location' => 'sticky_navigation',
                    'menu_id'        => 'menu-main-menu-1',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'walker'         => new Avada_Nav_Walker(),
                    'item_spacing'   => 'discard',
                );
                $sticky_menu_args = wp_parse_args( $sticky_menu_args, $main_menu_args );
                $main_menu       .= wp_nav_menu( $sticky_menu_args );
            }

            return $main_menu;

        } else {
            $additional_menu_class = '';
            if ( function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) && ubermenu_get_menu_instance_by_theme_location( 'main_navigation' ) ) {
                $additional_menu_class = ' fusion-ubermenu';

                if ( ! function_exists( 'ubermenu_op' ) || 'on' !== ubermenu_op( 'disable_mobile', 'main' ) ) {
                    $additional_menu_class = ' fusion-ubermenu-mobile';
                }
            }

            if ( 'v7' === Avada()->settings->get( 'header_layout' ) && ! has_nav_menu( 'sticky_navigation' ) ) {
                $additional_menu_class .= ' fusion-main-menu-sticky';
            }

            echo '<nav class="fusion-main-menu' . esc_attr( $additional_menu_class ) . '" aria-label="' . esc_attr__( 'Main Menu', 'Avada' ) . '">';
            echo wp_nav_menu( $main_menu_args );
            echo '</nav>';

            if ( has_nav_menu( 'sticky_navigation' ) && 'Top' === Avada()->settings->get( 'header_position' ) && ( ! function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) || ( function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) && ! ubermenu_get_menu_instance_by_theme_location( 'sticky_navigation' ) ) ) ) {

                $sticky_menu_args = array(
                    'theme_location' => 'sticky_navigation',
                    'menu_id'        => 'menu-main-menu-1',
                    'walker'         => new Avada_Nav_Walker(),
                    'item_spacing'   => 'discard',
                );

                $sticky_menu_args = wp_parse_args( $sticky_menu_args, $main_menu_args );

                echo '<nav class="fusion-main-menu fusion-sticky-menu" aria-label="' . esc_attr__( 'Main Menu Sticky', 'Avada' ) . '">';
                echo wp_nav_menu( $sticky_menu_args );
                echo '</nav>';
            }

            // Make sure mobile menu is not loaded when we use slideout menu or ubermenu.
            if ( ! function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) || ( function_exists( 'ubermenu_get_menu_instance_by_theme_location' ) && ( ! ubermenu_get_menu_instance_by_theme_location( 'main_navigation' ) || ( ubermenu_get_menu_instance_by_theme_location( 'main_navigation' ) && function_exists( 'ubermenu_op' ) && 'on' === ubermenu_op( 'disable_mobile', 'main' ) ) ) ) ) {
                //Nim asked to remove blog menu on mobile
                /*if(is_blog()){ //START MASNSOOR ADDED THIS code
                          $mobile_menu_args = array(
                              'menu' 			 => 'Blog Main Menu',
                              'menu_class'      => 'fusion-mobile-menu',
                              'depth'           => 5,
                              'walker'          => new Avada_Nav_Walker(),
                              'item_spacing'    => 'discard',
                              'container_class' => 'fusion-mobile-navigation',
                          );
                          echo wp_nav_menu( $mobile_menu_args );
                      } //END MASNSOOR ADDED THIS code
                      elseif ( has_nav_menu( 'mobile_navigation' ) ) { */
                if ( has_nav_menu( 'mobile_navigation' ) ) {
                    $mobile_menu_args = array(
                        'theme_location'  => 'mobile_navigation',
                        'menu_class'      => 'fusion-mobile-menu',
                        'depth'           => 5,
                        'walker'          => new Avada_Nav_Walker(),
                        'item_spacing'    => 'discard',
                        'container_class' => 'fusion-mobile-navigation',
                    );
                    echo wp_nav_menu( $mobile_menu_args );
                }
                avada_mobile_main_menu();
            }
        }
    }
}
// END OVERRIDE AVADA FUNCTION TO DISPLAY DIFFERENT MOBILE MENU ON BLOG PAGE

function is_blog () {
    return ( is_archive() || is_author() || is_category() || is_home() || is_single() || is_tag()) && 'post' == get_post_type();
}

# Use this variable %%longer_excerpt%% for meta description on -> marveloptics.com/wp-admin/admin.php?page=wpseo_titles#top#post-types
# More detail can be found here https://www.liontreegroup.com/yoast-tips/how-to-increase-auto-generated-excerpt-for-longer-meta-descriptions-for-yoast-and-wordpress/

function get_longer_excerpt_value() {
    global $post;
    //return substr(strip_tags($post->post_content), 0, 320);
    return Avada()->blog->get_content_stripped_and_excerpted( 57, $post->post_content );
}
function get_product_primary_category(){
    #https://github.com/Yoast/wordpress-seo/issues/4038
    global $post;
    $catName = '';
    $cat = new WPSEO_Primary_Term('product_cat', $post->ID);
    $cat = $cat->get_primary_term();
    if( $term = get_term_by( 'id', $cat, 'product_cat' ) ){
        $catName = $term->name;
    }
    return $catName;
}
function register_yoast_vars() {
    wpseo_register_var_replacement('%%longer_excerpt%%', 'get_longer_excerpt_value', 'advanced', 'Auto generate meta description from the content up to 320 characters');
    wpseo_register_var_replacement('%%product_primary_category%%', 'get_product_primary_category', 'advanced', 'Product primary category');
}
add_action('wpseo_register_extra_replacements', 'register_yoast_vars');

add_action( 'template_redirect', 'avada_check_page' );
function avada_check_page() {
    if ( is_singular( 'post' ) || is_product()) {
        add_action( 'avada_override_current_page_title_bar', 'avada_remove_title_bar' );
    }
}
function avada_remove_title_bar() {
    echo '';
}


/* START SHOP page filter */
add_filter( 'woocommerce_layered_nav_term_html', 'mo_filter_layered_nav_term_html', 10, 4 );
function mo_filter_layered_nav_term_html($term_html, $term, $link, $count){
    return '<div class="'.$term->taxonomy.' '.$term->slug.'">'.$term_html.'</div>';
}

add_filter( 'woocommerce_layered_nav_count', 'mo_layered_nav_count', 10, 3 );
function mo_layered_nav_count($html, $count, $term){
    return '';
}


#https://coderwall.com/p/hynjha/widget-title-on-before_widget-tag-class
add_filter( 'widget_display_callback', 'mo_add_widget_title_to_before_widget', 10, 3 );
function mo_add_widget_title_to_before_widget( $instance, $widget_class, $args ) {
    if ( ! empty( $instance['title'] ) ) {
        $new_class = 'class="' . sanitize_title( $instance['title'] ) . ' ';
        $args['before_widget'] = str_replace('class="', $new_class, $args['before_widget']);
        $widget_class->widget( $args, $instance );
        return false;
    }
    return $instance;
}

/* END SHOP page filter */


add_action( 'wp_ajax_bodycommerce_ajax_add_to_cart_woo_single', 'bodycommerce_ajax_add_to_cart_woo_single_callback' );
add_action( 'wp_ajax_nopriv_bodycommerce_ajax_add_to_cart_woo_single', 'bodycommerce_ajax_add_to_cart_woo_single_callback' );
function bodycommerce_ajax_add_to_cart_woo_single_callback() {
    $product_id = apply_filters( 'woocommerce_add_to_cart_product_id', absint( $_POST['product_id'] ) );
    $quantity = empty( $_POST['quantity'] ) ? 1 : apply_filters( 'woocommerce_stock_amount', $_POST['quantity'] );
    error_log("Simple Product", 0);
    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity );
    if ( $passed_validation){
        echo 'Passed';
    }else{
        echo 'Failed';
    }
    die();
}


/* START My Account signup, login*/
function woocommerce_before_customer_login_form_function() {
    $class = 'my-account_login';
    if(isset($_GET['signup'])){
        $class = 'my-account_signup';
    }
    echo '<div class="my-account_page '.$class.'">';
}
add_action( 'woocommerce_before_customer_login_form', 'woocommerce_before_customer_login_form_function' );

function woocommerce_after_customer_login_form_function() {
    echo '</div>';
}
add_action( 'woocommerce_after_customer_login_form', 'woocommerce_after_customer_login_form_function' );

function woocommerce_login_form_end_function(){
    echo '<div class="my-account_signup_link">Don’t have an account? <a href="/my-account/?signup">Sign Up</a></div>';
}
add_action( 'woocommerce_login_form_end', 'woocommerce_login_form_end_function' );

function woocommerce_register_form_end_function(){
    echo '<div class="my-account_signin_link">Already have an account? <a href="/my-account/">Sign In</a></div>';
}
add_action( 'woocommerce_register_form_end', 'woocommerce_register_form_end_function' );

function woocommerce_login_form_start_function(){
    echo '<h1>Welcome Back!</h1>';
}
add_action( 'woocommerce_login_form_start', 'woocommerce_login_form_start_function' );

function woocommerce_register_form_start_function(){
    echo '<h1>Welcome to MarvelOptics!</h1>';
    echo do_shortcode( '[yith_wc_social_login]' );
}
add_action( 'woocommerce_register_form_start', 'woocommerce_register_form_start_function' );
/* END My Account signup, login*/


if ( function_exists( 'wc_st_add_tracking_number' ) ) {
    wc_st_add_tracking_number( $order_id, $tracking_number, $provider, $date_shipped, $custom_url );
}


/*START Add wishlist page in my account*/
#https://businessbloomer.com/woocommerce-add-new-tab-account-page/

function mo_add_wishlist_link_my_account( $items ) {
    //$items['wishlist'] = 'Favorites';
    $items['edit-account']='Profile';
    $items = array('wishlist'=>'Favorites')+$items;
    return $items;
}
add_filter( 'woocommerce_account_menu_items', 'mo_add_wishlist_link_my_account' );

/*END Add wishlist page in my account*/

//get sibling and child pages in grid view
function wpb_list_pages($atts) {
    extract(shortcode_atts(array(
        'child' => false,
    ), $atts));

    global $post;

    if ( is_page() && $post->post_parent && $child==false ):
        $args = array(
            'post_parent' => $post->post_parent,
            'post_type' => 'page',
            'depth' =>  1,
            'exclude'   =>$post->ID,
            'orderby' => 'menu_order'
        );
    elseif($child==true):
        $args = array(
            'post_parent' => $post->ID,
            'post_type' => 'page',
            'depth' =>  1,
            'orderby' => 'menu_order'
        );
    endif;

    $child_query = new WP_Query( $args );

    $string .= '<div class="fusion-posts-container fusion-blog-layout-grid fusion-blog-layout-grid-3 isotope fusion-blog-equal-heights">';
    while ( $child_query->have_posts() ) : $child_query->the_post();
        $string .= '<article class="fusion-post-grid  post fusion-clearfix type-post status-publish format-standard has-post-thumbnail hentry" style="padding:20px;">';
        $string .= '<div class="fusion-post-wrapper">';

        if(has_post_thumbnail()){
            $string .= '<a href="'.get_permalink().'" class="image-link">' . get_the_post_thumbnail($page->ID, 'portfolio-one') . '</a>';
        }else{
            $string .= '<a href="'.get_permalink().'" class="image-link">' . wp_get_attachment_image(21285, 'portfolio-one') . '</a>';
        }

        $string .= '<div class="fusion-post-content-wrapper" style="background-color:#F8F8F8;">';
        $string .= '<div class="fusion-post-content post-content">';
        $string .= '<h2 class="entry-title fusion-post-title" style="   font-size: 17px; line-height: 25px; margin-bottom:10px;"><a href="'.get_permalink().'" style="color:#000;">'.get_the_title().'</a></h2>';
        $string .= '<div class="fusion-post-content-container" style="font-size:14px; margin-bottom: 16px;">';
        $string .= Avada()->blog->get_content_stripped_and_excerpted( 26, $post->post_content );
        $string .= '</div>';
        $string .= '<div class="fusion-meta-info"><a href="'.get_permalink().'" class="fusion-read-more">Read More</a></div>';
        $string .= '</div>';
        $string .= '</div>';
        $string .= '</div>';
        $string .= '</article>';
    endwhile;
    $string .= '</div>';

    wp_reset_postdata();

    return $string;
}
add_shortcode('mo-list-pages', 'wpb_list_pages');

/*START WEBP images*/
function convert_source_type_webp($classic_image){
    $output = "";
    $src = get_src_attr($classic_image);
    if(check_webp_image_exists($src)){
        $image_webp_ext = convert_extension_to_webp($classic_image);
        $image_webp = str_replace('<img', '<source type="image/webp"', $image_webp_ext);
        $webp_source = preg_replace('/(src|class|alt|style|width|height)=".*?"/i', "", $image_webp);
        $output = $webp_source;
    }
    return $output;
}
function get_src_attr($image_tag){
    preg_match( '@src="([^"]+)"@' , $image_tag, $match);
    return array_pop($match);
}
function check_webp_image_exists($src){
    $src_url = convert_extension_to_webp($src);
    $src_path = "/var/www/html".parse_url($src_url, PHP_URL_PATH);
    if(file_exists($src_path)){
        return true;
    }else
        return false;
}
function convert_extension_to_webp($path_string){
    return str_replace(['.png', '.jpeg', '.jpg'], '.webp', $path_string);
}
/*END WEBP images*/

function avada_viewport_meta_func(){
    return '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />';
}
add_filter( 'avada_viewport_meta', 'avada_viewport_meta_func' );

if ( ! function_exists( 'avada_mobile_main_menu' ) ) {
    function avada_mobile_main_menu() {
        $detect = new Mobile_Detect;
        if( $detect->isMobile() )
            get_template_part( 'templates/menu-mobile-main' );
    }
}


function faqs_schema($id, $class="") {

    $out1='';
    if( have_rows('faqs_schema', $id) ):
        ob_start();

        if (get_field('display_text', $id) == 'accordion') {
            $class = "accordion";
        }
        ?>
        <!-- FAQ START -->
        <div class="faq_wrap">
            <div class="faq_main_title"><?php the_field('faq_title', $id); ?></div>
            <div itemscope itemtype="https://schema.org/FAQPage" class="faqs_schema<?php echo ' '.$class;?>">
                <?php while ( have_rows('faqs_schema', $id) ) : the_row(); ?>
                    <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"  class="qa_wrap">
                        <h4 itemprop="name" class="question"><?php the_sub_field('question', $id); ?></h4>
                        <div class="answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <div itemprop="text"><?php the_sub_field('answer', $id); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <!-- FAQ END -->
        <?php
        $out1 = ob_get_contents();
        ob_end_clean();
    endif;

    return $out1;
}

function WC_after_shop_loop_faqs_schema(){
    $term = get_queried_object();
    faqs_schema($term);
}
add_action( 'woocommerce_after_shop_loop', 'WC_after_shop_loop_faqs_schema');

add_filter( 'woocommerce_product_tabs', 'woo_product_tab_faqs_schema' );
function woo_product_tab_faqs_schema( $tabs ) {
    $prod_id = get_the_ID();
    if( have_rows('faqs_schema', $prod_id) ):
        // Adds the new tab
        $tabs['desc_faq'] = array(
            'title'     => __( 'FAQs', 'woocommerce' ),
            'priority'  => 15,
            'callback'  => 'woo_product_tab_faqs_content'
        );
    endif;
    return $tabs;
}
function woo_product_tab_faqs_content() {
    $prod_id = get_the_ID();
    echo faqs_schema($prod_id);
}

add_shortcode( 'display_faqs_schema', 'display_faqs_schema_func' );
function display_faqs_schema_func( $atts ) {
    $atts = shortcode_atts( array(
        'id' => '',
    ), $atts );
    $output='';
    if(empty(esc_attr($atts['id']))){
        if(is_product_category() || is_tax( 'product_brand' )){
            $cate = get_queried_object();
            $id = $cate->term_id;
            //$output =  faqs_schema($id, 'accordion');
            //$output =  faqs_schema($id);
            $output =  faqs_schema($cate);
        }else{
            global $post;
            $output =  faqs_schema($post->ID);
        }
    }else{
        $output =  faqs_schema($atts['id']);
    }

    return $output;
}


function howtoguide_schema($id, $class="") {

    $out1='';

    if( have_rows('howto_schema', $id) ):
        ob_start();
        $i=0;

        if (get_field('display_howto_text', $id) == 'accordion') {
            $class = "accordion";
        }
        ?>
        <!-- HOW TO GUIDE START -->
        <div class="faq_wrap schema-howto" itemscope itemtype="http://schema.org/HowTo">
            <h2 class="faq_main_title schema-howto-name" itemprop="name"><?php the_field('howto_title', $id); ?></h2>
            <?php if(get_field('total_time', $id)): ?>
                <div><strong>Total time required:</strong> <time itemprop="totaltime"><?php echo get_field('total_time', $id); ?></time></div>
            <?php endif; ?>
            <?php if(get_field('howtoguide_description', $id)): ?>
                <div itemprop="description"><?php echo get_field('howtoguide_description', $id); ?></div>
            <?php endif; ?>
            <div class="faqs_schema<?php echo ' '.$class;?>">
                <?php while ( have_rows('howto_schema', $id) ) : the_row(); ?>
                    <?php $i++; ?>
                    <div id="step-<?php echo $i; ?>" itemprop="step" itemscope itemtype="http://schema.org/HowToStep" class="qa_wrap">
                        <h3 itemprop="name" class="question"><?php the_sub_field('question', $id); ?></h3>
                        <div class="answer">
                            <div itemscope itemprop="text">
                                <div><?php the_sub_field('answer', $id); ?></div>
                            </div>
                            <?php if(get_sub_field('step_image', $id)): ?>
                                <div itemscope itemprop="image"><img src="<?php echo get_sub_field('step_image', $id); ?>" /></div>
                            <?php endif; ?>
                        </div>
                        <?php
                        global $wp;
                        $current_url = home_url( add_query_arg( array(), $wp->request ) );
                        ?>
                        <meta itemprop="url" content="<?php echo $current_url.'/#step-'.$i; ?>">
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <!-- HOW TO GUIDE END -->
        <?php
        $out1 = ob_get_contents();
        ob_end_clean();
    endif;

    return $out1;
}

add_shortcode( 'display_howtoguide_schema', 'display_howtoguide_schema_func' );
function display_howtoguide_schema_func( $atts ) {
    $atts = shortcode_atts( array(
        'id' => '',
    ), $atts );
    $output='';
    if(empty(esc_attr($atts['id']))){
        if(is_product_category() || is_tax( 'product_brand' )){
            $cate = get_queried_object();
            $id = $cate->term_id;
            $output =  howtoguide_schema($cate);
        }else{
            global $post;
            $output =  howtoguide_schema($post->ID);
        }
    }else{
        $output =  howtoguide_schema($atts['id']);
    }

    return $output;
}


/* START - Woocommerce unlocking combination*/
#https://www.wpgarage.com/woocommerce/unlock-variation-combinations-woocommerce-dropdowns/

remove_action( 'woocommerce_variable_add_to_cart', 'woocommerce_variable_add_to_cart', 30 );

// define the woocommerce_variable_add_to_cart callback
function action_woocommerce_variable_add_to_cart( $woocommerce_variable_add_to_cart ) {
    global $product;
    // Enqueue variation scripts
    wp_enqueue_script( 'wc-add-to-cart-variation' );
    // Get Available variations?
    $get_variations = sizeof( $product->get_children() ) <= apply_filters( 'woocommerce_ajax_variation_threshold', 30, $product );
    // Load the template
    wc_get_template( 'single-product/add-to-cart/variable.php', array(
        'available_variations' => $get_variations ? $product->get_available_variations() : false,
        'attributes'           => $product->get_variation_attributes(),
        'selected_attributes'  => $product->get_default_attributes(),
        'selection_ux'         => apply_filters( 'woocommerce_variation_attributes_selection_ux', '<strong>non-locking</strong>', $product )
    ) );
};

// add the action
add_action( 'woocommerce_variable_add_to_cart', 'action_woocommerce_variable_add_to_cart', 10, 2 );
/*
function wc_deregister_javascript()
{
    wp_deregister_script( 'wc-add-to-cart-variation' );
    wp_register_script( 'wc-add-to-cart-variation', get_bloginfo( 'stylesheet_directory' ). '/js/add-to-cart-variation.js' , array( 'jquery','wp-util' ), false, true );
    wp_enqueue_script('wc-add-to-cart-variation');
}
add_action( 'wp_print_scripts', 'wc_deregister_javascript', 100 );
*/
/* END - Woocommerce unlocking combination*/

function display_product_brands_func() {
    $output = '';
    $brands_sort = array();
    $brands = array();

    $brands_raw = get_terms('product_brand');

    foreach ($brands_raw as $key => $brand) {
        $brands[$brand->slug] = $brand->name;
    }
    $brands_sort = $brands;
    sort($brands_sort, SORT_STRING | SORT_FLAG_CASE);

    $output .= '<div class="fusion-builder-row fusion-row brands_wrap">';
    $output .= '<h3>View All Brands</h3>';
    foreach($brands_sort as $key => $val) {
        $char = $val[0]; //first char
        if (is_numeric($char)){
            $char = 'Numeric';
        }

        if ($char !== $lastChar) {

            if ($lastChar !== ''){
                if($key!=0)
                    $output .= '</div></div>';

                $output .= '<div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_3 fusion-one-third 1_3"><div class="layout_inner">';
            }

            $output .= '<h4>'.strtoupper($char).'</h4>'; //print A / B / C etc
            $lastChar = $char;
        }

        $slug = array_search($val,$brands,true);
        $output .= '<div class="links"><a href="'.get_term_link($slug, 'product_brand').'">'.$val.'</a></div>';

    }

    $output .= '</div>';

    return $output;
}
add_shortcode( 'display_product_brands', 'display_product_brands_func' );

function display_product_categories_func($atts = []){
    $param = shortcode_atts( array(
        'child_of' => false,
        'include' => 'all', //empty string(''), false, 0 don't work, and return empty array
        'exclude' => 'all', //empty string(''), false, 0 don't work, and return empty array
    ), $atts );

    $categories = array();

    if($param['child_of']){
        $iTerm = get_term_by( 'id', $param['child_of'], product_cat);
        $name = $iTerm->name;
    }
    else{
        $name='MISC';
    }

    $exclude = $param['exclude'];
    $misc = false;
    if($param['exclude'] != 'all'){
        $misc = true;
        $exclude = explode (",", $param['exclude']);
        $categories = get_terms( array(
            'taxonomy' => 'product_cat',
            'parent' => 0,
            'exclude' => $exclude,
        ));
    }else{
        $categories = get_terms( array(
            'taxonomy' => 'product_cat',
            'child_of' => $param['child_of'],
        ));
    }

    $output .= '<div class="fusion-builder-row fusion-row brands_wrap category_wrap">';
    $output .= '<h3>'.$name.'</h3>';
    $class = "fusion-layout-column fusion_builder_column fusion_builder_column_1_3 fusion-one-third 1_3";
    $output .= '<div class="'.$class.'">';
    $i=1;
    foreach ($categories as $key => $cat) {
        $output .= '<div class="links"><a href="'.get_term_link($cat->slug, 'product_cat').'">'.$cat->name.'</a></div>';
        //subcategory
        if($misc == true){
            $sub_categories = get_terms( array(
                'taxonomy' => 'product_cat',
                'child_of' => $cat->term_id,
            ));
            foreach ($sub_categories as $key => $subcat) {
                $output .= '<div class="links sublinks"><a href="'.get_term_link($subcat->slug, 'product_cat').'">'.$subcat->name.'</a></div>';
                if($i%20==0){
                    $output .= '</div><div class="'.$class.'">';
                }
                $i++;
            }
        }//end

        if($i%20==0){
            $output .= '</div><div class="'.$class.'">';
        }
        $i++;

    }
    $output .= '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode( 'display_product_categories', 'display_product_categories_func' );

function display_product_attributes_func($atts = []){
    $param = shortcode_atts( array(
        'attribute' => '',
        'title' => '',
    ), $atts );
    $attributes = get_terms( array(
        'taxonomy' => $param['attribute'],
    ));

    $link = $param['attribute'];
    if(strstr($link, 'pa_')){
        $link = str_replace('pa_','',$link);
    }
    $output .= '<div class="fusion-builder-row fusion-row brands_wrap category_wrap">';
    $output .= '<h3><a href="/'.$link.'">'.$param['title'].'</a></h3>';
    $class = "fusion-layout-column fusion_builder_column fusion_builder_column_1_3 fusion-one-third 1_3";
    $output .= '<div class="'.$class.'">';
    $i=1;
    foreach ($attributes as $key => $attribute) {
        $output .= '<div class="links"><a href="'.get_term_link($attribute->slug, $param['attribute']).'">'.$attribute->name.'</a></div>';
        if($i%10==0){
            $output .= '</div><div class="'.$class.'">';
        }
        $i++;
    }
    $output .= '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode( 'display_product_attributes', 'display_product_attributes_func' );

function display_product_all_attributes_func($atts = []){


    $param = shortcode_atts( array(
        'exclude' => '',
    ), $atts );

    $attr_tax = wc_get_attribute_taxonomies();


    if($param['exclude'] !=''){
        $exclude_str = $param['exclude'];
    }
    $output .='<div class="fusion-text">';
    foreach( $attr_tax as $tax ) {

        if (strpos($exclude_str, $tax->attribute_name) == false) {
            $output .= do_shortcode('[display_product_attributes attribute="pa_'.$tax->attribute_name.'" title="'.$tax->attribute_label.'"]');
        }
    }
    $output .='</div>';

    return $output;
}
add_shortcode( 'display_product_all_attributes', 'display_product_all_attributes_func' );

//add_filter( 'wp_title', 'filter_function_name', 1000000, 99999999 );
//add_action( 'wp_head', 'render_title_update',1000000 );
/*
function render_title_update($title){
    if (is_404()){
        global $wp;
        $current_slug = add_query_arg( array(), $wp->request );
        $title = str_replace("-"," ",$current_slug);
        return 'Shop by '.$title.' | MarvelOptics';
    }
}

add_filter('pre_get_document_title', 'render_title_update', 9999 );

add_filter('the_title', 'filter_pagetitle');
function filter_pagetitle($title) {
    if (is_404()){
        add_action( 'avada_override_current_page_title_bar', 'Update_title_bar' );
    }
    return $title;
}

function Update_title_bar($title){
    global $wp;
    $output='';
    $current_slug = add_query_arg( array(), $wp->request );
    $find_term = 'pa_'.$current_slug;
    $attributes = get_terms($find_term);
    $title = str_replace("-"," ",$current_slug);
?>
<div class="avada-page-titlebar-wrapper">
    <div class="fusion-page-title-bar fusion-page-title-bar-breadcrumbs fusion-page-title-bar-center">
        <div class="fusion-page-title-row">
            <div class="fusion-page-title-wrapper">
                <div class="fusion-page-title-captions">
                    <h1 class="entry-title fusion-responsive-typography-calculated" data-fontsize="30" style="--fontSize:30; line-height: 1.2;" data-lineheight="36px"><?php if(!is_wp_error($attributes)){ echo 'Shop by '.$title;}else{echo 'Error 404 Page';} ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
}
*/

function SGP_default_catalog_orderby() {
    if ( is_tax( 'product_brand' ) ) {
        return 'date';
    }else{
        return 'popularity';
    } // end if
}

add_filter( 'woocommerce_default_catalog_orderby', 'SGP_default_catalog_orderby' );


function time_Ago($time) {

    // Calculate difference between current
    // time and given timestamp in seconds
    $diff     = time() - $time;

    // Time difference in seconds
    $sec     = $diff;

    // Convert time difference in minutes
    $min     = round($diff / 60 );

    // Convert time difference in hours
    $hrs     = round($diff / 3600);

    // Convert time difference in days
    $days     = round($diff / 86400 );

    // Check for seconds
    if($sec <= 60) {
        echo '<div class="order-status status-processing tips"> <span> '.$sec.' seconds ago </span></div>';

    }

    // Check for minutes
    else if($min <= 60) {
        if($min==1) {
            echo '<div class="order-status status-processing tips"> <span> one minute ago </span></div>';
        }
        else {
            echo '<div class="order-status status-processing tips"> <span> '.$min.' minutes ago </span></div>';
        }
    }

    // Check for hours
    else if($hrs <= 24) {
        if($hrs == 1) {
            echo '<div class="order-status status-processing tips"> <span> an hour ago </span></div>';
        }
        else {
            echo '<div class="order-status status-processing tips"> <span> '.$hrs.' hours ago </span></div>';
        }
    }

    // Check for days
    else {
        if($days == 1) {
            echo '<div class="order-status status-processing tips"> <span> a day ago </span></div>';
        }
        else if($days < 10) {
            echo '<div class="order-status status-processing tips"> <span> '.$days.' days </span></div>';
        }
        else if($days < 14) {
            echo '<div class="order-status status-on-hold tips"> <span> '.$days.' days </span></div>';
        }
        else if($days < 20) {
            echo '<div class="order-status status-failed tips"> <span> '.$days.' days </span></div>';
        }
        else {
            echo '<div style="background: #761919 !important; color: #eba3a3 !important;" class="order-status status-failed tips"> <span> '.$days.' days </span></div>';
        }
    }
}

add_filter( 'manage_edit-shop_order_columns', 'lets_add_a_new_column_to_admin_order_page' );

function lets_add_a_new_column_to_admin_order_page( $columns )
{
    $columns['another_column'] = 'Order Age';
    return $columns;
}

add_action( 'manage_shop_order_posts_custom_column', 'column_content_with_custom_text' );

function column_content_with_custom_text( $column )
{
    global $woocommerce, $post;

    if ( 'another_column' === $column )
    {
        $order = new WC_Order($post->ID);
        $curr_time = $order->get_date_paid();

        if($curr_time === NULL) {

            // echo '<div class="order-status status-failed tips"> <span> Unpaid </span></div>';
            $curr_time = $order->get_date_created();
            $time_ago = strtotime($curr_time);
            echo time_Ago($time_ago);
        }
        else {

            $time_ago = strtotime($curr_time);
            echo time_Ago($time_ago);
        }

    }
}


add_action( 'woocommerce_admin_order_data_after_shipping_address', 'aging_in_admin' );
function aging_in_admin(){

    global $woocommerce, $post;

    echo '<div style="margin-bottom: 15px;"> <h3> Order Age </h3></div>';

    $order = new WC_Order($post->ID);
    $curr_time = $order->get_date_paid();
    if($curr_time === NULL) {

        // echo '<div class="order-status status-failed tips"> <span> Unpaid </span></div>';
        $curr_time = $order->get_date_created();
        $time_ago = strtotime($curr_time);
        echo time_Ago($time_ago);
    }
    else {

        $time_ago = strtotime($curr_time);
        echo time_Ago($time_ago);
    }
}





add_shortcode( 'warranty_request_find_order', 'warranty_request_find_order_shortcode');
function warranty_request_find_order_shortcode() {
    global $current_user, $wpdb, $woocommerce;

    if( ! is_user_logged_in() ):
        ob_start(); ?>

        <div class="return_login_form_content">
            <div class="return_login_form_wrapper">
                <h2 class="title">Return Center</h2>
                <p class="info">We accept returns of undamaged items <br/>within 30 days of purchase.<br/><a href="//marveloptics.com/returns/" style="font-size:14px; color:#427ed1;" target="_blank">Click here for Return Policy</a></p>
                <p class="return_center_error"></p>
                <form id="return_login_form" name="return_form"  class="return_form"action="" method="post">
                    <fieldset>
                        <p>
                            <label for="return_email">Email</label>
                            <input name="return_email" id="return_email" class="required" type="email"/>
                        </p>
                        <p>
                            <label for="return_order_number">Order</label>
                            <input name="return_order_number" id="return_order_number" class="required" type="text"/>
                        </p>
                        <p class="insert_fields" style="display:none;"></p>
                        <p class="submit_btn">
                            <input id="return_find_order" type="submit" value="Find your order"/>
                            <input id="return_order_login" type="submit" style="display:none;" value="Login"/>
                            <input id="return_order_registration" type="submit" style="display:none;" value="Register"/>
                        </p>
                    </fieldset>
                </form>
            </div>
        </div>
        <!-- START FAKE TIPTIP code added by developer to remove console error in list.js file on line 316 -->
        <script>(function($){$.fn.tipTip = function(options) {	}})(jQuery);</script>
        <!-- END FAKE TIPTIP code added by developer to remove console error in list.js file on line 316 -->
        <?php
        return ob_get_clean();
    else:
        if (!isset($_REQUEST['order']) ) {
            ?>
            <div style="display:block; clear:both; overflow: auto;">
                <form method="get" action="/return-center/">
                    <label>Order number</label>
                    <input type="text" name="order" value="">
                    <input class="warranty-form-submit-button" type="submit" value="Find"/>
                </form>
            </div>
            <?php
        }
    endif;
}

add_action("wp_ajax_return_find_order_ajx", "return_find_order_func");
add_action("wp_ajax_nopriv_return_find_order_ajx", "return_find_order_func");

function return_find_order_func() {

    $email = $_POST['email'];
    $order_id = $_POST['order'];
    $order = wc_get_order( $order_id );
    if ( $order ) {
        if($order->get_billing_email() == $email){
            $user = get_user_by( 'email', $email );
            if($user){
                echo 'order_and_user_found';
            }else{
                echo 'order_found_user_not_found';
            }
        }else{
            echo 'order_email_not_found';
        }
    }else{
        echo 'order_number_not_found';
    }

    die();
}

add_action("wp_ajax_return_order_login_ajx", "return_order_login_func");
add_action("wp_ajax_nopriv_return_order_login_ajx", "return_order_login_func");

function return_order_login_func() {
    $email = $_POST['email'];
    $password = $_POST['password'];

    //echo 'Email='.$email.' Pass='.$password;

    //$user = wp_login( $email, $password);
    $creds = array();
    $creds['user_login'] = $email;
    $creds['user_password'] = $password;
    $user = wp_signon( $creds );

    if ( is_wp_error($user) ) {
        echo $user->get_error_message();
    }else{
        echo 'logged_in_redirect';
    }

    die();
}

add_action("wp_ajax_return_order_registration_ajx", "return_order_registration_func");
add_action("wp_ajax_nopriv_return_order_registration_ajx", "return_order_registration_func");

function return_order_registration_func() {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $order_id = $_POST['order'];
    $repassword = $_POST['repassword'];

    //echo 'Email='.$email.' Pass='.$password;
    if($password == $repassword){
        $create_user = wp_create_user($email, $password, $email);
        if ( is_wp_error($create_user) ) {
            echo $create_user->get_error_message();
        }else{
            $user_id = $create_user;
            update_post_meta( $order_id, '_customer_user', $user_id );

            $user = wp_login( $email, $password);
            $creds = array();
            $creds['user_login'] = $email;
            $creds['user_password'] = $password;
            $user = wp_signon( $creds );
            if ( is_wp_error($user) ) {
                echo $user->get_error_message();
            }else{
                echo 'logged_in_redirect';
            }
        }
    }else{
        echo 'password_mismatched';
    }

    die();
}
add_filter( 'body_class', 'w179_remove_body_classes', 100, 2 );
function w179_remove_body_classes( $wp_classes ) {

    if(is_account_page()){
        if (($key = array_search('woo-tabs-horizontal', $wp_classes)) !== false) {
            unset($wp_classes[$key]);
        }
    }
    return $wp_classes;

}

function update_admin_request_type_func(){
    $id = $_POST['id'];
    $option = $_POST['option'];
    if(!update_post_meta( $id, '_request_type', $option )){
        return 'Error';
    }
    die();
}

add_action("wp_ajax_update_admin_request_type_ajx", "update_admin_request_type_func");
add_action("wp_ajax_nopriv_update_admin_request_type_ajx", "update_admin_request_type_func");


add_action( 'added_post_meta', 'return_request_type_post_meta', 10, 4 );
add_action( 'updated_post_meta', 'return_request_type_post_meta', 10, 4 );
function return_request_type_post_meta( $meta_id, $post_id, $meta_key, $meta_value ){
    if ( '_request_type' == $meta_key ) {

        $order_id = get_post_meta($post_id,'_order_id',true);
        $order = new WC_Order($order_id);

        update_post_meta($order_id,'_rma_id',$post_id);

        if('refund' == $meta_value){
            $order->update_status('refund-requested');
        }
        elseif('replacement' == $meta_value){
            $order->update_status('exchange-requeste');
        }
        elseif('remake' == $meta_value){
            $order->update_status('remake-requested');
        }
    }
}

function warranty_add_custom_statuses() {
    if (! function_exists('warranty_get_statuses')) return;

    // Statuses to add
    $statuses = array('Awaiting Shipment', 'Approved', 'Refund Granted', 'Remake Granted', 'Exchanged Granted');

    foreach ( $statuses as $status ) {
        $term = get_term_by( 'name', $status, 'shop_warranty_status' );

        if (! $term ) {
            wp_insert_term( $status, 'shop_warranty_status' );
        }
    }

}

add_action( 'init', 'warranty_add_custom_statuses', 30 );


function wc_warranty_created_func($post_id){
    $order_id = get_post_meta($post_id,'_order_id',true);
    update_post_meta($order_id,'_rma_id',$post_id);
}
add_action( 'wc_warranty_created', 'wc_warranty_created_func', 10 );



function action_woocommerce_admin_order_data_after_order_details( $order ) { ?>
    <?php $rma_id = get_post_meta( $order->get_id(), '_rma_id', true ); ?>
    <?php if(!empty($rma_id)){?>
        <div class="order_data_column" style="background-color:#d7cad2; padding:10px; margin-top:10px;">
            <?php
            $rma_code = get_post_meta( $rma_id, '_code', true );
            $rma_link = '/wp-admin/admin.php?page=warranties&s='.$rma_code;
            echo '<p style="color:#000;"><strong>' . __( 'RMA code' ) . ': </strong><a href="'.$rma_link.'" target="_blank">' . $rma_code . '</a></p>';
            ?>
        </div>
    <?php }?>
    <?php
};

// add the action
add_action( 'woocommerce_admin_order_data_after_order_details', 'action_woocommerce_admin_order_data_after_order_details', 10, 1 );

function wc_warranty_status_updated_func( $warranty_id, $new_status, $prev_status ){
    $order_id = get_post_meta($warranty_id,'_order_id',true);
    $order = new WC_Order($order_id);
    if('rejected' == $new_status){
        $order->update_status('return-rejected');
    }
    if('remake-granted' == $new_status){
        $order->update_status('processing-remake');
    }
    if('exchanged-granted' == $new_status){
        $order->update_status('processing-exchan');
    }
    if('refund-granted' == $new_status){
        $order->update_status('refunded');
    }
    if('awaiting-shipment' == $new_status){
        wc_order_status_changed_func($order_id,'awaiting_shipment_trigger','awaiting-shipment');
    }
    if('approved' == $new_status){
        wc_order_status_changed_func($order_id,'rma_approved_trigger','rma_approved');
    }

}
add_action( 'wc_warranty_status_updated', 'wc_warranty_status_updated_func',10,3 );

//START return plugin admin panel
add_action('admin_enqueue_scripts', 'return_admin_enqueue_script');
function return_admin_enqueue_script() {
    $screen = get_current_screen();
    if($screen->base == 'toplevel_page_warranties'){
        wp_register_script( 'warranties_admin_edit',get_stylesheet_directory_uri() . '/warranty/js/admin.js', '',true );
        wp_enqueue_script('warranties_admin_edit');
        wp_localize_script( 'warranties_admin_edit', 'ajaxurl',  admin_url( 'admin-ajax.php' ) );
        //wp_register_style( 'return-center-admin', get_stylesheet_directory_uri().'/warranty/js/admin.css', array(), '', true );
        //wp_enqueue_style( 'return-center-admin');
    }
}
add_action('admin_head', 'my_custom_fonts');

function my_custom_fonts() {
    echo '<style>
    .toplevel_page_warranties .status select option[value="processing"],.toplevel_page_warranties .status select option[value="completed"], .toplevel_page_warranties .status select option[value="reviewing"], .toplevel_page_warranties .status select option[value="refund-issued"]{
        display:none;
    }
    .toplevel_page_warranties .links_wrap .status_links{display:inline-block; padding:0 5px;}
    .toplevel_page_warranties .links_wrap .status_link_processing, .toplevel_page_warranties .links_wrap .status_link_completed, .toplevel_page_warranties .links_wrap .status_link_reviewing, .toplevel_page_warranties .links_wrap .status_link_refund-issued{
      display:none;
    }
    .toplevel_page_warranties .links_wrap{margin-left:-5px; padding-bottom:10px;}
  </style>';
}
//END return plugin admin panel

function wc_order_status_changed_func( $id, $previous_status, $next_status ){

    $order = wc_get_order( $id );
    $email_identify = $order->get_billing_email();
    $first_name = $order->get_billing_first_name();
    $last_name = $order->get_billing_last_name();
    $order_total = $order->get_total();
    $order_address = $order->get_address();
    $order_items = $order->get_items();

    $x=0;

    foreach ( $order->get_items() as $item_id => $item ) {
        $order_items_array[$x]=array(
            'product_id' => (int) $item->get_product_id(),
            'variation_id' => (int) $item->get_variation_id(),
            'name' => (string) addslashes($item->get_name()),
            'quantity' => (int) $item->get_quantity(),
        );
        $x++;
    }

    //RMA details
    $get_rma = get_post_meta( $id, '_rma_id', true );
    if(!empty($get_rma)){
        $rma_code = get_post_meta( $get_rma, '_code', true );
        $rma_id = $rma_code;
        $rma_products = warranty_get_request_items($rma_id);
        $x=0;
        foreach ( $rma_products as $product ) {
            if ( empty( $product['product_id'] ) && empty( $item['product_name'] ) ) {
                continue;
            }
            if ( $product['product_id'] != 0 ) {
                $rma_order_items[$x] = array(
                    'product_id'  => $product['product_id'],
                    'name'       => warranty_get_product_title( $product['product_id'] ),
                    'quantity'    => $product['quantity'],
                );
                $x++;
            }

        }
    }else{
        $rma_id = 'NA';
        $rma_order_items = 'NA';
    }


    if(OLD_KLAVIYO){
        $client = new Klaviyo('pk_d253070c08274c1b4beff60b0f7eb648b3', 'KMjqE5');
        $event = new KlaviyoEvent(
            array(
                'event' => 'Order Status Changed',
                'customer_properties' => array(
                    '$email'      =>  $email_identify,
                    '$first_name' =>  $first_name,
                    '$last_name'  =>  $last_name
                ),
                'properties' => array(
                    'order_id'        =>  $id,
                    'previous_status' =>  $previous_status,
                    'next_status'     =>  $next_status,
                    'order_total'     =>  $order_total,
                    'order_address'   =>  $order_address,
                    'order_items'     =>  $order_items_array,
                    'rma_id'          =>  $rma_id,
                    'rma_order_items'   =>  $rma_order_items

                )
            )
        );
        $client->PublicAPI->track( $event );
    }else{
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://a.klaviyo.com/api/events/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                'data' => [
                    'type' => 'event',
                    'attributes' => [
                        'properties' => [
                            'order_id' => $id,
                            'previous_status' => $previous_status,
                            'next_status' => $next_status,
                            'order_total' => $order_total,
                            'order_address' => $order_address,
                            'order_items' => $order_items_array,
                            'rma_id'          =>  $rma_id,
                            'rma_order_items' => $rma_order_items
                        ],
                        'metric' => [
                            'data' => [
                                'type' => 'metric',
                                'attributes' => [
                                    'name' => 'Order Status Changed'
                                ]
                            ]
                        ],
                        'profile' => [
                            'data' => [
                                'type' => 'profile',
                                'attributes' => [
                                    'properties' => [
                                        '$email' => $email_identify,
                                        '$first_name' => $first_name,
                                        '$last_name' => $last_name
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: Klaviyo-API-Key pk_d253070c08274c1b4beff60b0f7eb648b3",
                "accept: application/json",
                "content-type: application/json",
                "revision: 2024-02-15"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            //echo "cURL Error #:" . $err;
        } else {
            //echo $response;
        }
    }


}
add_action( 'woocommerce_order_status_changed','wc_order_status_changed_func', 10, 3);
/*END - Mansoor - Klaviyo custom metric trigger status of order changed*/

/*START - Mansoor - Klaviyo custom trigger Reset password*/
function action_password_reset( $user_login, $reset_key  ) {
    if ( $user_login && $reset_key ) {
        $object     = get_user_by( 'login', $user_login );
        $user_id    = $object->ID;
        $user_email = stripslashes( $object->user_email );
        $recipient  = $user_email;
    }
    if($user_id &&  $reset_key){
        if(OLD_KLAVIYO){
            $client = new Klaviyo('pk_d253070c08274c1b4beff60b0f7eb648b3', 'KMjqE5');
            $event = new KlaviyoEvent(
                array(
                    'event' => 'Reset password',
                    'customer_properties' => array(
                        '$email'      =>  $recipient,
                    ),
                    'properties' => array(
                        'key'  =>  urldecode($reset_key),
                        'id'   =>  urldecode($user_id),
                    )
                )
            );
            $client->PublicAPI->track( $event );
        }else{
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://a.klaviyo.com/api/events/",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode([
                    'data' => [
                        'type' => 'event',
                        'attributes' => [
                            'properties' => [
                                'key'  =>  urldecode($reset_key),
                                'id'   =>  urldecode($user_id),
                            ],
                            'metric' => [
                                'data' => [
                                    'type' => 'metric',
                                    'attributes' => [
                                        'name' => 'Reset password'
                                    ]
                                ]
                            ],
                            'profile' => [
                                'data' => [
                                    'type' => 'profile',
                                    'attributes' => [
                                        'properties' => [
                                            '$email'      =>  $recipient,
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Klaviyo-API-Key pk_d253070c08274c1b4beff60b0f7eb648b3",
                    "accept: application/json",
                    "content-type: application/json",
                    "revision: 2024-02-15"
                ],
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                //echo "cURL Error #:" . $err;
            } else {
                //echo $response;
            }
        }

    }

};
add_action( 'woocommerce_reset_password_notification', 'action_password_reset', 10,2 );
/*END - Mansoor - Klaviyo custom trigger Reset password*/


/*START TAG filter*/
if ( is_admin() ) {
    add_action( 'restrict_manage_posts', 'pcv_restrict_orders', 50 );
    function pcv_restrict_orders() {
        global $typenow;

        if ( 'shop_order' != $typenow ) {
            return;
        }
        $tag_filter = 'none';
        if ( isset( $_GET['tag_filter_select'] ) && !empty($_GET['tag_filter_select'] )) {
            $tag_filter = $_GET['tag_filter_select'];
        }

        $select_field = get_field_object('field_5fd8da54d8885',false);


        if( $select_field['choices'] ): ?>
            <select name='tag_filter_select' id='dropdown_tag_filter'>
                <?php foreach( $select_field['choices'] as $value => $label ): ?>
                    <option <?php selected( $value, $tag_filter ); ?> value="<?php echo $value; ?>"><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif;

        $history_filter = 'none';
        if ( isset( $_GET['history_filter_select'] ) && !empty($_GET['history_filter_select'] )) {
            $history_filter = $_GET['history_filter_select'];
        }
        $select_field_history = get_field_object('field_5fea4e7445d49',false);
        if( $select_field_history['choices'] ): ?>
            <select name='history_filter_select' id='dropdown_history_filter'>
                <?php foreach( $select_field_history['choices'] as $value => $label ): ?>
                    <option <?php selected( $value, $history_filter ); ?> value="<?php echo $value; ?>"><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif;
    }
    add_filter( 'parse_query', 'alter_the_query' );
    function alter_the_query( $query ) {
        global $typenow;
        if ( 'shop_order' == $typenow && $query->is_main_query() ) {

            $q_query = false;

            if(isset( $_GET['tag_filter_select'] ) && $_GET['tag_filter_select'] != 'none'){
                $q_key  = 'filter_tag';
                $q_value = $_GET['tag_filter_select'];
                $q_query = true;
            }
            if(isset( $_GET['history_filter_select'] ) && $_GET['history_filter_select'] != 'none'){
                $q_key  = 'history_tag';
                $q_value = $_GET['history_filter_select'];
                $q_query = true;
            }

            if($q_query == true){
                $meta_query[] = array(
                    'key'		=> $q_key,
                    'value'		=> $q_value,
                    'compare'	=> '=',
                );
                $query->set('meta_query', $meta_query);
            }

        }
    }

}
add_filter( 'manage_edit-shop_order_columns', 'add_new_column_filter_tag' );

function add_new_column_filter_tag( $columns )
{
    $columns['filtertag_column'] = 'Filter tag';
    $columns['historytag_column'] = 'History tag';
    return $columns;
}
add_action( 'manage_shop_order_posts_custom_column', 'filtertag_column_content' );

function filtertag_column_content( $column ){
    global $woocommerce, $post;

    if ( 'filtertag_column' === $column ){
        $filter_tag_value = get_field('filter_tag',$post->ID);
        echo '<div style="  text-transform: uppercase;" class="css_'.$filter_tag_value.'">'.$filter_tag_value.'</div>';
    }
    if ( 'historytag_column' === $column ){
        $history_tag_value = get_field('history_tag',$post->ID);
        echo '<div style="  text-transform: uppercase;" class="css_'.$history_tag_value.'">'.$history_tag_value.'</div>';
    }

}


function historytag_update_value( $value, $post_id, $field, $original ) {

    if($value != 'none'){
        $saved_meta_value = get_post_meta( $post_id, 'historytag_meta');
        $saved_meta_value_unserialize = maybe_unserialize($saved_meta_value[0]);
        if($value != end($saved_meta_value_unserialize)){
            $saved_meta_value_unserialize[] = $value;
            $saved_meta_value_serialize = maybe_serialize( $saved_meta_value_unserialize );
            update_post_meta( $post_id, 'historytag_meta', $saved_meta_value_serialize );
        }
    }
    return $value;
}
add_filter('acf/update_value/key=field_5fea4e7445d49', 'historytag_update_value', 10, 4);

add_action( 'woocommerce_admin_order_data_after_shipping_address', 'pcv_32423456772241_before_order_itemmeta', 10, 3 );

function pcv_32423456772241_before_order_itemmeta( ){
    global $post;
    $saved_meta_value = get_post_meta( $post->ID, 'historytag_meta');
    if(!empty($saved_meta_value)){
        $saved_meta_value_unserialize = maybe_unserialize($saved_meta_value[0]);
        echo '<div>';
        echo '<h3>History</h3>';
        foreach ($saved_meta_value_unserialize as $key => $value) {
            echo '<div style="text-transform:Capitalize;">'.($key+1).'. '.$value.'</div>';
        }
        echo '</div>';
    }
}

/*END TAG filter*/


/* START Bulk Edit order*/
add_filter( 'bulk_actions-edit-shop_order', 'pcv_register_bulk_action' );
function pcv_register_bulk_action( $bulk_actions ) {
    $bulk_actions['acf_quick_edit_pcv'] = 'PO bulk update';
    return $bulk_actions;
}
add_action( 'admin_action_acf_quick_edit_pcv', 'pcv_bulk_process_acf_edit' );
function pcv_bulk_process_acf_edit() {

    if( !isset( $_REQUEST['post'] ) && !is_array( $_REQUEST['post'] ) )
        return;

    foreach( $_REQUEST['post'] as $order_id ) {
        $order_id = (int)$order_id;

        if ( isset( $_REQUEST['new_lab_po'] ) && !empty($_REQUEST['new_lab_po'] )) {
            $field_key = "lab_po_mm";
            $new_po_number = $_REQUEST['new_lab_po'];
            update_field( $field_key, $new_po_number, $order_id );
        }

        if ( isset( $_REQUEST['new_po_number'] ) && !empty($_REQUEST['new_po_number'] )) {
            $field_key = "po_number_mm";
            $new_po_number = $_REQUEST['new_po_number'];
            update_field( $field_key, $new_po_number, $order_id );
        }

        if ( isset( $_REQUEST['new_confirmation'] ) && !empty($_REQUEST['new_confirmation'] )) {
            $field_key = "brand_confirmation_mm";
            $new_po_number = $_REQUEST['new_confirmation'];
            update_field( $field_key, $new_po_number, $order_id );
        }

        if ( isset( $_GET['tag_filter_select'] ) && !empty($_GET['tag_filter_select'] ) && $_GET['tag_filter_select'] != 'none') {
            $field_key = "filter_tag";
            $new_tag_filter = $_REQUEST['tag_filter_select'];
            update_field( $field_key, $new_tag_filter, $order_id );
        }

        if ( isset( $_GET['history_filter_select'] ) && !empty($_GET['history_filter_select'] ) && $_GET['history_filter_select'] != 'none') {
            $field_key = "history_tag";
            $new_history_filter = $_REQUEST['history_filter_select'];
            update_field( $field_key, $new_history_filter, $order_id );
        }

    }

    $location = add_query_arg( array(
        'post_type' => 'shop_order',
        'acf_quick_edit_pcv' => 1,
        'changed' => count( $_REQUEST['post'] ),
        's' => join( $_REQUEST['post'], ',' ),
        'post_status' => 'all'
    ), 'edit.php' );

    wp_redirect( admin_url( $location ) );
    exit;

}

add_action('admin_notices', 'pcv_custom_order_status_notices');

function pcv_custom_order_status_notices() {

    global $pagenow, $typenow;

    if( $typenow == 'shop_order'
        && $pagenow == 'edit.php'
        && isset( $_REQUEST['acf_quick_edit_pcv'] )
        && $_REQUEST['acf_quick_edit_pcv'] == 1
        && isset( $_REQUEST['changed'] ) ) {

        $message = sprintf( _n( 'Order status changed.', '%s order updated.', $_REQUEST['changed'] ), number_format_i18n( $_REQUEST['changed'] ) );
        echo "<div class=\"updated\"><p>{$message}</p></div>";

    }

}

function my_enqueue($hook) {
    if ('edit.php' !== $hook && 'post.php' !== $hook) {
        return;
    }
    wp_enqueue_script('wc_order_acf_bulk_edit_fields', get_stylesheet_directory_uri() . '/js/admin.js');
}
add_action('admin_enqueue_scripts', 'my_enqueue');
/* END Bulk Edit order*/


//Modified version of search_custom_fields fuction located in File wp-content/plugins/woocommerce/includes/admin/list-tables/class-wc-admin-list-table-orders.php Line 886
function woo_multiple_order_search( $query_vars ) {

    global $typenow;
    global $pagenow;

    if ( 'shop_order' === $typenow && isset( $_GET['s'] ) && 'edit.php' === $pagenow && $query_vars->is_main_query() ) {

        $search_term = esc_sql( sanitize_text_field( $_GET['s'] ) );

        if (strpos($search_term, ',') == false) return $query_vars;

        $order_ids = explode(',',$search_term);

        if(is_array($order_ids)){
            unset( $query_vars->query_vars['s'] );
            $query_vars->set( 'post__in', $order_ids );
        }

    }

}
add_action( 'parse_query', 'woo_multiple_order_search', 20 );
/*
function se_comment_moderation_recipients( $emails, $comment_id ) {
    //$post = get_post( $comment_id );
    //if ( 'warranty_request' == $post->post_type )
      $emails = array( 'm.smith@safetygearpro.com' );
    return $emails;
}
add_filter( 'comment_moderation_recipients', 'se_comment_moderation_recipients', 10, 2 );
add_filter( 'comment_notification_recipients', 'se_comment_moderation_recipients', 10, 2 );
*/

function remove_extra_image_sizes() {
    foreach ( get_intermediate_image_sizes() as $size ) {
        if ( in_array( $size, array( 'portfolio-two', 'portfolio-five', 'portfolio-three','shop_catalog','shop_single','shop_thumbnail' ) ) ) {
            remove_image_size( $size );
        }
    }
}
add_action('init', 'remove_extra_image_sizes');

function move_woocommerce_message(){
    remove_action( 'woocommerce_before_cart', 'woocommerce_output_all_notices', 10 );
    add_action( 'woocommerce_before_cart_table', 'woocommerce_output_all_notices', 10 );
}
add_filter('wp', 'move_woocommerce_message');

/*START relevanct product on top page*/

function check_handpicked_products(){
    $show_handpicked_products = true;
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    if($paged > 1){
        $show_handpicked_products = false;
    }
    if( (isset( $_GET['filters'] ) &&  !empty($_GET['filters'])) || (isset( $_GET['product_orderby'] ) &&  !empty($_GET['product_orderby']) &&  $_GET['product_orderby']!='popularity' ) ){
        $show_handpicked_products = false;
    }
    return $show_handpicked_products;
}

function check_handpicked_products2(){
    $show_handpicked_products = true;
    if( (isset( $_GET['filters'] ) &&  !empty($_GET['filters'])) || (isset( $_GET['product_orderby'] ) &&  !empty($_GET['product_orderby'])) &&  $_GET['product_orderby']!='popularity' ){
        $show_handpicked_products = false;
    }
    return $show_handpicked_products;
}

function pcv_wc_product_loop_start(){
    if(check_handpicked_products()){
        $term = get_queried_object();
        $top_products = get_field('top_products_on_wc_category_page',$term);

        if(is_array($top_products) && !empty($top_products)){

            //Mansoor - START - sorting product on base of post_in using CSS order attribute
            $num = -1 * abs(count($top_products));
            echo '<style type="text/css">';
            foreach ($top_products as $top_product) {
                echo "li.product.post-".$top_product."{order:".$num.";}";
                $num++;
            }
            echo '</style>';
            //Mansoor - END - sorting product on base of post_in using CSS order attribute

            $ids = implode(', ', $top_products);
            $shortcode_output = do_shortcode( "[products ids='".$ids."' ]" );
            $patterns = array('/<ul[^>]*>/', '/<\/ul>/', '/^<div[^>]*>|<\/div>$/');
            $output = preg_replace($patterns, '', $shortcode_output);
            echo $output;
        }
    }
}
add_action( 'woocommerce_product_loop_start_hook', 'pcv_wc_product_loop_start' );


function pcv_wc_product_query( $query ) {
    if(check_handpicked_products2()){
        $term = get_queried_object();
        $top_products = get_field('top_products_on_wc_category_page',$term);
        if(is_array($top_products) && !empty($top_products)){
            $query->set( 'post__not_in', $top_products);
        }

    }
}
add_action( 'woocommerce_product_query', 'pcv_wc_product_query' );

/*END relevanct product on top page*/

// Add Variation COST Meta Field
add_action( 'woocommerce_product_after_variable_attributes', 'variation_settings_fields', 10, 3 );
function variation_settings_fields( $loop, $variation_data, $variation ) {

    echo '<div style="clear:both;">';
    // Text Field
    woocommerce_wp_text_input(
        array(
            'id'          => '_vcost[' . $variation->ID . ']',
            'label'       	=> __( 'COST', 'woocommerce' ),
            'placeholder' 	=> '',
            'desc_tip'    => 'true',
            'description' 	=> __( 'Enter the Cost', 'textdomain' ),
            'value'       => get_post_meta( $variation->ID, '_vcost', true )
        )
    );
    echo '</div>';
}
// Save Variation COST Meta Field Settings
add_action( 'woocommerce_save_product_variation', 'save_variation_settings_fields', 10, 2 );
function save_variation_settings_fields( $post_id ) {

    $vcost_post = $_POST['_vcost'][ $post_id ];
    // save the gtin
    if(isset($vcost_post) && !empty($vcost_post)){
        update_post_meta($post_id,'_vcost', esc_attr($vcost_post));
    }else{
        delete_post_meta($post_id,'_vcost', '');
    }

}
function wpd_do_stuff_on_404(){
    if( is_404() ){
        $actual_link = "$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $date = new DateTime();
        $date->setTimezone(new DateTimeZone('America/Chicago'));
        $fdate = $date->format('Y-m-d H:i:s');
        $log = "Page_Not_Found_404 = ". $fdate.' '.$actual_link."\n";
        $upload_dir   = wp_upload_dir();
        error_log($log, 3, $upload_dir['basedir'] . '/log404.txt');
    }
}
add_action( 'template_redirect', 'wpd_do_stuff_on_404' );

function mo_GTM_head_script_on_thankyou_page(){
    if (!is_wc_endpoint_url('order-received')) {
        return; // Only add on WooCommerce Thank You (Order Received) page
    }
    $order_id = absint(get_query_var('order-received'));

    if (!$order_id) {
        return;
    }
    $order = wc_get_order($order_id);
    //
    $transaction_id = $order->get_transaction_id();
    if ($transaction_id) {
        echo "<!-- Event snippet for Sale conversion page --><script>";
        echo "gtag('event', 'conversion', { 'send_to': 'AW-969962689/unWgCJeJmAUQwenBzgM', 'value': ".$order->get_total() . ", 'currency': 'USD', 'transaction_id': '".$transaction_id."' });";
        echo "</script>";
    }

}

add_action( 'wp_head', 'mo_GTM_head_script_on_thankyou_page' );

function sgp_MO_head_script_on_thankyou_page(){
    if (!is_wc_endpoint_url('order-received')) {
        return; // Only add on WooCommerce Thank You (Order Received) page
    }
    $order_id = absint(get_query_var('order-received'));

    if (!$order_id) {
        return;
    }
    $order = wc_get_order($order_id);
    //
    echo "<script>";
    echo "dataLayer.push({'event': 'purchase', 'enhanced_conversion_data': {'email': '".$order->get_billing_email()."'}});";
    echo "</script>";
}

add_action( 'wp_head', 'sgp_MO_head_script_on_thankyou_page' );


add_filter( 'wc_payment_gateway_transaction_response_user_message', function( $message, $message_id, $helper ) {
    static $revised_messages = [
        'error' => 'Your payment could not be processed.  Pleasedouble check the details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'decline' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'csc_invalid' => 'Your payment could not be processed due to an incorrect CVV code. Please double-check the 3 or 4-digit code and try again.',
        'csc_missing' => 'Your payment could not be processed due to an incorrect CVV code. Please double-check the 3 or 4-digit code and try again.',
        'card_type_not_accepted' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_type_invalid' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_number_type_invalid' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_number_invalid' => 'Your payment could not be processed because the card number is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_number_missing' => 'Your payment could not be processed because the card number is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_expiry_invalid' => 'Your payment could not be processed because the expiration date is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_expiry_month_invalid' => 'Your payment could not be processed because the expiration date is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_expiry_year_invalid' => 'Your payment could not be processed because the expiration date is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_expiry_missing' => 'Your payment could not be processed because the expiration date is invalid.  Please re-enter the card details or try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_expired' => 'Your payment could not be processed because the card is expired.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_declined' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'insufficient_funds' => 'Your payment could not be processed.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'card_inactive' => 'Your payment could not be processed because the card is inactive.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'credit_limit_reached' => 'Your payment could not be processed because of the card limit.  Please try an alternate form of payment. If the issue persists, please contact your card issuer.',
        'csc_mismatch' => 'Your payment could not be processed due to an incorrect CVV code. Please double-check the 3 or 4-digit code and try again.',
        'avs_mismatch' => 'Your payment could not be processed because the billing address does not match the address on file with your card issuer.
Please verify your billing address and try again.
If the issue persists, please contact your card issuer.',
    ];

    if ( isset( $revised_messages[ $message_id ] ) && '' !== trim( $revised_messages[ $message_id ] ) ) {
        $message = $revised_messages[ $message_id ];
    }

    return $revised_messages;
}, 10, 3 );
add_filter( 'woocommerce_single_product_carousel_options', function( $options ) {

    $options['prevText'] = '&#10094;';
    $options['nextText'] = '&#10095;';

    return $options;
} );