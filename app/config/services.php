<?php

use flight\Engine;
use flight\database\PdoWrapper;
use flight\debug\database\PdoQueryCapture;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;
use app\utils\TwigView;

/**
 * @var array  $config  From config.php
 * @var Engine $app     FlightPHP app instance
 */

/* ---------- Session ---------- */
if (session_status() === PHP_SESSION_NONE && php_sapi_name() !== 'cli') {
	session_start();
}

/* ---------- Tracy ---------- */
Debugger::enable(getenv('APP_ENV') === 'prod' ? Debugger::Production : Debugger::Development);
Debugger::$errorTemplate = __DIR__ . $ds . '..' . $ds . 'views' . $ds . '500.php';
Debugger::$logDirectory = __DIR__ . $ds . '..' . $ds . 'log';
Debugger::$strictMode = true;
if (Debugger::$showBar === true && php_sapi_name() !== 'cli') {
	(new TracyExtensionLoader($app));
}

/* ---------- Base de données : Flight::db() ---------- */
$db = $config['database'];
if ($db['driver'] === 'sqlite') {
	$dsn = 'sqlite:' . $db['file_path'];
	$user = $pass = null;
} else {
	$dsn = 'mysql:host=' . $db['host'] . ';dbname=' . $db['dbname'] . ';charset=utf8mb4';
	$user = $db['user'];
	$pass = $db['password'];
}

$pdoClass = Debugger::$showBar === true ? PdoQueryCapture::class : PdoWrapper::class;
$app->register('db', $pdoClass, [$dsn, $user, $pass], function (PDO $pdo) use ($db) {
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	if ($db['driver'] === 'sqlite') {
		$pdo->exec('PRAGMA foreign_keys = ON;');
	}
});

/* ---------- Vues Twig : Flight::render('page', [...]) -> app/views/page.twig ---------- */
$app->register('view', TwigView::class, [$app->get('flight.views.path')]);
