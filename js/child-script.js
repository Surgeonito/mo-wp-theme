jQuery( document ).ready(function($) {

	/* Start ajax_unlimited */
	/* Find following code and comment
		 $( window ).on( 'scroll touchstart', function (){
			 $(this).trigger('yith_infs_start');
		 });
	in following files
		 yith-infinite-scrolling/assets/js/yith.infinitescroll.min.js
		 yith-infinite-scrolling/assets/js/yith.infinitescroll.js */

	var isMobile = false;
	//initiate as false
	// device detection
	if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent)
		|| /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) {
		isMobile = true;
	}

	function ajax_unlimited_scroll_more_button() {

		if(isMobile == false){
			var ajax_no_of_automatic_pages = 4;}
		else{
			var ajax_no_of_automatic_pages = 2;}

		var trigger_enabled = true,
			initial_product_shown = jQuery('li.product').length,
			product_for_load_button = initial_product_shown*ajax_no_of_automatic_pages;

		jQuery( window ).on( 'scroll touchstart', function (){
			current_product_shown = jQuery('li.product').length;

			//Infinite scroll and berocket plugins are conflicting for product load. I checked if berocket is checked then don't load infinite scroll.
			if(jQuery('label.berocket_checked').length){
				berocket_product_filter = true;
				product_for_load_button = 15;
			}else{
				berocket_product_filter = false;
			}

			if(trigger_enabled == true && berocket_product_filter == false){
				jQuery( window ).trigger('yith_infs_start');
			}
			if(current_product_shown%product_for_load_button == 0 && trigger_enabled == true){
				trigger_enabled = false;
				jQuery('ul.products').after("<a class='load-ajax-button' style='display:block; padding:10px 20px; background-color:#237EA8; width: 200px; color: #fff; text-align: center; margin: 10px auto; border-width: 0; border-color: #ffffff; cursor: pointer;'>LOAD MORE</a>");
			}
		});

		jQuery( document ).on( 'click','.load-ajax-button', function (){
			//trigger_enabled = true;
			jQuery( window ).trigger('yith_infs_start');
			//jQuery( this ).remove();
		});
		jQuery( document ).on( 'yith-infs-scroll-finished', function (){
			jQuery( '.load-ajax-button' ).remove();
		});
	}
	//ajax_unlimited_scroll_more_button();
	/*End ajax_unlimited*/



    //if its a mobile device use 'touchstart'
	if( /iPhone|iPad|iPod/i.test(navigator.userAgent) ) {
	    deviceEventType = 'touchend'
	} else {
	//If its not a mobile device use 'click'
	    deviceEventType = 'click'
	}

    /*Footer menu*/
	/*
    $(".mobile_collapsible_menu .widget_nav_menu .heading").on(deviceEventType, function(e) {
        $(this).closest(".widget_nav_menu").toggleClass("widget_nav_menu-minus");
    });
	*/
	$(".footer_nav_title").on(deviceEventType, function(e) {
		$(this).toggleClass("minus");
        $(this).closest('.fusion-column-wrapper').find(".widget_nav_menu").toggleClass("widget_nav_menu-minus");
    });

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


	function mo_hide_form_labels(){
		/**
		 * Hide label
		 *
		 * On click/focus a input field hide the label
		 * On unfocus show the label if the field is empty
		 */
		$('.woocommerce form input, .woocommerce-form-login input, .woocommerce-form-register input, .woocommerce-ResetPassword input').each(function(){
			var $this = $(this);
			var $label = $("label[for="+$(this).attr('id')+"]");

			if($this.val() !== ""){
				$label.addClass('hidden');
			}
			// hide label on click and focus
			$label.bind('click', function(){
				$label.addClass('hidden');
				$this.focus();
			});
			$this.focus(function(){
				$label.addClass('hidden');
			});
			$this.blur(function(){
				if($this.val() === ""){
					$label.removeClass('hidden');
				}
			});
		});
	};

	/**
	* Hide/show label
	*/
	mo_hide_form_labels();


    /*START Mobile menu*/
    mobileMenuHeader = 'mobile-menu-header';
    $('body').prepend( '<div class="layer-overlay"></div>' );
	$('nav.fusion-mobile-nav-holder').prepend('<div class="'+mobileMenuHeader+'"><div class="mobile-menu-back"><i class="fa fa-arrow-left"></i></div><div class="mobile-menu-close"><i class="fa fa-close"></i></div></div>' );

    // Mobile menu trigger/close
    $(document).on(deviceEventType,'.fusion-header .fusion-icon-bars, .mobile-menu-close .fa-close',function(e){
		$('.fusion-icon-shopping-cart').css('pointer-events','none');
		setTimeout(
            function() {
                $('.fusion-icon-shopping-cart').css('pointer-events','');
            },
            1000);
        $('html').toggleClass('mobile-menu-active');
        CopyLogo();
        removeSubmenuClasses();
    });
    function CopyLogo() {
        if (! $('.'+mobileMenuHeader+' .fusion-logo').length){
            //console.log("Adding");
            logoHtml=$('.fusion-row .fusion-logo').clone();
            logoHtml.find('a.fusion-logo-link').contents().unwrap();
            $('.'+mobileMenuHeader).prepend(logoHtml);
        }
    }

    function removeClassesFromHtml() {
		$('html').removeClass('mobile-menu-active');
	}
    $(document).on(deviceEventType,'.layer-overlay',function(e){
		removeClassesFromHtml();
        removeSubmenuClasses();
	});
    $(window).on('resize', function(){
	      var win = $(this); //this = window
	      if (win.width() >= 1051) {
	      	removeClassesFromHtml();
            removeSubmenuClasses();
	      }
	});

	// https://stackoverflow.com/questions/12690620/checking-if-touchend-comes-after-a-drag
	var dragging = false;
	$("body").on("touchmove", function(){
	      dragging = true;
	});
	$("body").on("touchstart", function(){
	    dragging = false;
	});

    //Submenu
    $('button.fusion-open-submenu').on( deviceEventType, function() {
		if (dragging)
          return;
        $(this).closest("ul.fusion-mobile-menu").toggleClass("fusion-submenu-opened");
        $('.fusion-mobile-menu-search').addClass("fusion-mobile-menu-search-hidden");
        $('.fa-arrow-left').css("display","inline-flex");
    });
    $('.mobile-menu-back .fa-arrow-left').on( deviceEventType, function() {
        removeSubmenuClasses();
    });
    function removeSubmenuClasses() {
        $('.fa-arrow-left').css("display","none");
        $('.fusion-mobile-menu-search').removeClass("fusion-mobile-menu-search-hidden");
        $(".fusion-mobile-menu.fusion-submenu-opened").removeClass("fusion-submenu-opened");
        $(".sub-menu.fusion-sub-menu-open button.fusion-open-submenu").attr("aria-expanded","false");
        $(".sub-menu.fusion-sub-menu-open").removeClass("fusion-sub-menu-open").css( "display","none" );
    }
    /*END Mobile menu*/

	jQuery(document).on('click','.mobile_goto_summary_button',function(){
		$([document.documentElement, document.body]).animate({
	        scrollTop: $("#order_review_heading").offset().top
	    }, 1000);
		$('#order_review_heading').toggleClass('order_review_opened');
		$('#order_review').slideToggle();
	});
	jQuery(document).on('click','#order_review_heading',function(){
		$(this).toggleClass('order_review_opened');
		$('#order_review').slideToggle();
	});

    /*START Mobile Sticky menu*/
		$(window).on('load', function(){
    //$(window).load(function(event) {
        sticky_header();
    });
    $(window).scroll(function(event) {
        sticky_header();
    });

    function sticky_header() {
        scroll = $(window).scrollTop();
        if(scroll>5){
            $('.fusion-header-sticky-height').addClass("sticky-header_bg");
        }else{
            $('.fusion-header-sticky-height').removeClass("sticky-header_bg");
        }
    }
    /*END Mobile Sticky menu*/

    // Add review
    $('.comment-reply-title.title-heading-left').on( deviceEventType, function() {
        $('form.comment-form').show( "fast" );
    });

	$('.cart-collaterals .shipping-coupon .coupon>h2').on( deviceEventType, function() {
        $('.cart-collaterals .avada-coupon-fields').css( "display","flex" );
    });

	$('.tm-cart-edit-options').on( deviceEventType, function() {
        $('.cart-collaterals .avada-coupon-fields').css( "display","flex" );
    });


	$('.order_item').each(function() {
		var wc_item_meta = $(this).find('.wc-item-meta');
		if(wc_item_meta.length){
			wc_item_meta.before( "<div class='wc-item-meta-button'>View Details</div>" );
		}
	});
	$('.wc-item-meta-button').on( deviceEventType, function() {
		$(this).toggleClass('active');
        $(this).closest('.order_item').find('.wc-item-meta').slideToggle();
    });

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

	$('.woocommerce-checkout .fusion-mobile-menu-icons').append('<a class="back_payment_menu_button back_to_shipping"></a><a class="back_payment_menu_button back_to_payment"></a>');

	/*START Checout page*/
	/*
	$('.next_payment').on( 'click', function(e) {
		$('.back_to_shipping').show();
		validate_shipping_fields(e);
		$('.woocommerce-form-login').hide();
		e.preventDefault();
	});
	$('.next_placeorder').on( 'click', function(e) {
		$('.back_to_payment').show();
		$('.woocommerce_checkout_shipping_wrapper').hide();
		$('.woocommerce_checkout_billing_wrapper').fadeOut(function() {
			$('.woocommerce_checkout_place_wrapper').fadeIn();
		});
		$("html, body").animate({ scrollTop: 0 }, "slow");
		$('.step_payment').removeClass("active").addClass("done");
		$('.step_review').addClass("active");
		copy_shipping_fields_in_billing_fields();
		shipping_fields_in_reivew_order();
		payment_card_in_reivew_order();
		e.preventDefault();
	});

	$('.back_to_shipping').on( 'click', function(e) {
		$('.woocommerce_checkout_place_wrapper').hide();
		$('.woocommerce_checkout_billing_wrapper').fadeOut(function() {
			$('.woocommerce_checkout_shipping_wrapper').fadeIn();
		});

		$("html, body").animate({ scrollTop: 0 }, "slow");
		$('.step_shipping').removeClass("done").addClass("active");
		$('.step_payment').removeClass("active");
		$(this).fadeOut( "slow", function() {});
		e.preventDefault();
	});

	$('.back_to_payment').on( 'click', function(e) {
		$('.woocommerce_checkout_shipping_wrapper').hide();
		$('.woocommerce_checkout_place_wrapper').fadeOut(function() {
			$('.woocommerce_checkout_billing_wrapper').fadeIn();
		});
		$("html, body").animate({ scrollTop: 0 }, "slow");
		$('.step_payment').removeClass("done").addClass("active");
		$('.step_review').removeClass("active");
		$(this).fadeOut( "slow", function() {});
		e.preventDefault();
	});
	*/


	function shipping_fields_in_reivew_order() {
		var shipping_first_name = $('#shipping_first_name').val(),
		shipping_last_name = $('#shipping_last_name').val(),
		shipping_address_1 = $('#shipping_address_1').val(),
		shipping_address_2 = $('#shipping_address_2').val(),
		shipping_city = $('#shipping_city').val(),
		shipping_state = $('#shipping_state').val(),
		shipping_postcode = $('#shipping_postcode').val();

		$('.shipping_review_placeholder').html(shipping_first_name+" "+shipping_last_name+"<br/>"+shipping_address_1+", "+shipping_address_2+"<br/>"+shipping_city+", "+shipping_state+" "+shipping_postcode);
	}
	function payment_card_in_reivew_order() {
		//var cc = $('#paypal_pro-card-number').val();
		var cc = $('#credit-card-number').val();
		if(cc){
			var last_four = cc.substr(cc.length-4, cc.length);
			$('.payment_review_placeholder span').html(last_four);
		}else{
			$('.payment_review_placeholder span').html('xxxx');
		}
	}

	function copy_shipping_fields_in_billing_fields() {


			if($('#ship-to-different-address-checkbox').prop('checked') == false){
				$("#billing_first_name").val($('#shipping_first_name').val());
				$("#billing_last_name").val($('#shipping_last_name').val());
				$("#billing_address_1").val($('#shipping_address_1').val());
				$("#billing_address_2").val($('#shipping_address_2').val());
				$("#billing_city").val($('#shipping_city').val());
				$("#billing_postcode").val($('#shipping_postcode').val());
				$("#billing_state").val($("#shipping_state").val()).change();
				$("#billing_country").val($("#shipping_country").val()).change();
				$("#billing_phone").val($('#shipping_phone').val());
			}
			$("#billing_email").val($('#MO_billing_email').val());

		/*
		if($('#ship-to-different-address-checkbox').prop('checked') == false){
			if($("#billing_first_name").val() ==""){
				$("#billing_first_name").val($('#shipping_first_name').val());
			}
			if($("#billing_last_name").val() ==""){
				$("#billing_last_name").val($('#shipping_last_name').val());
			}
			if($("#billing_address_1").val() ==""){
				$("#billing_address_1").val($('#shipping_address_1').val());
			}
			if($("#billing_address_2").val() ==""){
				$("#billing_address_2").val($('#shipping_address_2').val());
			}
			if($("#billing_city").val() ==""){
				$("#billing_city").val($('#shipping_city').val());
			}
			if($("#billing_postcode").val() ==""){
				$("#billing_postcode").val($('#shipping_postcode').val());
			}
			if($("#billing_state").val() ==""){
				$("#billing_state").val($('#shipping_state').val());
			}
			if($("#billing_country").val() ==""){
				$("#billing_country").val($('#shipping_country').val());
			}
			if($("#billing_email").val() ==""){
				$("#billing_email").val($('#MO_billing_email').val());
			}
			if($("#billing_phone").val() ==""){
				$("#billing_phone").val($('#shipping_phone').val());
			}

		}*/



		/*
		$("#billing_first_name").val($('#shipping_first_name').val());
		$("#billing_last_name").val($('#shipping_last_name').val());
		$("#billing_address_1").val($('#shipping_address_1').val());
		$("#billing_address_2").val($('#shipping_address_2').val());
		$("#billing_city").val($('#shipping_city').val());
		$("#billing_postcode").val($('#shipping_postcode').val());
		$("#billing_state").val($('#shipping_state').val());
		$("#billing_country").val($('#shipping_country').val());
		$("#billing_email").val($('#MO_billing_email').val());
		*/

		/*
		$("#billing_first_name").val();
		$("#billing_last_name").val();
		$("#billing_address_1").val();
		$("#billing_address_2").val();
		$("#billing_city").val();
		$("#billing_postcode").val();
		$("#billing_state").val();
		$("#billing_country").val();
		*/

	}


