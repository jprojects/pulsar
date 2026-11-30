<?php
declare(strict_types=1);
// Tornada d'AFI Login (redirect_uri, registrada així a AFI Login): obre la sessió de l'usuari vinculat
require __DIR__ . '/inc/bootstrap.php';

$afi = afi_client();
if ($afi === null) {
    http_response_code(404);
    exit;
}
try {
    $user = $afi->callback($_GET);
} catch (AfiLoginException $e) {
    error_log('Pulsar · ' . $e->getMessage());
    flash('error', match ($e->error) {
        'access_denied' => 'El teu compte d’AFI no té accés a Pulsar.',
        'state' => 'L’accés ha caducat o ve d’una altra pestanya. Torna-ho a provar.',
        'unreachable' => 'AFI Login no respon. Entra amb el teu usuari de Pulsar.',
        default => 'No s’ha pogut entrar amb AFI. Torna-ho a provar o entra amb el teu usuari.',
    });
    redirect('login.php');
}
if (!empty(config('afi_login', [])['require_2fa']) && !in_array('otp', (array) ($user['claims']['amr'] ?? []), true)) {
    flash('error', 'Per entrar a Pulsar amb AFI cal la verificació en dos passos: activa-la al teu compte d’AFI Login.');
    redirect('login.php');
}
$username = afi_username_for($user['username']);
if ($username === null) {
    error_log('Pulsar · AFI Login: ' . $user['username'] . ' no està vinculat a cap usuari');
    flash('error', 'El teu compte d’AFI (' . $user['username'] . ') no està vinculat a cap usuari de Pulsar: falta a afi_login.users de la configuració.');
    redirect('login.php');
}
afi_login_as($username, $user);
redirect('index.php');
