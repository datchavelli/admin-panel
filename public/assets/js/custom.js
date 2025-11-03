var bra = 0;

var error = [];
console.log(table);
const domain = $("#adminDomain").val();

// console.log("aaa");

// const { table } = require('admin.js');
//! Validacija polja
	function checkForErrors()
	{
		let allErrElements = document.getElementsByClassName('errorsHidden');

		console.log(allErrElements);
	}

	function deleteBanner()
	{
		var elements = document.getElementsByClassName('btnDelete');

		for(let i=0; i<elements.length; i++)
		{
			elements[i].addEventListener('click',function(e)
			{
				e.preventDefault();
				confirm('Da li ste sigurni da zelite da obrisete ovaj baner? ');
			})
		}
	}

	function toggleChangeImg()
	{
			var btnArea = document.getElementById('newBannerArea');
			var imgArea = document.getElementById('imgArea');
			var button = document.getElementById('changeBannerNew');
			var buttonCancel = document.getElementById('changeBannerCancel');
			var image = document.getElementById('newBanner');

			if(button != null)
			{
				button.addEventListener('click',function(e)
				{
					e.preventDefault();
					let response = confirm('Da li ste sigurni da zelite da promenite ovaj baner?');

					if(response)
					{
						delete image.dataset.action;
						imgArea.classList.add("hidden");
						btnArea.classList.remove('hidden');
					}

				})
			}

			if(buttonCancel != null)
			{
				buttonCancel.addEventListener('click',function(e)
				{
					e.preventDefault();

					image.dataset.action = 'change';

					console.log(image.dataset.action);
					document.getElementById('newBanner').value = '';
					imgArea.classList.remove("hidden");
					btnArea.classList.add('hidden');
				})
			}

	}

	function validation()
	{
		var btnSubmit = document.getElementById('btnSubmit');
		var submitForma = document.getElementById('submitForm');
		var nasEl = document.getElementById('naslov');
		var urlEl = document.getElementById('url');
		var strEl = document.getElementById('stranica');
		var datumOdEl = document.getElementById('datumOd');
		var datumDoEl = document.getElementById('datumDo');
		var opis = document.getElementById('opis');
		var keywords = document.getElementById('keywords');
		var naziv = document.getElementById('naziv');
		var skr = document.getElementById('skr');
		var img = document.getElementById('newBanner');

		var platform = document.getElementsByName('platform');
		var platformStatus = '';


		var pozicije = document.getElementsByName('pozicije[]');
		var pozHidden = document.getElementById('pozicije');
		console.log(pozicije);

		var svaPolja = [nasEl,urlEl,opis,keywords,naziv,skr,datumDoEl,datumOdEl,img];

		for(let i=0; i < svaPolja.length; i++)
				{
					validationText(svaPolja[i]);
				}

		if(datumDoEl != null)
		{

			datumOdEl.addEventListener('change',function(e)
			{
				if(datumDoEl.value < datumOdEl.value)
				{
					alert('Datum "Do" ne sme biti manji od datuma "od".');
					datumDoEl.value = datumOdEl.value;
				}
			});
			datumDoEl.addEventListener('change',function(e)
			{
				if(datumDoEl.value < datumOdEl.value)
				{
					alert('Datum "Do" ne sme biti manji od datuma "od".');
					datumDoEl.value = datumOdEl.value;
				}
			})
		}

		if(submitForma != null)
		{
			submitForma.addEventListener('submit',function(e)
			{
				// console.log()
				if(document.getElementById("vet").value == "0")
				{
					e.preventDefault();
					alert("Molimo Vas izaberite veterinara.");
				}

				if(document.getElementById("naslov").value == "")
				{
					e.preventDefault();
					alert("Molimo Vas da napisete naslov.");
				}
			})
		}

	}

	function validationForm(el)
	{

		if(el != null)
		{
			let nazivPolja = el.dataset.identifikator;
			let action = el.dataset.action;

				if(el.value == '')
				{
					if(action == null)
					{
						el.classList.add("error");
						if(error.indexOf(nazivPolja) == -1)
						{
							error.push(nazivPolja);
						}
					}

				}
				else
				{
					el.classList.remove("error");
					index = error.indexOf(nazivPolja);
					console.log(index);
					if(index > -1)
					{
						error.splice(index,1);
					}
				}
		}
	}

	function validationText(el)
	{
		if(el != null)
		{
			el.addEventListener('focusout',function(e)
				{
					if(el.value == '')
					{
						el.classList.add("error");
					}
					else
					{
						el.classList.remove("error");
					}
				})
		}
	}

	function toggleType() {

		$("#always").on("change",function(e)
		{
			if($(this).is(":checked"))
			{
				$("#datumOd").val("");
				$("#datumDo").val("");
				$("#datumi").addClass("hidden");

			} else {
				$("#datumi").removeClass("hidden");

				if($(".oldDatum").length > 0)
				{
					let oldOd = $("#oldDatumOd").val();
					let oldDo = $("#oldDatumDo").val();
					$("#datumOd").val(oldOd);
					$("#datumDo").val(oldDo);
				}

				$("#datumOd").prop('required',true);
				$("#datumDo").prop('required',true);
			}

		})
	}
