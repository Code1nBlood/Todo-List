<?php 

include_once __DIR__ . '/../vendor/autoload.php';

use App\Router;
use App\Container;
use App\Service\TaskService;

$container = new Container();
$router = new Router();

$router -> get ('/', function () use ($container) {
    $service = $container -> get(TaskService::class);
    $tasks = $service -> getTasks();
    include __DIR__ . '/../index.html.php';
});

$router -> post ('/tasks', function() use ($container){
    $service = $container -> get(TaskService::class);
    if (isset($_POST['title'])){
        try{
            $service -> createTask($_POST['title']);
        } catch (Exception $e) {
            error_log($e -> getMessage());
        }
    }
    header('Location: /');
    exit;
});

$router -> post ('/tasks/complete', function() use ($container){
    $service = $container -> get(TaskService::class);
    if (isset($_POST['id'])){
        $service -> completeTask($_POST['id']);
    }
    header('Location: /');
    exit;
});

$router -> post ('/tasks/uncomplete', function() use ($container){
    $service = $container -> get(TaskService::class);
    if (isset($_POST['id'])){
        $service -> uncompleteTask($_POST['id']);
    }
    header('Location: /');
    exit;
});

$router -> post ('/tasks/delete', function() use ($container){
    $service = $container -> get(TaskService::class);
    if (isset($_POST['id'])){
        $service -> deleteTask($_POST['id']);
    }
    header('Location: /');
    exit;
});

$router -> dispatch();


?>
