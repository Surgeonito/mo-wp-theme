<?php

function prepare_variation_title( $id, $excluded_tax = 'pa_prescription-option' ) {

    $post_type = get_post_type( $id );
    if ( 'product_variation' !== $post_type ) {
        return get_the_title( $id );
    }

    $variation = wc_get_product( $id );
    if ( ! $variation || ! $variation->is_type( 'variation' ) ) {
        return get_the_title( $id );
    }

    // Normalize excluded list: allow string or array
    $excluded = is_array( $excluded_tax ) ? $excluded_tax : [ $excluded_tax ];
    $excluded = array_filter( array_map( 'strval', $excluded ) );

    $parent = wc_get_product( $variation->get_parent_id() );
    $base   = $parent ? $parent->get_name() : get_the_title( $id );

    $parts = [];

    foreach ( $variation->get_attributes() as $tax => $slug ) {

        // Skip excluded attributes
        if ( in_array( (string) $tax, $excluded, true ) ) {
            continue;
        }
        $value = '';
        // Taxonomy attributes (pa_*)
        if ( taxonomy_exists( $tax ) ) {
            $term = get_term_by( 'slug', $slug, $tax );
            $value = $term ? $term->name : $slug;
        } else {
            // Custom (non taxonomy) attribute
            $value = $slug;
        }

        // prevent empty parts (this removes trailing ", ")
        $value = trim( (string) $value );
        if ( $value !== '' ) {
            $parts[] = $value;
        }
    }

    return $parts ? $base . ' – ' . implode( ', ', $parts ) : $base;
}

function create_product_csv_feed_func() {
    if (isset($_GET['delete_option_db'])) {
        delete_option('run_product_csv_date');
        delete_option('run_product_csv_last_record');
        echo "Deleted";
        exit;
    }

    $data_rows = array();
    $header_row = array(
        'id',
        'item_group_id',
        'age_group',
        'availability',
        'brand',
        'color',
        'condition',
        'cost_of_goods_sold',
        'custom_label_0',
        'custom_label_1',
        'custom_label_2',
        'custom_label_3',
        'custom_label_4',
        'description',
        'gender',
        'google_product_category',
        'gtin',
        'image_link',
        'link',
        'mpn',
        'price',
        'product_type',
        'sale_price',
        'size',
        'title'
    );

    if (isset($_GET['page_number'])) {
        $page = $_GET['page_number'];
    } else {
        $page = 1;
    }
    $exclude_flag = 0;
    if ($_GET['exclude'] == 1) {
        $exclude_flag = 1;
    }

    $rec_limit = 150;

    if (!get_option('run_product_csv_date')) {
        add_option('run_product_csv_date', date("Y-m-d"), '', 'no');
    }

    if (!get_option('run_product_csv_last_record')) {
        add_option('run_product_csv_last_record', 0, '', 'no');
    }

    if (isset($_GET['start'])) {
        update_option('run_product_csv_date', date("Y-m-d"));
        update_option('run_product_csv_last_record', 0);
    }

    $run_product_csv_date = get_option('run_product_csv_date');
    $run_product_csv_last_record = get_option('run_product_csv_last_record');

    $total_products = (new WP_Query(['post_type' => 'product', 'post_status' => 'publish']))->found_posts;

    $diff = strtotime($run_product_csv_date) - strtotime(date("Y-m-d"));
    if ($diff >= 0) {
        if ($total_products > $run_product_csv_last_record) {
            update_option('run_product_csv_last_record', $run_product_csv_last_record + $rec_limit);

            $args = array(
                'status'   => array('publish'),
                'limit'    => $rec_limit,
                'page'     => $page,
                'return'   => 'objects',
            );
            $products = wc_get_products($args);

            foreach ($products as $product) {
                $id = $product->get_id();
                $attributes = $product->get_attributes();
                $gender = !empty($attributes['pa_gender']) ? str_replace(",", " |", $product->get_attribute('pa_gender')) : '';
                if ($product->get_stock_status() == "instock" && $product->get_regular_price() > 0) {
                    $data_rows[] = create_product_data_row($id, '', $product, false, $gender);
                }

                if ($product->is_type('variable')) {
                    $parent_id = $id;
                    $variable_products = wc_get_products(
                        array(
                            'parent' => $parent_id,
                            'type'   => array('variation'),
                            'limit'  => -1,
                            'return' => 'objects',
                        )
                    );
                    if ($variable_products) {
                        foreach ($variable_products as $variable_product) {
                            $variable_id = $variable_product->get_id();
                            if ($variable_product->get_stock_status() == "instock" && $variable_product->get_regular_price() > 0) {
                                $data_rows[] = create_product_data_row($variable_id, $parent_id, $variable_product, true, $gender);
                            }
                        }
                    }
                }
            }

            $filename = 'MO-products-GMC.csv';
            $local_file = "/var/www/html/wp-content/uploads/" . $filename;
            if (isset($_GET['start'])) {
                $csv_handler = fopen($local_file, 'w+');
            } else {
                $csv_handler = fopen($local_file, 'a+');
            }
            if ($page == 1) {
                fwrite($csv_handler, "\xEF\xBB\xBF");
                fputcsv($csv_handler, $header_row);
            }

            foreach ($data_rows as $data_row) {
                fputcsv($csv_handler, $data_row);
            }

            fclose($csv_handler);

            if (isset($_GET['repeat'])) {
                $site_url = get_site_url() . '/';
                $page++;
                header("refresh: 3; url=" . $site_url . "wp-admin/?action=create_product_csv_feed&repeat=1&exclude=" . $exclude_flag . "&page_number=" . $page);
                exit;
            }
        } else {
            update_option('run_product_csv_last_record', 0);
            $new_date = date('Y-m-d', strtotime(date("Y-m-d") . " +1 days"));
            update_option('run_product_csv_date', $new_date);

            $headers = "From: $sender\n";
            $headers .= "text/plain; charset=UTF-8\n";
            $headers .= "Reply-To: $email\n";
            $recipient = 'developer2@safetygearpro.com';
            $subject = 'File created successfully';
            $message = 'File created successfully on ' . date("Y-m-d") . ' Thanks';
            wp_mail($recipient, $subject, $message, $headers);

            echo 'File Completed successfully';
        }
    }
    die();
}

