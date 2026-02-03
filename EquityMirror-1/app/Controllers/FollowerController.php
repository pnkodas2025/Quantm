<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\MirrorService;
use App\Services\LoggingService;

class FollowerController
{
    protected $mirrorService;
    protected $loggingService;

    public function __construct(MirrorService $mirrorService, LoggingService $loggingService)
    {
        $this->mirrorService = $mirrorService;
        $this->loggingService = $loggingService;
    }

    public function viewTradeCalls($followerId)
    {
        // Logic to retrieve and display trade calls for the follower
        $tradeCalls = $this->mirrorService->getTradeCallsForFollower($followerId);
        return view('follower.dashboard', ['tradeCalls' => $tradeCalls]);
    }

    public function logPersonalTrade($followerId, $tradeData)
    {
        // Logic to log a personal trade made by the follower
        $this->mirrorService->logTrade($followerId, $tradeData);
        $this->loggingService->log("Follower $followerId logged a trade.", $tradeData);
    }

    public function manageAccount($followerId)
    {
        // Logic to manage follower account settings
        $user = User::find($followerId);
        return view('follower.account', ['user' => $user]);
    }
}