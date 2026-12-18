<?php

use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) {
    $home = new HomeController();
    $router->get('/', [$home, 'index']);
}, [SecurityHeadersMiddleware::class]);

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('404');
});
