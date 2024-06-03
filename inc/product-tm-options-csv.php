<?php
function create_product_tm_option_csv() {


    $data_rows = array();
    $header_row = array(
        'id',
        'SKU',
        'Title',
        'TM options form ID',
        'TM option form title',
    );

    $page=1;

    $args = array(
		'status'   => array( 'publish'),
        //'limit' => 100,
        //'page'  => $page,
        'limit' => -1,
        'return' => 'objects',
	  );
    $products = wc_get_products( $args );
    $tm_option_form_arr = get_all_tm_option_forms();

    foreach ( $products as $product ) {
        $id = $product->get_id();
        $title = get_the_title($id);
        $sku = $product->get_sku();
        $tm_meta_cpf = themecomplete_get_post_meta( $id, 'tm_meta_cpf', TRUE );
        $tm_forms_id = ( isset( $tm_meta_cpf['global_forms'] ) && is_array( $tm_meta_cpf['global_forms'] ) ) ? $tm_meta_cpf['global_forms'][0] : 0;
        $data_rows[] = array(
            $id,
            $sku,
            $title,
            $tm_forms_id,
            $tm_option_form_arr[$tm_forms_id],
        );
    }

    $filename = 'MO-products-tm-options-'. date("Y-m-d") .'.csv';
    $local_file = "/var/www/html/wp-content/themes/Avada-child/inc/".$filename;
    $csv_handler = fopen ($local_file,'w');
    fputcsv( $csv_handler, $header_row );
    foreach ( $data_rows as $data_row ) {
        fputcsv( $csv_handler, $data_row );
    }
    fclose( $csv_handler );
    echo "File created ".$filename;
    die();
}

function get_all_tm_option_forms(){
  $args               = array(
    'post_type'   => THEMECOMPLETE_EPO_GLOBAL_POST_TYPE,
    'post_status' => array( 'publish' ), // get only enabled global extra options
    'numberposts' => - 1,
    'orderby'     => 'title',
    'order'       => 'asc'
  );
  $tmp_tmglobalprices = get_posts( $args );
  foreach ($tmp_tmglobalprices as $key => $value) {
    $arr_all_forms[$value->ID] = $value->post_title;
  }
  $arr_all_forms[0] = 'NONE';

  return $arr_all_forms;
}

if ( isset($_GET['action'] ) && $_GET['action'] == 'create_product_tm_options_csv_feed' )  {
	// Handle CSV Export
	add_action( 'admin_init', 'create_product_tm_option_csv') ;
}
