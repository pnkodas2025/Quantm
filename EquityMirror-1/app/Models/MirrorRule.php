<?php

namespace App\Models;

class MirrorRule
{
    private $lotMultiplier;
    private $dailyLossLimit;

    public function __construct($lotMultiplier, $dailyLossLimit)
    {
        $this->lotMultiplier = $lotMultiplier;
        $this->dailyLossLimit = $dailyLossLimit;
    }

    public function getLotMultiplier()
    {
        return $this->lotMultiplier;
    }

    public function setLotMultiplier($lotMultiplier)
    {
        $this->lotMultiplier = $lotMultiplier;
    }

    public function getDailyLossLimit()
    {
        return $this->dailyLossLimit;
    }

    public function setDailyLossLimit($dailyLossLimit)
    {
        $this->dailyLossLimit = $dailyLossLimit;
    }

    public function validate()
    {
        if ($this->lotMultiplier <= 0) {
            throw new \InvalidArgumentException("Lot multiplier must be greater than zero.");
        }

        if ($this->dailyLossLimit < 0) {
            throw new \InvalidArgumentException("Daily loss limit cannot be negative.");
        }
    }
}