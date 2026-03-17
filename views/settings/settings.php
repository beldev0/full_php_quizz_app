<?php
use App\Helpers\FormHelper;

$img = empty($_SESSION['user']['profil']) ? 'none.png' : $_SESSION['user']['profil'];
$title = 'User Settings';
ob_start();
?>
<div class="mt-3 px-4" >
    <h1 class="fw-bold mb-3">Paramètres du compte</h1>
    <div class="mb-4 p-3 shadow-sm">
        <h2 class="fw-bold">Mon profil</h2>
        <div style="width: 150px;height:150px;" class="mb-3">
            <img src="<?= URL_BASE.'/uploads/profil/'. $img?>" alt="" class="img-fluid rounded-circle shadow">
        </div>
        <div>
            <form action="<?= URL_BASE?>/settings/updateProfil" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <input type="file" name="profil" id="" class="form-control <?=FormHelper::errorClass('profil', $oldPost, $errors)?>">
                    <div class="invalid-feedback"><?=$errors['profil'] ?? ''?></div>
                </div>
                <button type="submit" class="btn btn-primary">Changer de profil</button>
            </form> 
        </div>
    </div>
    <div class="shadow-sm p-3 rounded mb-4">
        <h2 class="fw-bold fs-3">Informations personnelles</h2>
        <form action="<?=URL_BASE?>/settings/updateInfo" method="post">
            <div class="row mb-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="" class="form-label">Firstname</label>
                    <input type="text" name="firstname" class="form-control <?= FormHelper::errorClass('firstname', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['firstname'] ?? $_SESSION['user']['firstname'] ?? '')?>">
                    <div class="invalid-feedback"><?= $errors['firstname'] ?? '';?></div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <label for="" class="form-label">Lastname</label>
                    <input type="text" name="lastname" class="form-control <?= FormHelper::errorClass('lastname', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['lastname'] ?? $_SESSION['user']['lastname'] ?? '')?>">
                    <div class="invalid-feedback"><?=$errors['lastname'] ?? '';?></div>
                </div>

                <div class="col-12 col-md-12 col-lg-4">
                    <label for="" class="form-label">Email</label>
                    <input type="text" name="email" class="form-control <?= FormHelper::errorClass('email', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['email'] ?? $_SESSION['user']['email'] ?? '')?>">
                    <div class="invalid-feedback"><?=$errors['email'] ?? '';?></div>
                </div>
            </div>
            <button class="btn btn-primary">Modifer mes infos</button>
        </form>
    </div>

    <div class="shadow-sm p-3 rounded">
        <h2 class="fw-bold fs-3">Modifer mot de passe</h2>
        <form action="<?=URL_BASE?>/settings/updatePassword" method="post">
            <div class="row mb-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="" class="form-label">Mot de passe actuel</label>
                    <input type="password" name="activepassword" class="form-control <?= FormHelper::errorClass('activepassword', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['activepassword'] ?? '')?>">
                    <div class="invalid-feedback"><?= $errors['activepassword'] ?? '';?></div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <label for="" class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="password" class="form-control <?= FormHelper::errorClass('password', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['password'] ?? $_SESSION['user']['password'] ?? '')?>">
                    <div class="invalid-feedback"><?=$errors['password'] ?? '';?></div>
                </div>

                <div class="col-12 col-md-12 col-lg-4">
                    <label for="" class="form-label">Confirmer mot de passe</label>
                    <input type="password" name="cpassword" class="form-control <?= FormHelper::errorClass('cpassword', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['cpassword'] ?? $_SESSION['user']['cpassword'] ?? '')?>">
                    <div class="invalid-feedback"><?=$errors['cpassword'] ?? '';?></div>
                </div>
            </div>
            <button class="btn btn-primary">Modifer mon mot de passe</button>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();

require VIEW_PATH . '/layout.php';
?>