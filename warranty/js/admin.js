jQuery( document ).ready(function($) {
    var td_request_type = $('table.toplevel_page_warranties tr td.request_type');
    td_request_type.wrapInner("<span class='request_type_text' />").append("<a href='#' class='edit'> <span class='dashicons dashicons-edit'></span></a>");

    $("table.toplevel_page_warranties tr td.request_type").on("click", "a.edit", function(e) {
        e.preventDefault();
        post_id = $(this).closest('tr').find('td.status button.update-status').data('request_id');
        current_td = $(this).closest('td');
        if(current_td.find('.request_type_wrap').length < 1){
            current_td.append('<div class="request_type_wrap"><select name="request_type" id="request_type_'+post_id+'"><option value="" selected="selected">Select</option><option value="remake">Remake of Eyeglasses</option><option value="refund">Refund</option><option value="replacement">Exchange item</option></select><button class="button updaterequesttype" type="button" title="Update" data-request_type_id="'+post_id+'"><span>Update</span></button></div>');
        }
    });

    $("table.toplevel_page_warranties tr td.request_type").on("click", "button.updaterequesttype", function(e) {
    	e.preventDefault();

        var request_type_id = $(this).data('request_type_id');
        var parent_td = $(this).closest('td');
        var request_type_option = parent_td.find('select option:selected').val();
        var request_type_option_text = parent_td.find('select option:selected').text();
        var request_type_text = parent_td.find(".request_type_text")


    	var data = {
    		action: 'update_admin_request_type_ajx',
    		id: request_type_id,
    		option: request_type_option
    	};

    	$.post(
    		ajaxurl,
    		data,
    		function(resp) {
    		  if(resp != 'Error'){
                  request_type_text.text(request_type_option_text);
                  $('.request_type_wrap').remove();
    		  }

    		}
    	);

    });//end

    $("table.toplevel_page_warranties tr td.status").on("change", 'select', function(e) {
      var selected_value = this.value;
      var id = $(this).attr("id").replace(/[^0-9]/g,'');
      if('approved' == selected_value){
        shipping_lable_link = $('#inline-edit-'+id+' .codes_form h4:nth-of-type(2)').next('a').attr('href');
        if(shipping_lable_link == undefined){
          var attach_val = $('#shipping_label_id_'+id).val();
          if(attach_val == ''){
            //$('button[data-request_id="'+id+'"]').prop('disabled', true);
            alert('Attach shipping label before proceeding');
            e.preventDefault();
          }
        }
      }
    });

    if ($("form select#status > option").length>0) {
      $("form select#status").closest("form").prepend("<div class='links_wrap'></div>");
      $("form select#status > option").each( function() {
          var link = '/wp-admin/admin.php?status='+this.value+'&page=warranties';
          $('.links_wrap').append('<a class="status_links status_link_'+this.value+'" href="'+link+'">'+this.text+'</a>')
      });
    }

});
