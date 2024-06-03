<?php

if ( ! class_exists( 'Woo_Variation_Swatches_Pro' ) ):
    class Woo_Variation_Swatches_Pro { }
endif;

#https://iconicwp.com/blog/display-woocommerce-attributes-on-the-shop-page/

function MOPCV_available_attributes() {
    global $product;

    if ( ! $product->is_type( 'variable' ) ) {
        return;
    }

    $attributes = MOPCV_get_available_attributes( $product );

    if ( empty( $attributes ) ) {
        return;
    }

    foreach ( $attributes as $attribute ) {
        ?>
        <div class="MOPCV-available-attributes">

            <div class="MOPCV-available-attributes__values">
                <?php foreach ( $attribute['values'] as $value ) { ?>
                    <span class="MOPCV-available-attributes__value <?php echo $value['available'] ? '' : 'MOPCV-available-attributes__value--unavailable'; ?>"><?php echo $value['name']; ?></span>
                <?php } ?>
            </div>
        </div>
        <?php
    }

}

add_action( 'woocommerce_shop_loop_item_title', 'MOPCV_available_attributes', 20 );
function MOPCV_get_available_attributes( $product ) {
    static $available_attributes = array();

    $product_id = $product->get_id();

    if ( isset( $available_attributes[ $product_id ] ) ) {
        return $available_attributes[ $product_id ];
    }

    $available_attributes[ $product_id ] = array();

    $attributes = $product->get_variation_attributes();


    if ( empty( $attributes ) ) {
        return $available_attributes[ $product_id ];
    }

    $attributes_to_show = MOPCV_get_attributes_to_show();

    foreach ( $attributes as $attribute => $values ) {
        if ( ! in_array( $attribute, $attributes_to_show ) ) {
            continue;
        }

        $available_attribute = MOPCV_get_available_attribute( $product, $attribute, $values );

        if ( empty( $available_attribute ) ) {
            continue;
        }

        $available_attributes[ $product_id ][] = $available_attribute;
    }

    return $available_attributes[ $product_id ];
}
function MOPCV_get_attributes_to_show() {
    return apply_filters( 'MOPCV_get_attributes_to_show', array(
        'pa_frame-color-detail',
    ) );
}
function MOPCV_get_available_attribute( $product, $attribute, $values ) {
    $available_attribute = array(
        'slug' => $attribute,
    );

    if ( ! taxonomy_exists( $attribute ) ) {
        $available_attribute['name'] = $attribute;

        foreach ( $values as $value ) {
            $available_attribute['values'][ $value ] = array(
                'name'      => $value,
                'available' => MOPCV_has_available_variation( $product, $attribute, $value ),
            );
        }

        return $available_attribute;
    }

    $taxonomy = get_taxonomy( $attribute );
    $labels   = get_taxonomy_labels( $taxonomy );

    $available_attribute['name']   = $labels->singular_name;
    $available_attribute['values'] = array();

    foreach ( $values as $value ) {
        $term = get_term_by( 'slug', $value, $attribute );

        if ( ! $term ) {
            continue;
        }

        $available_attribute['values'][ $value ] = array(
            'name'      => $term->name,
            'available' => MOPCV_has_available_variation( $product, $attribute, $value ),
        );
    }

    return $available_attribute;
}

function MOPCV_has_available_variation( $product, $attribute, $value ) {
    $available_variation = false;
    $attribute           = 'attribute_' . sanitize_title( $attribute );
    $variations          = $product->get_available_variations();

    if ( empty( $variations ) ) {
        return $available_variation;
    }

    foreach ( $variations as $variation ) {
        foreach ( $variation['attributes'] as $variation_attribute_name => $variation_attribute_value ) {
            if ( $attribute !== $variation_attribute_name ) {
                continue;
            }

            if ( $value !== $variation_attribute_value && ! empty( $variation_attribute_value ) ) {
                continue;
            }

            $available_variation = $variation['is_purchasable'] && $variation['is_in_stock'];
            break;
        }

        if ( $available_variation ) {
            break;
        }
    }

    return $available_variation;
}
