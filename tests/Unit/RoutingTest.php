<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $user = $this->signIn();
});

it('ensures all routes are accessible without errors', function () {
    $routes = Route::getRoutes();

    foreach ($routes as $route) {
        $methods = $route->methods();
        $uri = $route->uri();

        // Skip routes matching specific patterns
        if (shouldSkipRoute($uri)) {
            continue;
        }

        foreach ($methods as $method) {
            if (! in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'])) {
                continue;
            }

            try {
                $response = $this->{$method}($uri);

                // Assert successful status code
                // $response->assertStatus(Response::HTTP_OK);
                if ($response->status() == Response::HTTP_FOUND) {
                    // Handle redirect scenarios, perhaps assert for 302
                    $response->assertStatus(Response::HTTP_FOUND);
                } else {
                    // Normal route access, assert for 200
                    $response->assertStatus(Response::HTTP_OK);
                }

                // Additional assertions (optional)
                // $response->assertSee('Welcome');
                // $response->assertJsonStructure(['data']);

            } catch (Throwable $e) {
                // If you want to handle certain exceptions gracefully, do so here
                // dump("Route '$method $uri' failed: " . $e->getMessage());
                $this->fail("Route '$method $uri' failed: ".$e->getMessage());
            }
        }
    }
});

function shouldSkipRoute($uri)
{
    $patterns = [
        'arrilot/load-widget',
        'jobs/',
        'api/',
        'docs/',
        'core/',
        'log-viewer/',
        'livewire/',
        'deep/',
        'telescope/',
        '_debugbar/',
        '_testing/',
        '_ignition/',
    ];

    foreach ($patterns as $pattern) {
        // Use strpos to check if $uri starts with $pattern
        if (strpos($uri, $pattern) === 0) {
            return true;
        }
    }

    return false;
}
