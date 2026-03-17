<?php

use App\Helpers\URLHelper;

$title = 'Accueil';
ob_start();
?>
<div class="container pt-lg-4 pt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <div>
                <h1 class="fw-bold text-center">Découvrez nos quizz</h1>
                <p class="fw-semibold text-center">Choissisez votre défi et tester vos connaissances</p>
                <div class="p-md-3 p-0">
                    <p class="fw-bold">Filtrer les quizz</p>
                    <form action="" >
                        <div class="d-flex">
                            <div class="me-3">
                                <label for="" class="form-label">Niveau</label>
                                <select name="level" class="form-select">
                                    <option value="*">Tous les niveaux</option>
                                    <?php foreach(['Facile', 'Moyen', 'Difficile'] as $n) :?>
                                        <option value="<?=$n?>" <?=(isset($_GET['level']) && $_GET['level'] == $n) ? 'selected' : null?>><?=$n?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <div class="me-3">
                                <label for="" class="form-label">Auteur</label>
                                <select name="author" id="" class="form-select">
                                    <option value="*">Tous les auteurs</option>
                                    <?php foreach($authors as $a) :?>
                                        
                                        <option value="<?=$a['id']?>" <?=(isset($_GET['author']) && $_GET['author'] == $a['id']) ? 'selected' : null?>><?=$a['firstname'] . ' ' . $a['lastname']?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <div class="me-3">
                                <label for="" class="form-label">Categories</label>
                                <select name="category" id="" class="form-select">
                                        <option value="*">Toutes les categories</option>
                                     <?php foreach($categories as $c) :?>
                                        <option value="<?=$c['id']?>" <?=(isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : null?>><?=$c['title']?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary align-self-end">Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if(!empty($quizz)) :?>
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
                                <span class="badge rounded-pill bg-secondary  py-2 my-1"><i class="bi bi-layers-fill me-2"></i><?=$q['nbquestion']?> Questions</span>
                                <span class="badge rounded-pill bg-success py-2 my-1"><i class="bi bi-bar-chart-fill me-2"></i><?=$q['level']?></span>
                                <span class="badge rounded-pill bg-primary py-2 my-1"><i class="bi bi-grid-1x2-fill me-2"></i><?=$q['category_title']?></span>
                            </div>
                            <a href="<?=URL_BASE . '/playQuizz/' . $q['id']?>" class="mt-auto btn btn-primary w-100"><i class="bi bi-eye me-3"></i>Essayer ce quizz</a>
                        </div>
                    </div>
                </div>
            <?php endforeach;?>
        <?php else :?>
            <p class="text-center fw-bold py-3">Aucun quizz créer pour le moment</p>
        <?php endif;?>
    </div>

    <div class="my-3 mx-auto text-center">
        <?php for($i = 1; $i <= $nb_page; $i++) :?>
            <a href="<?= URLHelper::getURL($_GET, $i)?>" class="border p-2 px-3 text-decoration-none text-dark rounded <?= ($i == $page) ? 'bg-primary text-white' : null?>"><?= $i?></a>
        <?php endfor?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>