/*START Validate code copied form avada-woocommerce.js file*/
function validate_shipping_fields(a) {

	var b, c, d, e = jQuery("#wpadminbar").length ? jQuery("#wpadminbar").height() : 0,
		f = jQuery(".fusion-header-wrapper").find("div"),
		g = 0;
	f.each(function() {
		"fixed" === jQuery(this).css("position") && (g = jQuery(this).height())
	}), a.preventDefault(), jQuery(".avada-checkout-error").parent().remove(), 0 < jQuery(".validate-required:visible").length && jQuery.each(jQuery(".validate-required:visible"), function(a, b) {
		var c = jQuery(b).find(":input");
		"hidden" === c.attr("type") || "radio" === c.attr("type") ? jQuery(b).addClass("woocommerce-validated") : c.trigger("change")
	}),
	jQuery(".woocommerce .woocommerce-billing-fields, .woocommerce .woocommerce-shipping-fields, .woocommerce .woocommerce-account-fields").find(".input-text, select, input:checkbox").closest(".validate-required:not(.woocommerce-validated)").is(":visible") ? (input_required_fields()) : (continue_to_payment_step());
};
function input_required_fields(){
	jQuery(".mo-woocommerce-checkout-error").prepend('<ul class="woocommerce-error"><li class="avada-checkout-error">Please input all required fileds</li><ul>');
	//jQuery(".woocommerce .avada-checkout .woocommerce-checkout").prepend('<ul class="woocommerce-error"><li class="avada-checkout-error">' + avadaWooCommerceVars.woocommerce_checkout_error + "</li><ul>");

	$("html, body").animate({ scrollTop: 0 }, "slow");
}
function continue_to_payment_step(){
	jQuery(".woocommerce-error").html("");
	$('.woocommerce_checkout_place_wrapper').hide();
	$('.woocommerce_checkout_shipping_wrapper').fadeOut(function() {
		$('.woocommerce_checkout_billing_wrapper').fadeIn();
	});

	$("html, body").animate({ scrollTop: 0 }, "slow");
	$('.step_shipping').removeClass("active").addClass("done");
	$('.step_payment').addClass("active");
}
/*END Validate code copied form avada-woocommerce.js file*/


	$(".catalog-filter, .filter-close, .float_close").on(deviceEventType, function(e) {
		$('body.woocommerce.has-sidebar.archive #main .sidebar').fadeToggle();
	});

	/*START Product filter*/
	if(document.getElementsByClassName('fusion-shoppagefilters').length){
			/*
			var header_height = jQuery('.fusion-header').outerHeight();
			if(jQuery('#wpadminbar').length){
					header_height = header_height+jQuery('#wpadminbar').outerHeight();
			}
			var stickyOffset = jQuery('.fusion-shoppagefilters').offset().top;
					stickyOffset = stickyOffset - header_height;
			jQuery(window).scroll(function(){
				if (window.matchMedia('(min-width: 640px)').matches) {
				  var sticky = jQuery('.fusion-shoppagefilters'),
				      scroll = jQuery(window).scrollTop();

				  if (scroll >= stickyOffset) sticky.addClass('sticky_filter').css({ top: header_height });
				  else sticky.removeClass('sticky_filter').css({ top: 0 });
				}
			});
			*/

			pcv_all_filters_custom_func = function(single_data, element, selected_filters) {
				if(single_data['values'].length){
					selected_taxonomy = element.data('taxonomy');
					jQuery( '[data-taxonomy$="'+selected_taxonomy+'"]' ).find('h3').addClass("selected");
				}
				return single_data;
			}
			if ( typeof(berocket_add_filter) == 'function' ) {
			    berocket_add_filter('grab_single_filter_default', pcv_all_filters_custom_func);
			} else {
			    jQuery(document).on('berocket_hooks_ready', function() {
			        berocket_add_filter('grab_single_filter_default', pcv_all_filters_custom_func);
			    });
			}

			jQuery(document).ready(function () {
				jQuery('.bapf_sfilter').each(function(index, value) {
					if(!jQuery(this).hasClass('clear_filter')){
						jQuery(this).addClass('bapf_ocolaps').removeClass('bapf_ccolaps');
						jQuery(this).find('.bapf_body').first().hide();
						if( jQuery(this).find('.bapf_colaps_smb').length ) {
								jQuery(this).find('.bapf_colaps_smb').addClass('fa-chevron-down').removeClass('fa-chevron-up');
						}
					}
				});
			});

			jQuery(".shoppagefilters_m_title").on("click", function(e) {
				jQuery(this).next(".avada-custom-sidebar-shoppagefilters").toggleClass("shoppagefiltersfixed");
			});
			jQuery(".close_filter, .icon-close").on("click", function(e) {
				jQuery(".avada-custom-sidebar-shoppagefilters").removeClass("shoppagefiltersfixed");
			});
	}

	/*END product filter*/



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


	$('.woocommerce-checkout .fusion-sides-frame').append('<div class="mobile_secure_checkout">Secure checkout</div>');


});
jQuery(window).on('load', function(){
//jQuery(window).load(function () {
	if( /iPhone|iPad|iPod/i.test(navigator.userAgent) ) {
	    deviceEventType = 'touchend'
	} else {
	//If its not a mobile device use 'click'
	    deviceEventType = 'click'
	}
	jQuery('.home .flexslider .slides').append("<div class='go_down'><span></span></div>");

	jQuery(".go_down span").on(deviceEventType, function(e) {
		var go_down_position = jQuery(this).offset().top;
		if(go_down_position != "NaN" && go_down_position != 0){
			jQuery("html, body").animate({ scrollTop: go_down_position }, "slow");
		}
	});

	jQuery(".wcva_filter_widget a.wcvaswatchinput").each(function( index ) {
		var color_title = jQuery( this ).attr('title');
		jQuery( this ).append('<div class="color_title">'+color_title+'</div>');
	});

	jQuery(".fusion-shoppagefilter .woocommerce-widget-layered-nav .widget-title, .fusion-shoppagefilter .widget_price_filter .widget-title, .wcva-filter-widget .wcva_filter-widget-title").on(deviceEventType, function(e) {

		elem_class = jQuery( this ).attr('class');
		jQuery( this ).closest('.widget').toggleClass('opened_filter');
		if(elem_class == 'widget-title'){
			str = jQuery( this ).closest('.widget').attr('class');
			if( str.indexOf('widget_price_filter') > 0 ){
				jQuery( this ).closest('.heading').next('form').children('.price_slider_wrapper').slideToggle();
			}else{
				jQuery( this ).closest('.heading').next('.woocommerce-widget-layered-nav-list').slideToggle();
			}
		}else if(elem_class == 'wcva_filter-widget-title'){
			jQuery( this ).next('.wcva_filter_widget').slideToggle();
		}


		//jQuery('.fusion-shoppagefilter .woocommerce-widget-layered-nav-list, .fusion-shoppagefilter .price_slider_wrapper, .fusion-shoppagefilter .wcva_filter_widget').slideToggle();

	});

	jQuery(".accordion .answer").slideUp();
	jQuery(".accordion .question").on(deviceEventType, function(e) {
		jQuery(this).toggleClass("opened");
		jQuery(this).next(".accordion .answer").slideToggle();
	});

	//single-product
	/*
	jQuery(function() {
	  var eTop = jQuery('.flex-control-nav.flex-control-thumbs').offset().top;
	  initial_top_flex_control = eTop - jQuery(window).scrollTop()+60;
	  swatches_position_under_gallery(initial_top_flex_control);

	  jQuery(window).scroll(function() {
		top_flex_control = eTop - jQuery(window).scrollTop()+60;
		//if(initial_top_flex_control > top_flex_control)
			swatches_position_under_gallery(top_flex_control);
	  });
	});
	function swatches_position_under_gallery(top){
		jQuery('.attribute-swatch').css({"position": "fixed", "left": "30px", "top":top});
	}*/

});

