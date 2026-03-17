<?php

use App\Helpers\FormHelper;

$title = 'Create new quizz';
ob_start();
?>
<div class="px-5 py-4">
    <h1 class="fw-bold">Créer/Editer un Quizz</h1>
    <p>Remplissez les détails suivant pour créer ou modifier un quizz sur la plateforme</p>
    <div class="container-fluid mt-4">
        <div class="row g-5">
            <div class="col-12 col-lg-6">
                <?php if(!empty($categories)) :?>
                    <div class="p-3 shadow rounded">
                        <form action="<?=str_contains($_SERVER['REQUEST_URI'], 'editQuizz') ? URL_BASE .'/editQuizz/'. $id : URL_BASE.'/createQuizz/newQuizz'?>" method="post" enctype="multipart/form-data">
                            <p class='fw-bold'>Ajouter un nouveau quizz</p>
                            <div class="mb-3">
                                <label for="">Nom du quizz</label>
                                <input type="text" name="title" value="<?= htmlentities($oldPost['title'] ?? '')?>" class="form-control <?= FormHelper::errorClass('title', $oldPost, $errors)?>">
                                <div class="invalid-feedback"><?= $errors['title'] ?? ""?></div>
                            </div>

                            <div class="mb-3">
                                <label for="">Description</label>
                                <textarea name="description" id="" class="form-control <?= FormHelper::errorClass('description', $oldPost, $errors)?>" style="resize: none;"><?= htmlentities($oldPost['description'] ?? '')?></textarea>
                                <div class="invalid-feedback"><?= $errors['description'] ?? ''?></div>
                            </div>

                            <div class="mb-3">
                                <label for="">Niveau de difficulté</label>
                                <select name="level" id="" class="form-select">
                                    <?php foreach(['Facile', 'Moyen', 'Difficile'] as $x) :?>
                                        <option value="<?=$x?>" <?= (!empty($oldPost['level']) && $oldPost['level'] == $x) ? 'selected' : null ?>><?=$x?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>

                            <div class="mb-3">
                               <p>Choisisssez une catégorie </p>
                                <?php foreach($vcategories as $category):?>
                                    <div class="form-check">
                                        <input type="radio" name="category_id" id="<?=$category['title']?>" class="form-check-input" value="<?=$category['id']?>" <?php
                                            if(!empty($oldPost['category_id'])) {
                                                if($oldPost['category_id'] == $category['id']) {
                                                    echo 'checked';
                                                }
                                            }
                                             ?>>
                                        <label for="<?=$category['title']?>"><?=$category['title']?></label>
                                    </div>    
                                <?php endforeach;?>    
                                <?php if(!empty($uvcategories)) :?>
                                    <span>Catégorie pas encore validé</span>
                                    <?php foreach($uvcategories as $category):?>
                                        <div class="form-check">
                                            <input type="radio" name="category_id" id="<?=$category['title']?>" class="form-check-input" value="<?=$category['id']?>" <?php
                                            if(!empty($oldPost['category_id'])) {
                                                if($oldPost['category_id'] == $category['id']) {
                                                    echo 'checked';
                                                }
                                            }
                                             ?>>
                                            <label for="<?=$category['title']?>"><?=$category['title']?></label>
                                        </div>        
                                    <?php endforeach;?>
                                <?php endif;?>
                                <div class="fs-6 text-danger"><?=$errors['category'] ?? '';?></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="" class="form-label">Choisir un poster</label>
                                <input type="file" name="poster" id="" class="form-control <?=FormHelper::errorClass('poster', $oldPost, $errors)?>"> 
                                <div class="invalid-feedback"><?=$errors['poster'] ?? ""?></div>
                            </div>
                            <button type="submit" class="btn btn-primary">Commencer à éditer</button>
                        </form>
                    </div>
                <?php else :?>
                    <p class="fw-semibold">Aucune catégorie définie.<br>Créer une catégorie pour commencer à éditer</p>
                <?php endif;?>    
            </div>

            <div class="col-12 col-lg-6">
                <div class="p-4 shadow rounded">
                    <form action="<?= !str_contains($_SERVER['REQUEST_URI'], 'editCategory') ? URL_BASE. '/createQuizz/addCategory' : URL_BASE .'/createQuizz/editCategory/' . $c?>" method="post">
                        <p class='fw-bold'>Ajouter une nouvelle catégorie</p>
                        <div class="mb-3">
                            <label for="">Nom de la categorie</label>
                            <input type="text" name="cname" value="<?=htmlentities($oldPost['cname'] ?? '')?>" class="form-control <?= FormHelper::errorClass('cname', $oldPost, $errors)?>">
                            <div class="invalid-feedback"><?= $errors['cname'] ?? ''?></div>
                        </div>

                        <button type="submit" class="btn btn-primary">Soumettre</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>