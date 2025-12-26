<?php

/**
 * Session Configuration
 */

return [
    'name' => 'MOVIE_REC_SESSION',
    'lifetime' => 7200, // 2 hours
    'path' => '/',
    'domain' => '',
    'secure' => false, // Set to true in production with HTTPS
    'httponly' => true,
    'samesite' => 'Lax',
];
