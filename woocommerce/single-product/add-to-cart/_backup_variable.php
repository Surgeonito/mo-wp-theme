<?php
/**
 * Variable product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/variable.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.5
 */

defined( 'ABSPATH' ) || exit;

global $product,$post;

$_coloredvariables        =  get_post_meta( $post->ID, '_coloredvariables', true );
$wcva_global_activation   =  get_option("wcva_woocommerce_global_activation");
$woo_version              =  wcva_get_woo_version_number();
$wcva_global              =  get_option("wcva_global");
$product_id               =  $product->get_id();
$wcva_current_theme       =  wp_get_theme();
$wcva_show_selected       =  get_option('woocommerce_show_selected_attribute_name');
$wcva_custom_clear_text   =  get_option('woocommerce_custom_clear_text');


$attribute_keys  = array_keys( $attributes );
$variations_json = wp_json_encode( $available_variations );
$variations_attr = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );

do_action( 'woocommerce_before_add_to_cart_form' ); ?>

<form class="variations_form cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $variations_attr; // WPCS: XSS ok. ?>">
	<?php do_action( 'woocommerce_before_variations_form' ); ?>

	<?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>
		<p class="stock out-of-stock"><?php esc_html_e( 'This product is currently out of stock and unavailable.', 'woocommerce' ); ?></p>
	<?php else : ?>
		<table class="variations" cellspacing="0">
			<tbody>
				<?php foreach ( $attributes as $attribute_name => $options ) : ?>
					<?php /* ?>
					<tr>
						<td class="label"><label for="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>"><?php echo wc_attribute_label( $attribute_name ); // WPCS: XSS ok. ?></label></td>
						<td class="value">
							<?php
								wc_dropdown_variation_attribute_options( array(
									'options'   => $options,
									'attribute' => $attribute_name,
									'product'   => $product,
								) );
							?>
						</td>
					</tr>
					<?php */ ?>

					<?php
				    if (isset( $_coloredvariables[$attribute_name]['display_type'])) {
                        $attribute_display_type  = $_coloredvariables[$attribute_name]['display_type'];
		            } elseif ((isset($wcva_global_activation)) && ($wcva_global_activation == "yes") && isset($wcva_global[$attribute_name]))  {
						$attribute_display_type  = $wcva_global[$attribute_name]['display_type'];
					}


					if (isset($attribute_display_type)) {
						$attribute_display_type = apply_filters('wcva_attribute_display_type', $attribute_display_type );
					}


                    if ($woo_version <2.1) {
	                    $labeltext=$woocommerce->attribute_label( $attribute_name );
	                } else {
	                    $labeltext=wc_attribute_label( $attribute_name );
	                }


				    $taxonomies = array($attribute_name);
	                $args = array(
                        'hide_empty' => 0
                    );

					$newvalues = get_terms( $taxonomies, $args);

					$fields   = new wcva_swatch_form_fields();

					$selected = isset( $_REQUEST[ 'attribute_' . sanitize_title( $attribute_name ) ] ) ? wc_clean(    $_REQUEST[ 'attribute_' . sanitize_title( $attribute_name ) ] ) : $product->get_variation_default_attribute( $attribute_name );

					$terms_selected = wc_get_product_terms( $product_id, $attribute_name, array( 'fields' => 'all' ) );

                    $selected_text = $selected;

                    foreach ( $terms_selected as $term_selected ) {

                        if ( !in_array( $term_selected->slug, $options ) ) continue; {

							$selected_text = get_term_by('slug', $selected, $attribute_name);
                            if (isset($selected_text->name)) {
								$selected_text = $selected_text->name;
							}

						}
					}
				?>
					<tr>
						<td class="label">
						  <span class="swatchtitlelabel"><?php if (isset($labeltext) && ($labeltext != '')) { echo $labeltext; } ?></span>
						<?php if ($wcva_show_selected == "yes") { ?>
						  <span class="wcva_attribute_sep">:</span> <span class="wcva_selected_attribute "><?php echo $selected_text; ?></span>
						<?php } ?>
						</td>
					</tr>

					<tr>
						<td class="value">
							<?php
							if (isset($attribute_display_type) && ($attribute_display_type  == "colororimage")) {

							    wcva_dropdown_variation_attribute_options1(array(
									'options' 	=> $options,
									'attribute' => $attribute_name,
									'product' 	=> $product,
									'selected' 	=> $selected
								) );

							    $extra = array(
                                   "display_type" => $attribute_display_type
                                );

								$fields->wcva_load_colored_select($product,$attribute_name,$options,$_coloredvariables,$newvalues,$selected,$extra);


							} elseif (isset($attribute_display_type) && ($attribute_display_type  == "variationimage")) {

								wcva_dropdown_variation_attribute_options1( array(
									'options' 	=> $options,
									'attribute' => $attribute_name,
									'product' 	=> $product,
									'selected' 	=> $selected
								) );

								$extra = array(
                                   "display_type" => $attribute_display_type
                                );

							    $fields->wcva_load_colored_select($product,$attribute_name,$options,$_coloredvariables,$newvalues,$selected,$extra);

							} elseif (isset($attribute_display_type) && ($attribute_display_type  == "global") ) {

							    if (isset($wcva_global[$attribute_name])) {
									$wcva_global_display_type  = $wcva_global[$attribute_name]['display_type'];
								}

								if (isset($wcva_global_display_type) && ($wcva_global_display_type == "colororimage")) {

								    wcva_dropdown_variation_attribute_options1( array(
										'options' 	=> $options,
										'attribute' => $attribute_name,
										'product' 	=> $product,
										'selected' 	=> $selected
									) );

								    $fields->wcva_load_colored_select2($product,$attribute_name,$options,$newvalues,$selected);

								} else {

								    wcva_dropdown_variation_attribute_options2( array(
										'options' 	=> $options,
										'attribute' => $attribute_name,
										'product' 	=> $product,
										'selected' 	=> $selected
									) );
								}
							} else {

								    wcva_dropdown_variation_attribute_options2( array(
										'options' 	=> $options,
										'attribute' => $attribute_name,
										'product' => $product,
										'selected' => $selected
									) );
								    echo '<br />';
							}
                                do_action( 'wcva_after_attribute_swatches',$attribute_name );

							?>
						</td>
					</tr>


				<?php endforeach; ?>

				<?php
					if (isset ($wcva_custom_clear_text) && ($wcva_custom_clear_text != '')) {
						$woocommerce_clear_text = $wcva_custom_clear_text;
					} else {
						$woocommerce_clear_text = 'Clear selection';
					}
				?>
				<?php // ThemeFusion edit for Avada theme: move the price reset button. ?>
				<?php if (($wcva_current_theme == "Avada Child") || ($wcva_current_theme == "Avada")) { ?>
					<tr>
						<td colspan="2" class="value reset_wrap">
							<div class="single_variation_price_reset">
								<div class="single_variation_wrap">
									<div class="avada-variation single_variation"></div>
								</div>

								<?php echo end( $attribute_keys ) === $attribute_name ? wp_kses_post( apply_filters( 'woocommerce_reset_variations_link', '<a class="reset_variations" href="#">' . esc_html__( $woocommerce_clear_text, 'Avada' ) . '</a>' ) ) : ''; ?>
							</div>
						</td>
					</tr>
				<?php } else { ?>
					<tr>
						<td colspan="2" class="value reset_wrap">
							<?php echo end( $attribute_keys ) === $attribute_name ? '<a class="reset_variations" href="#">' . esc_html__($woocommerce_clear_text, 'wcva' ) . '</a>' : ''; ?>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
		<div class="single_variation_wrap">
			<?php
				/**
				 * Hook: woocommerce_before_single_variation.
				 */
				do_action( 'woocommerce_before_single_variation' );

				/**
				 * Hook: woocommerce_single_variation. Used to output the cart button and placeholder for variation data.
				 *
				 * @since 2.4.0
				 * @hooked woocommerce_single_variation - 10 Empty div for variation data.
				 * @hooked woocommerce_single_variation_add_to_cart_button - 20 Qty and cart button.
				 */
				do_action( 'woocommerce_single_variation' );

				/**
				 * Hook: woocommerce_after_single_variation.
				 */
				do_action( 'woocommerce_after_single_variation' );
			?>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>
<script>var wcva_attribute_number = <?php echo count($attributes); ?>;</script>
<?php
do_action( 'woocommerce_after_add_to_cart_form' );
