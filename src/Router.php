<?php

namespace App;

class Router{
    private array $routes = [];

    public function get($path, callable $handler){
        $this -> routes['GET'][$path] = $handler;
    }

    public function post($path, callable $handler){
        $this -> routes['POST'][$path] = $handler;
    }

    public function dispatch(){
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (isset($this -> routes[$method][$path])){
            call_user_func($this -> routes[$method][$path]);

        }

        else{
        http_response_code(404);
        echo 'Not Found';
        }
    }
}

?>