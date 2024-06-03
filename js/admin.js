jQuery( document ).ready(function($) {
	$('#bulk-action-selector-top').on('change', function() {
		if(this.value == 'acf_quick_edit_pcv'){
			if(!$('.bulkInputWrap').length){
				$(this).closest('.bulkactions').append('<div class="bulkInputWrap" style="padding:10px 0;"><input type="text" name="new_lab_po" placeholder="New Lab po"><input type="text" name="new_po_number" placeholder="New PO number"><input type="text" name="new_confirmation" placeholder="New Brand Confirmation"></div>');
			}else{
				$('.bulkInputWrap').show();
			}
		}else{
			$('.bulkInputWrap').hide();
		}
	});

	function checkvalueifexist(field) {
		var po_input = '.acf-field-'+field+' .acf-input-wrap input';
		if($(po_input).val()){
			$(po_input).prop("disabled", true);
			$(po_input).after('<span style="cursor:pointer; opacity: 0.5; position:absolute; right:0; top:4px;" class="editpofield editpofield-'+field+' dashicons dashicons-edit"></span>');
		}
	}
	checkvalueifexist('6061babd144ab');
	checkvalueifexist('6061badb1693f');
	checkvalueifexist('6061baf116940');

	$('.editpofield').on('click', function() {
		$(this).prev().prop("disabled", false);
		$(this).hide();
	});




});
