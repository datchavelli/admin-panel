var br = 0;
var error = [];

	/*! ----- DATATABLES SETOVI ----- */

		var srpskiJezik = {
			"emptyTable":     "Nema pronađenih podataka.",
			"info":           "Prikazivanje od _START_ do _END_ od ukupno _TOTAL_ podataka",
			"infoEmpty":      "Prikazivanje od 0 do 0 od ukupno 0 podataka",
			"search":         "Pretraži:",
			"zeroRecords":    "Nisu pronađeni podaci sa tim parametrima",
			"paginate": {
				"first":      "Prva",
				"last":       "Poslednja",
				"next":       "Sledeća",
				"previous":   "Prethodna"
			},
			"lengthMenu":     "Prikaži _MENU_ podataka"
		};

		var gasenjeOrdera;


		const isLargerThanMobileScreen = ($(window).width() > 480) ? false : true;
		var id_panel = $("#admin_panel_id").val();
		var urlName = $("#admin_panel_url").val();
		var actionsAll = $("#actionsAll").val();

		function getHeaders() {
			var result;
			if(id_panel != undefined){
				$.ajax({
					url:"/manage_v3/public/getHeaders/"+id_panel,
					method: "get",
					dataType: "json",
					async:false,
					data:{
						id_panel: id_panel
					},
					success: function(data){
						// console.log(data);
						result = data;
					},
					error: function(xhr,error){
						// alert("Došlo je do greške!");
						if(window.location.href.indexOf("slike") == -1){
							alert("Error: "+xhr.status+" - "+xhr.statusText+": "+xhr.responseText);
						}
					}
				});
				return result;
			} return 0;
		}

		var headersAll = getHeaders();
		var headers = [];
		if(headersAll != null){
			var brHead = 1;
			Object.keys(headersAll).forEach(key => {
					if(headersAll[key].show_in_table != undefined){
						return;
					}
					headers[brHead] = { mData: headersAll[key].polje, className: headersAll[key].polje };
					brHead++;
			});
		}


		var br = 0;
		console.log(headers);
			var headersLength = headers.length;
			var table = $('#dataTable').DataTable({
				ajax: "/manage_v3/public/getData/"+id_panel,
				processing: true,
				// serverSide: true,
				pageLength: 10,
				columns: headers,
				order: [],
				language: srpskiJezik,
				columnDefs: [
					{
						orderable: false,
						// className: 'select-checkbox',
						className: 'row-counter',
						targets: 0
					},
					{
						orderable: false,
						// className: 'select-checkbox',
						className: 'edit',
						targets: headersLength
					},
					{
						//! ZA CHECKBOX-ove
						"aTargets": [0],
						"mData": null,
						"mRender": function (data, type, full) {
							// br++;
							// console.log();
							if(window.location.href.indexOf("form") == -1){
							if(data.sifra != undefined || data.sifra != null){
								return "<input type='checkbox' class='elementCheck' data-id='"+data.id+"' value='"+data.sifra+"'>";
							} else {
								return "<input type='checkbox' class='elementCheck' data-id='"+data.id+"' value='"+data.id+"'>";
							}
							} else {
								return "<input type='checkbox' class='elementCheck' data-id='"+data+"' value='"+data+"'>";
							}
						}
					},
					{
						//! ZA DUGMAD ZA AZURIRANJE
						"aTargets": [headersLength],
						"mData": null,
						"mRender": function (data, type, full) {

							let firstKey = Object.keys(data)[0];
							// console.log(firstKey);
							if(window.location.href.indexOf("artikal")>-1){
								firstKey = "idartikal";
							}
							if(window.location.href.indexOf("grupe")>-1 || window.location.href.indexOf("kategorije")>-1){
								firstKey = "category_id";
							}
							// console.log(full);
							var string = "";
							if(window.location.href.indexOf("form") == -1){
								if(actionsAll.includes("update")){
									string +='<button class="btn btn-xs btn-secondary azuriraj" data-modal-title="Izmeni stavku" data-bs-target=\"#dynamicModal1\" data-bs-toggle=\"modal\" data-type="edit" data-id='+data.id+' title="Izmeni"><i class="ri-edit-line"></i></button> '
								}
								if(actionsAll.includes("delete")){
									string +='<button class="btn btn-xs btn-outline btn-secondary obrisi" data-field="'+firstKey+'" data-id="'+data.id+'" title="Obriši"><i class="ri-delete-bin-line"></i></button>';
								}
							}

							return string;
						}
					},
					{
						//! ZA SVE KOLONE
						targets: "_all",
						"mData": null,
						"mRender": function (data, type, full, meta) {
							  // Get the column index
							  let columnIndex = meta.col;

							  // Access the column headers configuration
							  let columnConfig = table.settings()[0].aoColumns[columnIndex];
					  
							  // Get the header name or title
							  let headerName = columnConfig.sTitle || columnConfig.data;
							var main_project_location = $("#main_project_location").val();
							var main_project_url = $("#main_project_url").val();
							if(data == null || data == ''){
								return "Nema Podatka"; //! AKO NEMA PODATAK U BAZI
							} else {
								if(typeof data == "string" && data.indexOf("assets") > -1 && data.length < 100){ //! ZA SLIKE
									console.log(main_project_url+data);
									return "<div class='img-holder'><img src='"+main_project_url+data+"' alt='' onerror=\"this.onerror=null;this.src='assets/img/no_image.webp';\" class='img-thumb'><img src='"+main_project_url+data+"' alt='' onerror=\"this.onerror=null;this.src='/assets/img/no_image.webp';\"  class='img-larger'></div>";
								} else {
									if(data != null && data.length > 100){ //! ZA DUGACKE OPISE
										return data.slice(0,100)+"...";
									} else {
										return data; //! VRACA OBICAN PODATAK
									}
								}
								// return data;
							}
						}
					}

				],
				select: {
					style: 'os',
					selector: 'td:first-child'
				},
				});

			// module.exports = {table};
			// console.log(table);

	function guidDZ(data = null) {
		// Generate 16 bytes of random data if no data is passed in
		if (data === null) {
			data = new Uint8Array(16);
			window.crypto.getRandomValues(data);
		}
	
		// Set version to 0100 (UUID v4)
		data[6] = (data[6] & 0x0f) | 0x40;
		// Set bits 6-7 to 10
		data[8] = (data[8] & 0x3f) | 0x80;
	
		// Convert to hexadecimal and format the UUID
		const hex = Array.from(data).map(byte => byte.toString(16).padStart(2, '0')).join('');
		return `${hex.substr(0, 8)}-${hex.substr(8, 4)}-${hex.substr(12, 4)}-${hex.substr(16, 4)}-${hex.substr(20, 12)}`;
	}
	

	$('.dataTables_length').addClass('bs-select');

	$("body").on("click","#primerExcela",function(e){
		e.preventDefault();
		window.location.href = 'download/import-artikala';
	});


	$("body").on("click","#reload-table",function(e){
		e.preventDefault();
		table.ajax.reload();
	});

	document.addEventListener('DOMContentLoaded', () => {
		document.addEventListener('show.bs.modal', function (event) {
			$(".myp-full-loader").addClass("show");
			const modal = event.target; // Get the specific modal being opened
			const button = event.relatedTarget;
			const modalId = button.getAttribute('data-id');
			const type = button.getAttribute("data-type");
	
			// Update modal title dynamically
			const modalTitle = button.getAttribute('data-modal-title') || 'Dynamic Modal';
			modal.querySelector('.modal-title').textContent = modalTitle;
	
			// Fetch dynamic content via AJAX
			fetch(`/manage_v3/public/modal/${type}${urlName}/${modalId}`)
				.then(response => response.text())
				.then(content => {
					if(type != "bulk"){
						modal.querySelector('.modal-body').innerHTML = content;
					}else {
						$("#guid").val(guidDZ());
					}
					
					// Ensure initialization only after content is fully loaded
					initializeDynamicElements(modal);
					$(".myp-full-loader").removeClass("show");
				})
				.catch(error => {
					console.error('Error loading modal content:', error);
					modal.querySelector('.modal-body').innerHTML = '<p>Error loading content.</p>';
				});
		});
	
		function initializeDynamicElements(modal) {
			// Initialize CKEditor for textareas inside the modal
			modal.querySelectorAll("textarea[data-type='html']").forEach(textarea => {
				if (CKEDITOR.instances[textarea.name]) {
					CKEDITOR.instances[textarea.name].destroy();
				}
				CKEDITOR.replace(textarea);
			});
	
			// Initialize Select2 for select elements inside the modal
			$(modal).find("select[data-type='select2-ini']").each(function () {
				$(this).select2();
			});
		}
	});
	
	function initializeDynamicElements(modal) {
        // Initialize CKEditor for textareas inside the modal
        modal.querySelectorAll("textarea[data-type='html']").forEach(textarea => {
            if (CKEDITOR.instances[textarea.name]) {
                CKEDITOR.instances[textarea.name].destroy();
            }
            CKEDITOR.replace(textarea);
        });

        // Initialize Select2 for select elements inside the modal
        $(modal).find("select[data-type='select2-ini']").each(function () {
            $(this).select2();
        });
    }

	function reloadModalContent(modal,dataid) {
		var modalId = dataid;
		var type = modal.querySelector("[data-type]").getAttribute("data-type");
		type = "edit";
	
		fetch(`/manage_v3/public/modal/${type}${urlName}/${modalId}`)
			.then(response => response.text())
			.then(content => {
				modal.querySelector('.modal-body').innerHTML = content;
				initializeDynamicElements(modal);
			})
			.catch(error => {
				console.error('Error reloading modal content:', error);
			});
	}
	
	
	
	  


	var checkedItems = []; //! PROMENLJIVA ZA CHECKBOXOVE!!!!!

	//! Check All dugme za CheckBox-ove
	$("body").on("change","#checkAll",function(e){

		var status = $(this).is(":checked");
		var checkedElements = $(".elementCheck");

		if(status){
			$(".elementCheck").prop("checked", true);
			for(let i = 0; i < checkedElements.length; i++){
				let el = checkedElements[i];
				// console.log(checkedElements[i].dataset.id);
				if($.inArray(el.dataset.id,checkedItems) == -1 ){
					checkedItems.push(parseInt(el.dataset.id));

				}
			}
		} else {
			$(".elementCheck").prop("checked", false);

			checkedItems = [];
		}

		// console.log(checkedItems);

		if(checkedItems.length > 0){
			$(".myp-top-multiselected").removeClass("hideit");
		} else {
			$(".myp-top-multiselected").addClass("hideit");

		}
	});

	function cancelChangeImgButton(oldHTML){
		$("body").on("click",".cancelImgChange",function(e){
			e.preventDefault();
			let parent = $(this).parent();
			parent.html(oldHTML);
		})
	}
	//! Za menjanje dugmeta u input type file
	$("body").on("click",".changeImage",function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var imageField = $(this).data("imagefield");
		var dataId = $(this).data("dataid");
		var parent = $(this).parent();
		var oldHTML = parent.html();
		var imgTable = $(this).data('imgtable');
		var fieldid = $(this).data('fieldid');
		var dataType = $(this).data("type");

		if(fieldid == undefined){
			fieldid = "";
		}
		var changeButton = "<div class=\"img-change\"><input type='file' data-fieldid='"+fieldid+"' data-imgtable='"+imgTable+"' data-id='"+id+"' data-action='change' class='changeImg newImage form-control form-white form-xs' name='changeImg'>";
		console.log(fieldid);
		if(fieldid == ""){
			changeButton += "<input type='hidden' data-fieldid='"+fieldid+"' data-id='"+id+"' name='imgBase64_"+id+"' class='imgBase64'> ";
		} else {
			changeButton += "<input type='hidden' data-fieldid='"+fieldid+"' data-id='"+id+"' name='imgBase64_"+id+"_"+fieldid+"' class='imgBase64'> ";
		}
		changeButton += "<input type='hidden' name='imageId[]' value='"+id+"'> ";
		changeButton += "<input type='hidden' name='fieldsId[]' value ='"+fieldid+"' > ";
		if(dataType != undefined){
			changeButton += "<button class='btn btn-xs btn-primary submitImgChange' data-imagefield='"+imageField+"' data-dataid='"+dataId+"' data-imageid='"+id+"' data-imgtable='"+imgTable+"' title='Promeni sliku'><i class=\"ri-check-double-line\"></i></button></div>";
		}
		changeButton += "<button class='btn btn-xs btn-danger cancelImgChange' title='Odustani od promene slike'><i class=\"ri-close-line\"></i></button></div>";
		if(confirm("Da li ste sigurni da želite da promenite sliku?")){
			parent.html(changeButton);
			cancelChangeImgButton(oldHTML);
		}
	});

	$("body").on("click",".submitImgChange",function(e){
		e.preventDefault();
		var imageId = $(this).data("imageid");
		var dataId = $(this).data("dataid");
		var imageField = $(this).data("imagefield");
		var imageTable = $(this).data("imgtable");
		var image = $("input.changeImg[data-id='"+imageId+"']")[0].files[0];
		console.log(image);
		var formData = new FormData();
		var url = $("#admin_panel_url").val();
		formData.append('image', image);
		formData.append('imageId',imageId);
		formData.append('imgTable',imageTable);
		formData.append('imgField',imageField);

		$.ajax({
			url:"/manage_v3/public"+url+"/image/save/"+imageId+"/edit",
			data:formData,
			method:"post",
			processData: false,
			contentType: false,
			success: function(data){
				console.log("Success",data);
				var modal = document.querySelector('.modal.show');
				if (modal) {
					reloadModalContent(modal,dataId);
				}
				table.ajax.reload(null,false);
			},
			error: function(xhr){
				let responseText = xhr.responseText;
				if(responseText != ""){
					console.log(responseText);
						alert("Error: "+xhr.status+" - "+xhr.statusText);
					}
			}
		})
	});

	$("body").on("click","#dodajElement",function(e){
		var formContent = $("form#dodajForma")[0];
		var formData = new FormData(formContent);
		var url = $("#admin_panel_url").val();
		if($("textarea[data-type='html']") != null || $("textarea[data-type='html']") != undefined)
		{
			$("textarea[data-type='html']").each(function(index){
				formData.append(this.name, CKEDITOR.instances[this.id].getData());
			});
		}
		$(".myp-full-loader").addClass("show");
		$.ajax({
			url:"/manage_v3/public"+url+"/save",
			method:"post",
			data: formData,
			async: false,
			processData: false,
			contentType: false,
			success: function(data){
				console.log("Success",data);
				// alert("Sent");
				$(".close").click();
				table.ajax.reload(null,false);
				$(".myp-full-loader").removeClass("show");
			},
			error: function(xhr){
				let responseText = xhr.responseText;
				if(responseText != ""){
					console.log(responseText);
						alert("Error: "+xhr.status+" - "+xhr.statusText);
					}
			}
		});
	});

	$("body").on("click","#azuriraj",function(e){
		var formContent = $("form#azurirajForma")[0];
		var formData = new FormData(formContent);
		var url = $("#admin_panel_url").val();
		if($("textarea[data-type='html']") != null || $("textarea[data-type='html']") != undefined)
		{
			$("textarea[data-type='html']").each(function(index){
				formData.append(this.name, CKEDITOR.instances[this.id].getData());
			});

		}
		console.log("/manage_v3/public"+url+"/save");
		$(".myp-full-loader").addClass("show");
		$.ajax({
			url:"/manage_v3/public"+url+"/save",
			method:"post",
			data: formData,
			async: false,
			processData: false,
			contentType: false,
			success: function(data){
				console.log("Success",data);
				// alert("Sent");
				$(".close").click();
				table.ajax.reload(null,false);
				$(".myp-full-loader").removeClass("show");
			},
			error: function(xhr){
				let responseText = xhr.responseText;
				if(responseText != ""){
					console.log(responseText);
						alert("Error: "+xhr.status+" - "+xhr.statusText);
					}
			}
		});
	});

	$("body").on("click",".obrisi",function(e){
		e.preventDefault();
		var id = $(this).data("id");
		var field = $(this).data("field");
		var url = $("#admin_panel_url").val();

		var check = confirm("Da li ste sigurni da želite da obrišete ovu stavku?");
		if(check)
		{
			$(".myp-full-loader").addClass("show");
			$.ajax({
				url:"/manage_v3/public"+url+"/remove",
				method:"post",
				data: {
					id: id,
					field:field
				},
				async: false,
				contentType: 'application/x-www-form-urlencoded', // Explicitly set content type
				success: function(data){
					console.log("Success",data);
					table.ajax.reload(null,false);
					$(".myp-full-loader").removeClass("show");
				},
				error: function(xhr){
					let responseText = xhr.responseText;
					if(responseText != ""){
						console.log(responseText);
							alert("Error: "+xhr.status+" - "+xhr.statusText);
						}
				}
			});
		}
	});

	$("body").on("click",".deleteImage",function(e){
		e.preventDefault();
		var check = confirm("Da li ste sigurni da zelite da obrisete ovu sliku?");
		if(check){
			$(".myp-full-loader").addClass("show");
			var imgTable = $(this).data("imgtable");
			var imageId = $(this).data("id");
			var elementId = $(this).data("elementid");
			var url = $("#admin_panel_url").val();
	
			var formData = new FormData();
			formData.append("imgTable",imgTable);
			formData.append("elementId",elementId);
			
			$.ajax({
				url:"/manage_v3/public"+url+"/image/remove/"+imageId,
				method:"post",
				data: formData,
				processData: false,
				contentType: false,
				success: function(data){
					console.log("Success",data);
					var modal = document.querySelector('.modal.show');
					if (modal) {
						reloadModalContent(modal,elementId);
					}
					table.ajax.reload(null,false);
					$(".myp-full-loader").removeClass("show");
				},
				error: function(xhr){
					let responseText = xhr.responseText;
					if(responseText != ""){
						console.log(responseText);
							alert("Error: "+xhr.status+" - "+xhr.statusText);
						}
				}
			});
		}

	});

	$("body").on("change",".newImage",function(e){
		var action = $(this).data('action');
		var type = $(this).data('type');
		if(action == 'new' && type != "standalone"){
				var check = confirm("Da li ste sigurni da zelite da ubacite ovu sliku?");
				if(check){
				$(".myp-full-loader").addClass("show");
				var imgTableFields = $(this).data("imgtablefields");
				var imgTable = $(this).data("imgtable");
				var dataId = $("#dataId").val();
				var image = $(this)[0].files[0];
				var insertField = $(this).data('insertfield');
				var imageField = $(this).data("imagefield");
				var url = $("#admin_panel_url").val();
				var mainTable = $(this).data("maintable");
	
				var formData = new FormData();
				formData.append("imgTableFields",imgTableFields);
				formData.append("imgTable",imgTable);
				formData.append("image",image);
				formData.append("insertField",insertField);
				formData.append("imgField",imageField);
				formData.append("mainTable",mainTable);
	
				$.ajax({
					url:"/manage_v3/public"+url+"/image/save/"+dataId+"/insert",
					data:formData,
					method:"post",
					processData: false,
					contentType: false,
					success: function(data){
						console.log("Success",data);
						var modal = document.querySelector('.modal.show');
						if (modal) {
							reloadModalContent(modal,dataId);
						}
						table.ajax.reload(null,false);
						$(".myp-full-loader").removeClass("show");
					},
					error: function(xhr){
						let responseText = xhr.responseText;
						if(responseText != ""){
							console.log(responseText);
								alert("Error: "+xhr.status+" - "+xhr.statusText);
							}
					}
				})
	
			}
		}
	});

	$("body").on("click","#dodajElementBulk",function(e){
		e.preventDefault();
		var komentar = $("#komentar_bulk").val();
		var excelData = $("#excelData").val();
		var guid = guidDZ();
		var url = $("#admin_panel_url").val();
		$(".myp-full-loader").addClass("show");

		var formData = new FormData();
		formData.append("komentar",komentar);
		formData.append("excelData",excelData);
		formData.append("guid",guid);

		$.ajax({
			url:"/manage_v3/public"+url+"/bulk-insert/artikli",
			method:"post",
			data:formData,
			processData: false,
			contentType: false,
			success: function(data){
				console.log("Success",data);
				$(".myp-full-loader").removeClass("show");
			},
			error: function(xhr){
				let responseText = xhr.responseText;
				if(responseText != ""){
					console.log(responseText);
						alert("Error: "+xhr.status+" - "+xhr.statusText);
					}
			}
		});
	});
