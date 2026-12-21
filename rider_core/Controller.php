<?php

namespace RiderCore;

use League\Plates\Engine;

class Controller
{
    protected Engine $templates;

    public function __construct()
    {
        $this->templates = new Engine(App::$ROOT_DIR . '/app/Views');
    }

    public function render(string $view, array $data = []): void
    {
        echo $this->templates->render($view, $data);
    }

    public function json(array $data, int $statusCode = 200): void
    {
        App::$app->response->json($data, $statusCode);
    }
}