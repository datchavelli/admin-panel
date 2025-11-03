<footer class="myp-foot">
		<div class="myp-help">
			<a href="myAdmin-Panel-korisnicko-uputstvo.pdf" target="_blank" class="myp-help-link" title="Pogledajte i konsultujte korisničko uputstvo"><i class="ri-question-line"></i></a>
		</div>
        <p><span>myAdmin Panel version v3</span><br>&copy; myOffice, All rights reserved.</p>
    </footer>
    <script
        src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8="
        crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.js" integrity="sha512-ZK6m9vADamSl5fxBPtXw6ho6A4TuX89HUbcfvxa2v2NYNT/7l8yFGJ3JlXyMN4hlNbz0il4k6DvqbIW5CCwqkw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
            if($('.select2-filter') != undefined){
                $('.select2-filter').select2();   
            }
    </script>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script src="<?= $GLOBALS['config']['base_path'] ?>/assets/js/admin.js"></script>
    <?php
    // var_dump($_SESSION['error']);
    if(isset($_SESSION['error']) && $_SESSION['error'] != NULL):?>
    <?php if(is_array($_SESSION['error'])): ?>
        <?php foreach($_SESSION['error'] as $error): ?>
            <input type='hidden' class='errorsHidden' value='<?= $error ?>'/>
        <?php endforeach; ?>
    <?php else: ?>
        <input type='hidden' class='errorsHidden' value='<?= $_SESSION['error'] ?>'/>
    <?php endif; ?>
    <script>
        var err = document.getElementsByClassName('errorsHidden');
        if(err.length > 0 )
        {
            for(let i = 0; i<err.length; i++)
            {
                alert(err[i].value);
            }
        }
    </script>
    <?php endif; ?>
    
    <?php unset($_SESSION['error']); ?>

    <div class="myp-full-loader">
        <div class="loader"></div>
    </div>
</body>
</html>