var lastScrollTop = 0, scrollLock = false;
jQuery(window).on('scroll', function() {
	if(scrollLock != true){
		st = jQuery(this).scrollTop();

	    if(st > lastScrollTop && lastScrollTop > 100) {
			scrollLock = true;
			jQuery('.fusion-header-wrapper').hide( "fast", function() {
			    scrollLock = false;
			});
	    }
	    else {
			scrollLock = true;
			jQuery('.fusion-header-wrapper').show( "fast", function() {
			    scrollLock = false;
			});
		}
		lastScrollTop = st;
	}
});


jQuery.event.special.touchstart = {
  setup: function( _, ns, handle ){
    this.addEventListener("touchstart", handle, { passive: true });
  }
};





jQuery( document ).ready(function($) {

jQuery('select.wfb-field').change(function(){

	hideOptionBox(47430081);
	hideOptionBox(1917847014);
	hideOptionBox(340585063);
	hideOptionBox(1597221192);

	required_note = '<span class="required">*</span>';

	if(this.value == 'remake'){
		box_id=1656415038;
		label = 'Select reason to remake '+required_note;
		var remake_options = ["Select reason", "Wrong Prescription", "Wrong Tint", "Defective Frame","Other"];
		showSelectBoxValue(box_id,remake_options,label);
	}
	if(this.value == 'replacement'){//exchange
		box_id=1656415038;
		label = 'Select reason to exchange '+required_note;
		var exchange_option = ["Select reason", "Too Big", "Too Small","Does not Fit","Change Mind","Do not Like the color","Other"];
		showSelectBoxValue(box_id,exchange_option,label);

	}
	if(this.value == 'refund'){
		box_id=1656415038;
		label = 'Select reason to refund '+required_note;
		var refund_option = ["Select reason","Defective Item", "Incorrect Item","Other"];
		showSelectBoxValue(box_id,refund_option,label);
	}

	if(this.value == 'Wrong Prescription'){
		jQuery('#wrong_prescription_notice').modal('show');
		showBox(47430081);
		showBox(1917847014);
		showBox(1597221192);

		if(!jQuery('#cb_consent').length){
		jQuery('<input />', { type: 'checkbox',required:'required', id: 'cb_consent', value: 'TwoWeeks' }).prependTo('.wfb-field-div-text');}
		jQuery('.wfb-field-div-text label').text("I confirm that I have tried my eyeglasses for 2 weeks as per the optometrist recommendation before initiating the return");

	}
	if(this.value == 'Defective Frame' || this.value == 'Wrong Tint' || this.value == 'Other' || this.value == 'Defective Item' || this.value == 'Incorrect Item'){
		showBox(47430081);
		showBox(1917847014);
	}
	if(this.value == 'Too Big' || this.value == 'Too Small' || this.value == 'Does not Fit' || this.value == 'Change Mind' || this.value == 'Do not Like the color'){
		showBox(340585063);
		showBox(47430081);
		showBox(1917847014);
		showBox(1597221192);

		if(!jQuery('#cb_consent').length){
		jQuery('<input />', { type: 'checkbox', id: 'cb_consent', value: 'Agreed', required: 'required' }).prependTo('.wfb-field-div-text');}
		jQuery('.wfb-field-div-text label').html("I agree the items are in original condition. <i>(If there is any defect on the products your exchange request may be delayed or rejected.)</i><span class='required'>*</span>");

	}

});
jQuery('.wfb-field-div-text').on('change', '#cb_consent', function() {
	if(jQuery(this).is(":checked")) {
		var consent_text = jQuery('.wfb-field-div-text label').text();
		jQuery('.wfb-field-div-text input[type="text"]').val(consent_text);
	}else{
		jQuery('.wfb-field-div-text input[type="text"]').val("");
	}
});
function showBox(box_id) {
	jQuery('#wfb-field-'+box_id+'-div').show();
}
function hideOptionBox(box_id) {
	jQuery('#wfb-field-'+box_id+'-div').hide();
}
function showSelectBoxValue(box_id,box_option,label) {
		jQuery('#wfb-field-label-'+box_id).html(label);
		jQuery('#wfb-field-'+box_id+'-div').show();
		jQuery('#wfb-field-'+box_id).val("Select reason").change();
		jQuery('#wfb-field-'+box_id+' option').each(function(i){
			findText = jQuery(this).text();
			result=box_option.includes(findText);
			if(result){
				jQuery(this).show();
			}else{
				jQuery(this).hide();
			}
		});
}

$("form.return_form").on("click", "input#return_find_order", function(e) {
	e.preventDefault();
	var return_form   = $(this).parents("form.return_form");
	var email         = return_form.find("#return_email").val();
	var order         = return_form.find("#return_order_number").val();
	var insert_fields = return_form.find(".insert_fields");


	var data = {
		action: 'return_find_order_ajx',
		order: order,
		email: email
	};

	$.post(
		ajaxurl,
		data,
		function(resp) {
		  $('.return_center_error').text('');
		  if(resp == 'order_and_user_found'){
			  $(insert_fields).append('<label for="password">Password</label> <input name="password" id="password" class="required" type="password"/>').show();
			  $('#return_find_order').hide();
			  $('#return_order_login').show();
		  }
		  if(resp == 'order_found_user_not_found'){
			$(insert_fields).append('<label for="password">Password</label> <input name="password" id="password" class="required" type="password"/><br/><label for="password">Re type Password</label> <input name="repassword" id="repassword" class="required" type="password"/>').show();
			$('#return_find_order').hide();
			$('#return_order_registration').show();
		  }
		  if(resp == 'order_number_not_found' || resp == 'order_email_not_found'){
			$('.return_center_error').text('Incorrect order number or email');
		  }

		}
	);

});//end return_find_order

$("form.return_form").on("click", "input#return_order_login", function(e) {
	e.preventDefault();
	var return_form   = $(this).parents("form.return_form");
	var email         = return_form.find("#return_email").val();
	var order         = return_form.find("#return_order_number").val();
	var password      = return_form.find("#password").val();

	var data = {
		action: 'return_order_login_ajx',
		email: email,
		password: password
	};

	$.post(
		ajaxurl,
		data,
		function(resp) {
		  console.log(resp);
		  if(resp == 'logged_in_redirect'){
			var vurl = window.location.href;
				vurl= vurl.toString();
			if (vurl.indexOf('?') > -1){
			   vurl += '&order='+order
			}else{
			   vurl += '?order='+order
			}
			window.location.href = vurl;
		  }else{
			  $('form.return_form .insert_fields').append('<div class="error">'+resp+'</div>');
		}

		}
	);

});//end return_order_login

$("form.return_form").on("click", "input#return_order_registration", function(e) {
	e.preventDefault();
	var return_form   = $(this).parents("form.return_form");
	var email         = return_form.find("#return_email").val();
	var repassword    = return_form.find("#repassword").val();
	var password      = return_form.find("#password").val();
	var order         = return_form.find("#return_order_number").val();

	var data = {
		action: 'return_order_registration_ajx',
		email: email,
		order: order,
		password: password,
		repassword: repassword
	};

	$.post(
		ajaxurl,
		data,
		function(resp) {
		  //console.log(resp);
		  if(resp == 'logged_in_redirect'){
			var url = window.location.href;
			if (url.indexOf('?') > -1){
			   url += '&order='+order
			}else{
			   url += '?order='+order
			}
			window.location.href = url;
		  }
		  if(resp == 'password_mismatched'){
			alert('Password mismatched');
		  }

		}
	);

});//end return_order_registration


$(".return-form-wrapper form").on("click", ".warranty-form-submit-button", function(e) {
	if($('input[name="idx[]"]:checked').length > 0){
		console.log('checked');
	}else {
		if($('.check_box_error').length<1)
			$('.return-form-wrapper form').append('<div class="check_box_error" style="text-align: right;clear: both;color: red;font-size: 14px;">Please check item quantity first to proceed</div>');
		e.preventDefault();
	}
});

$(".process_warranty_mm").click(function(e){
		var btn = $(this);
		if($('.load_mm').length<1)
			btn.after('<span class="load_mm" style="float: right;"><img src="/wp-content/themes/Avada-child/images/loading-img2.gif" style="height: 57px;" /></span>');

		btn.css("background-color", "#ccc");
		setTimeout(function(){
				$('.load_mm').remove();
				btn.css("background-color", "#427ed1");
		}, 2000);
});


function moveLoginToggle(){
	jQuery('#customer_details').prepend('<div class="showlogin_button"><span>Already a customer?</span> <a href="#" class="showlogin"> Login</a></div>');
}
moveLoginToggle();

});




