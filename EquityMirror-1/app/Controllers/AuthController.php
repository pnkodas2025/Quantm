<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login()
    {
        // Logic for handling user login
        // Validate user credentials and manage session state
    }

    public function register()
    {
        // Logic for handling user registration
        // Validate input and create a new user
    }

    public function logout()
    {
        // Logic for handling user logout
        // Clear session and redirect to login page
    }

    public function showLoginForm()
    {
        // Logic to display the login form
    }

    public function showRegistrationForm()
    {
        // Logic to display the registration form
    }
}