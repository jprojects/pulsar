<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';

// Si va entrar amb AFI Login, el login ofereix sortir també d'allà (si no, en aquest navegador es torna a entrar
// sense contrasenya mentre duri la sessió d'AFI)
$afiLogout = afi_logout_url();
if ($afiLogout !== null) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['afi_logout_url'] = $afiLogout;
} else {
    logout();
}
redirect('login.php');
