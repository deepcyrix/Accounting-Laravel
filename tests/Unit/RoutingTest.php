<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

uses(TestCase::class);

it('ensures all routes are accessible without errors', function () {
    $routes = Route::getRoutes();

    foreach ($routes as $route) {
        $methods = $route->methods();
        $uri = $route->uri();

        // Skip some routes (e.g., those you intentionally want to return errors)
        if (in_array($uri, [
          'deep/*', 'telescope/*', '_debugbar/*', '_testing/*', '_ignition/*'
          ])) { 
            continue; 
        }

        foreach ($methods as $method) {
            // Avoid unsupported methods 
            if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'])) {
                continue;
            }

            try {
                $response = $this->{$method}($uri);

                // Assert successful status code
                $response->assertStatus(Response::HTTP_OK);

                // Additional assertions (optional)
                // $response->assertSee('Welcome'); 
                // $response->assertJsonStructure(['data']);

            } catch (Throwable $e) {
                $this->fail("Route '$method $uri' failed: " . $e->getMessage());
            }
        }
    }
});
