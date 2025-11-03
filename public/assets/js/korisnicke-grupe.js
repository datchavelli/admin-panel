
//! LOKALIZACIJA DATATABLES-a
var srpskiJezik = {
    "emptyTable":     "Nema pronadjenih podataka.",
    "info":           "Prikazivanje od _START_ do _END_ od ukupno _TOTAL_ podataka",
    "infoEmpty":      "Prikazivanje od 0 do 0 od ukupno 0 podataka",
    "search":         "Pretraži:",
    "zeroRecords":    "Nisu pronadjeni podaci sa tim parametrima",
    "paginate": {
        "first":      "Prva",
        "last":       "Poslednja",
        "next":       "Sledeća",
        "previous":   "Prethodna"
    },
    "lengthMenu":     "Prikaži _MENU_ podataka"
};

var gasenjeOrdera = {
            'targets': [3], //! U slucaju /korisnici gasi kolonu "Opcije"
            'orderable': false, /* true or false */
        };
let pageLength = 10; //! Inicijalni prikaz broja po strani

//! Inicijalizacija tabele.
var table = $('#dataTable').DataTable({
    ajax:"../get/static/korisnicke-grupe.php",
    language: srpskiJezik,
    pageLength: pageLength,
    processing: true,
    columns:[
        {data: ""},
        {data: 'Naziv'},
        {data: 'Opis'},
    ],
    'columnDefs': [ 
        gasenjeOrdera,//! Za gasenje sortiranja za odredjene kolone
        {
            defaultContent: "-",
            targets: "_all"
        },
        {
            //! ZA DUGMAD ZA AZURIRANJE
            "aTargets": [3],
            "mData": null,
            "mRender": function (data, type, full) {

                let firstKey = Object.keys(data)[0];

                    var string = "";
                        string +='<button class="btn btn-xs btn-secondary azurirajKorisnickuGrupu" data-id='+data.id+' title="Izmeni"><i class="ri-edit-line"></i></button> '

                        string +='<button class="btn btn-xs btn-outline btn-secondary obrisiKorisnickuGrupu" data-field="'+firstKey+'" data-id="'+data.id+'" title="Obriši"><i class="ri-delete-bin-line"></i></button>';
                    
                        return string;
                }

            }
        
    ],
    "scrollX": isLargerThanMobileScreen,
    "responsive": true,
});

//! Da prvi red ima brojac i brojeve
table
    .on('order.dt search.dt', function () {
        let i = 1;
 
        table
            .cells(null, 0, { search: 'applied', order: 'applied' })
            .every(function (cell) {
                this.data(i++);
            });
    })
    .draw();


//! Otvaranje modala.
$("body").on("click","#addNewGroup",function(e){
    $("#userGroupCreateModal").modal("toggle");
});

//! Pravljenje nove korisnicke grupe
//? Ovde mozemo i proveru da radimo
$("body").on("click","#userGroupCreateFormSubmit",function(e){
    e.preventDefault();
    $("#userGroupCreateForm").submit();
    $(".close").click();
});

//! Brisanje Korisnicke Grupe
$("body").on("click",".obrisiKorisnickuGrupu",function(e){
    e.preventDefault();
    var id = $(this).data('id');
    var field = $(this).data("field");
    // console.log(window.location.pathname);
    var check = confirm("Da li ste sigurni da želite da obrišete korisnicku grupu? Ukoliko imate korisnika dodatog u tu grupu on ce ostati bez iste.");
    if(check){
        $.ajax({
            url: "models/static/korisnicka-grupa-delete.php",
            method: "post",
            data:{
                table: tableName,
                id: id,
                field: field
            },
            success: function(data){
                console.log(data);
                table.ajax.reload(null,false);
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
        });
    } else {
        console.log("canceled delete");
    }

});

$("body").on("click",".azurirajKorisnickuGrupu",function(e){
    e.preventDefault();
    var groupId = $(this).data('id');


    $("#userGroupEditModal .modal-body").load("../get/static/edit-user-group-modal-print.php?id="+groupId + " #userGroupEditForm",function(e){
        if($("textarea[data-type='html']") != null || $("textarea[data-type='html']") != undefined)
            {
                console.log('hell');
                $("textarea[data-type='html']").each(function(index){
                    CKEDITOR.replace( this );
                });

            }

        $("#userGroupEditModal").modal("toggle");

        

    });
});


$("body").on("click","#groupEditFormSubmit",function(e){
    // var userEditForm = $("#userEditModalForm");
    var groupEditForm = document.querySelector("#userGroupEditForm");

    
    // console.log(userEditForm);
    var formData = new FormData(groupEditForm);

    $.ajax({
        url: "models/static/edit-group.php",
        data: formData,     
        async: false,
        processData: false,
        contentType: false,
        method: "post",
        success:function(data){
            console.log(data);
            alert("Uspešno ste izmenili korisničku grupu");
            $(".close").click();
            table.ajax.reload(null,false);
        },
        error: function(xhr, error){
            console.log(xhr);
            alert("Error: "+xhr.status+" - "+xhr.statusText+": "+xhr.responseText);
        }
    })
});