<?php

use App\Helpers\FormHelper;

$title = 'Ajouter une raison';
ob_start();
?>
<div class="container pt-lg-5 pt-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-8">
           <div class="shadow rounded p-5">
             <form action="<?=URL_BASE. '/admin/addReason/'. $id?>" method="post">
                <h2 class="fw-bold">Pourquoi refusez vous cette categorie ?</h2>
                <div class="mb-3">
                    <label for="" class="form-label">Entrez votre motif</label>
                    <textarea class="form-control <?=FormHelper::errorClass('motif', $oldPost,$errors)?>" name="motif" id=""><?=$oldPost['motif'] ?? ''?></textarea>
                    <div class="invalid-feedback"><?=$errors['motif'] ?? ''?></div>
                </div>
                <button class="btn btn-primary">Ajouter</button>
            </form>
           </div>
        </div>
    </div>
</div>
<?php
$content =  ob_get_clean();
require __DIR__ .'/../layout.php';
?>