<?php

namespace App;
use AltoRouter;

class Router  {

    private AltoRouter $router;

    public function __construct()
    {
        $this->router = new AltoRouter();
        $this->router->setBasePath('/quizzApp/public');
    }

    public function get(string $route, string $method, ?string $name = ''): self
    {
        $this->router->map('GET', $route, $method, $name);
        return $this;
    }

    public function post(string $route, string $method, ?string $name = ''): self
    {
        $this->router->map('POST', $route, $method, $name);
        return $this;
    }

    public function run()
    {
        $match = $this->router->match();
        if(!empty($match)) {
            $params = $match['params'];
            $target = $match['target'];
            $controllerName = explode('@', $target)[0];
            $method = explode('@', $target)[1];

            $controllerSource =   "App\\Controllers\\$controllerName";
            $controller =  new $controllerSource();
            if(empty($params)) {
                $controller->$method();
            } else {
                call_user_func_array([$controller, $method], $params);
            }
           
        } else {
            echo 'NOn trouvé';
        }
     }
}
?>