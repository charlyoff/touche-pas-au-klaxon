<?php

declare(strict_types=1);

/**
 * Amorcage des tests.
 *
 * Les tests d'integration ecrivent reellement en base. Ils travaillent donc
 * sur klaxon_test, jamais sur la base de developpement : un test rate ne doit
 * jamais detruire les donnees de travail.
 */

require dirname(__DIR__) . '/vendor/autoload.php';

define('TEST_DB_DSN',  'mysql:host=127.0.0.1;dbname=klaxon_test;charset=utf8mb4');
define('TEST_DB_USER', 'klaxon');
define('TEST_DB_PASS', 'Klaxon@2026!');
