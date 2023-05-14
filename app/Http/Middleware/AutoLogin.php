<?php

namespace App\Http\Middleware;

use Closure;
use GuzzleHttp\Client;
use Illuminate\Config\Repository as Config;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AutoLogin
{
    protected $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    public function handle(Request $request, Closure $next)
    {
        $primeccUrl = $this->config->get('solarflow.primecc_url');

        if ($request->getHost() === parse_url($primeccUrl, PHP_URL_HOST)) {
            // Check if the user is already logged in on the "primecc.test" domain
            if (Auth::check()) {
                return $next($request);
            }

            // Retrieve user credentials from the current session
            $email = $request->session()->get('email');
            $password = $request->session()->get('password');

            dd($email, $password);

            if ($email && $password) {
                // Attempt to log in the user on the "primecc.test" domain
                $client = new Client();
                $response = $client->post($primeccUrl . '/login', [
                    'form_params' => [
                        'email' => $email,
                        'password' => $password,
                    ],
                ]);

                // Check the response status code or any other necessary validation
                if ($response->getStatusCode() === 200) {
                    // Login successful
                    Auth::loginUsingId($user->id); // Update with your authentication logic
                } else {
                    // Login failed
                }
            }
        }

        return $next($request);
    }
}
