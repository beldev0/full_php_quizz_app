<?php
$title = "Leaderbord";
ob_start();
?>
<div class="container pt-lg-4 pt-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <h1 class="text-break fw-bold text-center">Découvrez le classement de tous les joueurs</h1>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#RANG</th>
                        <th>JOUEUR</th>
                        <th>SCORE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rank as $x => $r) :?>
                        <tr style="line-height:50px;">
                            <td>#<?= $x+1?></td>
                            <td>
                                <img src="<?=!empty($r['profil']) ? URL_BASE .'/uploads/profil/'. $r['profil'] : URL_BASE. '/uploads/profil/none.png'?>"" alt="" class="rounded-circle border shadow me-2" style="width:30px;height:30px">
                                <?= $r['firstname'] . ' '. $r['lastname']?>
                               
                            </td>
                            <td> <?= $r['points']?></td>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
 ?>