<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        // \App\Http\Middleware\RefreshPermissionsMiddleware::class,
        \Ivannofick\Laravelminifyobfuscate\Middleware\MinifyHtml::class,
        \Ivannofick\Laravelminifyobfuscate\Middleware\MinifyJavascript::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            // \Illuminate\Session\Middleware\StartSession::class,
            \App\Http\Middleware\CustomStartSession::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\ActivityByUser::class,
            \App\Http\Middleware\SetActiveOrganization::class,
            \App\Http\Middleware\SetActiveOrganizationPermission::class,
            \App\Http\Middleware\StatusMiddleware::class,
            \App\Http\Middleware\CheckMaximaPlatform::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\SetActiveOrganization::class,
            \App\Http\Middleware\SetActiveOrganizationPermission::class,
        ],
    ];

    /**
     * The priority-sorted list of middleware.
     *
     * Forces non-global middleware to always be in the given order.
     *
     * @var string[]
     */
    protected $middlewarePriority = [
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        // \Illuminate\Session\Middleware\StartSession::class,
        \App\Http\Middleware\CustomStartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
        \Illuminate\Routing\Middleware\ThrottleRequests::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,

        \App\Http\Middleware\SetActiveOrganization::class,
        \App\Http\Middleware\SetActiveOrganizationPermission::class,
        \App\Http\Middleware\StatusMiddleware::class,
        \App\Http\Middleware\CheckMaximaPlatform::class,
        \App\Http\Middleware\ComingSoonMiddleware::class,
        \Illuminate\Auth\Middleware\Authorize::class,

        \Spatie\Permission\Middleware\RoleMiddleware::class,
        \Spatie\Permission\Middleware\PermissionMiddleware::class,
        \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'type' => \App\Http\Middleware\CheckTypeUser::class,
        'testing' => \App\Http\Middleware\TestingRoutes::class,
        'check.status' => \App\Http\Middleware\CheckStatusMiddleware::class,
        'comingsoon' => \App\Http\Middleware\ComingSoonMiddleware::class,
        'guide' => \App\Http\Middleware\SetGuideLink::class,
        'throttle.pdf' => \App\Http\Middleware\ThrottlePdfGeneration::class,
    ];
}
