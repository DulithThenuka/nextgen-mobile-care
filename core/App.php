<?php

class App
{
    protected $controller = 'Home';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (isset($url[0]) && $url[0] !== '') {
            $matchedController = $this->resolveController($url[0]);
            if ($matchedController === null) {
                $this->abort(404, 'Page not found');
            }
            $this->controller = $matchedController;
            unset($url[0]);
        }

        require_once APPROOT . '/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        if (isset($url[1]) && $url[1] !== '') {
            $requestedMethod = $url[1];
            $camelMethod = lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $requestedMethod))));

            if ($this->isRoutableMethod($requestedMethod)) {
                $this->method = $requestedMethod;
                unset($url[1]);
            } elseif ($this->isRoutableMethod($camelMethod)) {
                $this->method = $camelMethod;
                unset($url[1]);
            } else {
                $this->abort(404, 'Page not found');
            }
        } elseif (!$this->isRoutableMethod($this->method)) {
            $this->abort(404, 'Page not found');
        }

        $this->params = $url ? array_values($url) : [];

        $reflection = new ReflectionMethod($this->controller, $this->method);
        if (count($this->params) < $reflection->getNumberOfRequiredParameters()) {
            $this->abort(404, 'Page not found');
        }

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function resolveController($segment)
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $segment)) {
            return null;
        }

        $controllerDir = APPROOT . '/controllers';
        $files = scandir($controllerDir);
        if ($files === false) {
            return null;
        }

        $target = strtolower($segment) . '.php';
        foreach ($files as $file) {
            if (strtolower($file) === $target) {
                return pathinfo($file, PATHINFO_FILENAME);
            }
        }

        return null;
    }

    private function isRoutableMethod($methodName)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $methodName)) {
            return false;
        }
        if (strpos($methodName, '__') === 0) {
            return false;
        }
        if (!method_exists($this->controller, $methodName)) {
            return false;
        }

        $reflection = new ReflectionMethod($this->controller, $methodName);
        if (!$reflection->isPublic() || $reflection->isStatic()) {
            return false;
        }

        // Prevent direct URL invocation of base Controller helper methods (e.g. view, model)
        return $reflection->getDeclaringClass()->getName() === get_class($this->controller);
    }

    private function abort($statusCode, $message)
    {
        http_response_code($statusCode);
        echo htmlspecialchars($message);
        exit;
    }

    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }

        return [];
    }
}
