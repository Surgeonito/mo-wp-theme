<?php
/**
 * Product wrappers - close.
 *
 * @var WC_Product $product
 * @author     ThemeFusion
 * @copyright  (c) Copyright by ThemeFusion
 * @link       https://theme-fusion.com
 * @package    Avada
 * @subpackage Core
 * @since      5.1.0
 */

?>
		</div>
	</div>
</div>

<?php if ( 'clean' === Avada()->settings->get( 'woocommerce_product_box_design' ) ) : ?>
    <a class="view_details" href="<?php the_permalink($product->ID);?>">View details</a>
    </div> <?php // fusion-product-content container. ?>
<?php endif; ?>
