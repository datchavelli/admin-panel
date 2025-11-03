$(document).ready(function()
{
    //! Event listener za rotate elemente za cropper
    function rotateListener(cropper)
    {
        var actions = document.getElementById('actions');
        var options = {
            aspectRatio: NaN,
            preview: '.img-preview',
            ready: function (e) {
            console.log(e.type);
            },
            cropstart: function (e) {
            console.log(e.type, e.detail.action);
            },
            cropmove: function (e) {
            console.log(e.type, e.detail.action);
            },
            cropend: function (e) {
            console.log(e.type, e.detail.action);
            },
            crop: function (e) {
            var data = e.detail;
        
            console.log(e.type);
            dataX.value = Math.round(data.x);
            dataY.value = Math.round(data.y);
            dataHeight.value = Math.round(data.height);
            dataWidth.value = Math.round(data.width);
            dataRotate.value = typeof data.rotate !== 'undefined' ? data.rotate : '';
            dataScaleX.value = typeof data.scaleX !== 'undefined' ? data.scaleX : '';
            dataScaleY.value = typeof data.scaleY !== 'undefined' ? data.scaleY : '';
            },
            zoom: function (e) {
            console.log(e.type, e.detail.ratio);
            }
        };

        actions.querySelector('.docs-buttons').onclick = function (event) {
            var e = event || window.event;
            var target = e.target || e.srcElement;
            var cropped;
            var result;
            var input;
            var data;


            if (!cropper) {
            return;
            }
        
            while (target !== this) {
            if (target.getAttribute('data-method')) {
                break;
            }
        
            target = target.parentNode;
            }
        
            if (target === this || target.disabled || target.className.indexOf('disabled') > -1) {
            return;
            }
        
            data = {
            method: target.getAttribute('data-method'),
            target: target.getAttribute('data-target'),
            option: target.getAttribute('data-option') || undefined,
            secondOption: target.getAttribute('data-second-option') || undefined
            };
        
            cropped = cropper.cropped;
        
            if (data.method) {
            if (typeof data.target !== 'undefined') {
                input = document.querySelector(data.target);
        
                if (!target.hasAttribute('data-option') && data.target && input) {
                try {
                    data.option = JSON.parse(input.value);
                } catch (e) {
                    console.log(e.message);
                }
                }
            }
        
            switch (data.method) {
                case 'rotate':
                if (cropped && options.viewMode > 0) {
                    cropper.clear();
                }
        
                break;
        
                case 'getCroppedCanvas':
                try {
                    data.option = JSON.parse(data.option);
                } catch (e) {
                    console.log(e.message);
                }
        
                if (uploadedImageType === 'image/jpeg') {
                    if (!data.option) {
                    data.option = {};
                    }
        
                    data.option.fillColor = '#fff';
                }
        
                break;
            }
            console.log(cropper[data.method](data.option, data.secondOption));
            result = cropper[data.method](data.option, data.secondOption);
        
            switch (data.method) {
                case 'rotate':
                if (cropped && options.viewMode > 0) {
                    cropper.crop();
                }
        
                break;
        
                case 'scaleX':
                case 'scaleY':
                target.setAttribute('data-option', -data.option);
                break;
        
                case 'getCroppedCanvas':
                if (result) {
                    // Bootstrap's Modal
                    $('#getCroppedCanvasModal').modal().find('.modal-body').html(result);
        
                    if (!download.disabled) {
                    download.download = uploadedImageName;
                    download.href = result.toDataURL(uploadedImageType);
                    }
                }
        
                break;
        
                case 'destroy':
                cropper = null;
        
                if (uploadedImageURL) {
                    URL.revokeObjectURL(uploadedImageURL);
                    uploadedImageURL = '';
                    image.src = originalImageURL;
                }
        
                break;
            }
        
            if (typeof result === 'object' && result !== cropper && input) {
                try {
                input.value = JSON.stringify(result);
                } catch (e) {
                console.log(e.message);
                }
            }
            }
        };
    }

    //! Crop slike 
    function cropImage()
    {
     
    var $modal = $('#modal_crop');
    var crop_image = document.getElementById('sample_image');
    var cropper;
    var selectedInputFile;

    var imageId;
    var action;

    //! Event Listener za doavanje nove slike za banere
    $('.newBanner').change(function(event){
        // console.log("Hello");
        var files = event.target.files;
        var uploadedImageType = files.type;
        selectedInputFile = $(this);

        action = $(this).data('action');

        imageId = $(this).data('id');

        var done = function(url){
            crop_image.src = url;
            $modal.modal('show');
        };

        if(files && files.length > 0)
        {
            reader = new FileReader();
            reader.onload = function(event)
            {
                done(reader.result);
            };
            reader.readAsDataURL(files[0]);
        }
    });

    //! Event Listener za doavanje nove slike za generalnu upotrebu
    $('body').on('change','.newImage',function(event){
        // console.log("Hello");
        var files = event.target.files;
        var uploadedImageType = files.type;
        var fieldId = $(this).data('fieldid');
        console.log("test");
        selectedInputFile = $(this);
 
        console.log(crop_image);
        action = $(this).data('action');
 
        imageId = $(this).data('id');
 
        var done = function(url){
            crop_image.src = url;
            // $modal.addClass("show");
            $modal.removeClass("hide");
            $modal.modal("show");
            
            $("#crop").data("fieldid",fieldId);
 
            $("#cancelCrop").data("imgId",imageId);
            $("#cancelCrop").data("action",action);
 
        };
 
        if(files && files.length > 0)
        {
            reader = new FileReader();
            reader.onload = function(event)
            {
                done(reader.result);
            };
            reader.readAsDataURL(files[0]);
        }
    });
 

    $modal.on('shown.bs.modal', function() {
        cropper = new Cropper(crop_image, {
            aspectRatio: NaN,
            viewMode: 1,
            preview:'.preview',
            rotatable: true
        });
        // console.log(cropper);
        
        rotateListener(cropper);
    }).on('hidden.bs.modal', function(){
        cropper.destroy();
        cropper = null;
    });

    
    //! Klikom na dugme za zavrsetak Kropovanja (Sacuvaj)
    $('#crop').click(function(){

        canvas = cropper.getCroppedCanvas({ 
            maxWidth: 4096, 
            maxHeight: 4096
         })
        
        
        
        var id = $(this).data('id');
        
        var fieldId = $(this).data("fieldid");
        var dataText = $(".dataText");
        var memos = $('.memo');
        var hiddens = $('.hiddenPolja');

        var dataTextArr = [];
        var hiddenPolja = [];

        for(let i = 0; i<dataText.length; i++)
        {
            let datas = dataText[i];
            // console.log(datas.value);
            dataTextArr.push(datas.value);
        }

        for(let i = 0; i<memos.length; i++)
        {
            let datas = memos[i];
            dataTextArr.push(datas.value);
        }

        for(let i=0; i<hiddens.length; i++)
        {
            let datas = hiddens[i];
            hiddenPolja.push(datas.value);
        }


        //! Canvas -> u BLOB
        canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            // console.log(url);
        

            //! Nakon Ucitavanja slike 
            reader.onloadend = function() {
                var base64data = reader.result;
                // console.log(base64data);
                if(window.location.href.indexOf("banner") > -1){
                    $("#newBannerBase64").val(base64data);
                } else {
                     // console.log(base64data);
                    if(action == 'change'){
                        // $(".imgBase64[data-id='"+imageId+"']").val(base64data);
                        console.log( $(".imgBase64").filter("[data-id='"+imageId+"'][data-fieldid='"+fieldId+"']"));
                        $(".imgBase64").filter("[data-id='"+imageId+"'][data-fieldid='"+fieldId+"']").val(base64data);
                        // console.log($(".imgBase64[data-id='"+imageId+"']").val());
                    } else {
                        //! Radice ako ljudi direktno stisnu prvi slobodan, ali nece da radi ako ljudi prvo pokusaju
                        //! da dodaju prvo donju sliku pa gornju

                        // console.log($(".imgBase64").filter(`[data-action='new'][value='']`).val());
                        // $(".imgBase64[data-action='new'][value='']").first().val(base64data); 
                        console.log(fieldId);
                        $(".imgBase64").filter("[data-action='new'][data-fieldid = '"+fieldId+"']").val(base64data);
                        // console.log($(".imgBase64[data-action='new']").val()); //! Staro
                    }

                }
                
                $('#modal_crop').modal('hide');
                };

        });
    });

    //! Download - Croppa Slike
    $('#download').click(function()
    {
        canvas = cropper.getCroppedCanvas({ 
            maxWidth: 1920, 
            maxHeight: 1080
         })

         canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            // console.log(url);
        

            reader.onloadend = function() {
                var base64data = reader.result;
                // console.log(base64data);
                $("#download").attr('href',base64data);
                $('#download').click();
                };

        });
    })
    }

    //! Event Listener za brisanje podataka nakon otkazivanja Crop-a
    function cancelCrop()
    {
        $(".cancelCrop").on('click',function()
        {
            $("#newBannerBase64").val('');
            $("#newBanner").val('');
        })
        
    }
    cropImage();
    cancelCrop();

})