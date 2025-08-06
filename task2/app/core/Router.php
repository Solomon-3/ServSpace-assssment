<?php
/**
 * Router Class
 * Handles routing for the application
 */
class Router {
    /**
     * @var array Array of routes
     */
    protected $routes = [
        'GET' => [],
        'POST' => []
    ];

    /**
     * Register a GET route
     * @param string $uri
     * @param string $controller
     */
    public function get($uri, $controller) {
        $this->routes['GET'][$uri] = $controller;
    }

    /**
     * Register a POST route
     * @param string $uri
     * @param string $controller
     */
    public function post($uri, $controller) {
        $this->routes['POST'][$uri] = $controller;
    }

    /**
     * Load routes from a file
     * @param string $file
     * @return Router
     */
    public static function load($file) {
        $router = new static;
        require $file;
        return $router;
    }

    /**
     * Direct the request to the appropriate controller and action
     * @param string $uri
     * @param string $requestType
     * @return mixed
     */
    public function direct($uri, $requestType) {
        // Check for static routes first
        if (array_key_exists($uri, $this->routes[$requestType])) {
            return $this->callAction(
                ...$this->getControllerAndAction($this->routes[$requestType][$uri])
            );
        }

        // Check for dynamic routes with parameters
        foreach ($this->routes[$requestType] as $route => $controllerAction) {
            $pattern = $this->convertToRegex($route);
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_slice($matches, 1);
                list($controller, $action) = $this->getControllerAndAction($controllerAction);
                return $this->callAction($controller, $action, $params);
            }
        }

        // No route found
        throw new Exception('No route defined for this URI.');
    }

    /**
     * Call the controller action
     * @param string $controller
     * @param string $action
     * @param array $params
     * @return mixed
     */
    protected function callAction($controller, $action, $params = []) {
        if (!class_exists($controller)) {
            throw new Exception("Controller {$controller} does not exist.");
        }

        $controller = new $controller;

        if (!method_exists($controller, $action)) {
            throw new Exception(
                "{$controller} does not respond to the {$action} action."
            );
        }

        return $controller->$action(...$params);
    }

    /**
     * Get controller and action from route definition
     * @param string $controllerAction
     * @return array
     */
    protected function getControllerAndAction($controllerAction) {
        $segments = explode('@', $controllerAction);
        $controller = 'App\\Controllers\\' . $segments[0];
        $action = $segments[1] ?? 'index';
        
        return [$controller, $action];
    }

    /**
     * Convert route with parameters to regex pattern
     * @param string $route
     * @return string
     */
    protected function convertToRegex($route) {
        // Escape forward slashes
        $pattern = preg_replace('/\//', '\/', $route);
        
        // Convert route parameters to named capture groups
        $pattern = preg_replace('/\{([^\/]+)\}/', '([^\/]+)', $pattern);
        
        return '/^' . $pattern . '$/';
    }
}
