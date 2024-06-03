<?php

function mo_header_blog_menu(){ ?>
    <div class="blog_head">
        <nav class="fusion-main-menu" aria-label="Main Menu" style="overflow: visible;">
        <?php
            $main_menu_blog_args = array(
            'menu' 			 => 'Blog Main Menu',
            'depth'          => 1,
            'menu_class'     => 'fusion-menu blog_main_menu',
            'menu_id'        => 'menu-main-menu',
            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'fallback_cb'    => '',
            'walker'         => '',
            'container'      => false,
            'item_spacing'   => 'discard',
            'echo'           => false,
            );
            echo wp_nav_menu($main_menu_blog_args);
        ?>
        </nav>
    </div>
<?php
}

function mo_add_search_to_blog_main_nav( $items, $args ) {
    if('Blog Main Menu' === $args->menu ){
        $items .= '<li class="menu-item menu_item_shop_marveloptics">';
        $items .= '<a class="fusion-main-menu-icon" href="/" aria-label="shop_marveloptics" data-title="shop_marveloptics" title="shop_marveloptics">Shop MarvelOptics</a>';
        $items .= '</li>';

        $search_label = esc_attr__( 'Search', 'Avada' );

        $items          .= '<li class="fusion-custom-menu-item fusion-main-menu-search">';
        $highlight_class = '';
        if ( 'bar' === Avada()->settings->get( 'menu_highlight_style' ) ) {
            $highlight_class = ' fusion-bar-highlight';
        }
        $items .= '<a class="fusion-main-menu-icon' . $highlight_class . '" href="#" aria-label="' . $search_label . '" data-title="' . $search_label . '" title="' . $search_label . '"></a>';
        $items .= '<div class="fusion-custom-menu-item-contents">';
        $items .= get_search_form( false );
        $items .= '</div>';
        $items .= '</li>';
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'mo_add_search_to_blog_main_nav', 10, 2);

function mo_header_cart_checkout_menu(){ ?>
    <div class="shipping_cart_head">
        <?php if(is_cart()){ ?>
            <span class="cart">Shopping Cart</span>
        <?php }else{ ?>
            <span class="checkout">Secure Checkout</span>
        <?php } ?>
    </div>
<?php
}
