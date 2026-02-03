<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\LoggingService;

class DashboardController
{
    protected $loggingService;

    public function __construct()
    {
        $this->loggingService = new LoggingService();
    }

    public function showMasterDashboard($userId)
    {
        // Retrieve master user data and relevant metrics
        $user = User::find($userId);
        if ($user && $user->role === 'master') {
            // Logic to gather data for the master dashboard
            // ...

            // Log the dashboard access
            $this->loggingService->log("Master dashboard accessed by user ID: $userId");

            // Return the master dashboard view with data
            return view('master.dashboard', compact('user'));
        }

        // Handle unauthorized access
        return redirect('/unauthorized');
    }

    public function showFollowerDashboard($userId)
    {
        // Retrieve follower user data and relevant metrics
        $user = User::find($userId);
        if ($user && $user->role === 'follower') {
            // Logic to gather data for the follower dashboard
            // ...

            // Log the dashboard access
            $this->loggingService->log("Follower dashboard accessed by user ID: $userId");

            // Return the follower dashboard view with data
            return view('follower.dashboard', compact('user'));
        }

        // Handle unauthorized access
        return redirect('/unauthorized');
    }
}