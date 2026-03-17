<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">
    <style>
        :root {
            --width: 280px;
        }

        .sidebar {
            width: var(--width);
            position: fixed;
            top: 0;
            bottom: 0;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, .5);
            z-index: 3;
        }

        .content {
            margin-left: var(--width);
        }

        @media screen and (max-width:991px) {
            .sidebar {
                position: relative;
                width: 100%;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
    <title><?= $title; ?></title>
</head>

<body>
    <?php if (!empty($_SESSION['user'])) : ?>
        <div class='sidebar d-flex flex-column px-3 py-2'>
            <div class="d-flex justify-content-between">
                <div class='text-primary fs-2 fw-bold'>Quizz App</div>

                <button class="btn btn-primary d-lg-none  " data-bs-target="#menucollapse" data-bs-toggle="collapse">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div id='menucollapse' class='collapse d-lg-block pt-2'>
                <ul class="nav nav-pills d-flex flex-column">
                    <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/home" class="nav-link text-dark <?= str_contains($_SERVER['REQUEST_URI'], 'home') ? 'active text-white' : '' ?> "><i class="bi bi-house-door me-2"></i>Accueil</a></li>
                    <?php if($_SESSION['user']['role'] == 'admin') :?>
                        <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/admin" class="nav-link text-dark <?= str_contains($_SERVER['REQUEST_URI'], 'admin') ? 'active text-white' : '' ?> "><i class="bi bi-shield me-2"></i>Moderation</a></li>
                    <?php endif;?>
                    <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/dashbord" class="nav-link text-dark <?= str_contains($_SERVER['REQUEST_URI'], 'dashbord') ? 'active text-white' : '' ?> "><i class="bi bi-columns-gap me-2"></i>Dashbord</a></li>
                    <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/createQuizz" class="nav-link text-dark <?= (str_contains($_SERVER['REQUEST_URI'], 'createQuizz') || str_contains($_SERVER['REQUEST_URI'], 'editQuizz') || str_contains($_SERVER['REQUEST_URI'], 'submitQuizz')) ? 'active text-white ' : '' ?>"><i class="bi bi-plus-circle me-2"></i>Créer un quizz</a></li>
                    <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/leaderbord" class="nav-link text-dark <?= str_contains($_SERVER['REQUEST_URI'], 'leaderbord') ? 'active text-white' : '' ?>"><i class="bi bi-trophy me-2"></i>Leaderbord</a></li>
                    <li class="nav-item mb-2"><a href="<?= URL_BASE ?>/settings" class="nav-link text-dark <?= str_contains($_SERVER['REQUEST_URI'], 'settings') ? 'active text-white ' : '' ?> "><i class="bi bi-gear me-2"></i>Paramètre utilisateur</a></li>
                    <li class="nav-item d-lg-none ms-3"><a href="<?= URL_BASE ?>/logout" class="btn btn-danger">Déconnexion</a></li>
                </ul>
            </div>

            <a class="btn btn-danger mt-auto d-none d-lg-block" href="<?= URL_BASE ?>/logout">Déconnexion</a>
        </div>

        <div class="content">
            <?= $content ?>
        </div>


    <?php else : ?>
        <div class="navbar navbar-expand-md navbar-light shadow-sm">
            <div class="container-fluid px-4 py-1">
                <a class="navbar-brand text-primary fs-3 fw-bold" href="#">Quizz App</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class='collapse navbar-collapse mt-md-0 mt-2' id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto d-lg-flex">
                        <li class="nav-item btn-outline-secondary btn me-md-3 me-0 mb-2 mb-md-0"><a href="<?= URL_BASE ?>/register" class="nav-link fw-semibold">Inscription<i class="bi bi-arrow-up-right-circle fw-bold ms-2"></i></a></li>
                        <li class="nav-item btn-outline-secondary btn"><a href="<?= URL_BASE ?>/login" class="nav-link fw-semibold">Connexion<i class="bi bi-box-arrow-in-right ms-2"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container">
            <?= $content ?>
        </div>
    <?php endif; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>