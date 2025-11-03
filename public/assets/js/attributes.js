$(".delete-attr").click(function (e) {
  e.preventDefault();
  var idgr = $(this).data("idgr");
  var attid = $(this).data("attid");
  var deleteStatus = true;
  // console.log(window.location.href);

  var check = confirm("Da li ste sigurni da želite da obrišete ovaj stavku?");

  if(check){
    $.ajax({
      url: window.location.href,
      data: {
        idgr: idgr,

        attid: attid,
        deleteStatus: deleteStatus,
      },
      method:"post",
      success: function (data) {
        window.location.reload();
        // console.log(data);
      },
      error: function (xhr, ajaxOptions, thrownError) {
        console.log("Error: " + xhr.status + " " + thrownError);
      },
    });
  }
});
$("#btnBackGroupList").click(function(e)
    {
        e.preventDefault();
        var token = $("#token").val();
        window.location = "/manage/att-grupe?uses_ajax=0";
    });



$('#btnBack').click(function(e)
    {
        e.preventDefault();
        history.back();
    });

    $("body").on("keyup","#search-text-grupe",function(e){
      if(e.keyCode === 13){
        console.log("a");
        $(".search-grupe").click();
      }
    });
  
    $("body").on("keyup","#search-text-artikli",function(e){
      
      if(e.keyCode === 13){
        console.log("a");
        $(".search-text-artikli").click();
      }
    });
  
    $("body").on("click",".search-grupe",function(e){
      e.preventDefault();
      let searchText = $("#search-text-grupe").val();
      let url = window.location.href;
  
      if(url.indexOf("search") > -1){
        let newUrl = url.split('search=');
        url = newUrl[0]+'search='+searchText;
      } else {
        url = url+'&search='+searchText;
        window.location = url;
      }
  
    });
  
    $("body").on("click",".search-text-artikli",function(e){
      e.preventDefault();
      let searchText = $("#search-text-artikli").val();
      let url = window.location.href;
  
      if(url.indexOf("search") > -1){
        let newUrl = url.split('search=');
        url = newUrl[0]+'search='+searchText;
      } else {
        url = url+'&search='+searchText;
        window.location = url;
      }
  
    });

var oldValue = "";
var dataNaziv = "";

