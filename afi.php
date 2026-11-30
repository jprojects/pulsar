<?php
declare(strict_types=1);
// «Entra amb AFI»: cap al login únic d'AFI (AFI Login), que torna a afi-callback.php
require __DIR__ . '/inc/bootstrap.php';

$afi = afi_client();
if ($afi === null) {
    http_response_code(404);
    exit;
}
if (current_user() !== null) {
    redirect('index.php');
}
redirect($afi->loginUrl());
