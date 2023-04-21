$(function () {
	var cfiCategTree = $('#tree-cfinflows-categories'),
		treeSearch = $('#tree-search');
		
		cfiCategTree.jstree({
			core: {
				themes: {
					// name: 'proton',
					'responsive': true,
					'icons': false,
					'variant' : 'large'
				}, 
				check_callback: true,
				data: 
					// {!! json_encode($treeData) !!}
						treeData
						// { url: route('core.categories.fetch') } 
					
				,
				strings: {  
					new_node: "HI!",  
				}  
			},

			plugins: [
				'types', 
				'dnd', 
				'wholerow', 
				'search', 
				'contextmenu', 
				'unique',
				'checkbox'
			],
			types: {
				types: {
						default: {
							icon: 'ti ti-folder'
						},
						html: {
							icon: 'ti ti-brand-html5 text-danger'
						},
						css: {
							icon: 'ti ti-brand-css3 text-info'
						},
						img: {
							icon: 'ti ti-photo text-success'
						},
						js: {
							icon: 'ti ti-brand-javascript text-warning'
						}
					} 
			},
			search: {
				show_only_matches: true,
			},
			checkbox: {
				visible: false
			}
		});


	// Search
	//---------------------------------------------
	var to = false;
	$('#tree-search').keyup(function () {
		if(to) { clearTimeout(to); }
		to = setTimeout(function () {
			var v = $('#tree-search').val();
			$('#tree-cfinflows-categories').jstree(true).search(v);
		}, 250);
	});

	$("#search-contains").click( function() {

	});

	$("#search-exactmatch").click( function() {

	});

	// Checkboxes toggle
	//----------------------------------------------
	$("a#toggle-checkbox").click( function() {
		cfiCategTree.jstree(true).toggle_checkboxes();
	});

	// Collapse/Expand Tree
	//----------------------------------------------
	$('#collapse-tree').click( function() {
		cfiCategTree.jstree('close_all');
	});
	$('#expand-tree').click( function() {
		cfiCategTree.jstree('open_all');
	});

	$('#tree-cfinflows-categories').on('create_node.jstree', function (e, data) {
		//console.log(data.node.parent);
		if(data.node.parent != '#'){
			Swal.fire({
				title: 'Enter category name',
				input: 'text',
				showCancelButton: true,
				confirmButtonText: 'Save',
				allowOutsideClick: false,
				preConfirm: function (nodeName) {
					return new Promise(function (resolve) {
							$.ajax({
									type: "POST",
									url: route('core.categories.ajaxStore'),
									dataType: "json",
									data: {
											name: nodeName,
											parent_id: data.node.parent,
											_token: $('meta[name="csrf-token"]').attr('content')
									},
									success: function (response) {
											resolve(response.data.id);
											data.instance.set_id(data.node, response.data.id);
											data.instance.set_text(data.node, response.data.name);
									},
									error: function () {
										resolve();
											Swal.showValidationMessage(
													'An error occurred while saving the category'
											);
									}
							});
					});
				}
			}).then((result) => {
				if (result.isConfirmed) {
					Swal.fire('Saved!', '', 'success')
				} else if (result.isDismissed) {
					data.instance.refresh();
				}
			});		
			
			// var nodeName = prompt("Enter category name: ");
			// // alert(nodeName);
			// $.ajax({
			// 	type: "POST",
			// 	url: route('core.categories.ajaxStore'),
			// 	dataType: "json",
			// 	data: {
			// 		name: nodeName,
			// 		parent_id: data.node.parent
			// 	},
			// 	success: function (response) {
			// 		data.instance.set_id(data.node, response.data.id);
			// 		data.instance.set_text(data.node, nodeName);
			// 	},
			// 	error: function () {
			// 		//data.instance.refresh();
			// 	}
			// });
		}
		
	});

	// AJAX call to rename a node
	$('#tree-cfinflows-categories').on('rename_node.jstree', function (e, data) {
		if(Number.isInteger(parseInt(data.node.id))){
			$.ajax({
				type: "POST",
				url: route('core.categories.ajaxUpdate',data.node.id),
				data: {
					name: data.node.text,
				},
				success: function () {
					//data.instance.refresh();
				},
				error: function () {
					//data.instance.refresh();
				}
			});
		}
	});

	$('#tree-cfinflows-categories').on('delete_node.jstree', function (e, data) {
		$.ajax({
			type: "DELETE",
			url: route('core.categories.ajaxDestroy',data.node.id),
			dataType: "json",
			data: {
				node_id: data.node.id
			},
			success: function () {
				//data.instance.refresh();
			},
			error: function () {
				data.instance.refresh();
			}
		});
	});

	$('#tree-cfinflows-categories').on('move_node.jstree', function (e, data) {
		$.ajax({
			type: 'POST',
			url: route('core.categories.ajaxUpdate',data.node.id),
			data: {
				name: data.node.text,
				parent_id: data.node.parent,
			},
			success: function (response) {
				//console.log(response.message);
			},
			error: function (response) {
				data.instance.refresh();
			}
		});
	});

	$('#add-main').on('click', function() {
		Swal.fire({
			title: 'Enter category name',
			input: 'text',
			showCancelButton: true,
			confirmButtonText: 'Save',
			allowOutsideClick: false,
			preConfirm: function (nodeName) {
				return new Promise(function (resolve) {
					$.ajax({
						type: "POST",
						url: route('core.categories.ajaxStore'),
						dataType: "json",
						data: {
								name: nodeName,
								_token: $('meta[name="csrf-token"]').attr('content')
						},
						success: function (response) {
								resolve(response.data.id);
								$('#tree-cfinflows-categories').jstree('create_node', null, {
									'id': response.data.id,
									'text': response.data.name,
									'parent': null,
								});
						},
						error: function () {
							resolve();
								Swal.showValidationMessage(
										'An error occurred while saving the category'
								);
						}
					});
				});
			}
		}).then((result) => {
			if (result.isConfirmed) {
				Swal.fire('Saved!', '', 'success')
			} else if (result.isDismissed) {
				Swal.fire('Canceled!', '', 'info')
			}
		});		
		
		// var nodeName = prompt("Enter node name: ");
		// if (nodeName) {
		// 	// $('.empty').hide();
		// 	var newId = Date.now().toString(); // create a unique ID
			
		// 	// Make the AJAX call to add the node to the database
		// 	$.ajax({
		// 			type: "POST",
		// 			url: route('core.categories.ajaxStore'),
		// 			data: {
		// 					name: nodeName,
		// 			},
		// 			success: function(response){
		// 				$('#tree-cfinflows-categories').jstree('create_node', null, {
		// 					'id': response.data.id,
		// 					'text': nodeName,
		// 					'parent': null,
		// 				});
		// 			}
		// 	});

		// }
	});

	$('#tree-cfinflows-categories').on('changed.jstree', function(e, data) {
		$('#selected-categories').val('').attr('name', 'categories');
		if(data.selected.length){
			var selectedCategories = [];
			$(data.selected).each(function(idx){
				var node = data.instance.get_node(data.selected[idx]);
				// selectedCategories.push({
				//   'text': node.text,
				//   'parent_id': node.parent
				// });
				selectedCategories.push(node.id);
			})
			$('#selected-categories').val(selectedCategories).attr('name', 'categories');
		}
	});

	$('#tree-cfinflows-categories').on('ready.jstree', function () {
		if(selectedCategoriesx){
			var jstreeInstance = $('#tree-cfinflows-categories').jstree(true);
			jstreeInstance.deselect_all();
			selectedCategoriesx.forEach(function (categoryId) {
				var node = jstreeInstance.get_node(categoryId);
				if (node) {
					jstreeInstance.check_node(node);
					var parentNode = jstreeInstance.get_node(node.parent);
        	jstreeInstance.open_node(parentNode);
				}
			});
		}
	});

});