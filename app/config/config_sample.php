<?php

/**********************************************
 * Copier ce fichier en config.php :
 *   cp app/config/config_sample.php app/config/config.php
 **********************************************/

date_default_timezone_set('Indian/Antananarivo');
error_reporting(E_ALL);
if (function_exists('mb_internal_encoding') === true) {
	mb_internal_encoding('UTF-8');
}
if (function_exists('setlocale') === true) {
	setlocale(LC_ALL, 'fr_FR.UTF-8');
}

if (empty($app) === true) {
	$app = Flight::app();
}

// Autoload des classes "app\..." depuis la racine du projet
$app->path(__DIR__ . $ds . '..' . $ds . '..');

$app->set('flight.base_url', '/');
$app->set('flight.case_sensitive', false);
$app->set('flight.log_errors', true);
$app->set('flight.handle_errors', false);     // Tracy gère les erreurs
$app->set('flight.views.path', __DIR__ . $ds . '..' . $ds . 'views');
$app->set('flight.views.extension', '.php');
$app->set('flight.content_length', false);

$app->set('csp_nonce', bin2hex(random_bytes(16)));

return [
	'database' => [
		// 'sqlite' ou 'mysql'
		'driver'    => getenv('DB_DRIVER') ?: 'mysql',

		// MySQL
		'host'      => '127.0.0.1',
		'dbname'    => 'exam_18_12_2026',
		'user'      => 'root',
		'password'  => '',

		// SQLite
		'file_path' => getenv('DB_FILE') ?: __DIR__ . $ds . '..' . $ds . 'database.sqlite',
	],
];
