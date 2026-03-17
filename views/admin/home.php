<?php

use App\Helpers\URLHelper;

$title = "Moderation zone";
ob_start();
?>
<div class="px-md-5 py-md-4 p-2">
    <h1 class="fw-bold">Moderation de contenu</h1>
    <div class="container-fluid">
        <div>
            <h2 class="fw-bold fs-4">Categorie à valider</h2>
            <?php if(!empty($categories)) :?>
                <table class="table table-hover">
                    <thead>
                    <tr>
                            <th scope="col"><input type="checkbox" name="" id=""></th>
                            <th scope="col">Nom</th>
                            <th scope="col">Utilisateur</th>
                            <th scope="col">Date</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <form action="<?=URL_BASE?>/admin/validateCategory" method="post">
                            <?php foreach($categories as $category) :?>
                                <tr>
                                    <td scope="row"><input type="checkbox" name="vcategories[]" value="<?=$category['id']?>"></td>
                                    <td><?=$category['title']?></td>
                                    <td><?=$category['firstname'] . ' ' .$category['lastname']?></td>
                                    <td><?=$category['date']?></td>
                                    <td class="fw-bold">Attente</td>
                                    <td>
                                        <a class="btn btn-danger" href="<?=URL_BASE . '/admin/unauthorizedCategory/' . $category['id']?>"><i class="bi bi-x-circle me-2"></i>Refuser</a>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Valider categorie selectionné</button>
                        </form>
                    </tbody>
                </table>
            <?php else : ?>
                <p>Aucune une categorie à valider en attente</p>          
            <?php endif; ?>
        </div>

        <div>
            <h2 class="fw-bold fs-4">Categorie à valider</h2>
            <?php if(!empty($quizz)) :?>
                <div class="container">
                    <div class="row">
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
                                            <span class="badge rounded-pill bg-secondary my-1 py-2"><i class="bi bi-layers-fill me-2"></i><?=$q['nbquestion']?> Questions</span>
                                            <span class="badge rounded-pill bg-success my-1 py-2"><i class="bi bi-bar-chart-fill me-2"></i><?=$q['level']?></span>
                                            <span class="badge rounded-pill bg-primary my-1 py-2"><i class="bi bi-grid-1x2-fill me-2"></i><?=$q['category_title']?></span>
                                        </div>
                                        <a href="<?=URL_BASE . '/admin/validateQuizz/' . $q['id']?>" class="mt-auto btn btn-primary w-100"><i class="bi bi-eye me-3"></i>Inspecter ce quizz</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;?>
                        <div class="my-3 mx-auto text-center">
                            <?php for($i = 1; $i <= $nbpage; $i++) :?>
                                <a href="<?= URLHelper::getURL($_GET, $i)?>" class="border p-2 px-3 text-decoration-none text-dark rounded <?= ($i == $page) ? 'bg-primary text-white' : null?>"><?= $i?></a>
                            <?php endfor?>
                        </div>
                    </div>
                </div>                
            <?php else :?>
                <p>Aucun quizz à valider en attente</p>
            <?php endif;?>
        </div>
    </div>


</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>