<?php
function getLensType() {
    global $product;
    $lens_type = $product->get_attribute( 'pa_lens-type' );
?>
<div class="lens_type_wrapper">
    <h3>Lens Type Available</h3>
    <div class="lens_type">
        <table class="woocommerce-product-attributes shop_attributes">
            <?php if (strpos($lens_type, 'Single Vision') !== false) { ?>
                <tr class="woocommerce-product-attributes-item">
                    <th class="woocommerce-product-attributes-item__label">Single Vision</th>
                    <td class="woocommerce-product-attributes-item__value"><img src="<?php echo get_stylesheet_directory_uri()?>/images/Yes.svg" alt="single vision free"> </td>
                </tr>
            <?php } ?>
            <?php if (strpos($lens_type, 'Bifocal') !== false) { ?>
                <tr class="woocommerce-product-attributes-item">
                    <th class="woocommerce-product-attributes-item__label">Bifocal</th>
                    <td class="woocommerce-product-attributes-item__value"><img src="<?php echo get_stylesheet_directory_uri()?>/images/Yes.svg" alt="Bifocal yes"></td>
                </tr>
            <?php } ?>
            <?php if (strpos($lens_type, 'Progressive') !== false) { ?>
            <tr class="woocommerce-product-attributes-item">
                <th class="woocommerce-product-attributes-item__label">Progressive (No-Line)</th>
                <td class="woocommerce-product-attributes-item__value"><img src="<?php echo get_stylesheet_directory_uri()?>/images/Yes.svg" alt="Progressive yes"></td>
            </tr>
            <?php } ?>
            <?php if (strpos($lens_type, 'High Definition') !== false) { ?>
            <tr class="woocommerce-product-attributes-item">
                <th class="woocommerce-product-attributes-item__label">High Definition</th>
                <td class="woocommerce-product-attributes-item__value"><img src="<?php echo get_stylesheet_directory_uri()?>/images/Yes.svg" alt="High Definition yes"></td>
            </tr>
            <?php } ?>
            <tr class="woocommerce-product-attributes-item">
                <th class="woocommerce-product-attributes-item__label">No Prescription</th>
                <td class="woocommerce-product-attributes-item__value"><img src="<?php echo get_stylesheet_directory_uri()?>/images/Free.svg" alt="No Prescription free"></td>
            </tr>
        </table>
    </div>
</div>
<?php
}
