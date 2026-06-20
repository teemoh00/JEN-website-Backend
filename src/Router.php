<?php

namespace Src;

class Router {
    private $routes = [];

    public function get($uri, $action) {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action) {
        $this->routes['POST'][$uri] = $action;
    }

    public function put($uri, $action) {
        $this->routes['PUT'][$uri] = $action;
    }

    public function delete($uri, $action) {
        $this->routes['DELETE'][$uri] = $action;
    }

    public function patch($uri, $action) {
        $this->routes['PATCH'][$uri] = $action;
    }

    public function dispatch($method, $uri) {
        // Strip query string (?foo=bar) and decode URI
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        $uri = rawurldecode($uri);

        // Very basic routing matching
        // In a real app we'd handle dynamic params like /api/members/{id}
        // For simplicity, we can do some regex if needed, or just handle exact matching for now
        // Let's implement simple regex for route params
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $action) {
                // Convert {param} to regex
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $route);
                $pattern = '#^' . $pattern . '$#';

                if (preg_match($pattern, $uri, $matches)) {
                    // Extract named parameters
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    
                    if (is_callable($action)) {
                        call_user_func_array($action, array_values($params));
                    } else if (is_array($action)) {
                        $controllerName = $action[0];
                        $methodName = $action[1];
                        $controller = new $controllerName();
                        call_user_func_array([$controller, $methodName], array_values($params));
                    }
                    return;
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
}
