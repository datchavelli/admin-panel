    //! Brojanje Karaktera
    function countChar(val, max) {
        var len = val.value.length;
        max = parseInt(max);
        if (len >= max) {
            val.value = val.value.substring(0, max);
        } else {
            let someval = max - len;
            $('#charNum').html("<span>"+someval+"</span>");
            document.getElementById("charNum").dataset.charvalue = someval;
        //   console.log($("#charNum span"));
            $("#charNum span").attr("style","transform: translateX(calc(("+someval+"/"+max+")*100%*-1))");
        //   $("#charNum").data("char-value",255 - len);
        //   console.log($("#charNum").data("char-value"));
        }
        };

    //! Brojac slova prilikom pisanja u TextBox-u
	$("body").on("keyup","textarea[data-counter='true']",function(e){
		// console.log(this);
		var max = $(this).data("max");
		countChar(this,max);
	});


	$("body").on("click","#myp-sidebar-nav", function(e){
		// var newState = true;

		var stateCheckbox = $("#myp-sidebar-nav").is(":checked");

		console.log(stateCheckbox);

		$.ajax({
			url: window.location.href,
			method: "get",
			data: {
				stateChange : true,
				newState: stateCheckbox
			},
			// async: false,
			success: function(data){
				console.log("State Changed",stateCheckbox);
				console.log(data);
			},
			error: function(xhr){
				alert("Error: "+xhr.status+" - "+xhr.statusText+": "+xhr.responseText);
			}

		})
	});

    $("body").on("change","select.filter-select2",function(e){
		var selectedValue = $(this).val();
		var column = $(this).data("column");
		var tableRows = document.querySelector("table tr");
		var headers = tableRows.querySelectorAll("th");
		var columnNumber = 0;
		headers.forEach((th, index) => {
			if(th.classList.contains(column)){
				columnNumber = index;
			}
		  });
        // Apply the global search filter for all columns
        if (selectedValue) {
            table.column(columnNumber).search(selectedValue).draw();
        } else {
            table.column(columnNumber).search('').draw(); // Reset the search if "All" is selected
        }
	});

	$("body").on("change", "input.filter-checkbox", function(e) {
		var polje = $(this).attr("name");
		var check = $(this).val();
		var columnNumber = -1;
	
		// Find the correct column index based on the class name
		var headers = document.querySelectorAll("table th");
		headers.forEach((th, index) => {
			if (th.classList.contains(polje)) {
				columnNumber = index;
			}
		});
	
		if (columnNumber !== -1) { // Ensure column index is valid
			if ($(this).is(":checked")) {
				if (check === "null") {
					// Set filter to only show rows with null or empty data in the specific column
					// table.column(columnNumber).search("^$", true, false).draw();
					table.column(columnNumber).search("Nema Podatka", true, false).draw();
				} else if(check == "0"){
					table.column(columnNumber).search("^(0|Nema Podatka)$", true, false).draw();
				}
			} else {
				// Clear the search filter for this column and redraw
				table.column(columnNumber).search("").draw();
			}
		}
	});