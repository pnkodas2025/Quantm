<?php

namespace App\Controllers\Api;

use App\Services\MirrorService;
use App\Services\LoggingService;
use App\Models\Trade;
use App\Models\MirrorRule;
use Exception;

class MirrorController
{
    protected $mirrorService;
    protected $loggingService;

    public function __construct(MirrorService $mirrorService, LoggingService $loggingService)
    {
        $this->mirrorService = $mirrorService;
        $this->loggingService = $loggingService;
    }

    public function mirrorTrade($tradeData)
    {
        try {
            $trade = new Trade($tradeData);
            $this->mirrorService->executeTrade($trade);
            $this->loggingService->log("Trade mirrored: " . json_encode($tradeData));
            return response()->json(['status' => 'success', 'message' => 'Trade mirrored successfully.']);
        } catch (Exception $e) {
            $this->loggingService->log("Error mirroring trade: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to mirror trade.'], 500);
        }
    }

    public function getMirrorRules()
    {
        try {
            $rules = MirrorRule::all();
            return response()->json(['status' => 'success', 'data' => $rules]);
        } catch (Exception $e) {
            $this->loggingService->log("Error fetching mirror rules: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to fetch mirror rules.'], 500);
        }
    }
}