function autocomplete(inp, arr) {
  /*the autocomplete function takes two arguments,
    the text field element and an array of possible autocompleted values:*/
  var currentFocus;
  /*execute a function when someone writes in the text field:*/

  inp.addEventListener("input", function (e) {
    var a,
      b,
      i,
      val = this.value;
    /*close any already open lists of autocompleted values*/
    closeAllLists();
    //! Ja promenio da bi prikazao sve
    // if (!val) { return false;}
    currentFocus = -1;
    /*create a DIV element that will contain the items (values):*/
    a = document.createElement("DIV");
    // console.log(this.id);
    a.setAttribute("id", this.id + "autocomplete-list");
    a.setAttribute("class", "autocomplete-items");
    /*append the DIV element as a child of the autocomplete container:*/
    this.parentNode.appendChild(a);
    /*for each item in the array...*/

    for (i = 0; i < arr.length; i++) {
      /*check if the item starts with the same letters as the text field value:*/

      if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
        /*create a DIV element for each matching element:*/
        b = document.createElement("DIV");
        /*make the matching letters bold:*/
        b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
        b.innerHTML += arr[i].substr(val.length);
        /*insert a input field that will hold the current array item's value:*/
        b.innerHTML +=
          "<input type='hidden' class='hidden-value' value='" + arr[i] + "'>";
        /*execute a function when someone clicks on the item value (DIV element):*/
        b.addEventListener("click", function (e) {
          /*insert the value for the autocomplete text field:*/
          inp.value = this.getElementsByClassName("hidden-value")[0].value;
          /*close the list of autocompleted values,
                (or any other open lists of autocompleted values:*/
          closeAllLists();
        });
        a.appendChild(b);
      }
    }
  });

  inp.addEventListener("focus", function (e) {
    // console.log(oldValue);
    // console.log(inp);
    // console.log(arr);
    var a,
      b,
      i,
      val = this.value;
    /*close any already open lists of autocompleted values*/
    closeAllLists();
    //! Ja promenio da bi prikazao sve
    // if (!val) { return false;}
    currentFocus = -1;
    /*create a DIV element that will contain the items (values):*/
    a = document.createElement("DIV");
    // console.log(this.id);
    a.setAttribute("id", this.id + "autocomplete-list");
    a.setAttribute("class", "autocomplete-items");
    /*append the DIV element as a child of the autocomplete container:*/
    this.parentNode.appendChild(a);
    /*for each item in the array...*/

    for (i = 0; i < arr.length; i++) {
      /*create a DIV element for each matching element:*/
      b = document.createElement("DIV");
      /*make the matching letters bold:*/
      b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
      b.innerHTML += arr[i].substr(val.length);
      /*insert a input field that will hold the current array item's value:*/
      b.innerHTML +=
        "<input type='hidden' class='hidden-value' value='" + arr[i] + "'>";
      /*execute a function when someone clicks on the item value (DIV element):*/

      b.addEventListener("click", function (e) {
        /*insert the value for the autocomplete text field:*/
        inp.value = this.getElementsByClassName("hidden-value")[0].value;
        inp.focus();
        /*close the list of autocompleted values,
              (or any other open lists of autocompleted values:*/
        closeAllLists();
      });

      a.appendChild(b);
    }
    // console.log(a);
  });

  /*execute a function presses a key on the keyboard:*/
  inp.addEventListener("keydown", function (e) {
    var x = document.getElementById(this.id + "autocomplete-list");
    console.log(this.id);
    if (x) x = x.getElementsByTagName("div");
    if (e.keyCode == 40) {
      /*If the arrow DOWN key is pressed,
          increase the currentFocus variable:*/
      currentFocus++;
      /*and and make the current item more visible:*/
      addActive(x);
    } else if (e.keyCode == 38) {
      //up
      /*If the arrow UP key is pressed,
          decrease the currentFocus variable:*/
      currentFocus--;
      /*and and make the current item more visible:*/
      addActive(x);
    } else if (e.keyCode == 13) {
      /*If the ENTER key is pressed, prevent the form from being submitted,*/
      e.preventDefault();
      if (currentFocus > -1) {
        /*and simulate a click on the "active" item:*/
        if (x) x[currentFocus].click();
      }
    }
  });

  function addActive(x) {
    console.log(x);
    /*a function to classify an item as "active":*/
    if (!x) return false;
    /*start by removing the "active" class on all items:*/
    removeActive(x);
    if (currentFocus >= x.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = x.length - 1;
    /*add class "autocomplete-active":*/
    x[currentFocus].classList.add("autocomplete-active");
  }
  function removeActive(x) {
    /*a function to remove the "active" class from all autocomplete items:*/
    for (var i = 0; i < x.length; i++) {
      x[i].classList.remove("autocomplete-active");
    }
  }
  function closeAllLists(elmnt) {
    /*close all autocomplete lists in the document,
      except the one passed as an argument:*/
    var x = document.getElementsByClassName("autocomplete-items");
    for (var i = 0; i < x.length; i++) {
      if (elmnt != x[i] && elmnt != inp) {
        x[i].parentNode.removeChild(x[i]);
      }
    }
  }
  /*execute a function when someone clicks in the document:*/
  document.addEventListener("click", function (e) {
    // closeAllLists(e.target);
  });
}

/*An array containing all the country names in the world:*/
//! var attdata = ["Afghanistan","Albania","Algeria","Andorra","Angola","Anguilla","Antigua & Barbuda","Argentina","Armenia","Aruba","Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Belgium","Belize","Benin","Bermuda","Bhutan","Bolivia","Bosnia & Herzegovina","Botswana","Brazil","British Virgin Islands","Brunei","Bulgaria","Burkina Faso","Burundi","Cambodia","Cameroon","Canada","Cape Verde","Cayman Islands","Central Arfrican Republic","Chad","Chile","China","Colombia","Congo","Cook Islands","Costa Rica","Cote D Ivoire","Croatia","Cuba","Curacao","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea","Eritrea","Estonia","Ethiopia","Falkland Islands","Faroe Islands","Fiji","Finland","France","French Polynesia","French West Indies","Gabon","Gambia","Georgia","Germany","Ghana","Gibraltar","Greece","Greenland","Grenada","Guam","Guatemala","Guernsey","Guinea","Guinea Bissau","Guyana","Haiti","Honduras","Hong Kong","Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Isle of Man","Israel","Italy","Jamaica","Japan","Jersey","Jordan","Kazakhstan","Kenya","Kiribati","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Macau","Macedonia","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Marshall Islands","Mauritania","Mauritius","Mexico","Micronesia","Moldova","Monaco","Mongolia","Montenegro","Montserrat","Morocco","Mozambique","Myanmar","Namibia","Nauro","Nepal","Netherlands","Netherlands Antilles","New Caledonia","New Zealand","Nicaragua","Niger","Nigeria","North Korea","Norway","Oman","Pakistan","Palau","Palestine","Panama","Papua New Guinea","Paraguay","Peru","Philippines","Poland","Portugal","Puerto Rico","Qatar","Reunion","Romania","Russia","Rwanda","Saint Pierre & Miquelon","Samoa","San Marino","Sao Tome and Principe","Saudi Arabia","Senegal","Serbia","Seychelles","Sierra Leone","Singapore","Slovakia","Slovenia","Solomon Islands","Somalia","South Africa","South Korea","South Sudan","Spain","Sri Lanka","St Kitts & Nevis","St Lucia","St Vincent","Sudan","Suriname","Swaziland","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor L'Este","Togo","Tonga","Trinidad & Tobago","Tunisia","Turkey","Turkmenistan","Turks & Caicos","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom","United States of America","Uruguay","Uzbekistan","Vanuatu","Vatican City","Venezuela","Vietnam","Virgin Islands (US)","Yemen","Zambia","Zimbabwe"];

