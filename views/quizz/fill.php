<?php

use App\Helpers\FormHelper;

$title = 'Remplir le quizz';
ob_start();
?>
<div class="pt-4 px-lg-5 px-3">
    <H1 class="fw-bold">Remplir le Quizz</H1>
    <p>Utiliser le formulaire suivant pour remplir / editer les questions du formulaire</p>
    <div class="mb-3">
        <?php if($quizz['nbquestion'] < 1) :?>
            <p>Vous aurez la possibilité de soumettre le quizz a partir de 8 question</p>
        <?php else :?>
            <a href="<?=URL_BASE . '/submitQuizz/' . $id?>" class="btn btn-primary">Soumettre à l'admin</a>
        <?php endif;?>
    </div>
    <div class="container-fluid">
        <div class="row gx-5">
            <div class="col-12 col-md-6">
                <div class="shadow p-4 rounded">
                    <form action="<?= (!str_contains($_SERVER['REQUEST_URI'], 'editQuestion')) ? URL_BASE .'/createQuizz/'. $id . '/addQuestion' : URL_BASE .'/createQuizz/'. $id . '/editQuestion/'. $q ?>" method="post">
                        <p class="alert alert-primary mb-3">Ajouter de nouvelle questions</p>
                        <input type="text" hidden value="<?=htmlentities($q ?? '')?>" name="q">
                        <div class="mb-3">
                            <label for="" class="form-label">Question</label>
                            <input type="text" name="question" class="form-control <?=FormHelper::errorClass('question', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['question'] ?? '')?>">
                            <div class="invalid-feedback"><?=$errors['question'] ?? ''?></div>
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Réponse</label>
                            <input type="text" name="answer" class="form-control <?=FormHelper::errorClass('answer', $oldPost, $errors)?>" value="<?=htmlentities($oldPost['answer'] ?? $oldPost['reponse'] ??'')?>">
                            <div class="invalid-feedback"><?=$errors['answer'] ?? ''?></div>
                        </div>

                        <div class="mb-3">
                            <label for="">Liste des choix<br><small class="text-danger">Aller a la ligne après chaque proposition</small></label>
                            <textarea name="choice" id="" class="form-control <?=FormHelper::errorClass('choice', $oldPost, $errors)?>" rows="5"><?=htmlentities($oldPost['choice'] ?? '')?></textarea>
                            <div class="invalid-feedback"><?=$errors['choice'] ?? ''?></div>
                        </div>

                        <button class="btn btn-primary">Ajouter au quizz</button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="accordion mb-3" id="quizzInfo">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#item1">
                                <a href="<?=URL_BASE.'/editQuizz/'. $id?>"><i class="bi bi-pen me-3"></i></a>Quizz Info
                            </button>
                        </h2>
                        <div id="item1" class="accordion-collapse show" data-bs-parent='#quizzInfo'>
                            <div class="accordion-body">
                                <h3 class="text-break"><?=$quizz['quizz_title']?></h3>
                                <p class="text-break"><?=$quizz['description']?></p>
                                <div class="d-flex justify-content-between">
                                    <span><strong>Niveau : </strong><?=$quizz['level']?></span>
                                    <span><strong>Categorie : </strong><?=$quizz['category_title']?></span>
                                </div>
                                <div>
                                    <img src="<?=!empty($quizz['poster']) ? URL_BASE .'/uploads/quizz/'. $quizz['poster'] : URL_BASE. '/uploads/quizz/quizz.jpg'?>" alt="" class="img-fluid">
                                </div>
                                <?php if(!empty($notification)) :?>
                                    <div class="p-2 border text-break"><strong>Statut : Refusé (Raison 👇)</strong><br><?= $notification['motif'] ?? ''?></div>
                                <?php endif;?>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="ps-2 fw-bold">Liste des questions</p>
                
                <?php if(!empty($questions)) :?>
                    <div class="accordion mb-3" id="questions">
                        <?php foreach($questions as $x => $question) :?>
                            <div class="accordion-item mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#item<?=$x?>">
                                        Question #<?=$x + 1?><a href="<?=URL_BASE .'/createQuizz/'. $id . '/editQuestion/'.$question['id']?>"><i class="bi bi-pen mx-3"></i></a><a href="<?=URL_BASE .'/createQuizz/'. $id . '/deleteQuestion/'.$question['id']?>"><i class="bi bi-trash3"></i></a>
                                    </button>
                                </h2>
                                <div id="item<?=$x?>" class="accordion-collapse show" data-bs-parent='#questions'>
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
                <?php else :?>
                    <p class="p-2 fw-bold alert alert-warning">0 questions ajoutées pour le moment</p>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>