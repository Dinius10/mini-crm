<?php
class App {
    private $controller = 'AuthController';
    private $action = 'login';
    private $params = [];

    public function run(){
        $uri = $_SERVER['REQUEST_URI'];
        $base = parse_url(BASE_PATH, PHP_URL_PATH) ?: '/';
        $path = parse_url($uri, PHP_URL_PATH);
        if($base !== '/') $path = preg_replace('#^' . preg_quote($base) . '#', '', $path);
        $path = trim($path, '/');
        $segments = $path === '' ? [] : explode('/', $path);

        if(isset($segments[0]) && $segments[0] !== '') $this->controller = ucfirst($segments[0]) . 'Controller';
        if(isset($segments[1])) $this->action = $segments[1];
        $this->params = array_slice($segments, 2);

        $controllerFile = __DIR__ . '/../controllers/' . $this->controller . '.php';
        if(!file_exists($controllerFile)) {
            header('HTTP/1.0 404 Not Found');
            echo '404';
            exit;
        }

        require_once $controllerFile;
        $controller = new $this->controller();
        if(!method_exists($controller, $this->action)) {
            header('HTTP/1.0 404 Not Found');
            echo '404';
            exit;
        }
        call_user_func_array([$controller, $this->action], $this->params);
    }
}
