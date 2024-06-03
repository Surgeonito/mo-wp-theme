<?php

if ( ! defined( 'ABSPATH' ) )
    exit;

function wpas_head_cleanup() {
  remove_action('wp_head', 'feed_links_extra', 3);
  add_action('wp_head', 'ob_start', 1, 0);
  add_action('wp_head', function () {
    $pattern = '/.*' . preg_quote(esc_url(get_feed_link('comments_' . get_default_feed())), '/') . '.*[\r\n]+/';
    echo preg_replace($pattern, '', ob_get_clean());
  }, 3, 0);
  remove_action('wp_head', 'rsd_link');
  remove_action('wp_head', 'wlwmanifest_link');
  remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
  remove_action('wp_head', 'wp_generator');
  remove_action('wp_head', 'wp_shortlink_wp_head', 10);
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_action('wp_head', 'wp_oembed_add_discovery_links');
  remove_action('wp_head', 'wp_oembed_add_host_js');
  remove_action('wp_head', 'rest_output_link_wp_head', 10);
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
  add_filter('use_default_gallery_style', '__return_false');
  add_filter('emoji_svg_url', '__return_false');
  add_filter('the_generator', '__return_false');

  global $wp_widget_factory;

  if (isset($wp_widget_factory->widgets['WP_Widget_Recent_Comments'])) {
    remove_action('wp_head', [$wp_widget_factory->widgets['WP_Widget_Recent_Comments'], 'recent_comments_style']);
  }
}
add_action('after_setup_theme', 'wpas_head_cleanup');
/*
function avada_cleanup_js(){
    if(is_page(539136)){
        $avada_js_scripts = Fusion_Dynamic_JS::get_scripts();
        foreach ( $avada_js_scripts as $key => $script ) {
            $avada_js_handle = $script['handle'];
            $avada_js_action = $script['action'];
            if ( 'register' === $avada_js_action ) {
                Fusion_Dynamic_JS::deregister_script($avada_js_handle);
            }else if( 'enqueue' === $avada_js_action ) {
                Fusion_Dynamic_JS::dequeue_script($avada_js_handle);
            }
        }
    }
}
function avada_deregister_js(){
    if(is_page(539136)){
        wp_deregister_script( 'comment-reply' );
        wp_deregister_script( 'bootstrap-scrollspy' );
        wp_deregister_script( 'avada-comments' );
        wp_deregister_script( 'tp-tools' );
        wp_deregister_script( 'revmin' );
        wp_deregister_script( 'avada-quantity' );
        wp_deregister_script( 'avada-select' );
        wp_deregister_script( 'avada-sidebars' );
        wp_deregister_script( 'jquery-sticky-kit' );

        //remove WooCommerce fragmentation script
        wp_dequeue_script('wc-cart-fragments');
    }
}

add_action('wp','avada_cleanup_js',111);
add_action( 'wp_enqueue_scripts', 'avada_deregister_js',222);

function avada_child_js() {
    wp_enqueue_script( 'avada-child', get_stylesheet_directory_uri().'/js/child-scripts.js', array( 'jquery' ), '', true);
}
add_action( 'wp_enqueue_scripts', 'avada_child_js',999);
*/
