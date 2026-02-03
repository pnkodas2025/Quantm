<?php

namespace App\Services;

use App\Models\RiskProfile;
use App\Models\Account;

class RiskService
{
    protected $riskProfile;

    public function __construct(RiskProfile $riskProfile)
    {
        $this->riskProfile = $riskProfile;
    }

    public function setRiskParameters(Account $account, array $parameters)
    {
        // Validate and set risk parameters for the follower's account
        $account->risk_parameters = $parameters;
        $account->save();
    }

    public function enforceRiskLimits(Account $account)
    {
        // Check if the account exceeds risk limits and take necessary actions
        if ($account->balance < $this->riskProfile->max_exposure) {
            // Implement logic to handle risk limit breach
            return false; // Risk limit exceeded
        }
        return true; // Within risk limits
    }

    public function getRiskProfile(Account $account)
    {
        // Retrieve the risk profile for the given account
        return $this->riskProfile->where('user_id', $account->user_id)->first();
    }
}