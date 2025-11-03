<h1 style="text-align: center; font-size: 1.5em;">my<strong>Admin Panel</strong> Prijava</h1>
<?php if(isset($_SESSION['login_attempt_message'])): ?>
    <div style="color:#555;background-color:#ffecec;border:2px solid #f5aca6;">!<?= $_SESSION['login_attempt_message'] ?>!</div>
<?php unset($_SESSION['login_attempt_message']); endif; ?>
<form 
    method="POST" 
    action="login"
    class="form-wrapper">
    <fieldset>
        <div class="row">
            <label>Korisničko ime</label>
            <input type="text" name="usrnm" placeholder="Unesite vaše korisničko ime" class="form-control">
        </div>
        <div class="row">
            <label>Lozinka</label>
            <input type="password" name="pass" placeholder="Unesite vašu lozinku" class="form-control">
        </div>
        <div class="row row-btn btn-ac-center">
            <button type="submit" class="btn btn-secondary btn-large-width btn-md" name="btnSubmit"><i class="ri-user-shared-line"></i> Prijavite se</button>
        </div>
    </fieldset>
</form>