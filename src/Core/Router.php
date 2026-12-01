<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [];

    /** @param list<array{0: string, 1: string, 2: array{0: class-string, 1: string}}> $routes */
    public function load(array $routes): self
    {
        foreach ($routes as [$method, $path, $action]) {
            $this->add($method, $path, $action);
        }

        return $this;
    }

    public function get(string $path, array $action): self
    {
        return $this->add('GET', $path, $action);
    }

    public function post(string $path, array $action): self
    {
        return $this->add('POST', $path, $action);
    }

    private function add(string $method, string $path, array $action): self
    {
        $this->routes[$method][$this->compile($path)] = $action;

        return $this;
    }

    // "/article/{slug}" devient une regex qui capture le paramètre nommé "slug".
    private function compile(string $path): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/');

        return '#^' . $pattern . '$#';
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';

        foreach ($this->routes[$method] ?? [] as $pattern => [$class, $methodName]) {
            if (preg_match($pattern, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                (new $class())->$methodName(...$params);

                return;
            }
        }

        (new \App\Controllers\ErrorController())->notFoundPage();
    }
}