function create_product_data_row($id, $parent_id, $product, $variable_product = false, $gender) {

    $field_id = $variable_product ? $parent_id : $id;

    $age_group = 'adult';
    if (empty($gender)) {
        $age_group = 'adult';
    } elseif (strpos($gender, 'Boys') !== false || strpos($gender, 'Girls') !== false) {
        $age_group = 'kids';
    }

    $availability = '';
    $stock_status = $product->get_stock_status();
    if ($stock_status == 'instock') {
        $availability = 'in_stock';
    } elseif ($stock_status == 'outofstock' || $stock_status == 'onbackorder') {

        $availability = 'out_of_stock';
    }

    $brand = get_field('brand', $field_id);

    $attributes = $product->get_attributes();
    $attribute_row = wc_get_product_attributes_for_feed($product, $attributes);
    // Find the color attribute used for variations
    $color_attributes = ['Frame Color', 'Frame Color Details', 'Product Color'];
    $color = '';
    foreach ($color_attributes as $attr) {
        if (!empty($attribute_row[$attr]) && !empty($attribute_row[$attr]['used_for_variations']) && $attribute_row[$attr]['used_for_variations']) {
            $color = $attribute_row[$attr]['value'];
            break;
        }
    }
    // Fallback if none are used for variations
    if (empty($color)) {
        foreach ($color_attributes as $attr) {
            if (!empty($attribute_row[$attr]['value'])) {
                $color = $attribute_row[$attr]['value'];
                break;
            }
        }
    }

    $condition = 'new';

    $cost_field = $variable_product ? '_vcost' : 'cost';
    $cost_of_goods_sold = get_field($cost_field, $id);
    $cost_of_goods_sold = str_replace('$', '', $cost_of_goods_sold);

    $custom_label_0 = ((float)$product->get_regular_price() <= 50) ? 'p0-50' : '50+';
    $custom_label_1 = ((float)$product->get_regular_price() > 100) ? '100+' : '';

    $custom_label_2 = '';
    $custom_label_2 = get_field("product_use_case",$field_id);

    $margin = (float)$product->get_regular_price() - (float)($cost_of_goods_sold);
    $XX = 40; // Define thresholds as needed
    $YY = 80;
    if ($margin <= $XX) {
        $custom_label_3 = 'low_frame_margin';
    } elseif ($margin > $XX && $margin < $YY) {
        $custom_label_3 = 'medium_frame_margin';
    } else {
        $custom_label_3 = 'high_frame_margin';
    }

    if($cost_of_goods_sold>0){
        $cost_of_goods_sold = $cost_of_goods_sold . ' USD';
    }else{
        $custom_label_3 = '';
    }


    $custom_label_4 = ''; // Can be used for certification or other purposes

    if($variable_product){
        $title = prepare_variation_title($id);
        $title = str_replace('&#8211;', '-', $title);
    }else{
        $title = get_the_title($field_id);
        $title = strip_title($title);
    }

    $description = get_post($field_id)->post_content;
    if (empty($description)) {
        $description = $title;
    }else{
        $description = strip_description($description);
    }
    $description = mb_convert_encoding($description, 'UTF-8', 'auto');


    $gender_value = 'unisex';
    if (!empty($gender)) {
        if (strpos($gender, 'Mens') !== false && strpos($gender, 'Womens') === false && strpos($gender, 'Unisex') === false && strpos($gender, 'Girls') === false && strpos($gender, 'Boys') === false) {
            $gender_value = 'male';
        } elseif (strpos($gender, 'Womens') !== false && strpos($gender, 'Mens') === false && strpos($gender, 'Unisex') === false && strpos($gender, 'Girls') === false && strpos($gender, 'Boys') === false) {
            $gender_value = 'female';
        } elseif (strpos($gender, 'Girls') !== false && strpos($gender, 'Mens') === false && strpos($gender, 'Womens') === false && strpos($gender, 'Unisex') === false && strpos($gender, 'Boys') === false) {
            $gender_value = 'female';
        } elseif (strpos($gender, 'Boys') !== false && strpos($gender, 'Mens') === false && strpos($gender, 'Womens') === false && strpos($gender, 'Unisex') === false && strpos($gender, 'Girls') === false) {
            $gender_value = 'male';
        }
    }

    $is_non_eyeware = false;

    if ( stripos( $product->get_name(), 'Safety' ) !== false ) {
        $is_non_eyeware = true;
    }

    if ( ! $is_non_eyeware ) {
        $category_ids = $product->get_category_ids();
        foreach ( $category_ids as $cat_id ) {
            $cat = get_term( $cat_id, 'product_cat' );
            if ( $cat && stripos( $cat->name, 'Safety' ) !== false ) {
                $is_non_eyeware = true;
                break;
            }
        }
    }

    $google_product_category = 'Health & Beauty > Personal Care > Vision Care > Eyeglasses';

    if($is_non_eyeware){
        $google_product_category = 'Business & Industrial > Work Safety Protective Gear > Protective Eyewear';
    }

    $product_type = get_field('google_feed_product_type', $variable_product ? $parent_id : $id);
    $trimmed = substr($product_type, 0, 749);
    $lastPos = strrpos($trimmed, '>');
    if ($lastPos !== false) {
        $trimmed = substr($trimmed, 0, $lastPos);
    }
    $product_type = rtrim($trimmed);

    $gtin = get_post_meta($id, '_gtin', true);

    if (empty($gtin) && $variable_product) {
        $global_unique_id = get_post_meta($id, '_global_unique_id', true);
        if(!empty($global_unique_id)) {
            $gtin = $global_unique_id;
        }else{
            $yoast_meta = get_post_meta($id, 'wpseo_variation_global_identifiers_values', true);
            $gtin = isset($yoast_meta['gtin12']) ? $yoast_meta['gtin12'] : '';
        }
    } elseif (empty($gtin)) {
        $global_unique_id = get_post_meta($id, '_global_unique_id', true);
        if(!empty($global_unique_id)) {
            $gtin = $global_unique_id;
        }else{
            $gtin = get_field('upc_code', $field_id);
        }
    }
    $gtin = format_gtin($gtin);
    $image_id = $product->get_image_id();
    $image_link = wp_get_attachment_image_src($image_id, 'full')[0];

    $link = $product->get_permalink();

    $mpn = str_replace('Model', '', $product->get_sku());

    $price = number_format((float)$product->get_regular_price(), 2, '.', '') . ' USD';

    $sale_price = '';
    if ($product->is_on_sale()) {
        $sale_price = number_format((float)$product->get_sale_price(), 2, '.', '') . ' USD';
    }

    $size = $product->get_attribute('size');
    if (empty($size)) {
        $permalink = $product->get_permalink();
        $size = ''; // Default
        if (stripos($permalink, 'small') !== false) {
            $size = 'small';
        } elseif (stripos($permalink, 'large') !== false) {
            $size = 'large';
        }
    }
    $product_type = str_ireplace('ansi', 'ANSI', $product_type);
    $title = str_ireplace('ansi', 'ANSI', $title);
    $description = str_ireplace('ansi', 'ANSI', $description);
    return array(
        $id,
        $parent_id,
        $age_group,
        $availability,
        $brand,
        $color,
        $condition,
        $cost_of_goods_sold,
        $custom_label_0,
        $custom_label_1,
        $custom_label_2,
        $custom_label_3,
        $custom_label_4,
        $description,
        $gender_value,
        $google_product_category,
        $gtin,
        $image_link,
        $link,
        $mpn,
        $price,
        $product_type,
        $sale_price,
        $size,
        $title
    );
}

