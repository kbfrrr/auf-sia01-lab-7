<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/config/database.php';

use Bramus\Router\Router;
use App\Models\Cat;
use App\Controllers\CatsController;

$router = new Router();

$db = getConnection();

$model = new Cat($db);

$controller = new CatsController($model);



$router->get('/cats', function() use ($controller) {
    $controller->index();
});

$router->get('/cats/{id}', function($id) use ($controller) {
    $controller->show($id);
});

$router->post('/cats', function() use ($controller) {
    $controller->store();
});

$router->put('/cats/{id}', function($id) use ($controller) {
    $controller->update($id);
});

$router->delete('/cats/{id}', function($id) use ($controller) {
    $controller->destroy($id);
});

// simple health-check/default route
$router->get('/', function() {
    echo "API working";
});

$router->run();