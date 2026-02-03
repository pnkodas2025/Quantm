<?php

namespace App\Middlewares;

use Closure;
use App\Services\AuthService;

class AuthMiddleware
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function handle($request, Closure $next)
    {
        if (!$this->authService->isAuthenticated()) {
            return redirect('/login');
        }

        return $next($request);
    }
}