<?php
namespace Core;

class Router {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];
    protected $basePath;

    public function __construct($basePath = '') {
        $this->basePath = $basePath;
        $url = $this->parseUrl();



        // First segment is the controller
        if (!empty($url[0])) {
            // Handle special cases for controller naming
            $controllerName = $this->getControllerName($url[0]);
            $controllerPath = APP_ROOT . '/app/controllers/' . $controllerName . '.php';

            if (file_exists($controllerPath)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        // Require the controller
        $controllerFile = APP_ROOT . '/app/controllers/' . $this->controller . '.php';
        if (!file_exists($controllerFile)) {
            throw new \Exception("Controller not found: {$this->controller}");
        }
        require_once $controllerFile;

        $controllerNamespace = 'App\\Controllers\\' . $this->controller;
        $this->controller = new $controllerNamespace();

        // Second segment is the method/action
        if (isset($url[1])) {
            // Try single segment method first
            $methodName = $this->hyphenToCamelCase($url[1]);
            
            // If that doesn't work, try combining with next segment
            if (!method_exists($this->controller, $methodName) && isset($url[2])) {
                $combinedMethodName = $this->hyphenToCamelCase($url[2]) . ucfirst($this->hyphenToCamelCase($url[1]));
                if (method_exists($this->controller, $combinedMethodName)) {
                    $methodName = $combinedMethodName;
                    unset($url[2]); // Remove the second segment since we used it
                }
            }

            if (method_exists($this->controller, $methodName)) {
                $this->method = $methodName;
                unset($url[1]);
            } else {
                $controllerName = get_class($this->controller);
                $availableMethods = get_class_methods($this->controller);
                throw new \Exception("Method not found: {$methodName} in controller {$controllerName}. Available methods: " . implode(', ', $availableMethods));
            }
        }

        // Remaining segments are parameters
        $this->params = $url ? array_values($url) : [];

        // Call the method with parameters
        call_user_func_array(
            [$this->controller, $this->method], 
            $this->params
        );
    }

    private function hyphenToCamelCase($string) {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $string))));
    }

    private function getControllerName($segment) {
        // Handle special cases for controller naming
        $mappings = [
            'testsuite' => 'TestSuiteController',
            'test-suite' => 'TestSuiteController'
        ];
        
        // Check if we have a specific mapping
        if (isset($mappings[strtolower($segment)])) {
            return $mappings[strtolower($segment)];
        }
        
        // Default behavior: ucfirst + Controller
        return ucfirst($segment) . 'Controller';
    }

    public function parseUrl() {
        $requestUri = $_SERVER['REQUEST_URI'];
        // Remove base path from URI
        if ($this->basePath && strpos($requestUri, $this->basePath) === 0) {
            $requestUri = substr($requestUri, strlen($this->basePath));
        }

        // Remove query string and leading/trailing slashes
        $requestUri = strtok($requestUri, '?');
        $requestUri = trim($requestUri, '/');

        if (!empty($requestUri)) {
            return explode('/', 
                filter_var(
                    $requestUri, 
                    FILTER_SANITIZE_URL
                )
            );
        }
        
        return ['home', 'index'];
    }
}