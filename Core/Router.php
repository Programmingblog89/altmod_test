<?php
// Core/Router.php
namespace Core;

class Router
{
    private $routes = [];

    public function get($uri, $controller)
    {
        $this->addRoute('GET', $uri, $controller);
    }

    public function post($uri, $controller)
    {
        $this->addRoute('POST', $uri, $controller);
    }

    private function addRoute($method, $uri, $controller)
    {
        // Always ensure route starts with a leading slash and has no trailing slash (except root)
        $uri = '/' . trim($uri, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        $this->routes[] = [
            'method'     => $method,
            'uri'        => $uri,
            'controller' => $controller
        ];
    }

    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // === CORRECTLY REMOVE SCRIPT DIRECTORY (works in root AND subfolders) ===
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir  = dirname($scriptName);

        // If site is in a subfolder like /shop/, remove it
        if ($scriptDir !== '/' && strpos($requestUri, $scriptDir) === 0) {
            $requestUri = substr($requestUri, strlen($scriptDir));
        }

        // Normalize: leading slash, no double slashes, no trailing slash unless root
        $requestUri = '/' . trim($requestUri, '/');
        if ($requestUri !== '/') {
            $requestUri = rtrim($requestUri, '/');
        }

        // Optional debug (remove in production)
        // echo "<pre>Final URI: $requestUri\nMethod: $requestMethod</pre>";

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = $this->convertToRegex($route['uri']);

            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match, leave only parameters
                return $this->callController($route['controller'], $matches);
            }
        }

        // === 404 Not Found ===
        http_response_code(404);
        //echo "<h1>404 - Page Not Found</h1>";
        require __DIR__ . '/../views/errors/404.php';
        // Or include a view: require 'views/404.php';
        exit;
    }

    private function convertToRegex($uri)
    {
        // Convert {slug} → ([^/]+)   → matches anything except slash (perfect for product slugs)
        // Convert {id}   → (\d+)     → matches numbers only
        $uri = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '([^/]+)', $uri);        // for {slug}, {name}, etc.
        $uri = preg_replace('#\{([a-zA-Z0-9_]+):num\}#', '(\d+)', $uri);     // optional: for {id:num}

        // Escape slashes and add anchors
        $uri = '#^' . $uri . '$#';

        return $uri;
    }

    private function callController($controller, $params = [])
    {
        // Support both string "Controller@method" and array ['controller' => ..., 'action' => ...]
        if (is_string($controller) && strpos($controller, '@') !== false) {
            list($class, $method) = explode('@', $controller);
            $class = "Controllers\\" . $class;
        } elseif (is_array($controller) && isset($controller['controller'])) {
            $class  = "Controllers\\" . $controller['controller'];
            $method = $controller['action'] ?? 'index';
        } else {
            throw new \Exception("Invalid route target");
        }

        if (!class_exists($class)) {
            throw new \Exception("Controller class $class not found");
        }

        $instance = new $class();

        if (!method_exists($instance, $method)) {
            throw new \Exception("Method $method not found in $class");
        }

        return call_user_func_array([$instance, $method], $params);
    }

    // Optional: helpful for debugging routes
    public function getRoutes()
    {
        return $this->routes;
    }
}