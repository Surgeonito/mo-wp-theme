<?php
/**
 * The javascript-based template for displayed javascript generated html code
 *
 * This template can be overridden by copying it to yourtheme/tm-extra-product-options/tc-js-templates.php
 *
 * NOTE that we may need to update template files and you
 * (the plugin or theme developer) will need to copy the new files
 * to your theme or plugin to maintain compatibility.
 *
 * @see     https://codex.wordpress.org/Javascript_Reference/wp.template
 * @author  ThemeComplete
 * @package Extra Product Options/Templates
 * @version 7.4
 */

defined( 'ABSPATH' ) || exit;
if ( ! isset( $suffix ) ) {
    $suffix = '';
}
if ( ! isset( $main_suffix ) ) {
    $main_suffix = '';
}
if ( ! isset( $formatted_price ) ) {
    $formatted_price = '';
}
if ( ! isset( $formatted_price_m ) ) {
    $formatted_price_m = '';
}
if ( ! isset( $formatted_sale_price ) ) {
    $formatted_sale_price = '';
}
if ( ! isset( $formatted_sale_price_m10 ) ) {
    $formatted_sale_price_m10 = '';
}
if ( ! isset( $formatted_sale_price_m01 ) ) {
    $formatted_sale_price_m01 = '';
}
if ( ! isset( $formatted_sale_price_m11 ) ) {
    $formatted_sale_price_m11 = '';
}
?>
<script class="tm-hidden" type="text/template" id="tmpl-tc-cart-options-popup">
    <div class='header'>
        <h3>{{{ data.title }}}</h3>
    </div>
    <div id='{{{ data.id }}}' class='float-editbox'>{{{ data.html }}}</div>
    <div class='footer'>
        <div class='inner'>
            <span class='tm-button button button-secondary button-large floatbox-cancel'>{{{ data.close }}}</span>
        </div>
    </div>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-lightbox">
    <div class="tc-lightbox-wrap">
        <span class="tc-lightbox-button tcfa tcfa-search tc-transition tcinit"></span>
    </div>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-lightbox-zoom">
    <span class="tc-lightbox-button-close tcfa tcfa-times"></span>
    {{{ data.img }}}
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-final-totals">
    <dl class="tm-extra-product-options-totals tm-custom-price-totals">
        <# if (data.show_unit_price==true){ #><?php do_action( 'wc_epo_template_before_unit_price' ); ?>
        <dt class="tm-unit-price">{{{ data.unit_price }}}</dt>
        <dd class="tm-unit-price">
            {{{ data.totals_box_before_unit_price }}}<span class="price amount options">{{{ data.formatted_unit_price }}}</span>{{{ data.totals_box_after_unit_price }}}
        </dd><?php do_action( 'wc_epo_template_after_unit_price' ); ?>
        <# } #>
        <# if (data.show_options_vat==true){ #><?php do_action( 'wc_epo_template_before_vat_options_total' ); ?>
        <dt class="tm-vat-options-totals">{{{ data.options_vat_total }}}</dt>
        <dd class="tm-vat-options-totals">
            {{{ data.totals_box_before_vat_options_totals_price }}}<span class="price amount options">{{{ data.formatted_vat_options_total }}}</span>{{{ data.totals_box_after_vat_options_totals_price }}}
        </dd><?php do_action( 'wc_epo_template_after_vat_options_total' ); ?>
        <# } #>
        <# if (data.show_options_total==true){ #><?php do_action( 'wc_epo_template_before_option_total' ); ?>
        <dt class="tm-options-totals">{{{ data.options_total }}}</dt>
        <dd class="tm-options-totals">
            {{{ data.totals_box_before_options_totals_price }}}<span class="price amount options">{{{ data.formatted_options_total }}}</span>{{{ data.totals_box_after_options_totals_price }}}
        </dd><?php do_action( 'wc_epo_template_after_option_total' ); ?>
        <# } #>
        <# if (data.show_fees_total==true){ #><?php do_action( 'wc_epo_template_before_fee_total' ); ?>
        <dt class="tm-fee-totals">{{{ data.fees_total }}}</dt>
        <dd class="tm-fee-totals">
            {{{ data.totals_box_before_fee_totals_price }}}<span class="price amount fees">{{{ data.formatted_fees_total }}}</span>{{{ data.totals_box_after_fee_totals_price }}}
        </dd><?php do_action( 'wc_epo_template_after_fee_total' ); ?>
        <# } #>
        <# if (data.show_extra_fee==true){ #><?php do_action( 'wc_epo_template_before_extra_fee' ); ?>
        <dt class="tm-extra-fee">{{{ data.extra_fee }}}</dt>
        <dd class="tm-extra-fee">
            {{{ data.totals_box_before_extra_fee_price }}}<span class="price amount options extra-fee">{{{ data.formatted_extra_fee }}}</span>{{{ data.totals_box_after_extra_fee_price }}}
        </dd><?php do_action( 'wc_epo_template_after_extra_fee' ); ?>
        <# } #>
        <# if (data.show_final_total==true){ #><?php do_action( 'wc_epo_template_before_final_total' ); ?>
        <dt class="tm-final-totals">{{{ data.final_total }}}</dt>
        <dd class="tm-final-totals">
            {{{ data.totals_box_before_final_totals_price }}}<span class="price amount final">{{{ data.formatted_final_total }}}</span>{{{ data.totals_box_after_final_totals_price }}}
        </dd><?php do_action( 'wc_epo_template_after_final_total' ); ?>
        <# } #>
        <?php do_action( 'wc_epo_after_js_final_totals' ); ?>
    </dl>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-plain-price">
    {{{ data.price }}}
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-suffix">
    <?php echo esc_html( $suffix ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-main-suffix">
    <?php echo esc_html( $main_suffix ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-price">
    <?php echo esc_html( $formatted_price ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-price-m">
    <?php echo esc_html( $formatted_price_m ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-sale-price">
    <?php echo esc_html( $formatted_sale_price ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-sale-price-m10">
    <?php echo esc_html( $formatted_sale_price_m10 ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-sale-price-m01">
    <?php echo esc_html( $formatted_sale_price_m01 ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-sale-price-m11">
    <?php echo esc_html( $formatted_sale_price_m11 ); ?>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-section-pop-link">
    <div id="tm-section-pop-up" class="floatbox fl-overlay tm-section-pop-up single">
        <div class="tm-extra-product-options flasho tc-wrapper tm-animated appear">
            <div class='header'><h3>{{{ data.title }}}</h3></div>
            <div class="float-editbox" id="tc-floatbox-content"></div>
            <div class='footer'>
                <div class='inner'>
                    <span class='tm-button button button-secondary button-large floatbox-cancel'>{{{ data.close }}}</span>
                </div>
            </div>
        </div>
    </div>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-floating-box-nks"><# if (data.values.length) {#>
    {{{ data.html_before }}}
    <div class="tc-row tm-fb-labels">
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-title">{{{ data.option_label }}}</span>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-value">{{{ data.option_value }}}</span>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-quantity">{{{ data.option_qty }}}</span>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-price">{{{ data.option_price }}}</span>
    </div>
    <# for (var i = 0; i < data.values.length; i++) { #>
    <# if (data.values[i].label_show=='' || data.values[i].value_show=='') {#>
    <div class="tc-row tm-fb-data">
        <# if (data.values[i].label_show=='') {#>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-title">{{{ data.values[i].title }}}</span>
        <# } #>
        <# if (data.values[i].value_show=='') {#>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-value">{{{ data.values[i].value }}}</span>
        <# } #>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-quantity">{{{ data.values[i].quantity }}}</span>
        <span class="tc-cell tcwidth tcwidth-25 tm-fb-price">{{{ data.values[i].price }}}</span>
    </div>
    <# } #>
    <# } #>
    {{{ data.html_after }}}
    <# }#>
    {{{ data.totals }}}</script>
<script type="text/template" id="tmpl-tc-floating-box"><# if (data.values.length) {#>
    {{{ data.html_before }}}
    <dl class="tm-fb">
        <!-- START Mansoor code -->
        <#
        var prescription_array = [];
        var show_rx_table = false;
        var Spherical_od = '';
        var Spherical_os = '';
        var cylindrical_od = '';
        var cylindrical_os = '';
        var axis_od = '';
        var axis_os = '';
        var add_od = '';
        var add_os = '';
        var pd1 = '';
        var pd2 = '';
        #>
        <span class="view_lens_selection_detail">View details</span>
        <div class="tm-mobile-collapse">
            <# for (var i = 0; i < data.values.length; i++) { #>
            <# if (data.values[i].value=="I’ll enter it now" || data.values[i].title=='SPHERE (OD)' || data.values[i].title=='CYLINDER (OD)' || data.values[i].title=='AXIS (OD)' || data.values[i].title=='SPHERE (OS)' || data.values[i].title=='CYLINDER (OS)' || data.values[i].title=='AXIS (OS)' || data.values[i].title=='ADD (OD)' || data.values[i].title=='ADD (OS)' || data.values[i].title=='Select PD:' || data.values[i].title=='Left PD:' || data.values[i].title=='Right PD:' || data.values[i].value=='Two PD Numbers' || data.values[i].value=='One PD Number' || data.values[i].value=='None / Empty') {#>
            <!-- <# prescription_array.push( '<span>'+data.values[i].title+':</span> '+data.values[i].value); #> -->
            <#
            show_rx_table=true;
            if (data.values[i].title=='SPHERE (OD)')
            Spherical_od=data.values[i].value;
            if (data.values[i].title=='SPHERE (OS)')
            Spherical_os=data.values[i].value;
            if (data.values[i].title=='CYLINDER (OD)')
            cylindrical_od=data.values[i].value;
            if (data.values[i].title=='CYLINDER (OS)')
            cylindrical_os=data.values[i].value;
            if (data.values[i].title=='AXIS (OD)')
            axis_od=data.values[i].value;
            if (data.values[i].title=='AXIS (OS)')
            axis_os=data.values[i].value;
            if (data.values[i].title=='ADD (OD)')
            add_od=data.values[i].value;
            if (data.values[i].title=='ADD (OS)')
            add_os=data.values[i].value;
            if (data.values[i].title=='Select PD:')
            pd1=data.values[i].value;
            if (data.values[i].title=='Left PD:')
            pd1='OS '+data.values[i].value;
            if (data.values[i].title=='Right PD:')
            pd2='OD '+data.values[i].value;
            #>

            <# }else{ #>

            <dt class="tm-fb-title"><# if (data.values[i].label_show=='') {#>{{{ data.values[i].title }}}<# } #></dt>
            <dd class="tm-fb-value"><# if (data.values[i].value_show=='') {#>{{{ data.values[i].value }}}<# } #></dd>

            <# } #>
            <# } #>
        </div>

        <div class="prescription_summary tm-fb-wrap" id="GTM_Summary">

            <# if (show_rx_table==true) {#>
            <table class="rxtable" border="1" cellspacing="0" cellpadding="8">
                <tr style="background-color:#E6F0F2;">
                    <th style="text-align:center;"><span style="font-size:24px;">R</span>x</th>
                    <th><span class="hide_on_mobile">SPHERE</span><span class="show_on_mobile">SPH</span></th>
                    <th><span class="hide_on_mobile">CYLINDER</span><span class="show_on_mobile">CYL</span></th>
                    <th>AXIS</th>
                    <th class="hide_on_mobile">PRISM</th>
                    <th>ADD</th>
                </tr>
                <tr>
                    <th  style="background-color:#E6F0F2;">RIGHT(OD)</th>
                    <td>{{{Spherical_od}}}</td>
                    <td>{{{cylindrical_od}}}</td>
                    <td>{{{axis_od}}}</td>
                    <td class="hide_on_mobile"></td>
                    <td>{{{add_od}}}</td>
                </tr>
                <tr>
                    <th  style="background-color:#E6F0F2;">LEFT(OS)</th>
                    <td>{{{Spherical_os}}}</td>
                    <td>{{{cylindrical_os}}}</td>
                    <td>{{{axis_os}}}</td>
                    <td class="hide_on_mobile"></td>
                    <td>{{{add_os}}}</td>
                </tr>
                <tr>
                    <td style="font-weight:bold; background-color:#E6F0F2;">PD</td>
                    <td colspan="5">{{{pd2}}} / {{{pd1}}} </td>
                    <td colspan="4">{{{pd2}}} / {{{pd1}}} </td>
                </tr>
            </table>
            <# } #>
        </div>
        <!-- END Mansoor code -->
    </dl>
    {{{ data.html_after }}}
    {{{ data.totals }}}
    <# }#></script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-chars-remanining">
    <span class="tc-chars">
		<span class="tc-chars-remanining">{{{ data.maxlength }}}</span>
		<span class="tc-remaining"> {{{ data.characters_remaining }}}</span>
	</span>
</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-formatted-price">{{{ data.before_price_text }}}<# if (data.customer_price_format_wrap_start) {#>
    {{{ data.customer_price_format_wrap_start }}}
    <# } #><?php echo esc_html( $formatted_price ); ?><# if (data.customer_price_format_wrap_end) {#>
    {{{ data.customer_price_format_wrap_end }}}
    <# } #>{{{ data.after_price_text }}}</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-formatted-sale-price">{{{ data.before_price_text }}}<# if (data.customer_price_format_wrap_start) {#>
    {{{ data.customer_price_format_wrap_start }}}
    <# } #><?php echo esc_html( $formatted_sale_price ); ?><# if (data.customer_price_format_wrap_end) {#>
    {{{ data.customer_price_format_wrap_end }}}
    <# } #>{{{ data.after_price_text }}}</script>
<script class="tm-hidden" type="text/template" id="tmpl-tc-upload-messages">
    <div class="header">
        <h3>{{{ data.title }}}</h3>
    </div>
    <div class="float-editbox" id="tc-floatbox-content">
        <div class="tc-upload-messages">
            <div class="tc-upload-message">{{{ data.message }}}</div>
            <# for (var id in data.files) {
            if (data.files.hasOwnProperty(id)) {#>
            <# for (var i in id) {
            if (data.files[id].hasOwnProperty(i)) {#>
            <div class="tc-upload-files">{{{ data.files[id][i] }}}</div>
            <# }
            }#>
            <# }
            }#>
        </div>
    </div>
    <div class="footer">
        <div class="inner">&nbsp;</div>
    </div>
</script>
