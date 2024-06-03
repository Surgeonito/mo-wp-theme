<?php if($_GET['updated']=='Request(s) sent'){ ?>
	<?php
	$results = warranty_search( $order_id );
	$rma_array = array();
	if ( $results ) {
		foreach ( $results as $result ) {
			$result           = warranty_load( $result->ID );
			$rma_array[] = $result['code'];
		}
		$rma = implode(', ', $rma_array);
	}
	?>
	<style>
		.woocommerce-message{display: none;}
	</style>
<div class="rma_sent_message">
	<h4>Request(s) sent</h4>
	<span class="rma_number">RMA # <?php echo $rma; ?></span>
	<div class="message">A return confirmation email has been sent.</div>
	<div class="">Please allow 48-72 hours for your request to be received. Once your request is received a decision on your order will be sent to you, if approved a return label and instruction on where to send the return will be in the confirmation email.</div>
</div>
<style media="screen">
.rma_table_1_wrapper{display: none;}
</style>
<?php } ?>
<p class="order-info">
	<?php
	$order_date = date_i18n('F d, y h:i A', strtotime( WC_Warranty_Compatibility::get_order_prop( $order, 'order_date' ) ) );
	printf(
		__('Order #<mark class="order-number">%s</mark> made on <mark class="order-date">%s</mark>.', 'wc_warranty'),
		$order->get_order_number(),
		$order_date
	);
	?>
</p>
<div class="return-form-wrapper">
<form method="get" class="rma_table_1_wrapper">
	<table width="100%" cellpadding="5" cellspacing="0" border="0" class="warranty-table warranty-table-responsive rma_table_1">
		<thead>
		<tr>
			<th class="check-column">&nbsp;</th>
			<th class="image-column">&nbsp;</th>
			<th><?php _e('Item', 'wc_warranty'); ?></th>
			<th><?php _e('Qty', 'wc_warranty'); ?></th>
			<th><?php _e('Price', 'wc_warranty'); ?></th>
			<th><?php _e('Details', 'wc_warranty'); ?></th>
		</tr>
		</thead>
		<tbody>
		<?php
		$statuses = warranty_get_statuses();
		$order_has_rma = false;
		foreach ( $items as $item_idx => $item ) {
			$item_id        = (isset($item['id'])) ? $item['id'] : $item['product_id'];
			$item_warranty  = new Warranty_Item( $item_idx );
			$warranty       = warranty_get_order_item_warranty( $item );
			$warranty_idx   = $item_warranty->addon_selected;
			$item_qty       = $item['qty'];
			$used_qty       = 0;
			$item_has_rma   = false;
			$remaining      = $item_warranty->get_quantity_remaining();

			// variable products
			if ( !empty( $item['variation_id'] ) ) {
				$item_id = $item['variation_id'];
			}

			$product = wc_get_product( $item_id );

			if ( !empty($item['item_meta']['_bundled_by']) ) {
				continue;
			}

			$warranty_string    = warranty_get_warranty_duration_string( $warranty, $order );
			$warranty_actions   = '';
			$warranty_details   = array();
			$item_has_rma       = $item_warranty->has_warranty();

			if ( $item_has_rma ) {
				$order_has_rma = true;
			}

			if ( $item_warranty->is_expired() ) {
				$warranty_string .= '<br/><strong>'. __('Expired Warranty', 'wc_warranty') .'</strong>';
			}
		?>
		<tr>
			<td class="check-column">
				<?php if ( $item_has_rma ): ?>
				<input type="checkbox" name="idx[]" value="<?php echo $item_idx; ?>" />
				<?php else: ?>
					<span style="width:20px; display:block;">&nbsp;</span>
				<?php endif; ?>
			</td>
			<td class="image-column"><?php echo $product->get_image(); ?></td>
			<td class="title-qty">
				<?php
				printf(
					__('<span class="titlexqty">%s x %d</span>', 'wc_warranty'),
					$product->get_title(),
					$item['qty']
				);

				$product   = $item->get_product();

				if ( version_compare( WC_VERSION, '3.0', '<' ) ) {
					$item_meta = new WC_Order_Item_Meta( $item, $product );
					$item_meta->display();
				} else {
					wc_display_item_meta( $item );
				}
				?>
			</td>
			<td class="remaining_quantity">
				<?php if ( $item_has_rma ): ?>
				<?php $max = warranty_get_quantity_remaining( $order_id, $item_id, $item_idx ); ?>
				<select name="warranty_qty[<?php echo $item_idx; ?>]" class="wfb-field wfb-field-select">
                    <?php for ( $x = 1; $x <= $max; $x++ ): ?>
                        <option value="<?php echo $x; ?>"><?php echo $x; ?></option>
                    <?php endfor; ?>
                </select>
				<?php else: ?>
					<select name="warranty_qty" class="wfb-field wfb-field-select" disabled>
						<option value="0">0</option>
					</select>
				<?php endif; ?>
			</td>
			<td class="price"><?php echo wc_price( $order->get_line_total( $item, true ) ); ?></td>
			<td class="time_left">
				<?php
				echo $warranty_string;
				?>
			</td>
		</tr>
		<?php
		}
	?>
		</tbody>
	</table>
	<input type="hidden" name="order" value="<?php echo WC_Warranty_Compatibility::get_order_prop( $order, 'id' ); ?>" />

	<?php if ( $order_has_rma ): ?>
	<input type="submit" class="warranty-button warranty-form-submit-button button"  value="<?php echo get_option( 'warranty_button_text', __('Request Warranty', 'wc_warranty') ); ?>" />
	<?php endif; ?>
