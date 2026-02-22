<?php



namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes[] = ['method' => 'GET', 'path' => $path, 'handler' => $handler];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = '#^' . preg_replace('/\{(\w+)\}/', '([^/]+)', $route['path']) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                [$class, $action] = $route['handler'];
                (new $class())->$action(...array_slice($matches, 1));
                return;
            }
        }

        http_response_code(404);
        View::getInstance()->display('errors/404.tpl');
    }
}
