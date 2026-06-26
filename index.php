<?php

declare(strict_types=1);

// Hoạt động cả khi chạy local (public/) lẫn production (htdocs/)
$appDir = is_dir(dirname(__DIR__) . '/app') ? dirname(__DIR__) . '/app' : __DIR__ . '/app';
$config = require $appDir . '/config.php';

require $config['app_path'] . '/helpers.php';
require $config['app_path'] . '/data-loader.php';
require $config['app_path'] . '/controllers/HomeController.php';
require $config['app_path'] . '/controllers/PlaceController.php';
require $config['app_path'] . '/controllers/GuideController.php';
require $config['app_path'] . '/controllers/ItineraryController.php';
require $config['app_path'] . '/controllers/ContactController.php';

$routes = require $config['app_path'] . '/routes.php';
$route = trim((string) ($_GET['route'] ?? ''), '/');
$matched = match_route($route, $routes);

if ($matched === null) {
    not_found();
    return;
}

[$handler, $params] = $matched;
call_user_func_array($handler, $params);
