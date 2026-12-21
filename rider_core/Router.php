<?php

namespace RiderCore;

class Router
{
    private Request $request;
    private Response $response;
    private array $routes = [];
    private array $middlewares = [];
    private ?string $lastRouteMethod = null;
    private ?string $lastRoutePath = null;

    private array $middlewareAliases = [];

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    public function aliasMiddleware(string $alias, string $class): self
    {
        $this->middlewareAliases[$alias] = $class;
        return $this;
    }

    public function registerMiddlewareAliases(array $aliases): self
    {
        foreach ($aliases as $alias => $class) {
            $this->middlewareAliases[$alias] = $class;
        }
        return $this;
    }

    /**
     * @param string $path
     * @param callable|array $callback
     * @return self
     */
    public function get(string $path, callable|array $callback): self
    {
        $this->routes['GET'][$path] = $callback;
        $this->lastRouteMethod = 'GET';
        $this->lastRoutePath = $path;
        return $this;
    }

    /**
     * @param string $path
     * @param callable|array $callback
     * @return self
     */
    public function post(string $path, callable|array $callback): self
    {
        $this->routes['POST'][$path] = $callback;
        $this->lastRouteMethod = 'POST';
        $this->lastRoutePath = $path;
        return $this;
    }

    /**
     * @param string $path
     * @param callable|array $callback
     * @return self
     */
    public function put(string $path, callable|array $callback): self
    {
        $this->routes['PUT'][$path] = $callback;
        $this->lastRouteMethod = 'PUT';
        $this->lastRoutePath = $path;
        return $this;
    }

    /**
     * @param string $path
     * @param callable|array $callback
     * @return self
     */
    public function delete(string $path, callable|array $callback): self
    {
        $this->routes['DELETE'][$path] = $callback;
        $this->lastRouteMethod = 'DELETE';
        $this->lastRoutePath = $path;
        return $this;
    }

    public function middleware(string|array $middlewares): self
    {
        if ($this->lastRouteMethod && $this->lastRoutePath) {
            $list = is_array($middlewares) ? $middlewares : [$middlewares];
            foreach ($list as $m) {
                $this->middlewares[$this->lastRouteMethod][$this->lastRoutePath][] = $m;
            }
        }
        return $this;
    }

    public function resolve()
    {
        $method = $this->request->getMethod();
        $path = $this->request->getPath();

        $callback = $this->routes[$method][$path] ?? false;
        $matchedRouteKey = $path;
        $params = [];

        if ($callback === false && isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $handler) {
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?<$1>[^/]+)', $route);
                $pattern = "#^" . $pattern . "$#";

                if (preg_match($pattern, $path, $matches)) {
                    $callback = $handler;
                    $matchedRouteKey = $route;
                    foreach ($matches as $key => $value) {
                        if (is_string($key)) {
                            $params[$key] = $value;
                        }
                    }
                    break;
                }
            }
        }

        if ($callback === false) {
            $this->response->setStatusCode(404);
            $this->response->json(['error' => '404 - Not Found'], 404);
            return;
        }

        $routeMiddlewares = $this->middlewares[$method][$matchedRouteKey] ?? [];
        foreach ($routeMiddlewares as $middlewareDefinition) {
            $param = null;
            $middlewareName = $middlewareDefinition;

            if (str_contains($middlewareDefinition, ':')) {
                [$middlewareName, $param] = explode(':', $middlewareDefinition, 2);
            }

            $middlewareClass = $this->middlewareAliases[$middlewareName] ?? $middlewareName;

            if (!class_exists($middlewareClass)) {
                $this->response->json(['error' => "Middleware '{$middlewareName}' not found."], 500);
                return;
            }

            $middlewareInstance = new $middlewareClass();
            if (!$middlewareInstance instanceof MiddlewareInterface) {
                $this->response->json(['error' => "Middleware '{$middlewareName}' must implement MiddlewareInterface."], 500);
                return;
            }

            $allowed = $middlewareInstance->handle($this->request, $this->response, $param);
            if ($allowed === false) {
                return;
            }
        }

        if (is_callable($callback)) {
            return call_user_func($callback, $this->request, $this->response, $params);
        }

        if (is_array($callback)) {
            $controllerClass = $callback[0];
            $action = $callback[1];

            if (!class_exists($controllerClass) || !method_exists($controllerClass, $action)) {
                $this->response->json(['error' => 'Controller action not found.'], 500);
                return;
            }

            $controller = new $controllerClass();
            return call_user_func([$controller, $action], $this->request, $this->response, $params);
        }
    }
}