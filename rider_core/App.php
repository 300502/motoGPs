<?php

namespace RiderCore;

class App
{
    public static string $ROOT_DIR;
    public static App $app;
    
    public Request $request;
    public Response $response;
    public Router $router;

    public function __construct(string $rootPath)
    {
        self::$ROOT_DIR = $rootPath;
        self::$app = $this;

        // Iniciar Eloquent ORM automáticamente
        Database::init();

        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router($this->request, $this->response);
    }

    public function run(): void
    {
        $this->router->resolve();
    }
}