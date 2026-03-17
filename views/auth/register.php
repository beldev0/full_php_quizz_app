<?php

use App\Helpers\FormHelper;

$title =  "Register";
ob_start();
?>
    <div class="row justify-content-center my-sm-5 my-3">
        <div class="col-10 col-md-8 col-lg-5 p-md-5 p-4 shadow rounded">
            <form action="<?=URL_BASE?>/register" method="post">
            <?php if(!$haveAdmin) :?>
                <p class="alert alert-primary fw-bold text-center">Créer le compte admin pour continuer !</p>
            <?php else :?>
                <p class="alert alert-primary fw-bold text-center">Veuillez renseigner champs suivants</p>
            <?php endif;?>

            <div class="mb-3">
                <label for="firstname" class='form-label'>Firstname</label>
                <input type="text" name="firstname" class="form-control <?=FormHelper::errorClass('firstname', $oldPost, $errors)?>"  value="<?= htmlentities($oldPost['firstname'] ?? "")?>">
                <div class='invalid-feedback'><?= $errors['firstname'] ?? '';?></div>
            </div>
            
            <div class="mb-3">
                <label for="lastname" class="form-label">Lastname</label>
                <input type="text" class="form-control <?=FormHelper::errorClass('lastname', $oldPost, $errors)?> " name="lastname" value="<?= htmlentities($oldPost['lastname'] ?? "")?>">
                <div class='invalid-feedback'><?= $errors['lastname'] ?? '';?></div>
            </div>
            
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class='form-control  <?=FormHelper::errorClass('email', $oldPost, $errors)?>' name="email" value="<?= htmlentities($oldPost['email'] ?? "")?>">
                <div class='invalid-feedback'><?= $errors['email'] ?? '';?></div>
            </div>

            <div class="mb-3">
                <label for="">Password</label>
                <input type="password" class="form-control <?=FormHelper::errorClass('password', $oldPost, $errors)?>" name="password" value="<?= htmlentities($oldPost['password'] ?? "")?>">
                <div class='invalid-feedback'><?= $errors['password'] ?? '';?></div>
            </div>

            <div class="mb-3">
                <label for="">Password confirmation</label>
                <input type="password" class="form-control  <?=FormHelper::errorClass('cpassword', $oldPost, $errors)?>" name="cpassword" value="<?= htmlentities($oldPost['cpassword'] ?? "")?>">
                <div class='invalid-feedback'><?= $errors['cpassword'] ?? '';?></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Créer mon compte </button>
            </form>
        </div>
    </div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>