</form>

<?php
// load warranty request for this order, if any
$results = warranty_search( $order_id );
if ( $results ) {
?>
<h2><?php _e('Existing Requests', 'wc_warranty'); ?></h2>
<form method="get">
<table width="100%" cellpadding="5" cellspacing="0" border="0" class="warranty-table warranty-table-responsive">
	<thead>
	<tr>
		<th><?php _e('RMA', 'wc_warranty'); ?></th>
		<th><?php _e('Products', 'wc_warranty'); ?></th>
		<th><?php _e('Request type', 'wc_warranty'); ?></th>
		<th><?php _e('Status', 'wc_warranty'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php
		foreach ( $results as $result ) {
			$result           = warranty_load( $result->ID );
			$warranty_string  = '';
			$warranty_actions = '';
			$warranty_details = array();
			$status_term      = wp_get_post_terms( $result['ID'], 'shop_warranty_status' );
			$status           = $status_term[0]->name;


			foreach ( $result['products'] as $warranty_product ) {
				if ( $warranty_product['order_item_index'] == $item_idx ) {
					$used_qty = $used_qty + $warranty_product['quantity'];
				}
			}

			$warranty_details[] = __( 'Updated ', 'wc_warranty' ) . date_i18n( 'F d, Y h:i A', strtotime( $result['post_modified'] ) );

			if ( $result['request_tracking_code'] == 'y' && empty($result['tracking_code']) ) {
				// Ask for the shipping provider and tracking code
				$warranty_actions .= warranty_request_shipping_tracking_code_form( $result );
			}

			if ( !empty($result['return_tracking_code']) || !empty($result['tracking_code']) ) {
				$warranty_actions .= warranty_return_shipping_tracking_code_form( $result );
			}

			$shipping_label_id = get_post_meta( $result['ID'], '_warranty_shipping_label', true );

			if ( $shipping_label_id ) {
				ob_start();
				?>
				<strong><?php _e('Shipping Label', 'wc_warranty'); ?></strong><br/>
				<?php
				$shipping_label_file_url = wp_get_attachment_url( $shipping_label_id );
				$post_mime_type = get_post_mime_type( $shipping_label_id );

				if ($post_mime_type == 'application/pdf'){
					echo '<a class="label_link"  target="_blank" href="'. $shipping_label_file_url .'"><img src="'.plugins_url( '/assets/images/pdf-icon.png', dirname(__FILE__) ).'" />&nbsp; '. __('Click here to download return shipping label' ,'wc_warranty');
				} else {
					echo '<a class="label_link" target="_blank" href="'. $shipping_label_file_url .'">'. __('Click here to download return shipping label', 'wc_warranty') .'</a>';
				}
				echo '<div><a style="background: #55b7e8; margin-top:10px; display: inline-block; color: #fff; padding: 5px 10px; border-radius: 4px;" target="_blank" href="//marveloptics.com/wp-content/uploads/MO-Return_Instructions.pdf">RMA form PDF</a></div>';

				$warranty_actions .= ob_get_clean();
			}

			if ( !empty( $result['refunded'] ) && $result['refunded'] == 'yes' ) {
				$refund_amount = get_post_meta( $result['ID'], '_refund_amount', true );
				$refund_date   = get_post_meta( $result['ID'], '_refund_date', true );

				if ( $refund_amount && $refund_date ) {
					$pretty_date = date_i18n( get_option('date_format') .' '. get_option('time_format'), strtotime( $refund_date ) );
					$warranty_details[] = sprintf(__('Item has been refunded the amount of %s on %s', 'wc_warranty'), wc_price( $refund_amount ), $pretty_date );
				} else {
					$warranty_details[] = __('Item has been refunded', 'wc_warranty');
				}

			}
			?>
	<tr class="responsive-tr-label">
		<td>
			<strong class="rma_id"><?php echo $result['code'] ; ?></strong>
			<?php /* <small><?php echo __('created on ', 'wc_warranty') . date_i18n( wc_date_format() .' '. wc_time_format(), strtotime( $result['post_date'] ) ); ?></small> */ ?>
		</td>
		<td>
			<?php
			foreach ( $result['products'] as $product ) {
				echo '<a href="'. get_permalink( $product['product_id'] ) .'">'. warranty_get_product_title( $product['product_id'] ) .'</a> &times; '. $product['quantity'] .'<br/>';
			}
			?>
		</td>
		<td>
			<?php
			echo '<span style="text-transform: capitalize;">'.$result['request_type'].'</span>';
			/*
			echo '<ul class="warranty-data">';

			foreach ( (array)$warranty_details as $detail ) {
				echo '  <li>'. $detail .'</li>';
			}

			echo '</ul>';
			*/

			echo $warranty_actions;
			?>
		</td>
		<td><span style="margin-left: 3px;"><?php echo $status; ?></span></td>
	</tr>
	<!-- START code added by developer -->
	<tr><td colspan="4" class="return_message_box_wrapper">
		<h3>Messages: <i style="font-weight:normal;">* For Fastest response on your returns please submit your request and messages below * </i></h3>

		<div class="inline-edit-col">
		<?php
		if(!empty($result['ID'])):
			$comment_query = new WP_Comment_Query(array(
			    'type'      => 'wc_warranty_note',
			    'post_id'   => $result['ID']
			));
			$notes = $comment_query->comments;
		else:
				$notes='';
		endif;
		?>
		<ul class="admin-notes" style="list-style: none;">
		<?php
		if (empty( $notes ) ):
			echo '<li style="color:#cccccc; text-align:center;">No chat found</li>';
		else:
			$datetime_format = get_option( 'date_format' ) .' '. get_option( 'time_format' );
			foreach( $notes as $note ):
				$author = new WP_User( $note->user_id );
				if($author->caps['administrator'] == 1){
					$author_class='administrator';
				}else{
					$author_class='customer';
				}

        		$pretty_date = date_i18n( $datetime_format, strtotime( $note->comment_date ) );
				?>
				<li class="note <?php echo $author_class; ?>" rel="<?php echo esc_attr( $note->comment_ID ); ?>">
						<div class="note-content">
								<p><?php echo wp_kses_post( $note->comment_content ); ?></p>
						</div>
							<p class="meta">
	                <?php
	                printf(
	                    'added by %s on <abbr title="%s" class="exact-date">%s</abbr>',
	                    $author->display_name,
	                    $note->comment_date,
	                    $pretty_date
	                );
	                ?>
	            </p>
				</li>
				<?php
			endforeach;
		endif; ?>
		</ul>
		<div class="add-note">
				<p>
						<textarea rows="5" cols="80" class="input-text" id="admin_note_<?php echo $result['ID']; ?>" name="" style="width:auto; border:1px solid #ccc; box-shadow:none; background:#fff;" type="text"></textarea>
				</p>
				<p class="button-wrap">
						<a class="add_note button" data-request="<?php echo esc_attr( $result['ID'] ); ?>" style="display: inline-block; padding: 5px 20px; background: #427ed1;color: #fff;" href="#"><?php _e('Send', 'wc_warranty'); ?></a>
				</p>
		</div>
	 </div><!-- end inline-edit-col -->
	</td></tr>
	<!-- END code added by developer -->
			<?php
		}
	?>
	</tbody>
</table>
</form>
<?php  }//endif ?>
</div>
<!-- START FAKE TIPTIP code added by developer to remove console error in list.js file on line 316 -->
<style>.delete_note{display: none;}</style>
<script>(function($){$.fn.tipTip = function(options) {	}})(jQuery);</script>
<!-- END FAKE TIPTIP code added by developer to remove console error in list.js file on line 316 -->
