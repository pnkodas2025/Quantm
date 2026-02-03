<?php

namespace App\Models;

class RiskProfile
{
    private $maxExposure;
    private $riskParameters;

    public function __construct($maxExposure, $riskParameters)
    {
        $this->maxExposure = $maxExposure;
        $this->riskParameters = $riskParameters;
    }

    public function getMaxExposure()
    {
        return $this->maxExposure;
    }

    public function setMaxExposure($maxExposure)
    {
        $this->maxExposure = $maxExposure;
    }

    public function getRiskParameters()
    {
        return $this->riskParameters;
    }

    public function setRiskParameters($riskParameters)
    {
        $this->riskParameters = $riskParameters;
    }

    public function validateRiskProfile()
    {
        // Implement validation logic for risk profile settings
        if ($this->maxExposure < 0) {
            throw new \InvalidArgumentException("Max exposure must be a positive value.");
        }
        // Additional validation rules can be added here
    }
}