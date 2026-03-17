<?php
$title = "Votre historique";
ob_start();
?>
<div class="container pt-lg-4 pt-3">
     <div class="p-4 shadow rounded m-3">
        <p class="text-success fw-bold">Vos activités récentes</p>
        <div>
            <?php if(!empty($playedQuizz)) :?>
                <?php foreach($playedQuizz as $pq) :?>
                    <div class="d-flex justify-content-between py-3 border border-0 border-bottom" >
                        <div>
                            <p><?= $pq['title'] ?></p>
                            <p><?= $pq['score'] ?> trouvés | <?= $pq['percent'] ?>% de reussite</p>
                        </div>
                        <div class="align-self-center"><a href="<?= URL_BASE . '/playQuizz/'. $pq['id'] ?>" class="btn btn-primary text-decoration-none">Voir le quizz</a></div>
                    </div>
                <?php endforeach;?> 
            <?php else :?>
                <p class="fw-bold">Aucune activités récentes</p>
            <?php endif;?>

        </div>
    </div>
</div>
<?php

$content = ob_get_clean();
require __DIR__ . '/../layout.php';
 ?>