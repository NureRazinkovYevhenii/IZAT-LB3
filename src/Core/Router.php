<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, callable|array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$path])) {
            $action = $this->routes[$method][$path];

            if (is_array($action)) {
                $controller = $action[0];
                $methodName = $action[1];
                $controller->$methodName();
            } else {
                $action();
            }
        } else {
            http_response_code(404);
            echo "404 - Сторінку не знайдено";
        }
    }
}