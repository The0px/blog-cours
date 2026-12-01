<?php

declare(strict_types=1);

use App\Core\Router;
use App\Core\Session;

require dirname(__DIR__) . '/src/bootstrap.php';

Session::start();

(new Router())
    ->load(require BASE_PATH . '/config/routes.php')
    ->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
