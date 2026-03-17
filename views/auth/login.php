<?php

use App\Helpers\FormHelper;

$title = 'Login';
ob_start();
?>
<div class="row justify-content-center my-sm-5 my-0 ">
    <div class="col-12 col-md-8 col-lg-5 md-5 p-4 shadow rounded">
        <form action="<?=URL_BASE?>/login" method="post">
            <p class="alert alert-primary fw-bold text-center">Connectez vous à votre compte !</p>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?=FormHelper::errorClass('email', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['email'] ?? '')?>" name="email">
                <div class="invalid-feedback"><?=$errors['email'] ?? ''?></div>
            </div>
            
            <div class="mb-3">
                <label for="mdp" class="form-label">Password</label>
                <input type="password" class="form-control <?=FormHelper::errorClass('password', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['password'] ?? '')?>" name="password">
                <div class="invalid-feedback"><?=$errors['password'] ?? ''?></div>
            </div>

            <button type="submit" class="btn btn-primary w-100 ">Se connecter</button>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ .'/../layout.php';
?>