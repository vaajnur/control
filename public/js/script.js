$(function(){

	if($('.select2').length > 0){
		$('.select2').each(function(){
			$(this).select2({ tag: true })
		})
	}

	function year_month(){
		var path = location.pathname.split('/')
		var year = month = [];
		try {
			year = path[2].split('_')
			month = path[3].split('_')
		} catch(e) {
			console.log(e);
		}
		if(year.length > 0){
			year.forEach( function(element, index) {
				$('[data-year="'+element+'"]').addClass('btn-dark')
			});
		}
		if(month.length > 0){
			month.forEach( function(element, index) {
				$('[data-month="'+element+'"]').addClass('btn-dark')
			});
		}

	}
	year_month()

	$('.btn-group-years a, .btn-group-months a').on('click', function(ev){
		ev.preventDefault()
		$(this).toggleClass('btn-dark')
		if(location.pathname.indexOf($(this).attr('data-month')))
			window.history.pushState('', '', location.pathname.replace($(this).attr('data-month')+'_', ''));
		if(location.pathname.indexOf($(this).attr('data-year')))
			window.history.pushState('', '', location.pathname.replace($(this).attr('data-year')+'_', ''));
		filter_trans_year_month(tabledit_for_trans)
	})

	// $('.nav-tabs.transactions-tabs a').on('click', function(){
	// 	if($('.btn-group-years .btn-dark').length > 0 || $('.btn-group-months .btn-dark').length > 0 ){
	// 		// filter_trans_year_month(tabledit_for_trans)
	// 	}
	// })

	function filter_trans_year_month(tabledit_for_trans){
		var selected_months = []
		var selected_years = []
		$('.btn-group-months a').each(function(){
			if($(this).hasClass('btn-dark')){
				selected_months.push($(this).attr('data-month'))
			}
		})
		$('.btn-group-years a').each(function(){
			if($(this).hasClass('btn-dark')){
				selected_years.push($(this).attr('data-year'))
			}
		})
		var path = location.pathname.split('/')
		var year = month = [];
		try {
			year = path[2].split('_') 
			month = path[3].split('_')
		} catch(e) {
			console.log(e);
		}
		selected_years = selected_years.concat(year)
		selected_months = selected_months.concat(month)

		var years = selected_years.filter((el, ind, ar) => ar.indexOf(el) === ind ).join('_')
		var months = selected_months.filter((el, ind, ar) => ar.indexOf(el) === ind ).join('_')

		var updateMonths = months + '_'
		var updateYears = years + '_'

		if (updateYears == '_') {
			updateYears = ''
		}
		if (updateMonths == '_') {
			updateMonths = ''
		}

		window.location.replace('/transactions/' + updateYears + '/' + updateMonths); 
/*		$.post('', { 
			'filter-years': selected_years, 
			'filter-months': selected_months, 
			'filter-table': 'true'
		}).done(function(resp){
			console.log(resp)
			$('.trans-cont1-ajax').replaceWith(resp)
			$('' +$('.nav-tabs.transactions-tabs a.active').attr('href')).tab('show')
			tabledit_for_trans()
		})*/
	}

	$(document).ready(function() {
		$('form').parsley()
		$(":input").inputmask()
		
		$('[name="event_date"]').inputmask({"mask": "9999-99-99"})
		$('[name="contract_date"]').inputmask({"mask": "9999-99-99"})
		$('[name="komissia"]').inputmask({"regex": "^[0-9][0-9]?$|^100$"})
		$('[name="summa"]').inputmask({"regex": "^[0-9]+$"}) 
		$('[name="event_date"]').inputmask({ alias: "datetime", inputFormat: "dd.mm.yyyy" })
		
	})

	$( ".modal" ).on('shown.bs.modal', function(){
	    // alert("I want this to appear after the modal has opened!");
	    setTimeout(function(){
		    $('.modal .select2').each(function(){
				$(this).select2({ 
					tag: true,
					dropdownParent: $(this).parents('.modal:first')
					})
			})
	    }, 1000)
	});

	// EDIT DEAL MODAL
	$('.card-box .fas.fa-edit.edit-deal, button.edit-deal-indetail').on('click', function(){
	    var json1 = $(this).attr('data-data')
		var data = JSON.parse(json1)
		// console.log(data)
		$('select option:selected').removeAttr('selected');
		$('.modal-edit').find('[name="id"]').val(data.id)
		$('.modal-edit').find('[name="name"]').val(data.deal_name)
		$('.modal-edit').find('[name="date_create"]').val(data.date_create)
		$('.modal-edit').find('[name="client"]').find('option').filter(function () { return $(this).text() == data.client_name; }).attr('selected', true)
		$('.modal-edit').find('[name="clients_company"]').find('option').filter(function () { return $(this).text() == data.clients_company_name; }).attr('selected', true)
		$('.modal-edit').find('[name="company"]').find('option').filter(function () { return $(this).text() == data.company_name; }).attr('selected', true)
		$('.modal-edit').find('[name="kontragent"]').find('option').filter(function () { return $(this).text() == data.kontragent_name; }).attr('selected', true)
		$('.modal-edit').find('[name="summa"]').val(data.summa)
		$('.modal-edit').find('[name="komissia"]').val(data.komissia)
		// $('.modal-edit').find('[name="deal_docs_input"]').val(data.kontragent_name)
		$('.select2').select2({tag: true})
		if($(this).hasClass('edit-deal-indetail'))
			$('.modal-edit form').attr('action', location.pathname)
	})

	// EDIT COMPANY MODAL
	$('.card-box .fas.fa-edit.edit-company,	button.edit-company-indetail ').on('click', function(){
	    var json1 = $(this).attr('data-data')
		var data = JSON.parse(json1)
		$('select option:selected').removeAttr('selected');
		// console.log(data)
		// $('select option:selected').removeAttr('selected');
		$('.modal-edit').find('[name="id"]').val(data.id)
		$('.modal-edit').find('[name="name"]').val(data.name)
		$('.modal-edit').find('[name="inn"]').val(data.inn)
		$('.modal-edit').find('[name="kpp"]').val(data.kpp)
		$('.modal-edit').find('[name="ogrn"]').val(data.ogrn)
		// $('.modal-edit').find('[name="payment_account"]').val(data.payment_account)
		$('.modal-edit').find('[name="comment"]').val(data.comment)
		$('.modal-edit').find('[name="author[]"]').find('option').filter(function () { return data.author.indexOf($(this).val()) >= 0 ; }).attr('selected', true)		
		// $('.modal-edit').find('[name="deal_docs_input"]').val(data.kontragent_name)
		// $('.select2').select2({tag: true})
		if($(this).hasClass('edit-company-indetail') || $(this).hasClass('edit-kontragent-indetail'))
			$('.modal-edit form').attr('action', location.pathname)
	})

		// EDIT KONTRAGENT modal
	$('.card-box .fas.fa-edit.edit-kontragent,	button.edit-kontragent-indetail ').on('click', function(){
	    var json1 = $(this).attr('data-data')
		var data = JSON.parse(json1)
		$('select option:selected').removeAttr('selected');
		// console.log(data)
		$('.modal-edit').find('[name="id"]').val(data.id)
		$('.modal-edit').find('[name="name"]').val(data.name)
		$('.modal-edit').find('[name="company_address"]').val(data.company_address)
		$('.modal-edit').find('[name="bank"]').val(data.bank)
		$('.modal-edit').find('[name="swift_code"]').val(data.swift_code)
		$('.modal-edit').find('[name="bank_address"]').val(data.bank_address)
		$('.modal-edit').find('[name="nomer_cheta"]').val(data.nomer_cheta)
		if($(this).hasClass('edit-company-indetail') || $(this).hasClass('edit-kontragent-indetail'))
			$('.modal-edit form').attr('action', location.pathname)
	})

		// EDIT client
	$('.card-box .fas.fa-edit.edit-client').on('click', function(){
	    var json1 = $(this).attr('data-data')
		var data = JSON.parse(json1)
		$('.modal-edit').find('[name="id"]').val(data.id)
		$('.modal-edit').find('[name="name"]').val(data.name)
	})



	function inputsCalculate() {

		function toIssueCalculate (form) {
			const sumFieldVal = $(form).find('input[name="summa"]').val()
			const commissionFieldVal = $(form).find('input[name="komissia"]').val()
			let result = sumFieldVal - ((sumFieldVal / 100) * commissionFieldVal)
			return result.toFixed(2)
		}

		function toCommissionRubCalculate (form) {
			const sumFieldVal = $(form).find('input[name="summa"]').val()
			const toIssueVal = $(form).find('input[name="to-issue"]').val()
			let result = sumFieldVal - toIssueVal
			return result.toFixed(2)
		}


		$('input[name="summa"]').on('keyup', function() {
			$('input[name="to-issue"]').val(toIssueCalculate($(this).closest('form') || ''))
			$('input[name="commission-rub"]').val(toCommissionRubCalculate($(this).closest('form') || ''))
		})

		$('input[name="komissia"]').on('keyup', function() {
			$('input[name="to-issue"]').val(toIssueCalculate($(this).closest('form') || ''))
			$('input[name="commission-rub"]').val(toCommissionRubCalculate($(this).closest('form') || ''))
		})


	}

	inputsCalculate()


	// DELETE DEAL/COMPANY/KONTRAGENT
	$('.card-box .align-items-center .fas.fa-trash-alt').on('click', function(){
		const that = $(this)
		const itemId = $(this).attr('data-id')

		$('#deleteModal').modal('show')
		$('#deleteModal button.delete-product').unbind('click');
		$('#deleteModal button.delete-product').on('click', function() {
			$.post('', {
				'send-delete-deal': 1, 
				'send-delete-company': 1, 
				'send-delete-kontragent': 1, 
				'delete-client': 1, 
				'id': itemId
			}).done(function(resp){
				that.closest('.card-box').remove()
			})
			$('#deleteModal').modal('hide')
		})
		
		// var that = $(this)
		// $.post('', {
		// 	'send-delete-deal': 1, 
		// 	'send-delete-company': 1, 
		// 	'send-delete-kontragent': 1, 
		// 	'delete-client': 1, 
		// 	'id': $(this).attr('data-id')
		// }).done(function(resp){
		// 	that.closest('.card-box').remove()
		// 	// location.reload()
		// })
	})

	// DELETE DOCS
	$('.document-block-close').on('click', function(ev){
		var that = $(this)
		$.post('/document_delete', {
			'delete-doc': 1, 
			'id': $(this).attr('data-id')
		}).done(function(resp){
			that.parent().parent('.document-block').remove()
			// location.reload()
		})
	})

	

	// SHOW SELECT / CHANGE BUTTONS
	$(document).on('click', 'button.tabledit-edit-button', function(){

		$(this).closest('.btn-group').find('.tabledit-delete-button').hide();

		if ($(this).find('span').hasClass('mdi-pencil')) {
			$(this).find('.mdi-pencil').attr('class', 'mdi mdi-close')
		} else {
			$(this).find('.mdi-close').attr('class', 'mdi mdi-pencil')
			$(this).closest('.btn-group').find('.tabledit-delete-button').show();
		}

		if(!$(this).closest('tr').find('.select2-container').hasClass('select2-container--disabled')) {
			$(this).closest('tr').find('.select2-container').show()

		} else {
			$(this).closest('tr').find('.select2-container').hide()
			
		}
	})




	// DELETE
	$(document).on('click', 'button.tabledit-delete-button', function() {

		if (!$(this).find('i').hasClass('mdi-close')) {
			$(this).attr('class', 'tabledit-delete-button btn btn-sm btn-primary')
			$(this).find('i').attr('class', 'mdi mdi-close');
			$(this).closest('.btn-group').find('.tabledit-edit-button').hide();

		} else {
			$(this).attr('class', 'tabledit-delete-button btn btn-sm btn-danger')
			$(this).find('i').attr('class', 'fas fa-trash-alt');
			$(this).closest('.btn-group').find('.tabledit-edit-button').show();
			$(this).closest('.tabledit-toolbar').find('.tabledit-confirm-button').hide();
		}		
	});


	//HIDE SEELECT
	$(document).on('click', '.tabledit-save-button', function() {
		$(this).closest('tr').find('.select2-container').hide()
		$(this).closest('.tabledit-toolbar').find('.mdi-close').attr('class', 'mdi mdi-pencil')
		$(this).closest('.tabledit-toolbar').find('.tabledit-delete-button').show();
	})

	$('.add-trans-indetail, .add-deal-indetail').on('click', function(){
		$('.modal-add form').attr('action', location.pathname)
	})

	// EDIT TRANSACTIONS  in table
	if($('.table-editable-transaction-in').length > 0){
		tabledit_for_trans()
	}

	// *************** Договора
	if ($('#contracts-table').length > 0) {
		$('#contracts-table').Tabledit({
		    url: '/dogovor',
		    columns: {
		        identifier: [0, 'id'],
		        editable: [
			        [1, 'number'],
					[2, 'date1'],
		        ]
		    },
		    buttons: {
		        edit: {
		            class: 'btn btn-sm btn-primary',
		            html: '<span class="mdi mdi-pencil"></span>',
		            action: 'edit'
		        },
		        delete: {
		            class: 'btn btn-sm btn-danger',
		            html: '<i class="fas fa-trash-alt"></i>',
		            action: 'delete'
		        },
		        save: {
		        	class: 'btn btn-sm btn-success',
		        	html: '<span class="mdi mdi-check"></span>',
		        	action: 'save'
		        },
		        confirm: {
		        	class: 'btn btn-sm btn-danger',
		        	html: '<span class="mdi mdi-check"></span>',
		        }
		    },
		    onDraw: function() {
		        console.log('onDraw()');
		        // $('.table-editable-transaction select.tabledit-input').select2()
		        // $('.table-editable-transaction .select2-container').hide()
		    },
		    onSuccess: function(data, textStatus, jqXHR) {
		        console.log('onSuccess(data, textStatus, jqXHR)');
		        console.log(data);
		        console.log(textStatus);
		        console.log(jqXHR);
		    },
		    onFail: function(jqXHR, textStatus, errorThrown) {
		        console.log('onFail(jqXHR, textStatus, errorThrown)');
		        console.log(jqXHR.responseText);
		        console.log(textStatus);
		        console.log(errorThrown);
		    },
		    onAlways: function() {
		        console.log('onAlways()');
		    },
		    onAjax: function(action, serialize) {
		        console.log('onAjax(action, serialize)');
		        console.log(action);
		        console.log(serialize);
		    }
		});
	}

	function tabledit_for_trans(){
		// //////////////// IN
		$('.table-editable-transaction-in').Tabledit({
		    url: '/transactions',
		    columns: {
		        identifier: [0, 'id'],
		        editable: [
		        	[1, 'event_date'],
					[2, 'company', $('#company').text().trim() != false ? $('#company').text().trim() : '[]'],
					[3, 'summa'],
					[4, 'clients_company', $('#clients_company').text().trim() != false ? $('#clients_company').text().trim() : '{}'],
					[5, 'client', $('#client').text().trim() != false ? $('#client').text().trim() : '[]'],
					[6, 'komissia'],
					[7, 'osnovanie_platezha'],
					[8, 'dogovor', $('#dogovor').text().trim() != false ? $('#dogovor').text().trim() : '[]'],
					// [9, 'k_vydache'],
					// [10, 'data_vydachi'],
					[11, 'vydano', '{"0":"Нет", "1":"Да"}'],
					[12, 'commentari'],
					// [13, 'komissii_rub'],
					[14, 'zakryvayushchie_sdelany', '{"0":"Нет", "1":"Да"}'],
					[15, 'zakryvayushchie_otpravleny', '{"0":"Нет", "1":"Да"}']

			        // [1, 'event_date'], 
			        // [2, 'client', $('#client').text().trim() != false ? $('#client').text().trim() : '[]' ], 
			        // [3, 'company', $('#company').text().trim() != false ? $('#company').text().trim() : '[]'],
			        // [4, 'kontragent', $('#kontragent').text().trim() != false ? $('#kontragent').text().trim() : '{}'],
			        // [2, 'deal' , $('#deals').text().trim() ],
			        // [4, 'summa'],
			        // [5, 'komissia'],
			        // [6, 'commentari']
		        ]
		    },
		    buttons: {
		        edit: {
		            class: 'btn btn-sm btn-primary',
		            html: '<span class="mdi mdi-pencil"></span>',
		            action: 'edit'
		        },
		        delete: {
		            class: 'btn btn-sm btn-danger',
		            html: '<i class="fas fa-trash-alt"></i>',
		            action: 'delete'
		        },
		        save: {
		        	class: 'btn btn-sm btn-success',
		        	html: '<span class="mdi mdi-check"></span>',
		        	action: 'save'
		        },
		        confirm: {
		        	class: 'btn btn-sm btn-danger',
		        	html: '<span class="mdi mdi-check"></span>',
		        }
		    },
		    onDraw: function() {
		        console.log('onDraw()');
		        $('.table-editable-transaction select.tabledit-input').select2()
		        $('.table-editable-transaction .select2-container').hide()
		    },
		    onSuccess: function(data, textStatus, jqXHR) {
		        console.log('onSuccess(data, textStatus, jqXHR)');
		        console.log(data);
		        console.log(textStatus);
		        console.log(jqXHR);
		    },
		    onFail: function(jqXHR, textStatus, errorThrown) {
		        console.log('onFail(jqXHR, textStatus, errorThrown)');
		        console.log(jqXHR.responseText);
		        console.log(textStatus);
		        console.log(errorThrown);
		    },
		    onAlways: function() {
		        console.log('onAlways()');
		    },
		    onAjax: function(action, serialize) {
		        console.log('onAjax(action, serialize)');
		        console.log(action);
		        console.log(serialize);
		    }
		});


		// /////////////// OUT
		$('.table-editable-transaction-out').Tabledit({
		    url: '/transactions',
		    columns: {
		        identifier: [0, 'id'],
		        editable: [
			        [1, 'event_date'],
					[2, 'company', $('#company').text().trim() != false ? $('#company').text().trim() : '[]'],
					[3, 'summa'],
					[4, 'course'],
					[5, 'nomer_kontrakta'],
					[6, 'otpravleno', '{"0":"Нет", "1":"Да"}'],
					[7, 'otmecheno', '{"0":"Нет", "1":"Да"}'],
			        // [1, 'event_date'], 
			        // [2, 'client', $('#client').text().trim() != false ? $('#client').text().trim() : '[]' ], 
			        // [3, 'company', $('#company').text().trim() != false ? $('#company').text().trim() : '[]'],
			        // [4, 'kontragent', $('#kontragent').text().trim() != false ? $('#kontragent').text().trim() : '{}'],
			        // [2, 'deal' , $('#deals').text().trim() ],
			        // [4, 'summa'],
			        // [5, 'komissia'],
			        // [6, 'commentari']
		        ]
		    },
		    buttons: {
		        edit: {
		            class: 'btn btn-sm btn-primary',
		            html: '<span class="mdi mdi-pencil"></span>',
		            action: 'edit'
		        },
		        delete: {
		            class: 'btn btn-sm btn-danger',
		            html: '<i class="fas fa-trash-alt"></i>',
		            action: 'delete'
		        },
		        save: {
		        	class: 'btn btn-sm btn-success',
		        	html: '<span class="mdi mdi-check"></span>',
		        	action: 'save'
		        },
		        confirm: {
		        	class: 'btn btn-sm btn-danger',
		        	html: '<span class="mdi mdi-check"></span>',
		        }
		    },
		    onDraw: function() {
		        console.log('onDraw()');
		        $('.table-editable-transaction select.tabledit-input').select2()
		        $('.table-editable-transaction .select2-container').hide()
		    },
		    onSuccess: function(data, textStatus, jqXHR) {
		        console.log('onSuccess(data, textStatus, jqXHR)');
		        console.log(data);
		        console.log(textStatus);
		        console.log(jqXHR);
		    },
		    onFail: function(jqXHR, textStatus, errorThrown) {
		        console.log('onFail(jqXHR, textStatus, errorThrown)');
		        console.log(jqXHR.responseText);
		        console.log(textStatus);
		        console.log(errorThrown);
		    },
		    onAlways: function() {
		        console.log('onAlways()');
		    },
		    onAjax: function(action, serialize) {
		        console.log('onAjax(action, serialize)');
		        console.log(action);
		        console.log(serialize);
		    }
		});

	}

		// EDIT DEALS in table
	if($('.table-editable-deals1').length > 0){
		$('.table-editable-deals1').Tabledit({
		    url: '/deals',
		    columns: {
		        identifier: [0, 'id'],
		        editable: [
			        [1, 'date_create'], 
			        [2, 'client', $('#client').text().trim()], 
			        location.pathname.indexOf('kontragent') >= 0 ? [3, 'company', $('#company').text().trim() != false ? $('#company').text().trim() : '[]'] : [3, 'kontragent', $('#kontragent').text().trim() != false ? $('#kontragent').text().trim() : '{}'],
			        [4, 'summa'],
		        ]
		    },
		     buttons: {
		        edit: {
		            class: 'btn btn-sm btn-primary',
		            html: '<span class="mdi mdi-pencil"></span>',
		            action: 'edit'
		        },
		        delete: {
		            class: 'btn btn-sm btn-danger',
		            html: '<i class="fas fa-trash-alt"></i>',
		            action: 'delete'
		        },
		        save: {
		        	class: 'btn btn-sm btn-success',
		        	html: '<span class="mdi mdi-check"></span>',
		        	action: 'save'
		        },
		        confirm: {
		        	class: 'btn btn-sm btn-danger',
		        	html: '<span class="mdi mdi-check"></span>',
		        }
		    },
		    onDraw: function() {
		        console.log('onDraw()');
		        $('.table-editable-deals1 select.tabledit-input').select2()
		        $('.table-editable-deals1 .select2-container').hide()
		    },
		    onSuccess: function(data, textStatus, jqXHR) {
		        console.log('onSuccess(data, textStatus, jqXHR)');
		        console.log(data);
		        console.log(textStatus);
		        console.log(jqXHR);
		    },
		    onFail: function(jqXHR, textStatus, errorThrown) {
		        console.log('onFail(jqXHR, textStatus, errorThrown)');
		        console.log(jqXHR.responseText);
		        console.log(textStatus);
		        console.log(errorThrown);
		    },
		    onAlways: function() {
		        console.log('onAlways()');
		    },
		    onAjax: function(action, serialize) {
		        console.log('onAjax(action, serialize)');
		        console.log(action);
		        console.log(serialize);
		    }
		});
	}

			// EDIT USERS in table
	if($('.table-editable-users').length > 0){
		$('.table-editable-users').Tabledit({
		    url: '/users',
		    columns: {
		        identifier: [0, 'id'],
		        editable: [
			        [1, 'login'], 
			        [2, 'name'], 
			        [3, 'role', '{"admin": "admin", "operator": "operator"}'],
		        ]
		    },
		    buttons: {
		        edit: {
		            class: 'btn btn-sm btn-primary',
		            html: '<span class="mdi mdi-pencil"></span>',
		            action: 'edit'
		        },
		        delete: {
		            class: 'btn btn-sm btn-danger',
		            html: '<i class="fas fa-trash-alt"></i>',
		            action: 'delete'
		        },
		        save: {
		        	class: 'btn btn-sm btn-success',
		        	html: '<span class="mdi mdi-check"></span>',
		        	action: 'save'
		        },
		        confirm: {
		        	class: 'btn btn-sm btn-danger',
		        	html: '<span class="mdi mdi-check"></span>',
		        }
		    },
		    onDraw: function() {
		        console.log('onDraw()');
		        $('.table-editable-deals1 select.tabledit-input').select2()
		        $('.table-editable-deals1 .select2-container').hide()
		    },
		    onSuccess: function(data, textStatus, jqXHR) {
		        console.log('onSuccess(data, textStatus, jqXHR)');
		        console.log(data);
		        console.log(textStatus);
		        console.log(jqXHR);
		    },
		    onFail: function(jqXHR, textStatus, errorThrown) {
		        console.log('onFail(jqXHR, textStatus, errorThrown)');
		        console.log(jqXHR.responseText);
		        console.log(textStatus);
		        console.log(errorThrown);
		    },
		    onAlways: function() {
		        console.log('onAlways()');
		    },
		    onAjax: function(action, serialize) {
		        console.log('onAjax(action, serialize)');
		        console.log(action);
		        console.log(serialize);
		    }
		});
	}

})