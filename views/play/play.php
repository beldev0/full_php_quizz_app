<?php

use App\Helpers\FormHelper;

$title = "Quizz time";
ob_start();
?>
<div class="container pt-lg-5 pt-3">
    
    <div class="row justify-content-center mb-5">
        <div class="col-12 col-md-8 shadow  p-4 rounded">
            <?php if($hasPlayed) :?>
                <div class="col-12 col-md-6 mb-3">
                    <div class="p-3 shadow rounded bg-dark text-white  ">
                        <p>Vous avez déjà fait ce quizz</p>
                        <p><?= $score?> trouvé</p>
                        <p class="h3"><?=$percent?> % de reussite</p>
                    </div>
                 </div>
            <?php endif;?>
           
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
            <form action=" <?=URL_BASE . '/playQuizz/' . $id?>" method="post">
                <div class="accordion mb-3" id="questions">
                    <?php foreach($questions as $x => $question) :?>
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#item<?=$x?>">
                                    Question #<?=$x + 1?>
                                </button>
                            </h2>
                            <div id="item<?=$x?>" class="accordion-collapse show data-bs-parent" id='#questions'>
                                <div class="accordion-body">
                                    <p class="fw-bold text-break"><?=$question['question']?></p>
                                    <?php foreach(preg_split('/\r\n|\r|\n/', $question['choice']) as $y => $c) :?>
                                        <div class="form-check border rounded mb-2">
                                            <div class="p-2">
                                                <label class="form-check-label text-break" for="<?='c'.$y?>">
                                                    <input type="radio" class="form-check-input" value="<?=$c?>" name="<?='q'.$x?>" id="<?='c'.$y?>" <?php 
                                                    if(!$hasPlayed) {
                                                        echo (!empty($oldPost['q'.$x]) && $oldPost['q'.$x] == $c) ? 'checked' : null;
                                                    } else {
                                                        echo ($oldReponse[$x] == $c) ? 'checked' : 'disabled'; 
                                                    }
                                                    ?>>
                                                <?=$c?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach;?>
                                    <div><?= $errors['q'.$x] ?? ''?></div>
                                    <?php if($hasPlayed) :?>
                                        <div class="fw-bold <?= $resultat['q'.$x][0]?>"><?= $resultat['q'.$x][1]?></div>
                                    <?php endif;?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;?>
                </div>
                <?php if(!$hasPlayed) :?>
                    <button class="btn btn-primary">Soumettre le quizz</button>
                <?php endif;?>
            </form>
        </div>
    </div>
</div>
<?php

$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>