window.requestAnimationFrame = window.requestAnimationFrame || window.mozRequestAnimationFrame || window.webkitRequestAnimationFrame || window.msRequestAnimationFrame || function(timeOutFn){return setTimeout(timeOutFn, 1000 / 60);};
window['MOCartPageDesign1785'] = function(){
  if(typeof jQuery == 'function' && document.getElementById('wrapper') !== null && document.getElementsByClassName('shipping-coupon').length && !document.getElementsByClassName('MOCartPageDesign1785').length){
    document.body.classList.add('MOCartPageDesign1785');
    jQuery.fn.isInViewport = function() {
      var elementTop = jQuery(this).offset().top;
      var elementBottom = elementTop + jQuery(this).outerHeight();
      var viewportTop = jQuery(window).scrollTop();
      var viewportBottom = viewportTop + jQuery(window).height();
      return elementBottom > viewportTop && elementTop < viewportBottom;
    };
    jQuery('.post-content .woocommerce').append('<div class="tempHiddenBlock"></div>');
    jQuery('.woocommerce .cart-collaterals .cross-sells').insertAfter('.woocommerce .cart-collaterals');
    jQuery('.woocommerce .cart_totals .shop_table tr.woocommerce-shipping-totals').before('<tr class="calculateShipTr"><td colspan="2"></td></tr>');
    jQuery('.woocommerce .cart_totals .shop_table tr.order-total').before('<tr class="couponCodeNewTr"><td colspan="2"></td></tr>');
    jQuery('.woocommerce .cart-collaterals .shipping-coupon .woocommerce-shipping-calculator').appendTo('.shop_table tr.calculateShipTr td');
    jQuery('.woocommerce .cart-collaterals .shipping-coupon .coupon').appendTo('.shop_table tr.couponCodeNewTr td');
    jQuery('.woocommerce .woocommerce-cart-form, .woocommerce .cart-collaterals').wrapAll('<div class="itemsSidebarWrap clearfix"></div>');
    if(!jQuery('.mobilestickyCTA').length){
      jQuery('body').append('<div class="mobilestickyCTA"></div>');
      jQuery('.mobilestickyCTA').append('<span class="mobileStickyPrice"></span><span><a class="mobileStickyCheckoutBtn" href="/checkout/" title="Click here to proceed to checkout">Checkout</a></span>');
      jQuery('.mobileStickyPrice').append('<em>' + jQuery('.woocommerce .shop_table .order-total .woocommerce-Price-amount').text().trim() + '</em><span>VIEW DETAILS</span>');
    }
    jQuery(document).ajaxStart(function(e){
      if(jQuery('.shop_table tr.calculateShipTr, .shop_table tr.couponCodeNewTr').length){
        jQuery('.shop_table tr.calculateShipTr, .shop_table tr.couponCodeNewTr').appendTo('.tempHiddenBlock');
      }
      jQuery('.woocommerce .cart-collaterals').addClass('cartTotalLoaderShow');
      //console.log('AjaxStart Triggered...');
    });
    jQuery(document).ajaxStop(function(e){
      afterAjaxFn();
      //console.log('AjaxStop Triggered...');
    });
    function afterAjaxFn(){
      if(jQuery('.tempHiddenBlock tr.calculateShipTr, .tempHiddenBlock tr.couponCodeNewTr').length){
        jQuery('.tempHiddenBlock tr.calculateShipTr').insertBefore('.woocommerce .cart_totals .shop_table tr.woocommerce-shipping-totals');
        jQuery('.tempHiddenBlock tr.couponCodeNewTr').insertBefore('.woocommerce .cart_totals .shop_table tr.order-total');
      }
      jQuery('.woocommerce .cart-collaterals').removeClass('cartTotalLoaderShow');
      jQuery('.mobileStickyPrice em').text(jQuery('.woocommerce .shop_table .order-total .woocommerce-Price-amount').text().trim());

    }
    afterAjaxFn();
    jQuery('.woocommerce-shipping-calculator > h2').click(function(){
      if(jQuery(this).next().css('display') != 'none'){
        jQuery(this).removeClass('sidebarAccordActive').next().css('display', 'none');
      }else{
        jQuery(this).addClass('sidebarAccordActive').next().css('display', 'block');
      }
    });
    jQuery(document).on('click', '.coupon > h2', function(){
      if(jQuery(this).hasClass('sidebarAccordActive')){
        jQuery(this).removeClass('sidebarAccordActive');
      }else{
        jQuery(this).addClass('sidebarAccordActive');
      }
    });
    jQuery(document).on('change', '.shop_table .product-quantity .quantity .input-text.qty', function(){
			jQuery("[name='update_cart']").prop("disabled", false);
        	jQuery('.woocommerce .cart-collaterals .fusion-update-cart').trigger('click');
    });
    jQuery(document).on('click', '.mobileStickyPrice', function(){
      var topSrchBlock = jQuery('header.fusion-header-wrapper .fusion-logo');
      jQuery('html, body').animate({scrollTop: jQuery('.woocommerce .cart-collaterals').offset().top - (topSrchBlock.position().top + topSrchBlock.innerHeight()) }, 1000);
    });
    // Sidebar Sticky Js Start
    jQuery(window).scroll(function() {
      var sidebarWrap = jQuery('.woocommerce .cart-collaterals'),
          sideBar = sidebarWrap.find('.cart_totals'),
          wrapper = jQuery('.itemsSidebarWrap'),
          contentBlock = jQuery('.woocommerce .woocommerce-cart-form'),
          scrollTop = jQuery(window).scrollTop(),
          headerSpace = jQuery('header.fusion-header-wrapper').innerHeight(),
          spacing = 20;
      if (contentBlock.innerHeight() > sideBar.innerHeight() + 50) {
        if (scrollTop > (wrapper.offset().top - headerSpace - spacing)) {
          if (scrollTop < (wrapper.offset().top + wrapper.innerHeight() - sideBar.innerHeight() - headerSpace - spacing)) {
            sideBar.addClass('sidebarStickyActive').css({position: 'fixed', left: sidebarWrap.offset().left, top: headerSpace + spacing + 'px', width: sidebarWrap.innerWidth()});
          } else {
            sideBar.removeClass('sidebarStickyActive').css({position: 'absolute', left: '0', top: wrapper.innerHeight() - sideBar.innerHeight()});
          }
        } else {
          sideBar.removeClass('sidebarStickyActive').css({position: 'relative', left: '0', top: '0'});
        }
      } else {
        sideBar.css({position: 'relative', left: '0', top: '0'});
      }
    });
    jQuery(document).on('resize scroll', function() {
      if(jQuery('.cart-collaterals .wc-proceed-to-checkout .checkout-button').isInViewport()) {
        jQuery('.mobilestickyCTA').addClass('mobilestickyCTAHidden');
      } else {
        jQuery('.mobilestickyCTA').removeClass('mobilestickyCTAHidden');
      }
    });
    jQuery(window).resize(function(){
      jQuery(window).trigger('scroll');
    });
  }else if(!document.getElementsByClassName('MOCartPageDesign1785').length){
    window.requestAnimationFrame(MOCartPageDesign1785);
  }
};
window.MOCartPageDesign1785();
