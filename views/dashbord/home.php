<?php

use App\Helpers\URLHelper;

$title = 'Dashbord';
ob_start();
?>
<div class="container pt-lg-4 pt-3">
    <h1 class="fw-bold">👋 Bienvenu <?= ucfirst($_SESSION['user']['firstname']) . ' '. ucfirst($_SESSION['user']['lastname'])?> !</h1>
    <div class="container">
        <div class="row gy-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="rounded p-3 shadow border">
                    <p class="fw-bold">Total des points</p>
                    <p class="fw-bold h1"><?= $stats['points']?></p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="rounded p-3 shadow border">
                    <p class="fw-bold">Classement actuel</p>
                    <p class="fw-bold h1">#<?=$rank ?></p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="rounded p-3 shadow border">
                    <p class="fw-bold">Nombre de quizz joués</p>
                    <p class="fw-bold h1"><?= $stats['donequizz']?></p>
                </div>
            </div>
        </div>

        <h2 class="fw-bold">Quizz créer par vous (<?=count($quizz)?>)</h2>
        <div class="row g-4">
            <?php if(empty($quizz)) :?>
                <p>0 pour l'instant</p>
            <?php else :?>
                <?php foreach($quizz as $q) :?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow">
                                <img src="<?=!empty($q['poster']) ? URL_BASE .'/uploads/quizz/'. $q['poster'] : URL_BASE. '/uploads/quizz/quizz.jpg'?>"" alt="" class="card-img-top" style="width:100%;height:200px">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <div><img src="<?=!empty($q['profil']) ? URL_BASE .'/uploads/profil/'. $q['profil'] : URL_BASE. '/uploads/profil/none.png'?>" alt="" style="height: 30px;width:30px"class='rounded-circle border shadow me-2'></div>
                                    <div class="fw-semibold">Par <?= ucfirst($q['firstname']) . ' '.ucfirst($q['lastname'])?></div>
                                </div>
                                <p class="fw-bold text-break h3"><?=$q['title']?></p>
                                <div class="mb-3">
                                    <span class="badge rounded-pill bg-secondary my-1"><i class="bi bi-layers-fill me-2"></i><?=$q['nbquestion']?> Questions</span>
                                    <span class="badge rounded-pill bg-success my-1"><i class="bi bi-bar-chart-fill me-2"></i><?=$q['level']?></span>
                                    <span class="badge rounded-pill bg-primary my-1"><i class="bi bi-grid-1x2-fill me-2"></i><?=$q['category_title']?></span>
                                    <span class="badge rounded-pill bg-primary my-1"><i class="bi bi-clock me-2"></i><?php
                                    if($q['status'] == 'refused') {
                                        echo 'Refusé';
                                    } elseif($q['status'] == 'published') {
                                        echo 'Publié';
                                    } elseif($q['status'] == 'unpublished') {
                                        echo 'Non soumis';
                                    } else {
                                        echo 'En attente';
                                    } ?></span>
                                </div>
                                <a href="<?= ($q['status'] == 'published' || $q['status'] == 'submit') ? URL_BASE . '/dashbord/viewQuizz/' . $q['id'] : URL_BASE .'/createQuizz/' . $q['id'] ?>" class="mt-auto btn btn-primary w-100">
                                    <?= ($q['status'] == 'published' || $q['status'] == 'submit') ? '<i class="bi bi-eye me-3"></i>Voir ce quizz' : '<i class="bi bi-pencil me-2"></i>Retoucher ce quizz'  ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
                <div class="my-3 mx-auto text-center">
                    <?php for($i = 1; $i <= $nbpage; $i++) :?>
                        <a href="<?= URLHelper::getURL($_GET, $i)?>" class="border p-2 px-3 text-decoration-none text-dark rounded <?= ($i == $page) ? 'bg-primary text-white' : null?>"><?= $i?></a>
                    <?php endfor?>
                </div>
            <?php endif; ?>

        </div>

        <div class="p-4 shadow-sm rounded mt-4">
            <p class="fw-bold">Catégories proposé en attente de validation ()</p>
            <?php if(!empty($categories)) :?>
                <?php foreach($categories as $x => $c) :?>
                    <div>
                        <div class="d-flex justify-content-between py-3 border border-0 border-bottom">
                            <div class="p-0">
                                <h4 class="fw-bold"># <?= $x+1 . ' '. $c['title'] ?></h4>
                                <p><?= ($c['status'] == 'unpublished') ? 'Cette catégorie est en attente de validation' : '<strong>Statut : Refusé (Raison 👇)</strong><br>' . $c['motif']?></p>
                            </div>
                            <?php if($c['status'] == 'refused') :?>
                                <a href="<?=URL_BASE . '/createQuizz/editCategory/' . $c['id']?>" class="btn btn-primary align-self-center"><i class="bi bi-pencil me-2"></i>Retoucher</a>
                            <?php endif;?>
                        </div>
                    </div>
                <?php endforeach;?>
            <?php else :?>
                <p>0 catéorie proposé en attente de validation</p>
            <?php endif;?>
        </div>
    </div>

    <div class="p-3 shadow rounded m-3">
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
                <a href="<?= URL_BASE . '/dashbord/history' ?>" class="btn btn-secondary mt-4">Tout afficher</a>
            <?php else :?>
                <p class="fw-bold">Aucune activités récentes</p>
            <?php endif;?>

        </div>
    </div>
</div>
<?php 
$content = ob_get_clean();
require  __DIR__ .'/../layout.php';
?>