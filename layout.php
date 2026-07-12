<?php

$app = require __DIR__ . '/config/app.php';

if (basename($_SERVER['PHP_SELF']) === 'layout.php') {
    header("Location: {$app['base_url']}/");
    exit;
}


include 'partials/header.php';
include 'partials/navbar.php';
include 'partials/sidebar.php';

?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3><?= $pageTitle ?? 'Dashboard' ?></h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php include $page; ?>

        </div>
    </div>

</main>

<?php

include 'partials/footer.php';
include 'partials/scripts.php';