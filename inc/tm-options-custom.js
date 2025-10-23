jQuery( document ).ready(function($) {
    if($('select[name="attribute_pa_prescription"], select[name="attribute_pa_prescription-option"]').length > 0 ) {
        $('.prescription_radio_button-ul').css({"height": "0", "overflow": "hidden"});
        $('select[name="attribute_pa_prescription"], select[name="attribute_pa_prescription-option"]').change(function(){
            var selectedValue = $(this).children("option:selected").val();
            //console.log(selectedValue);
            if(selectedValue == 'yes' || selectedValue == 'prescription-sunglasses' || selectedValue == 'prescription-safety-glasses' || selectedValue == 'prescription-goggles' || selectedValue == 'prescription-glasses' || selectedValue == 'prescription-safety-glasses'){
                $('input#tmcp_choice_0_0_1').trigger('click');
            }else{
                $('input#tmcp_choice_0_1_2').trigger('click');
            }
        });
    }

    function cart_item_add_view_detail(){
        $('.cart_item').each(function() {
            var cart_edit_options = $(this).find('.tm-cart-edit-options');
            var epo_metadata = $(this).find('.tc-epo-metadata');
            if(cart_edit_options.length && epo_metadata.length){
                cart_edit_options.before( "<div class='tm-cart-options-button'>View Details</div>" );
            }
        });
        $('.tm-cart-options-button').on( deviceEventType, function() {
            $(this).toggleClass('active');
            $(this).closest('.cart_item').find('.tc-epo-metadata').slideToggle();
        });
    }
    cart_item_add_view_detail();
    // updated_wc_div Trigger was defined in WooCommerce -> cart.js files line 117
    $(document.body).on('updated_wc_div', function(){
        cart_item_add_view_detail();
    });

    /*START OWL wizard code TM Options*/
    var owl = jQuery('.tm-owl-slider');
    /*owl.on('drag.owl.carousel', function(e){
        e.stopPropagation();
        console.log("stop stopPropagation");
    });*/

    owl.on('translated.owl.carousel', function(e){
        steps_active(e.item.index);
        update_summary();
        refresh_owl();
    });
    owl.on('refreshed.owl.carousel', function(e){

        steps_active(e.item.index);

        var field = jQuery('.tm-epo-field'),
            owl_stage = field.closest( ".owl-stage" ),
            stage_items = owl_stage.find(".owl-item");
        steps_checkbox(stage_items);

    });

    jQuery(".owl-item").on("touchstart mousedown", function(e) {
        e.stopPropagation();
    });

    jQuery(".tm-epo-element-label:not(.small_label-div .tm-epo-element-label)").wrap( "<span class='label_outer_span'></span>");

    var remove_button_trigger = false;
    var slide_to_next = true;
    var bottom_position_tm_cell = 0;
    var skip_step_4 = false;

    jQuery(document).on('click','.tm-epo-field',function(){

        var field = jQuery( this ),
            owl_stage = field.closest( ".owl-stage" ),
            tm_cell = field.closest( ".tm-cell" ),
            stage_items = owl_stage.find(".owl-item"),
            variations_form = field.closest( '.variations_form' ),
            cart_form = field.closest( 'form.cart' ),
            single_add_to_cart_button = cart_form.find( '.single_add_to_cart_button' ),
            tm_slide = field.closest( ".tm-slide" );

        steps_checkbox(stage_items);

        //console.log("field= "+JSON.stringify(field));

        if ( field.val() == "Prescription Lens_0" ) {
            add_customze_lens_button();
            //tm_box_fixed();
        }
        if ( field.val() == "Non-Prescription Lens_1" || field.val() == "Non-Prescription Safety Lens_1" || field.val() == 'Frames Only_2') {
            single_add_to_cart_button.show();
            jQuery('.single_customize_lens_button').remove();
        }
        if ( field.is( '.use_images:radio' ) ) {
            //checking for subfield
            if(tm_slide.children(".tm-cell").length > 1){
                set_scroll_position_tmcell(tm_cell);
                remove_button_trigger = true;
                slide_to_next=true;
            }else{
                owl.trigger('next.owl.carousel', [800]);
            }
        }
        if ( field.is( '.use_images:checkbox, .tmcp-checkbox' ) ) {
            set_scroll_position_tmcell(tm_cell);
            remove_button_trigger = true;
            slide_to_next=true;
        }
        if ( field.is( 'select' ) ) {
            set_scroll_position_tmcell(tm_cell);
            remove_button_trigger = true;
            slide_to_next=false;
        }
        refresh_owl();
    });


    //jQuery(window).on( "cpflogicdone",function(){
    jQuery(window).on( "change.cpflogic",function(){
        tm_slide = jQuery('.owl-item.active .tm-slide');
        if(remove_button_trigger == true)
            remove_next_button(tm_slide);

        var show_next_button = true;

        tm_cell = tm_slide.children(".tm-cell:not('.tc-hidden, .tm-extra-product-options-upload')");
        tm_cell.find( ".tmcp-ul-wrap" ).each( function ( loop_index, tmcpulwrap ) {
            tmcpulwrap = jQuery( tmcpulwrap );
            var has_rules = tmcpulwrap.data( 'tm-validation' );

            if ( has_rules && has_rules[ "required" ] == true) {
                field = tmcpulwrap.find( '.tm-epo-field' );

                if(field.is( 'select' )){
                    selected = field.find(":selected").val();
                    if(selected == '')
                        show_next_button=false;
                }else{ //console.log('image_radio '+field.is( '.use_images:radio' ));

                    length = tmcpulwrap.find( '.tm-epo-field' ).filter( ':checkbox:checked, :radio:checked' ).not( '.tm-epo-variation-element' ).length;

                    val = tmcpulwrap.find( '.tm-epo-field' ).filter( ':checkbox:checked, :radio:checked' ).not( '.tm-epo-variation-element' ).val();

                    if(jQuery( ".owl-steps" ).find("[data-step='1']").hasClass( "active" )){
                        if(val !== undefined && val == 'Non-Prescription_3'){
                            skip_step_4=true;
                        }
                        else{
                            skip_step_4=false;
                        }
                    }

                    //(jQuery('#videoUploadFile').get(0).files.length === 0)
                    if(length == 0){
                        show_next_button=false;
                    }

                }
            }else if(has_rules){
                field = tmcpulwrap.find( '.tm-epo-field' );
                //console.log(field.val());
                //if(field.is( '.tmcp-checkbox, .tmcp-radio' )){
                if(field.is( '.tmcp-checkbox' ) && field.val()=='Verify and Confirm Prescription_0'){
                    //console.log('Has rule= '+JSON.stringify(field));
                    if (! field.is( ':checked' ) ) {
                        show_next_button=false;
                        add_disabled_next_button(tm_slide);
                    }else{
                        jQuery('.owl-steps-next').removeClass('disabled_next');
                        remove_disabled_next_button(tm_slide);
                    }
                }
            }
        });
        if(show_next_button){
            add_next_button(tm_slide);
        }
        scroll_to_next_tmcell();

    });

    jQuery(document).on('click','.single_customize_lens_button',function(){

        var variations_form = jQuery( this ).closest( '.variations_form' );
        if(variation_field_validation(variations_form) == true){
            tm_box_fixed();
        }else{
            //alert('Please select product options before customizing lens.');
            return false;
        }
        //tm_box_fixed();
    });

    function add_customze_lens_button(){
        //single_add_to_cart_button = jQuery( '.variations_form .single_add_to_cart_button' );
        single_add_to_cart_button = jQuery( 'form.cart .single_add_to_cart_button' );

        if(!jQuery('.single_customize_lens_button').length && jQuery('.tc-extra-product-options').length){
            single_add_to_cart_button.hide();
            single_add_to_cart_button.after('<a class="single_add_to_cart_button button single_customize_lens_button">Customize lens</a>');
        }
    }

    add_customze_lens_button();

    function add_disabled_next_button(next_btn_parent){
        if(next_btn_parent.children(".disabled_next").length == 0){
            next_btn_parent.append('<a class="disabled_next button">Next Step</a>');
        }
        refresh_owl();
    }
    function remove_disabled_next_button(next_btn_parent){
        if(next_btn_parent.children(".disabled_next").length != 0){
            next_btn_parent.children(".disabled_next").remove();
        }
        refresh_owl();
    }

    function add_next_button(next_btn_parent){
        remove_disabled_next_button(next_btn_parent);
        if(next_btn_parent.children(".owl-steps-next").length == 0){
            next_btn_parent.append('<a class="owl-steps-next button">Next Step</a>');
        }
        refresh_owl();
    }
    function remove_next_button(next_btn_parent){
        if(next_btn_parent.children(".owl-steps-next").length != 0){
            next_btn_parent.children(".owl-steps-next").remove();
        }
        refresh_owl();
    }
    function set_scroll_position_tmcell(tm_cell){
        bottom_position_tm_cell = (tm_cell.position().top)+(tm_cell.outerHeight(true)+50);
    }
    function scroll_to_next_tmcell(){
        if(bottom_position_tm_cell !== undefined && bottom_position_tm_cell != 0 && slide_to_next == true){
            jQuery(".tm-box").animate({ scrollTop: bottom_position_tm_cell }, 700);
        }
    }

    jQuery(document).on('click','.owl-step.checked',function(){
        var step = jQuery(this).data( "step" );
        step = step - 1;
        owl.trigger('to.owl.carousel', step);
    });

    jQuery(document).on('click','.customize-done, .owl-steps-close',function(){
        var top = jQuery('.summary-container').position().top+200;
        jQuery(window).scrollTop( top );
        tm_box_fixed(false);
        return false;
    });

    function tm_box_fixed(enabled){

        var field_tm_box = jQuery('.tm-box-fullscreen .tm-box');
        if(enabled === undefined || enabled == true){
            field_tm_box.addClass("tm-box-fixed");
        }else{
            field_tm_box.removeClass('tm-box-fixed');
        }
        refresh_owl();
    }

    function refresh_owl(){
        owl.trigger('refresh.owl.carousel');
    }

    jQuery(document).on('click','.owl-steps-prev',function(){
        owl.trigger('prev.owl.carousel', [800]);
        return false;
    });
    jQuery(document).on('click','.owl-steps-next, .owl-steps-next-mobile',function(){
        if(skip_step_4 == true && jQuery( ".owl-steps" ).find("[data-step='3']").hasClass( "active" )){
            //owl.trigger('next.owl.carousel', [400]);
            //owl.trigger('next.owl.carousel', [400]);
            owl.trigger('to.owl.carousel', 4);
        }else{
            owl.trigger('next.owl.carousel', [800]);
        }
        jQuery(".tm-box-fixed").animate({ scrollTop: 0 }, 700);
        return false;
    });

    jQuery(document).on('click','.view_lens_selection_detail',function(){
        jQuery(".tm-mobile-collapse").toggle();
        refresh_owl();
    });

    // this code will update summary after slide move is done
    function update_summary(){

        var summary = "";
        summary = jQuery('.tm-floating-box').html();
        summary = summary.replace("Options amount", "Lens price:");
        summary = summary.replace("Final total", "Total:");
        product_image_src = jQuery('.woocommerce-product-gallery__wrapper div:first-child a').children("img").attr('src');
        product_title = jQuery('.product_title').html();
        //product_swatch_title = jQuery('label.selectedswatch').attr('title');
        //product_frame_price = jQuery('.summary-container .price .woocommerce-Price-amount.amount').html();

        final_price = jQuery('.tm-floating-box dd.tm-final-totals .price.amount.final').html();
        option_price = jQuery('.tm-floating-box dd.tm-options-totals .price.amount.options').html();

        final_price = parseFloat(final_price.replace(/[$]/g, ""));
        option_price = parseFloat(option_price.replace(/[$]/g, ""));

        product_frame_price = final_price - option_price;

        jQuery('.tm_order_summary-div').html("<span class='label_outer_span summary_label'><h3 class='tm-epo-element-label tm-section-label'>Selected options</h3></span><div class='summary_product_image'><div><b>"+product_title+"</b></div><img alt='' src='"+product_image_src+"'></div>"+summary+"<a class='customize-done button'>Customize done</a>");
        if(!jQuery('.tm-frame-price').length)
            jQuery('dd.tm-options-totals').after('<dt class="tm-frame-price">Frame price</dt><dd class="tm-frame-price"><span class="price amount options">$'+product_frame_price.toFixed(2)+'</span></dd>');

    }


    function steps_active(current_index){
        jQuery( ".owl-step" ).removeClass("active");
        var step = 1;
        step = step+current_index;
        jQuery( ".owl-steps" ).find("[data-step='" + step + "']").addClass("active");
    }

    function steps_checkbox(stage_items){
        if(stage_items !== undefined){
            jQuery( ".owl-step" ).removeClass("checked");
            stage_items.each(function( i ) {
                step = i + 1;
                jQuery( ".owl-steps" ).find("[data-step='" + step + "']").addClass("checked");

                if(jQuery(this).hasClass( "active" )){
                    return false;
                }

            });
        }
    }
    function variation_field_validation(variations_form){
        //variations_form = $( this ).closest( '.variations_form' );
        var var_id = variations_form.find( 'input[name=variation_id]' ).val();
        var wc_variation_selection_needed_class = variations_form.find( '.single_add_to_cart_button' ).hasClass('wc-variation-selection-needed');
        if(wc_variation_selection_needed_class == true && var_id == 0){
            return false;
        }else{
            return true;
        }
    }
    /*END OWL wizard code TM Options*/

});

jQuery(window).on('load', function() {

});