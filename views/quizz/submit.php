<?php

use App\Helpers\FormHelper;

$title = "Quizz soumis";
ob_start();
?>
<div class="container pt-lg-5 pt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 shadow  p-4 rounded">
            <h1>Aperçu du quizz</h1>
            <div class="accordion mb-3" id="quizzInfo">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#item1">
                           Quizz Info
                        </button>
                    </h2>
                    <div id="item1" class="accordion-collapse collapse" data-bs-parent='#quizzInfo'>
                        <div class="accordion-body">
                            <h3><?=$quizz['quizz_title']?></h3>
                            <p><?=$quizz['description']?></p>
                            <div class="d-flex justify-content-between">
                                <span><strong>Niveau : </strong><?=$quizz['level']?></span>
                                <span><strong>Categorie : </strong><?=$quizz['category_title']?></span>
                            </div>
                            <div>
                                <img src="<?=!empty($quizz['poster']) ? URL_BASE .'/uploads/quizz/'. $quizz['poster'] : URL_BASE. '/uploads/quizz/quizz.jpg'?>" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="fw-bold">Liste des questions</p>
            <div class="accordion mb-3" id="questions">
                <?php foreach($questions as $x => $question) :?>
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#item<?=$x?>">
                                Question #<?=$x + 1?>
                            </button>
                        </h2>
                        <div id="item<?=$x?>" class="accordion-collapse collapse data-bs-parent" id='#questions'>
                            <div class="accordion-body">
                                <p class="fw-bold text-break"><?=$question['question']?></p>
                                <p class="fw-semibold text-danger text-break">Réponse : <?=$question['reponse']?></p>
                                <?php foreach(preg_split('/\r\n|\r|\n/', $question['choice']) as $c) :?>
                                    <div class="form-check border rounded mb-2">
                                        <div class="p-2">
                                            <input type="radio" class="form-check-input">
                                            <label class="form-check-label text-break">
                                            <?=$c?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>
            
            <?php  if($_SESSION['user']['role'] == 'admin' && str_contains($_SERVER['REQUEST_URI'], 'validateQuizz') || str_contains($_SERVER['REQUEST_URI'], 'banQuizz')) :?>
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="p-3 shadow rounded">
                                <form action="<?=URL_BASE . '/admin/banQuizz/'. $id?>" method="post">
                                    <p class="alert alert-primary">Invalider ce quizz</p>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Motif d'invalidation</label>
                                        <textarea name="motif" id="" class="form-control <?=FormHelper::errorClass('motif', $oldPost, $errors)?>"><?=$oldPost['motif'] ?? ""?></textarea>
                                        <div class="invalid-feedback"><?=$errors['motif'] ?? ''?></div>
                                    </div>

                                    <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-2"></i>Ajouter le motif</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <a href="<?=URL_BASE . '/admin/authorizedQuizz/' . $id?>" class="btn btn-primary w-100"><i class="bi bi-check-circle me-2"></i>Valider ce quizz</a>
                        </div>
                    </div>
                </div>
            <?php endif;?>
        </div>
    </div>
</div>
<?php

$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>