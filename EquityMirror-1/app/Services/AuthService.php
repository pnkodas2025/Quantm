<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthService
{
    public function register(array $data)
    {
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->role = $data['role']; // 'master' or 'follower'
        $user->save();

        return $user;
    }

    public function login(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Session::put('user_id', $user->id);
            return $user;
        }

        return null;
    }

    public function logout()
    {
        Session::forget('user_id');
    }

    public function isAuthenticated()
    {
        return Session::has('user_id');
    }

    public function getAuthenticatedUser()
    {
        return User::find(Session::get('user_id'));
    }
}