//! Validacija polja





if($("textarea[data-type='html']") != null || $("textarea[data-type='html']") != undefined)
	{
		console.log('hell');
		$("textarea[data-type='html']").each(function(index){
			CKEDITOR.replace( this );
		});

	}

	//! Prikaz modala prilikom dodavanja akcija
	$("body").on("click","#addNewPromo",function(e){
		e.preventDefault();
		$("#adminAddPromoModal").modal("show");
	});
	//! Zatvaranje modala.
	$("body").on("click",".close",function(e){
		e.preventDefault();
		$(".modal").modal('hide');
	});



	//! Promenom tipa akcije odredjujemo da li se pojavljuje ili sklanja deo za Poklon
	$("body").on("change","#tip-akcije",function(e){
		var value = $(this).val();

		if(value > 4){
			if(value == 5){
				$("#popust").attr("disabled","true");
				$("#poklon_cena").attr("disabled","true");
			} else {
				$("#popust").removeAttr("disabled");
				$("#poklon_cena").removeAttr("disabled");
			}
			if($("#promo-field").hasClass('hidden')){
				$("#promo-field").removeClass("hidden");
			}
		} else {
			if(!$("#promo-field").hasClass('hidden')){
				$("#promo-field").addClass("hidden");
			}
		}
	});

	//! Menjanjem popusta prikazujemo kolika bi nova cena bila
	$("body").on("change","#popust",function(e){
		var value = $(this).val();
		var regPrice = $("#reg-cena").val();

		var newPrice = regPrice - (regPrice*(value/100));

		// console.log(newPrice);

		$("#newPrice").text(newPrice);

	});

	$("body").on("change","#poklon_cena",function(e){
		var value = $(this).val();
		$("#poklon-cena-print").text(value);
	});

	function getSelectionBoundary(el, start) {
		var property = start ? "selectionStart" : "selectionEnd";
		var originalValue, textInputRange, precedingRange, pos, bookmark, isAtEnd;

		if (typeof el[property] == "number") {
			return el[property];
		} else if (document.selection && document.selection.createRange) {
			el.focus();

			var range = document.selection.createRange();
			if (range) {
				// Collapse the selected range if the selection is not a caret
				if (document.selection.type == "Text") {
					range.collapse(!!start);
				}

				originalValue = el.value;
				textInputRange = el.createTextRange();
				precedingRange = el.createTextRange();
				pos = 0;

				bookmark = range.getBookmark();
				textInputRange.moveToBookmark(bookmark);

				if (/[\r\n]/.test(originalValue)) {
					// Trickier case where input value contains line breaks

					// Test whether the selection range is at the end of the
					// text input by moving it on by one character and
					// checking if it's still within the text input.
					try {
						range.move("character", 1);
						isAtEnd = (range.parentElement() != el);
					} catch (ex) {
						log.warn("Error moving range", ex);
						isAtEnd = true;
					}
					range.moveToBookmark(bookmark);

					if (isAtEnd) {
						pos = originalValue.length;
					} else {
						// Insert a character in the text input range and use
						// that as a marker
						textInputRange.text = " ";
						precedingRange.setEndPoint("EndToStart", textInputRange);
						pos = precedingRange.text.length - 1;

						// Delete the inserted character
						textInputRange.moveStart("character", -1);
						textInputRange.text = "";
					}
				} else {
					// Easier case where input value contains no line breaks
					precedingRange.setEndPoint("EndToStart", textInputRange);
					pos = precedingRange.text.length;
				}
				return pos;
			}
		}
		return 0;
	}

	//! Dohvatanje Slekcije iz TextArea
	function getTextAreaSelection(textarea) {
		var start = getSelectionBoundary(textarea, true),
			end = getSelectionBoundary(textarea, false);

		return {
			start: start,
			end: end,
			length: end - start,
			text: textarea.value.slice(start, end)
		};
	}

	//! Funkcija za detektovanje Paste Event-a
	function detectPaste(textarea, callback) {
		$(".myp-full-loader").addClass("show");
		textarea.onpaste = function() {
			var sel = getTextAreaSelection(textarea);
			var initialLength = textarea.value.length;
			window.setTimeout(function() {
				var val = textarea.value;
				var pastedTextLength = val.length - (initialLength - sel.length);
				var end = sel.start + pastedTextLength;
				callback({
					start: sel.start,
					end: end,
					length: pastedTextLength,
					text: val.slice(sel.start, end),
					replacedText: sel.text
				});
			}, 1);
		};
	}

	// window.onload = function() {
		// console.log(table);
		var tableCust = table;
		var textareaPromo = document.getElementById("excelText");
		var textareaAdmin = document.getElementById("pasteForBulkAdd");
		// console.log(textarea);

		//! On PASTE na TextArea
		if(textareaPromo != null){
			//! Detektuj Paste i izvrsi upis u bazu
			detectPaste(textareaPromo, function(pasteInfo) {
				

				var val = textareaPromo.value;
		
				// Delete the pasted text and restore any previously selected text
				textareaPromo.value = val.slice(0, pasteInfo.start) +
					pasteInfo.replacedText + val.slice(pasteInfo.end);
				// var table = $("#dataTable").DataTable();
				// console.log(tableCust);
				// alert(pasteInfo.text);
				var pasteend = pasteInfo.text;
				var split = pasteend.split("\n");
				// splited = splited.split("\n");
				// console.log(table);
				var newArr = new Array();
				var br = 0;
					for(let i = 0; i<split.length; i++){
						split[i] = split[i].replace("\t","###"); //! Continue
					}
				// console.log("get/promo-print.php");
				// table.ajax.url("get/promo-print.php?newdata=true").load();

				var dateFrom = $("#dateFrom").val();
				var dateTo = $("#dateTo").val();
				var guid = $("#guid").val();
				var komentar = $("#komentar").val();
				var insertField = $("#insert-field").val();
				var storeSelect = $("#store-select").val();

				if(dateFrom == "" || dateTo == ""){
					alert("Morate uneti Datum!");
				} else {
					//! AJAX ?
					if(insertField == 0){
						alert("Morate izabrati polje!");
					} else {
						if(split[split.length - 1] == ""){
							split.pop();
						}
						var mURL = "";
						if(window.location.href.indexOf("admin") > -1){
							mURL = "get/admin-form-print.php";
						} else {
							mURL = "get/promo-print.php";
						}
						// console.log(split);
						// console.log(JSON.stringify(split));
						// console.log(insertField);
						console.log(JSON.stringify(split));
						$.ajax({
							url: mURL,
							data: {
								array: JSON.stringify(split),
								newdata: true,
								dateFrom: dateFrom,
								dateTo: dateTo,
								guid: guid,
								komentar: komentar,
								table: tableName,
								insertField: insertField,
								storeSelect: storeSelect
							},
							method: "POST",
							async:false,
							dataType: "json",
							// dataType: "json",
							success: function(data){
								// console.log(data);
								$(".myp-full-loader").removeClass("show");

								let print = data;
								console.log(print);
								// console.log(table.ajax.json());
								// document.getElementById('excel-content').innerHTML = print;
								// console.log()
								// var tableCust = $("#dataTable").DataTable();
								// console.log(tableCust2);
								tableCust.clear();
								let status = "true";
								for(let i = 0; i<print.length;i++){
									// console.log(print[i]);
									let printer = print[i];
									for(let j = 0; j<print[i].length;j++){
										if(typeof printer[j] === 'string' && printer[j].indexOf("Greška") > -1){
											// console.log("Pogresan");
											status = "false";
										}
									}
								}

								if(status == "true"){
									$("#closeButton").removeAttr("disabled");
									$("#closeButton").removeClass("disabled");
								} else {
									alert("Imate pogrešno unetih artikla, akcija ne može biti aktivirana. Obrišite proizvode koji su pogrešno uneti i onda možete aktivirati akciju.");
									$("#closeButton").attr("disabled");
									$("#closeButton").addClass("disabled");
									$("#removeAllMistakes").attr("disabled",false);
									$("#removeAllMistakes").removeClass("disabled");
								}
								$("#closeButton").data("isavailable",status);
								$("#closeButton").data("guid",guid);
								console.log($("#closeButton").data("isavailable"));
								console.log($("#closeButton").data("guid"));

								// tableCust.rows.add(print).draw();
								// tableCust.rows.add([
								// 	['1','2','3','4','123123a','123','123412','354123','123123']
								// 	,
								// 	['1','2','3','4','123123a','123','123412','354123','123123']
								// ]).draw();
								tableCust.rows.add(print).draw();
								if($(".errorRow").length > 0){
									$(".errorRow").parent().parent().parent().css({"background-color":"red", "color":"white"});
									// console.log($(".errorRow"));
								}
								$("#adminAddPromoModal").modal("toggle");
							},
							error: function(xhr){
								let responseText = xhr.responseText;
								console.log(responseText);
								let errorsParse = JSON.parse(responseText);
								// console.log(typeof errorsParse);
								let array = [];

								for(let o in errorsParse){
									array.push([errorsParse[o]]);
								}

								var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
								for(let i = 0; i< array.length; i++ ){
									beautifyErrors += "- "+array[i]+'\n';
								}

								alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
							}
						});
					}

						
					//! AJAX ?
				}

			});
		}

		//! Gasimo zato sto za ovaj nacin nemamo dovoljno informacija 
		// if(textareaAdmin != null){
		// 	//! Detektuj Paste i izvrsi upis u bazu
		// 	detectPaste(textareaAdmin, function (pasteInfo) {
		// 		// Extract the pasted text
		// 		var pasteend = pasteInfo.text;
			
		// 		// Split rows using \r?\n, while ensuring newlines inside cells are preserved
		// 		var rows = pasteend.split(/\r?\n/);
		// 		var sanitizedRows = rows.map(row => {
		// 			// Replace \t with a delimiter (e.g., `|`) for easier handling
		// 			return row.split('\t').map(cell => {
		// 				// Replace actual newlines inside cells with a placeholder (e.g., `\\n`)
		// 				return cell.replace(/\n/g, '\\n');
		// 			});
		// 		});
			
		// 		// Flatten the sanitized rows into a format your logic expects
		// 		var split = sanitizedRows.map(row => row.join('\t')).join('\n');
			
		// 		// AJAX setup and submission
		// 		var guid = $("#guid").val();
		// 		var komentar = $("#komentar_bulk").val();
		// 		var tableName = $("#table").val();
			
		// 		$.ajax({
		// 			url: "get/admin-bulk-add-print.php",
		// 			data: {
		// 				array: JSON.stringify(split.split('\n')), // Send as an array of rows
		// 				newdata: true,
		// 				guid: guid,
		// 				komentar: komentar,
		// 				table: tableName
		// 			},
		// 			method: "POST",
		// 			dataType: "json",
		// 			async: false,
		// 			success: function (data) {
		// 				let print = data;
			
		// 				// Clear and update table rows
		// 				tableCust.clear();
		// 				let status = "true";
		// 				for (let i = 0; i < print.length; i++) {
		// 					let printer = print[i];
		// 					for (let j = 0; j < printer.length; j++) {
		// 						if (typeof printer[j] === 'string' && printer[j].indexOf("Greška") > -1) {
		// 							status = "false";
		// 						}
		// 					}
		// 				}
			
		// 				if (status === "true") {
		// 					$("#closeButton").removeAttr("disabled").removeClass("disabled");
		// 				} else {
		// 					alert("Imate pogrešno unetih artikla, akcija ne može biti aktivirana. Obrišite proizvode koji su pogrešno uneti i onda možete aktivirati akciju.");
		// 					$("#closeButton").attr("disabled").addClass("disabled");
		// 					$("#removeAllMistakes").attr("disabled",false);
		// 					$("#removeAllMistakes").removeClass("disabled");
		// 				}
			
		// 				$("#closeButton").data("isavailable", status);
		// 				$("#closeButton").data("guid", guid);
			
		// 				// Add rows to the DataTable
		// 				tableCust.rows.add(print).draw();
			
		// 				if ($(".errorRow").length > 0) {
		// 					$(".errorRow").parent().parent().parent().addClass("alert");
		// 				}
			
		// 				$("#adminAddPromoModal").modal("toggle");
		// 			},
		// 			error: function (xhr) {
		// 				let responseText = xhr.responseText;
		// 				console.log(responseText);
			
		// 				try {
		// 					let errorsParse = JSON.parse(responseText);
		// 					let beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
		// 					for (let key in errorsParse) {
		// 						beautifyErrors += "- " + errorsParse[key] + '\n';
		// 					}
		// 					alert("Error: " + xhr.status + " - " + xhr.statusText + ": " + beautifyErrors);
		// 				} catch (e) {
		// 					alert("Unexpected error: " + responseText);
		// 				}
		// 			}
		// 		});
		// 	});
			
		// }

		$("body").on("click","#removeAllMistakes",function(e){
			var guid = $(this).data("guid");
			var check = confirm("Da li ste sigurni da zelite da obrisete sve greske?");
			if(check){
				$.ajax({
					url: window.location.href,
					data:{
						guid: guid,
						action: "delete"
					},
					method: "post",
					success: function(data){
						alert("Izaberite iz liste ponovo svoj Import.");
						window.location.reload();
					},
					error: function(xhr){
						let responseText = xhr.responseText;
						let errorsParse = JSON.parse(responseText);
						// console.log(typeof errorsParse);
						let array = [];
	
						for(let o in errorsParse){
							array.push([errorsParse[o]]);
						}
	
						var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
						for(let i = 0; i< array.length; i++ ){
							beautifyErrors += "- "+array[i]+'\n';
						}
	
	
						alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
					}
				});
			}
		});

		//! Za Dugme Zakljucaj
		$("body").on("click","#closeButton", function(e){
			e.preventDefault();
			$(".myp-full-loader").addClass("show");
			var isAvailable = $(this).data("isavailable");
			var guid = $(this).data('guid');
			var type = $(this).data("type");
			var tableName = $(this).data("table");
			if(tableName == undefined){
				tableName = "";
			}
			if(isAvailable != "false"){
				$.ajax({
					url:"/manage/models/zakljuci.php",
					method:"post",
					data:{
						guid: guid,
						type: type,
						table: tableName
					},
					success: function(data){
						console.log(data);
						console.log("Success.");
						let print = ""; //! Praznjenje Tabele.
						tableCust.rows.add(print).draw();
						tableCust.clear();
						alert("Uspešno ste zaključili stavke.");
						$("#closeButton").attr("disabled",true);
						$("#closeButton").addClass("disabled");
						$(".myp-full-loader").removeClass("show");
						// window.location.reload();
					},
					error: function(xhr){
						let responseText = xhr.responseText;
						let errorsParse = JSON.parse(responseText);
						// console.log(typeof errorsParse);
						let array = [];

						for(let o in errorsParse){
							array.push([errorsParse[o]]);
						}

						var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
						for(let i = 0; i< array.length; i++ ){
							beautifyErrors += "- "+array[i]+'\n';
						}


						alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
					}
				});
			}
		});
		// console.log("AA");
		//! Menjanje Dropdownliste za ne Zakljucane
		$("body").on("change","#neZakljucani",function(e){
			var guid = $(this).val();
			$("#removeAllMistakes").data("guid",guid);
			console.log(guid);
			if(guid != ""){
				$.ajax({
					url: "get/promo-print.php",
					method:"post",
					data:{
						reprint: true,
						guid: guid
					},
					dataType: "JSON",
					success: function(data){
						console.log(data);
						let print = data;
						tableCust.clear();
						let status = "true";
							for(let i = 0; i<print.length;i++){
								// console.log(print[i]);
								let printer = print[i];
								for(let j = 0; j<print[i].length;j++){
									// console.log(printer[j]);
									if(typeof printer[j] === 'string' && printer[j].indexOf("Greška") > -1){
										// console.log("Pogresan");
										status = "false";
									}
								}
							}

							if(status == "true"){
								$("#closeButton").removeAttr("disabled");
								$("#closeButton").removeClass("disabled");
							} else {
								alert("Imate pogrešno unetih artikla, akcija ne može biti aktivirana. Obrišite proizvode koji su pogrešno uneti i onda možete aktivirati akciju.");
								$("#closeButton").attr("disabled",true);
								$("#closeButton").addClass("disabled");
								$("#removeAllMistakes").attr("disabled",false);
								$("#removeAllMistakes").removeClass("disabled");
							}
							$("#closeButton").data("isavailable",status);
							$("#closeButton").data("guid",guid);
							console.log($("#closeButton").data("isavailable"));
							console.log($("#closeButton").data("guid"));
						tableCust.rows.add(print).draw();
						if($(".errorRow").length > 0){
							$(".errorRow").parent().parent().parent().addClass("alert");
							// console.log($(".errorRow"));
						}
					},
					error: function(xhr){
						let responseText = xhr.responseText;
						console.log(responseText);
						if(responseText != ""){
							let errorsParse = JSON.parse(responseText);
							// console.log(typeof errorsParse);
							let array = [];

							for(let o in errorsParse){
								array.push([errorsParse[o]]);
							}

							var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
							for(let i = 0; i< array.length; i++ ){
								beautifyErrors += "- "+array[i]+'\n';
							}
							alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
						} else {
							alert("Error! Ajax Call wasn't properly sent");
						}


					}
				});
			} else {
				console.log("here");
				if(!$("#closeButton").hasClass("disabled")){
					$("#closeButton").attr("disabled",true);
					$("#closeButton").addClass("disabled");
				}
				// console.log(tableCust);
				let print = "";
				tableCust.clear();
				tableCust.rows.add(print).draw();
			}
		});

		//! Delete promo Sa Greskom
		$("body").on("click",".deletePromo",function(e){
			var idartikal = $(this).data("id");
			var guid = $(this).data("guid");
			var type = $(this).data("type");
			$.ajax({
				url:"/manage/models/delete-promo.php",
				method:"post",
				data:{
					idartikal: idartikal,
					guid: guid,
					type: type
				},
				success: function(data){
					console.log(data);
					var mURL = "";
					if(window.location.href.indexOf("admin") > -1){
						mURL = "get/admin-form-print.php";
					} else {
						mURL = "get/promo-print.php";
					}
					$.ajax({
						url: mURL,
						method:"post",
						data:{
							reprint: true,
							guid: guid,
							table: tableName
						},
						dataType: "JSON",
						success: function(data){
							// console.log(data);
							let print = data;
							tableCust.clear();
							let status = "true";
								for(let i = 0; i<print.length;i++){
									// console.log(print[i]);
									let printer = print[i];
									for(let j = 0; j<print[i].length;j++){
										// console.log(printer[j]);
										if(typeof printer[j] === 'string' && printer[j].indexOf("Greška") > -1){
											// console.log("Pogresan");
											status = "false";
										}
									}
								}

								if(status == "true"){
									$("#closeButton").removeAttr("disabled");
									$("#closeButton").removeClass("disabled");
								} else {
									alert("Imate pogrešno unetih artikla, akcija ne može biti aktivirana. Obrišite proizvode koji su pogrešno uneti i onda možete aktivirati akciju.");
									$("#closeButton").attr("disabled",true);
									$("#closeButton").addClass("disabled");
								}
								$("#closeButton").data("isavailable",status);
								$("#closeButton").data("guid",guid);
								console.log($("#closeButton").data("isavailable"));
								console.log($("#closeButton").data("guid"));

							tableCust.rows.add(print).draw();
							if($(".errorRow").length > 0){
								$(".errorRow").parent().parent().parent().addClass("alert");
								// console.log($(".errorRow"));
							}
						},
						error: function(xhr){
							let responseText = xhr.responseText;
							console.log(responseText);
							if(responseText != ""){
								let errorsParse = JSON.parse(responseText);
								// console.log(typeof errorsParse);
								let array = [];

								for(let o in errorsParse){
									array.push([errorsParse[o]]);
								}

								var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
								for(let i = 0; i< array.length; i++ ){
									beautifyErrors += "- "+array[i]+'\n';
								}
								alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
							} else {
								alert("Error! Ajax Call wasn't properly sent");
							}


						}
					});
				},
				error: function(xhr){
					let responseText = xhr.responseText;
					if(responseText != ""){
							let errorsParse = JSON.parse(responseText);
							// console.log(typeof errorsParse);
							let array = [];

							for(let o in errorsParse){
								array.push([errorsParse[o]]);
							}

							var beautifyErrors = "\n Pronadjeni su sledeći problemi: \n ";
							for(let i = 0; i< array.length; i++ ){
								beautifyErrors += "- "+array[i]+'\n';
							}
							alert("Error: "+xhr.status+" - "+xhr.statusText+": "+beautifyErrors);
						}
				}
			})
		});

		// Show password
		$("body").on("click",".password-show",function(e) {
			e.preventDefault();
			$(this).toggleClass("shown");
			var type = $(this).hasClass("shown") ? "text" : "password";
			$(this).siblings('.form-control').attr("type", type);
		});
	// };


    // changeBanner();
	// deleteBanner();
	// onDelete();
	validation();
	toggleChangeImg();
	toggleType();
	checkForErrors();