var attdata = [];
var inputsArray = document.getElementsByClassName("attdata");

function loadAutocompletes(inputsArray) {
  for (let i = 0; i < inputsArray.length; i++) {
    var inputElement = inputsArray[i];
    var inputAttId = inputElement.dataset.attid;
    mURL = "get/attdata.php?tip=attdata&idatt=" + inputAttId;
    console.log(mURL);
    $.ajax({
      url: mURL,
      async: false,
      success: function (data) {
        if (data != "") {
          attdata = data.split("|");
          attdata.pop();
          // console.log(attdata);
          /*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/
          // console.log(inputElement);
          autocomplete(inputElement, attdata);
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
        console.log("Error: " + xhr.status + " " + thrownError);
      },
    });
  }
}

$(".atributedata").on("blur", function (e) {
  var idgr = $("#idgr").val();
  var attid = $(this).data("attid");
  var hiddenInput = $(".hidden-value")[0];
  var tag = $(this).data("tag");
  var naziv = $(this).data("naziv");
  var sifra = $("#sifra").val();

  if (tag == undefined) {
    tag = "insert";
  }

  // if(hiddenInput != undefined)
  // {
  //     // var value = hiddenInput.value;
  // }
  // else{
  var value = $(this).val();
  // }

  let same = false;
  let sameNaziv = false;

  let oldValue = $(
    ".old-value[data-naziv='" + naziv + "'][data-attid='" + attid + "']"
  ).val();
  let dataNaziv = $(
    ".old-value[data-naziv='" + naziv + "'][data-attid='" + attid + "']"
  ).data("naziv");

  console.log(oldValue);
  if (oldValue != undefined && value == oldValue) {
    same = true;
  }

  if (dataNaziv != undefined && naziv == dataNaziv) {
    sameNaziv = true;
  }

  console.log(value + " = " + oldValue);
  console.log(naziv + " = " + dataNaziv);

  // console.log(same);
  // console.log(idgr);
  // console.log(attid);
  // console.log(value);
  // console.log(naziv);
  // console.log(tag);
  // console.log(sifra);

  if (value == "") {
    // alert("Ne sme biti prazno");
  } else {
    console.log(same + " " + sameNaziv);
    if (same == false && sameNaziv == true) {
      console.log(tag);
      $(
        ".old-value[data-naziv='" + naziv + "'][data-attid='" + attid + "']"
      ).val(value);

      $.ajax({
        url: window.location.href,
        async: false,
        method: "post",
        data: {
          idgr: idgr,
          attid: attid,
          value: value,
          tag: tag,
          column: naziv,
          sifra: sifra,
        },
        success: function (data) {
          if (tag == "insert") {
            window.location.reload();
            console.log(data);
          }
          loadAutocompletes(inputsArray);
          console.log(data);
        },
        error: function (xhr, ajaxOptions, thrownError) {
          console.log("Error: " + xhr.status + " " + thrownError);
        },
      });
    } else if (same == false && sameNaziv == false) {
      console.log(tag);

      $(
        ".old-value[data-naziv='" + naziv + "'][data-attid='" + attid + "']"
      ).val(value);

      $.ajax({
        url: window.location.href,
        async: false,
        method: "post",
        data: {
          idgr: idgr,
          attid: attid,
          value: value,
          tag: tag,
          column: naziv,
          sifra: sifra,
        },
        success: function (data) {
          if (tag == "insert") {
            window.location.reload();
            console.log(data);
          }
          loadAutocompletes(inputsArray);
          // console.log(data);
        },
        error: function (xhr, ajaxOptions, thrownError) {
          console.log("Error: " + xhr.status + " " + thrownError);
        },
      });
    }
  }
});

$(".atributedata").on("change", function (e) {
  $(this).focus();
});


$("body").on("click",".deleteAttFromProduct",function(e){
  e.preventDefault();
  var idattdata = $(this).data("idattdata");

  var check = confirm("Da li ste sigurni da želite da obrišete ovaj filter sa proizvoda?");


  if(check){
    $.ajax({
      url: window.location.href,
      async: false,
      method: 'post',
      data: {
        idattdata: idattdata,
        deleteAttData: true
      },
      success: function(data){
        // console.log(data);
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
  } else{
    console.log('Canceled Remove filter.');
  }


})

loadAutocompletes(inputsArray);

// console.log();
/*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/
//  autocomplete(document.getElementsByClassName("attdata"), attdata);