function strip_title($title) {
    //$title = str_replace(['™', ' - #1 Online Safety Eyeglass Store - SafetyGearPro.com', 'Prescription'], '', $title);
    $title = ucwords(strtolower($title));

    return $title;
}

function strip_description($description) {
    $description = strip_tags($description);
    $description = preg_replace('/\[(\[?)(\/?)([a-zA-Z0-9_-]+)([^\]]*)\](?:([^[]*?)\[\/\3\])?/s', '$5', $description);
    //$description = str_replace(['™', ' - #1 Online Safety Eyeglass Store - SafetyGearPro.com'], '', $description);


    return $description;
}

function format_gtin($gtin) {
    if (empty($gtin)) {
        return '';
    }


    if (is_numeric($gtin)) {
        return sprintf('%.0f', $gtin);
    }

    return (string) $gtin;
}
function wc_get_product_attributes_for_feed($product, $attributes) {
    $attribute_row = array();
    foreach ($attributes as $attribute_name => $attribute) {
        $used_for_variations = false;
        if (is_a($attribute, 'WC_Product_Attribute')) {
            $attribute_name_label = wc_attribute_label($attribute->get_name(), $product);
            $used_for_variations = $attribute->get_variation();
            if ($attribute->is_taxonomy()) {
                $terms = $attribute->get_terms();
                $values = array();
                foreach ($terms as $term) {
                    $values[] = $term->name;
                }
                $attribute_value = implode(" | ", $values);
            } else {
                $attribute_value = implode(" | ", $attribute->get_options());
            }
            $attribute_row[$attribute_name_label] = [
                'value' => $attribute_value,
                'used_for_variations' => $used_for_variations
            ];
        } else {
            $attribute_name_label = wc_attribute_label($attribute_name, $product);
            if (0 === strpos($attribute_name, 'pa_')) {
                $option_term = get_term_by('slug', $attribute, $attribute_name);
                $attribute_value = $option_term && !is_wp_error($option_term) ? str_replace(' | ', '\\,', $option_term->name) : $attribute;
            } else {
                $attribute_value = $attribute;
            }
            $attribute_row[$attribute_name_label] = [
                'value' => $attribute_value,
                'used_for_variations' => $used_for_variations
            ];
        }
    }
    return $attribute_row;
}

if (isset($_GET['action']) && $_GET['action'] == 'create_product_csv_feed') {
    add_action('admin_init', 'create_product_csv_feed_func');
}

