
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
            'targets': [6], //! U slucaju /korisnici gasi kolonu "Opcije"
            'orderable': false, /* true or false */
        };
let pageLength = 10; //! Inicijalni prikaz broja po strani

var table = $('#dataTable').DataTable({
    ajax:"../get/static/korisnici.php",
    language: srpskiJezik,
    pageLength: pageLength,
    processing: true,
    columns:[
        {data: ""},
        {data: 'Ime'},
        {data: 'Prezime'},
        {data: 'Username'},
        {data: 'E-Mail'},
        {data: 'Napravljen Datuma'}
    ],
    'columnDefs': [ 
        gasenjeOrdera,//! Za gasenje sortiranja za odredjene kolone
        {
            defaultContent: "-",
            targets: "_all"
        },
        {
            //! ZA DUGMAD ZA AZURIRANJE
            "aTargets": [6],
            "mData": null,
            "mRender": function (data, type, full) {

                let firstKey = Object.keys(data)[0];

                    var string = "";
                        string +='<button class="btn btn-xs btn-secondary azurirajKorisnika" data-id='+data.id+' title="Izmeni"><i class="ri-edit-line"></i></button> '

                        string +='<button class="btn btn-xs btn-outline btn-secondary obrisi-korisnika" data-field="'+firstKey+'" data-id="'+data.id+'" title="Obriši"><i class="ri-delete-bin-line"></i></button>';
                    
                        return string;
                }

            }
        
    ],
    "scrollX": isLargerThanMobileScreen,
    "responsive": true,
});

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

$("body").on("click",".obrisi-korisnika",function(e){
    e.preventDefault();
    // var tableName = $("#tableName").val();
    var id = $(this).data('id');
    var field = $(this).data("field");

    // console.log(table);
    // console.log(id);
    // console.log(field);
    var check = confirm("Da li ste sigurni da želite da obrišete korisnika?");
    if(check){
        $.ajax({
            url: domain+"models/static/korisnik-delete.php",
            method: "post",
            data:{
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

$("body").on("click","#addNewUser",function(e){
    $("#userCreateModal").modal("toggle");
});

$("body").on("click","#userCreateModalSubmit",function(e){
    e.preventDefault();
    $("#userCreateModalForm").submit();
    $(".close").click();
});

$("body").on("click",".azurirajKorisnika",function(e){
    e.preventDefault();
    var userId = $(this).data('id');


    $("#userEditModal .modal-body").load("../get/static/edit-user-modal-print.php?id="+userId + " #userEditModalForm",function(e){
        if($("textarea[data-type='html']") != null || $("textarea[data-type='html']") != undefined)
            {
                console.log('hell');
                $("textarea[data-type='html']").each(function(index){
                    CKEDITOR.replace( this );
                });

            }

            if($('#editUserGroup') != undefined){
                $('#editUserGroup').select2();
            }

        $("#userEditModal").modal("toggle");

        

    });
});

$("body").on("click","#userEditModalSubmit",function(e){
    // var userEditForm = $("#userEditModalForm");
    var userEditForm = document.querySelector("#userEditModalForm");

    
    console.log(userEditForm);
    var formData = new FormData(userEditForm);

    $.ajax({
        url: domain+"models/static/edit-user.php",
        data: formData,     
        async: false,
        processData: false,
        contentType: false,
        method: "post",
        success:function(data){
            console.log(data);
            alert("Uspešno ste izmenili korisnika");
            $(".close").click();
            table.ajax.reload(null,false);
        },
        error: function(xhr, error){
            console.log(xhr);
            alert("Error: "+xhr.status+" - "+xhr.statusText+": "+xhr.responseText);
        }
    })
});

$(document).ready(function() {
    $('.modal-body #newUserGroup').select2();
});