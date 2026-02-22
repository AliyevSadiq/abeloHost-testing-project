<?php



require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Router;

$router = new Router();

require_once dirname(__DIR__) . '/routes/web.php';

$router->dispatch();
