<?php
/**
 * Pulsar · Configuració
 *
 * Usuaris: el valor pot ser un hash generat amb `php bin/hash.php "la-teva-clau"`
 * (recomanat) o una contrasenya en text pla.
 *
 * Usuari per defecte: admin / pulsar2026  ← CANVIA’L abans de publicar.
 */
return [
    'app_name'     => 'Pulsar',

    // Apareix a la portada i al peu dels PDF.
    'company'      => 'AFI Informàtica',
    'company_url'  => 'https://aficat.com',

    'users' => [
        'admin' => '$2y$10$ec1bKrIr6BT6h2H3qGhvf.HoAcnidgM6XOcCghZtFVTkF1QavDJM6',
    ],

    'timezone'          => 'Europe/Madrid',
    'session_name'      => 'pulsar_session',
    'session_lifetime'  => 60 * 60 * 8,      // segons d’inactivitat abans de tancar la sessió

    // Inici de sessió: bloqueig després de N intents fallits durant X segons.
    'login_max_attempts' => 5,
    'login_lock_seconds' => 900,

    // Anàlisi
    'max_urls_seo'       => 20,
    'max_urls_geo'       => 10,
    'http_timeout'       => 15,
    'user_agent'         => 'Mozilla/5.0 (compatible; PulsarAudit/1.0; +https://example.com)',
    // Permetre analitzar IP privades / localhost (desactivat per seguretat).
    'allow_private_hosts' => false,

    // Dies que es conserven els informes a storage/reports.
    'report_retention_days' => 30,

    // «Entra amb AFI»: el login únic d'AFI (AFI Login), a més de l'usuari i la contrasenya. Va a config.local.php
    // sencer (el fragment que dona Cosmo en donar d'alta l'aplicació a AFI Login) amb, a 'users', l'usuari de Pulsar
    // de cada compte d'AFI (el correu amb què hi entra). Només entren els usuaris que hi siguin.
    //   'afi_login' => [
    //       'issuer' => 'https://login.aficat.com', 'client_id' => '…', 'client_secret' => '…',
    //       'redirect_uri' => 'https://pulsar.…/afi-callback.php',
    //       'post_logout_uri' => 'https://pulsar.…/login.php',   // opcional: on torna després de sortir d'AFI Login
    //       'require_2fa' => true,                               // només si s'ha entrat a AFI amb verificació en dos passos
    //       'users' => ['admin' => 'kim@aficat.com'],
    //   ],
    'afi_login' => [],

    // API (api.php): nom => token. Posa'ls a config.local.php (fora de git), p. ex.
    //   return ['api_tokens' => ['asteroid' => 'un-token-llarg-i-aleatori']];
    'api_tokens' => [],
];
